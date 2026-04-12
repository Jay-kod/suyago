<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderTracking extends Component
{
    public Order $order;

    public function mount($reference)
    {
        $this->order = Order::where('reference', $reference)
            ->where('customer_id', Auth::id())
            ->firstOrFail();
    }

    public function refreshOrder()
    {
        $this->order->refresh();
    }

    public function confirmDelivery()
    {
        if ($this->order->status === 'delivered') {
            $this->order->update([
                'status' => 'confirmed',
                'confirmed_at' => now()
            ]);
            $this->refreshOrder();
        }
    }

    public function render()
    {
        // Calculate progress percentage based on statuses
        $statusStages = [
            'pending_payment' => 5,
            'payment_confirmed' => 10,
            'vendor_notified' => 15,
            'vendor_accepted' => 20,
            'preparing' => 35,
            'order_ready' => 50,
            'rider_assigned' => 60,
            'rider_en_route' => 65,
            'picked_up' => 75,
            'in_transit' => 85,
            'delivered' => 95,
            'confirmed' => 100,
            'completed' => 100,
        ];
        
        $progress = $statusStages[$this->order->status] ?? 0;
        
        if (in_array($this->order->status, ['vendor_rejected', 'cancelled', 'refunded', 'disputed'])) {
            $progress = 100; // Will style as error/red
        }

        return view('livewire.order-tracking', [
            'progress' => $progress
        ])->layout('layouts.app');
    }
}