<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;

class Dashboard extends Component
{
    public Shop $shop;
    public $isOpen;

    public function mount()
    {
        $vendor = Auth::user()->vendor;
        
        if (!$vendor || !$vendor->shops()->exists()) {
            return redirect()->route('vendor.onboarding');
        }

        $this->shop = $vendor->shops()->first();
        $this->isOpen = $this->shop->status === 'active';
    }

    public function toggleStatus()
    {
        if ($this->shop->status === 'pending' || $this->shop->status === 'suspended') {
            session()->flash('error', 'Your shop cannot be activated while pending or suspended.');
            $this->isOpen = false;
            return;
        }

        $this->shop->status = $this->isOpen ? 'active' : 'offline';
        $this->shop->save();

        session()->flash('success', $this->isOpen ? 'Shop is now open for orders!' : 'Shop is now closed.');
    }

    public function render()
    {
        // Compute KPIs for today
        $todayOrders = $this->shop->orders()
            ->whereDate('created_at', today())
            ->count();
            
        $todayRevenue = $this->shop->orders()
            ->whereDate('created_at', today())
            ->whereNotIn('status', ['cancelled', 'refunded', 'disputed', 'pending_payment'])
            ->sum('total_amount'); // Normally sum subtotal minus commisions, but keeping it simple

        $pendingOrders = $this->shop->orders()
            ->whereIn('status', ['payment_confirmed', 'vendor_notified'])
            ->count();

        $activeOrders = $this->shop->orders()
            ->whereIn('status', ['preparing', 'order_ready', 'rider_assigned', 'rider_en_route', 'picked_up', 'in_transit'])
            ->count();

        return view('livewire.vendor.dashboard', [
            'todayOrders' => $todayOrders,
            'todayRevenue' => $todayRevenue,
            'pendingOrders' => $pendingOrders,
            'activeOrders' => $activeOrders,
        ])->layout('layouts.app');
    }
}