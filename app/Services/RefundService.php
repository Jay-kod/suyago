<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Wallet;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;

class RefundService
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
     * Process a full refund to the customer.
     * This reverses the escrow if pending, or attempts a direct Paystack Refund.
     */
    public function fullRefund(Order $order, string $reason): void
    {
        DB::transaction(function () use ($order, $reason) {
            $order->lockForUpdate()->find($order->id);

            if ($order->status === 'cancelled' || $order->status === 'refunded') {
                throw new Exception("Order is already cancelled or refunded.");
            }

            // 1. Revert Escrows from Vendor/Rider if funds were held there
            $this->revertOrderEscrows($order, "Full Refund Rollback: {$reason}");

            // 2. Perform actual Refund depending on Payment Method
            if ($order->payment_method === 'paystack') {
                $this->refundViaPaystack($order, $order->total_amount);
            } elseif ($order->payment_method === 'wallet') {
                $this->refundToWallet($order, $order->total_amount, $reason);
            }

            $order->status = 'refunded';
            $order->save();
        });
    }

    /**
     * Process a partial refund 
     */
    public function partialRefund(Order $order, float $amount, string $reason): void
    {
        if ($amount <= 0 || $amount > $order->total_amount) {
            throw new Exception("Invalid refund amount.");
        }

        DB::transaction(function () use ($order, $amount, $reason) {
            $order->lockForUpdate()->find($order->id);

            // Warning: Partial refunds imply some part of the order was fulfilled.
            // Escrow handling depends on platform policy. For simplicity, we assume
            // Escrow is fully released at end but minus this partial refund amount.
            
            if ($order->payment_method === 'paystack') {
                $this->refundViaPaystack($order, $amount);
            } elseif ($order->payment_method === 'wallet') {
                $this->refundToWallet($order, $amount, $reason);
            }
        });
    }

    /**
     * Attempt a refund directly on Paystack.
     */
    private function refundViaPaystack(Order $order, float $amount): void
    {
        if (!$order->payment_reference) {
            throw new Exception("No Paystack transaction reference found for this order.");
        }

        $response = Http::withToken(config('paystack.secretKey'))
            ->post($this->paystackBaseUrl . '/refund', [
                'transaction' => $order->payment_reference,
                'amount'      => $amount * 100, // into kobo
                'customer_note' => "Refund for Order {$order->reference}",
            ]);

        if (! $response->successful() && !str_contains($response->json('message', ''), 'has been fully refunded')) {
            throw new Exception("Paystack Refund Failed: " . $response->json('message'));
        }
    }

    /**
     * Refund back to internal customer wallet.
     */
    private function refundToWallet(Order $order, float $amount, string $reason): void
    {
        $wallet = $order->customer->wallet;
        
        if (! $wallet) {
            throw new Exception("Customer wallet not found.");
        }

        $this->walletService->credit(
            $wallet,
            $amount,
            "Refund Order {$order->reference}: {$reason}",
            null,
            $order->id
        );
    }

    /**
     * Finds and reverts any pending Escrow holds placed on associated Wallets.
     */
    private function revertOrderEscrows(Order $order, string $reason): void
    {
        $vendorWallet = $order->shop->vendor->user->wallet ?? null;
        if ($vendorWallet) {
            // Find holding amount 
            $heldTransaction = \App\Models\Transaction::where('wallet_id', $vendorWallet->id)
                ->where('order_id', $order->id)
                ->where('type', 'escrow_hold')
                ->where('status', 'pending')
                ->first();

            if ($heldTransaction) {
                $this->walletService->revertEscrow($vendorWallet, (float) $heldTransaction->amount, $order, $reason);
            }
        }
        
        // Do same for rider if rider exists and has an escrow mapping
        $riderWallet = $order->rider->user->wallet ?? null;
        if ($riderWallet) {
            $heldTransaction = \App\Models\Transaction::where('wallet_id', $riderWallet->id)
                ->where('order_id', $order->id)
                ->where('type', 'escrow_hold')
                ->where('status', 'pending')
                ->first();

            if ($heldTransaction) {
                $this->walletService->revertEscrow($riderWallet, (float) $heldTransaction->amount, $order, $reason);
            }
        }
    }
}
