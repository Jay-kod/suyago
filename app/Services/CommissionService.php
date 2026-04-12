<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;

class CommissionService
{
    protected WalletService $walletService;

    public function __construct(WalletService $walletService)
    {
        $this->walletService = $walletService;
    }

    /**
     * Calculate and save the commission for an order before escrow processing.
     * Hierarchy: Shop Rate -> Vendor Rate -> Global Setting Rate -> Config Default (10%)
     *
     * @param Order $order
     * @return void
     */
    public function calculateAndSetCommission(Order $order): void
    {
        $defaultRate = 10.0;
        
        $globalSettingRate = Setting::where('key', 'default_commission_rate')->value('value');
        
        $vendorRate = optional($order->shop->vendor)->commission_rate;
        $shopRate = $order->shop->commission_rate ?? null;

        $computedRate = $shopRate ?? $vendorRate ?? $globalSettingRate ?? $defaultRate;
        
        $order->commission_rate = (float) $computedRate;
        
        // Ensure commission is only charged on the food subtotal, not delivery fee
        $order->commission_amount = ($order->subtotal * $computedRate) / 100;
        
        $order->save();
    }

    /**
     * Deduct the calculated commission from the vendor's wallet after escrow release.
     * This triggers an automated percentage deduction.
     *
     * @param Order $order
     * @return void
     */
    public function processVendorCommission(Order $order): void
    {
        if ($order->commission_amount <= 0) {
            return; // No commission
        }

        $vendorWallet = $order->shop->vendor->user->wallet ?? null;

        if (! $vendorWallet) {
            \Log::error("Failed to process commission: Vendor wallet missing for Order {$order->reference}");
            return;
        }

        DB::transaction(function () use ($vendorWallet, $order) {
            $this->walletService->debit(
                $vendorWallet,
                $order->commission_amount,
                "Platform Commission Deduction ({$order->commission_rate}%) on Order {$order->reference}",
                null,
                $order->id
            );
        });
    }

    /**
     * Determine the net payout for the vendor manually without querying the ledger.
     * 
     * @param Order $order
     * @return float
     */
    public function calculateVendorNetEarnings(Order $order): float
    {
        return max((float) ($order->subtotal - $order->commission_amount), 0.0);
    }
}
