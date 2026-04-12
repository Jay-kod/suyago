<?php

namespace App\Services;

use App\Models\Wallet;
use App\Models\Withdrawal;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WithdrawalService
{
    protected WalletService $walletService;
    protected OrderReferenceService $referenceService;
    private string $paystackBaseUrl = 'https://api.paystack.co';

    public function __construct(WalletService $walletService, OrderReferenceService $referenceService)
    {
        $this->walletService = $walletService;
        $this->referenceService = $referenceService;
    }

    /**
     * Request a withdrawal from wallet to Bank Account.
     * Starts the freeze and issues request to Paystack via Transfer API.
     *
     * @param Wallet $wallet
     * @param float $amount
     * @param string $recipientCode The Paystack recipient code representing the account
     * @param string $bankName
     * @param string $accountNumber
     * @param string $accountName
     * @return Withdrawal
     * @throws \Exception
     */
    public function initiateWithdrawal(Wallet $wallet, float $amount, string $recipientCode, string $bankName, string $accountNumber, string $accountName): Withdrawal
    {
        if ($amount < 1000) {
            throw new \Exception("The amount requested is below the minimum withdrawal limit.");
        }

        return DB::transaction(function () use ($wallet, $amount, $recipientCode, $bankName, $accountNumber, $accountName) {
            
            // 1. Freeze the funds on the wallet ensuring money can't be touched during transfer initiation
            $freezeTx = $this->walletService->freezeFunds($wallet, $amount, "Withdrawal Hold");
            
            $paystackRef = $this->referenceService->generateTransactionReference();

            // 2. Create the internal withdrawal ticket
            $withdrawal = Withdrawal::create([
                'wallet_id'                   => $wallet->id,
                'amount'                      => $amount,
                'fee'                         => 0, // Paystack fee absorbed or calculate ahead
                'net_amount'                  => $amount,
                'bank_name'                   => $bankName,
                'account_number'              => $accountNumber,
                'account_name'                => $accountName,
                'paystack_transfer_reference' => $paystackRef,
                'status'                      => 'pending',
                'initiated_at'                => now(),
            ]);

            // 3. Initiate Paystack Transfer Request
            $response = Http::withToken(config('paystack.secretKey'))
                ->post($this->paystackBaseUrl . '/transfer', [
                    'source'    => 'balance',
                    'reason'    => 'Wallet Withdrawal',
                    'amount'    => $amount * 100, // convert into Kobo
                    'recipient' => $recipientCode,
                    'reference' => $paystackRef,
                ]);

            if (! $response->successful() || ! $response->json('status')) {
                // If API rejects instantly, unfreeze immediately
                $this->walletService->unfreezeFunds($wallet, $amount, "Withdrawal Initial Rejection");
                $withdrawal->update(['status' => 'failed', 'processed_at' => now()]);
                throw new \Exception("Paystack Transfer Initiation Failed: " . $response->json('message'));
            }

            return $withdrawal;
        });
    }

    /**
     * Handle the asynchronous webhook update from Paystack regarding a transfer attempt
     *
     * @param string $reference
     * @param string $paystackStatus ('success', 'failed', 'reversed')
     */
    public function processTransferWebhook(string $reference, string $paystackStatus): void
    {
        DB::transaction(function () use ($reference, $paystackStatus) {
            $withdrawal = Withdrawal::where('paystack_transfer_reference', $reference)->lockForUpdate()->first();

            if (! $withdrawal || $withdrawal->status !== 'pending') {
                Log::info("Withdrawal Webhook ignored: reference {$reference} missing or already processed.");
                return;
            }

            $wallet = $withdrawal->wallet;

            if ($paystackStatus === 'success') {
                $withdrawal->update(['status' => 'completed', 'processed_at' => now()]);
                $this->walletService->deductFrozen($wallet, $withdrawal->amount, "Withdrawal Completed");
            } 
            elseif (in_array($paystackStatus, ['failed', 'reversed'])) {
                $withdrawal->update(['status' => 'failed', 'processed_at' => now()]);
                $this->walletService->unfreezeFunds($wallet, $withdrawal->amount, "Withdrawal Reset (Failed Transfer)");
            }
        });
    }
}
