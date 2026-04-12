<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use App\Models\MenuItem;
use App\Models\ShopCategory;

class MenuManager extends Component
{
    use WithFileUploads;

    public $shop;
    public $menuItems;
    public $categories;
    
    // Form fields
    public $itemId;
    public $name;
    public $description;
    public $price;
    public $category_id;
    public $image; // Uploaded file
    public $existingImage; // Existing URL
    public $quantity_available;
    public $is_available = true;

    public $showModal = false;

    public function mount()
    {
        $this->shop = Auth::user()->vendor->shop;
        $this->categories = ShopCategory::all(); // Or specific menu categories if applicable
        $this->loadItems();
    }

    public function loadItems()
    {
        $this->menuItems = MenuItem::where('shop_id', $this->shop->id)
            ->with('category')
            ->latest()
            ->get();
    }

    public function toggleAvailability($id)
    {
        $item = MenuItem::where('shop_id', $this->shop->id)->findOrFail($id);
        $item->update(['is_available' => !$item->is_available]);
        $this->loadItems();
        session()->flash('message', "{$item->name} availability updated.");
    }

    public function editItem($id)
    {
        $this->resetValidation();
        $item = MenuItem::where('shop_id', $this->shop->id)->findOrFail($id);
        $this->itemId = $item->id;
        $this->name = $item->name;
        $this->description = $item->description;
        $this->price = $item->price;
        $this->category_id = $item->category_id;
        $this->quantity_available = $item->quantity_available;
        $this->is_available = $item->is_available;
        $this->existingImage = $item->image;
        $this->image = null;
        $this->showModal = true;
    }

    public function createItem()
    {
        $this->resetValidation();
        $this->reset(['itemId', 'name', 'description', 'price', 'category_id', 'quantity_available', 'image', 'existingImage']);
        $this->is_available = true;
        $this->showModal = true;
    }

    public function saveItem()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'category_id' => 'required|exists:shop_categories,id',
            'description' => 'nullable|string',
            'quantity_available' => 'nullable|integer|min:0',
            'is_available' => 'boolean',
            'image' => 'nullable|image|max:2048' // 2MB Max
        ]);

        $imageUrl = $this->existingImage;

        if ($this->image) {
            // Upload to Cloudinary (simulated path or actual if library configured)
            $path = $this->image->store('menu_items', 'public');
            $imageUrl = '/storage/' . $path;
            
            // If using Spatie/Cloudinary, it would be:
            // $imageUrl = $this->image->storeOnCloudinary('menu')->getSecurePath();
        }

        MenuItem::updateOrCreate(
            ['id' => $this->itemId, 'shop_id' => $this->shop->id],
            [
                'name' => $this->name,
                'description' => $this->description,
                'price' => $this->price,
                'category_id' => $this->category_id,
                'quantity_available' => $this->quantity_available,
                'is_available' => $this->is_available,
                'image' => $imageUrl,
            ]
        );

        $this->showModal = false;
        $this->loadItems();
        session()->flash('message', 'Menu item saved successfully.');
    }

    public function deleteItem($id)
    {
        MenuItem::where('shop_id', $this->shop->id)->findOrFail($id)->delete();
        $this->loadItems();
        session()->flash('message', 'Item deleted.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        return view('livewire.vendor.menu-manager');
    }
}
