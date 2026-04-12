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
     * @param string $reason
     * @return Withdrawal
     * @throws \Exception
     */
    public function initiateWithdrawal(Wallet $wallet, float $amount, string $recipientCode, string $reason = 'Wallet Withdrawal'): Withdrawal
    {
        if ($amount < config('suyago.withdrawals.min_amount', 1000)) {
            throw new \Exception("The amount requested is below the minimum withdrawal limit.");
        }

        return DB::transaction(function () use ($wallet, $amount, $recipientCode, $reason) {
            
            // 1. Freeze the funds on the wallet ensuring money can't be touched during transfer initiation
            $freezeTx = $this->walletService->freezeFunds($wallet, $amount, "Withdrawal Hold: {$reason}");
            
            // 2. Create the internal withdrawal ticket
            $withdrawal = Withdrawal::create([
                'wallet_id'      => $wallet->id,
                'amount'         => $amount,
                'status'         => 'pending',
                'reference'      => $this->referenceService->generateTransactionReference(),
                'recipient_code' => $recipientCode, // Store recipient info securely
                'reason'         => $reason,
                'transaction_id' => $freezeTx->id,
            ]);

            // 3. Initiate Paystack Transfer Request
            $response = Http::withToken(config('paystack.secretKey'))
                ->post($this->paystackBaseUrl . '/transfer', [
                    'source'    => 'balance',
                    'reason'    => $reason,
                    'amount'    => $amount * 100, // convert into Kobo
                    'recipient' => $recipientCode,
                    'reference' => $withdrawal->reference,
                ]);

            if (! $response->successful() || ! $response->json('status')) {
                // If API rejects instantly, unfreeze immediately
                $this->walletService->unfreezeFunds($wallet, $amount, "Withdrawal Initial Rejection: {$reason}");
                $withdrawal->update(['status' => 'failed', 'remarks' => $response->json('message')]);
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
            $withdrawal = Withdrawal::where('reference', $reference)->lockForUpdate()->first();

            if (! $withdrawal || $withdrawal->status !== 'pending') {
                Log::info("Withdrawal Webhook ignored: reference {$reference} missing or already processed.");
                return;
            }

            $wallet = $withdrawal->wallet;

            if ($paystackStatus === 'success') {
                $withdrawal->update(['status' => 'completed']);
                $this->walletService->deductFrozen($wallet, $withdrawal->amount, "Withdrawal Completed");
            } 
            elseif (in_array($paystackStatus, ['failed', 'reversed'])) {
                $withdrawal->update(['status' => 'failed', 'remarks' => "Transfer {$paystackStatus} by gateway."]);
                $this->walletService->unfreezeFunds($wallet, $withdrawal->amount, "Withdrawal Reset (Failed Transfer)");
            }
        });
    }
}
