<?php

namespace App\Services;

use App\Models\Order;
use App\Models\Transaction;
use Illuminate\Support\Facades\Http;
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
            \Log::error('Paystack Initialization Error: ' . $e->getMessage());
            return redirect()->back()->withMessage(['msg' => 'The paystack token has expired. Please refresh the page and try again.', 'type' => 'error']);
        }
    }

    /**
     * Verify Paystack Transaction
     */
    public function verifyPayment($reference)
    {
        try {
            // Verify using the package
            $paymentDetails = Paystack::getPaymentData();
            
            return $paymentDetails;
        } catch (\Exception $e) {
            \Log::error('Paystack Verification Error: ' . $e->getMessage());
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
            ]),
        ];
    }
}
