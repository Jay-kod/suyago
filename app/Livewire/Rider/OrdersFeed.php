<?php

namespace App\Livewire\Rider;

use Livewire\Component;
use App\Models\Order;
use App\Models\LocationCache;
use Illuminate\Support\Facades\Auth;

class OrdersFeed extends Component
{
    public $availableOrders = [];
    public $riderLocation = ['lat' => 9.0765, 'lng' => 7.3986]; // Default to Keffi approx
    public $isAcceptingOrders = true;

    protected $listeners = ['echo:orders,OrderCreated' => 'refreshOrders'];

    public function mount()
    {
        $this->refreshOrders();
    }

    public function toggleStatus()
    {
        $this->isAcceptingOrders = !$this->isAcceptingOrders;
        if (!$this->isAcceptingOrders) {
            $this->availableOrders = [];
        } else {
            $this->refreshOrders();
        }
    }

    public function refreshOrders()
    {
        if (!$this->isAcceptingOrders) {
            return;
        }

        // Ideally, in a real bolt-style algorithm we would use exact geospatial mapping.
        // For Keffi, we will fetch pending orders that have not been assigned to a rider.
        $this->availableOrders = Order::where('status', 'pending')
            ->whereNull('rider_id')
            ->latest()
            ->get();
    }

    public function acceptOrder($orderId)
    {
        $order = Order::find($orderId);
        if ($order && $order->status === 'pending' && is_null($order->rider_id)) {
            $order->update([
                'rider_id' => Auth::id(),
                'status' => 'assigned'
            ]);
            
            // Redirect to active tracking
            return redirect()->route('rider.tracking', ['order' => $orderId]);
        }

        $this->refreshOrders();
        session()->flash('error', 'Order no longer available.');
    }

    public function render()
    {
        return view('livewire.rider.orders-feed')->layout('layouts.app');
    }
}