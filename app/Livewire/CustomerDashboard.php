<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;
use Illuminate\Support\Facades\Auth;

class CustomerDashboard extends Component
{
    use WithPagination;

    public function render()
    {
        $activeOrders = Order::where('customer_id', Auth::id())
            ->whereNotIn('status', ['completed', 'cancelled', 'refunded', 'confirmed'])
            ->latest()
            ->get();

        $pastOrders = Order::where('customer_id', Auth::id())
            ->whereIn('status', ['completed', 'cancelled', 'refunded', 'confirmed'])
            ->latest()
            ->paginate(10);

        return view('livewire.customer-dashboard', [
            'activeOrders' => $activeOrders,
            'pastOrders' => $pastOrders,
        ])->layout('layouts.app');
    }
}