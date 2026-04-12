<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shop;
use App\Services\OrderReferenceService;
use App\Services\PaystackService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Auth;

class Checkout extends Component
{
    public $cart = [];
    public $subtotal = 0;
    public $delivery_fee = 500; // Mock base fee, will become dynamic
    public $night_surcharge = 0;
    public $total = 0;

    public $delivery_address = '';
    public $special_instructions = '';

    public function mount()
    {
        $this->cart = Session::get('cart', []);
        
        if (empty($this->cart)) {
            return redirect()->route('home')->with('error', 'Your cart is empty.');
        }

        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $this->subtotal = 0;
        foreach ($this->cart as $item) {
            $this->subtotal += ($item['price'] * $item['quantity']);
        }
        
        // Mock distance eta calculation
        // In real scenario, ping Google Maps Distance Matrix API
        $this->delivery_fee = 500; 

        // Apply night surcharge if after 10 PM
        $hour = (int) now()->format('H');
        if ($hour >= 22 || $hour < 5) {
            $this->night_surcharge = 300;
        } else {
            $this->night_surcharge = 0;
        }

        $this->total = $this->subtotal + $this->delivery_fee + $this->night_surcharge;
    }

    public function processCheckout(OrderReferenceService $refService, PaystackService $paystackService)
    {
        $this->validate([
            'delivery_address' => 'required|string|min:10',
            'special_instructions' => 'nullable|string|max:500',
        ]);

        if (empty($this->cart)) {
            return;
        }

        // Assume all items in cart are from the same shop for MVP
        $firstItem = reset($this->cart);
        $shopId = $firstItem['shop_id'];
        $shop = Shop::find($shopId);

        DB::transaction(function () use ($refService, $paystackService, $shop) {
            $order = Order::create([
                'reference' => $refService->generateOrderReference(),
                'customer_id' => Auth::id(),
                'shop_id' => $shopId,
                'status' => 'pending_payment',
                'subtotal' => $this->subtotal,
                'delivery_fee' => $this->delivery_fee,
                'night_surcharge' => $this->night_surcharge,
                // Commission rate handles platform cut per Vendor agreement. Defaults to 5% if not set.
                'commission_rate' => 5.00, 
                'total_amount' => $this->total,
                'delivery_address' => $this->delivery_address,
                'special_instructions' => $this->special_instructions,
                'payment_method' => 'paystack',
            ]);

            foreach ($this->cart as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'menu_item_id' => $item['id'],
                    'quantity' => $item['quantity'],
                    'unit_price' => $item['price'],
                    'subtotal' => $item['price'] * $item['quantity'],
                ]);
            }

            // Prepare Paystack redirect
            $paystackData = [
                'amount' => $this->total * 100, // kobo
                'email' => Auth::user()->email,
                'reference' => $order->reference,
                'currency' => 'NGN',
                'metadata' => [
                    'order_id' => $order->id,
                    'customer_id' => Auth::id(),
                    'type' => 'order',
                ],
                // Return dynamically to a webhook or redirect based callback
                'callback_url' => route('payment.callback')
            ];

            // Clear Cart before redirecting
            Session::forget('cart');

            return $paystackService->initializePayment($paystackData);
        });
    }

    public function render()
    {
        return view('livewire.checkout')->layout('layouts.app');
    }
}
