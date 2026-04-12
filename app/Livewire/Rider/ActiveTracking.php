<?php

namespace App\Livewire\Rider;

use Livewire\Component;
use App\Models\Order;
use App\Models\LocationCache;
use Illuminate\Support\Facades\Auth;

class ActiveTracking extends Component
{
    public Order $order;
    public $currentStatus;
    
    // Status progression steps: 'assigned' -> 'at_vendor' -> 'picked_up' -> 'delivered'
    const STATUS_FLOW = [
        'assigned' => 'Awaiting Pickup',
        'at_vendor' => 'Arrived at Restaurant',
        'picked_up' => 'On the Way to Customer',
        'delivered' => 'Completed'
    ];

    public function mount(Order $order)
    {
        // Ensure Rider owns this order tracking session
        if ($order->rider_id !== Auth::id()) {
            abort(403);
        }
        
        $this->order = $order;
        $this->currentStatus = $order->status;
    }

    public function advanceStatus()
    {
        $flow = array_keys(self::STATUS_FLOW);
        $currentIndex = array_search($this->order->status, $flow);
        
        if ($currentIndex !== false && isset($flow[$currentIndex + 1])) {
            $nextStatus = $flow[$currentIndex + 1];
            
            $this->order->update(['status' => $nextStatus]);
            $this->currentStatus = $nextStatus;
            
            // If Delivered, handle Wallet increment and complete order logic here
            if ($nextStatus === 'delivered') {
                $this->handlePaymentCapture();
                return redirect()->route('rider.dashboard')->with('success', 'Delivery Completed! Fee added to wallet.');
            }
        }
    }

    private function handlePaymentCapture()
    {
        $rider = Auth::user();
        if ($rider && $rider->wallet) {
            $rider->wallet->increment('available_balance', $this->order->delivery_fee ?? 500);
        }
    }

    public function reportIssue()
    {
        // Issue handling modal hook
    }

    public function render()
    {
        return view('livewire.rider.active-tracking')->layout('layouts.app');
    }
}