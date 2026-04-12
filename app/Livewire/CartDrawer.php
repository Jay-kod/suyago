<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\MenuItem;
use Illuminate\Support\Facades\Session;

class CartDrawer extends Component
{
    public $cart = [];
    public $subtotal = 0;
    public $isOpen = false;

    public function mount()
    {
        $this->cart = Session::get('cart', []);
        $this->calculateTotals();
    }

    #[On('cart-added')]
    public function addToCart($item_id, $quantity = 1)
    {
        $item = MenuItem::find($item_id);
        if (!$item || !$item->is_available) return;

        // Check if from same shop. If different, we might warn or clear cart. For now, simplify and just add.
        if (isset($this->cart[$item_id])) {
            $this->cart[$item_id]['quantity'] += $quantity;
        } else {
            $this->cart[$item_id] = [
                'id' => $item->id,
                'name' => $item->name,
                'price' => $item->price,
                'quantity' => $quantity,
                'image_url' => $item->image_url ?? null,
                'shop_id' => $item->shop_id
            ];
        }

        $this->saveCart();
        $this->isOpen = true; // Open drawer when added
    }

    public function increment($item_id)
    {
        if (isset($this->cart[$item_id])) {
            $this->cart[$item_id]['quantity']++;
            $this->saveCart();
        }
    }

    public function decrement($item_id)
    {
        if (isset($this->cart[$item_id])) {
            if ($this->cart[$item_id]['quantity'] > 1) {
                $this->cart[$item_id]['quantity']--;
            } else {
                unset($this->cart[$item_id]);
            }
            $this->saveCart();
        }
    }

    public function removeItem($item_id)
    {
        if (isset($this->cart[$item_id])) {
            unset($this->cart[$item_id]);
            $this->saveCart();
        }
    }

    public function clearCart()
    {
        $this->cart = [];
        $this->saveCart();
        $this->isOpen = false;
    }

    public function toggleDrawer()
    {
        $this->isOpen = !$this->isOpen;
        // Make sure any newly fetched session is in sync
        $this->cart = Session::get('cart', []);
        $this->calculateTotals();
    }

    private function saveCart()
    {
        Session::put('cart', $this->cart);
        $this->calculateTotals();
    }

    private function calculateTotals()
    {
        $this->subtotal = 0;
        foreach ($this->cart as $item) {
            $this->subtotal += ($item['price'] * $item['quantity']);
        }
    }

    #[On('open-cart')]
    public function openDrawer()
    {
        $this->isOpen = true;
    }

    public function render()
    {
        return view('livewire.cart-drawer');
    }
}
