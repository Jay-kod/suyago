<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Order;

class LiveOrderMonitor extends Component
{
    public $viewMode = 'list'; // list or map
    public $search = '';
    public $filterStatus = 'all';

    public function setViewMode($mode)
    {
        $this->viewMode = $mode;
    }

    public function cancelOrder($orderId)
    {
        // Admin force cancel logic
        $order = Order::find($orderId);
        if ($order && !in_array($order->status, ['delivered', 'cancelled'])) {
            $order->update(['status' => 'cancelled']);
            // Add note to activity log or order history
            session()->flash('message', "Order #SYG-{$order->id} successfully cancelled.");
        }
    }

    public function render()
    {
        $query = Order::with(['vendor', 'rider', 'customer'])
            ->whereNotIn('status', ['delivered', 'cancelled']);

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('id', 'like', "%{$this->search}%")
                  ->orWhereHas('vendor', fn($v) => $v->where('name', 'like', "%{$this->search}%"))
                  ->orWhereHas('rider', fn($r) => $r->where('name', 'like', "%{$this->search}%"))
                  ->orWhereHas('customer', fn($c) => $c->where('name', 'like', "%{$this->search}%"));
            });
        }

        if ($this->filterStatus !== 'all') {
            $query->where('status', $this->filterStatus);
        }

        $activeOrders = $query->latest()->get();

        return view('livewire.admin.live-order-monitor', [
            'activeOrders' => $activeOrders
        ])->layout('layouts.app');
    }
}