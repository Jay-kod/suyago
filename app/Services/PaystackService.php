<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Facades\Log;
use Unicodeveloper\Paystack\Facades\Paystack;
use Exception;

class PaystackService
{
    /**
     * Generate Paystack Checkout URL
     */
    public function initializePayment(array $data)
    {
        try {
            return Paystack::getAuthorizationUrl($data)->redirectNow();
        } catch (Exception $e) {
            Log::error('Paystack Initialization Error: ' . $e->getMessage());
            return redirect()->back()->with('error', 'The paystack token has expired. Please refresh the page and try again.');
        }
    }

    /**
     * Verify Paystack Transaction
     */
    public function verifyPayment($reference = null)
    {
        try {
            // Verify using the package, it will use request()->reference if arg is not passed to the facade method
            $paymentDetails = Paystack::getPaymentData();
            
            return $paymentDetails;
        } catch (Exception $e) {
            Log::error('Paystack Verification Error: ' . $e->getMessage());
            return false;
        }
    }

    /**
     * Prepare data array for authorization
     */
    public function prepareOrderData(Order $order, $email)
    {
        return [
            'amount' => $order->total_amount * 100, // in kobo
            'reference' => $order->reference,
            'email' => $email,
            'currency' => 'NGN',
            'metadata' => json_encode([
                'order_id' => $order->id,
                'customer_id' => $order->customer_id,
                'type' => 'order',
            ]),
        ];
    }
}
