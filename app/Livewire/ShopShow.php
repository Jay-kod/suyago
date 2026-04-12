<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Shop;
use App\Models\MenuItem;

class ShopShow extends Component
{
    public Shop $shop;

    public function mount(Shop $shop)
    {
        $this->shop = $shop->load(['menuItems' => function ($q) {
            $q->where('is_available', true);
        }]);
    }

    public function addToCart($itemId)
    {
        $item = MenuItem::find($itemId);
        if ($item && $item->is_available) {
            $this->dispatch('cart-added', item_id: $item->id);
            // Will integrate properly with Cart system next
        }
    }

    public function render()
    {
        // Group menu items by category or type if needed. For now simple list.
        return view('livewire.shop-show')->layout('layouts.app');
    }
}
