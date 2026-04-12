<?php

namespace App\Http\Controllers\Webhook;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Models\Order;
use App\Models\Transaction;

class PaystackWebhookController extends Controller
{
    /**
     * Handle Paystack webhook events.
     */
    public function handleGatewayCallback(Request $request)
    {
        // Only a POST with a paystack signature header is expected.
        if ((! $request->isMethod('post')) || ! $request->header('x-paystack-signature', '')) {
            Log::warning('Paystack webhook failed: Invalid Method or Missing Signature');
            return response()->json(['status' => 'error', 'message' => 'Invalid Request Method or Missing Signature'], 400);
        }

        // Verify Signature
        $input = $request->getContent();
        $secret = config('paystack.secretKey'); 
        
        if ($request->header('x-paystack-signature') !== hash_hmac('sha512', $input, $secret)) {
            Log::warning('Paystack webhook signature verification failed.');
            return response()->json(['status' => 'error', 'message' => 'Invalid Signature'], 400);
        }

        $event = json_decode($input);

        // Acknowledge receipt
        http_response_code(200);

        try {
            if ($event->event === 'charge.success') {
                $this->handleChargeSuccess($event->data);
            }
            elseif ($event->event === 'transfer.success') {
                $withdrawalService = app(\App\Services\WithdrawalService::class);
                $withdrawalService->processTransferWebhook($event->data->reference, 'success');
            }
            elseif (in_array($event->event, ['transfer.failed', 'transfer.reversed'])) {
                $withdrawalService = app(\App\Services\WithdrawalService::class);
                $withdrawalService->processTransferWebhook($event->data->reference, 'failed');
            }

        } catch (\Exception $e) {
            Log::error('Paystack webhook handling error: ' . $e->getMessage());
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Process charge success
     */
    protected function handleChargeSuccess($data)
    {
        $reference = $data->reference;
        $amount = $data->amount / 100; // Paystack amount is in kobo, convert to Naira
        
        DB::transaction(function () use ($reference, $amount) {
            
            // First check if it's an order deposit or direct wallet top-up 
            if (str_starts_with($reference, 'ORD-')) {
                $order = Order::where('reference', $reference)->first();
                if ($order && $order->status === 'pending') {
                    // Update Order Status
                    $order->status = 'paid'; 
                    $order->payment_reference = $reference;
                    $order->payment_method = 'paystack';
                    $order->vendor_notified_at = now();
                    $order->save();
                    
                    // Escrow logistics typically happen later during vendor acceptance/completion.
                    // For now, we update order state.
                    Log::info("Order {$reference} payment successful and logged via Webhook.");
                }
            } elseif (str_starts_with($reference, 'TXN-')) {
                $transaction = Transaction::where('reference', $reference)->first();
                if ($transaction && $transaction->status === 'pending') {
                    $transaction->status = 'completed';
                    $transaction->save();
                    
                    // Update Wallet Balance for direct top-up
                    $wallet = $transaction->wallet;
                    if ($wallet) {
                        $wallet->balance += $amount;
                        $wallet->save();
                    }
                    Log::info("Transaction {$reference} payment successful and logged via Webhook.");
                }
            }
        });
    }
}
