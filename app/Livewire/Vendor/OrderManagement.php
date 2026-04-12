<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class OrderManagement extends Component
{
    public $shop;
    
    // Status filters
    #[Url]
    public $filter = 'all'; // all, pending, active, completed

    public function mount()
    {
        $this->shop = Auth::user()->vendor->shop;
    }

    public function acceptOrder($orderId)
    {
        $order = Order::where('shop_id', $this->shop->id)->findOrFail($orderId);
        if ($order->status === 'paid' || $order->status === 'pending') {
            $order->update(['status' => 'preparing']);
            $order->statusHistory()->create([
                'status' => 'preparing',
                'notes' => 'Vendor accepted the order.'
            ]);
            $this->dispatch('order-accepted', orderId: $orderId);
            session()->flash('message', 'Order #' . $order->reference . ' accepted.');
        }
    }

    public function rejectOrder($orderId)
    {
        $order = Order::where('shop_id', $this->shop->id)->findOrFail($orderId);
        if ($order->status === 'paid' || $order->status === 'pending') {
            $order->update(['status' => 'cancelled']);
            $order->statusHistory()->create([
                'status' => 'cancelled',
                'notes' => 'Vendor rejected the order.'
            ]);
            $this->dispatch('order-rejected', orderId: $orderId);
            session()->flash('error', 'Order #' . $order->reference . ' rejected.');
            // TODO: Process refund via Escrow rollback
        }
    }

    public function markReady($orderId)
    {
        $order = Order::where('shop_id', $this->shop->id)->findOrFail($orderId);
        if ($order->status === 'preparing') {
            $order->update(['status' => 'ready_for_pickup']);
            $order->statusHistory()->create([
                'status' => 'ready_for_pickup',
                'notes' => 'Order is ready for rider pickup.'
            ]);
            $this->dispatch('order-ready', orderId: $orderId);
            session()->flash('message', 'Order #' . $order->reference . ' is ready for pickup.');
        }
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $query = Order::where('shop_id', $this->shop->id)->latest();

        if ($this->filter === 'pending') {
            $query->whereIn('status', ['pending', 'paid']);
        } elseif ($this->filter === 'active') {
            $query->whereIn('status', ['preparing', 'ready_for_pickup']);
        } elseif ($this->filter === 'completed') {
            $query->whereIn('status', ['delivered', 'cancelled']);
        }

        $orders = $query->paginate(15);

        return view('livewire.vendor.order-management', [
            'orders' => $orders,
        ]);
    }
}
