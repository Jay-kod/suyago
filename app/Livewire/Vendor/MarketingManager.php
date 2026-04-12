<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use App\Models\DiscountCode;
use App\Models\Rating;
use App\Models\Shop;
use Illuminate\Support\Facades\Auth;

class MarketingManager extends Component
{
    use WithPagination;

    public $shop;
    public $activeTab = 'promos'; // 'promos' or 'reviews'

    // Promo form
    public $showPromoModal = false;
    public $promoId;
    public $code;
    public $type = 'percent'; // 'percent' or 'fixed'
    public $value;
    public $min_order_amount;
    public $max_uses;
    public $valid_until;
    public $is_active = true;

    // Review response
    public $showReviewModal = false;
    public $reviewId;
    public $vendorResponse;

    public function mount()
    {
        $this->shop = Auth::user()->vendor->shop;
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
        $this->resetPage(); // Reset pagination when switching tabs
    }

    // --- Promo Logic ---
    public function generatePromoCode()
    {
        $this->code = strtoupper(substr(md5(uniqid()), 0, 8));
    }

    public function createPromo()
    {
        $this->resetValidation();
        $this->reset(['promoId', 'code', 'type', 'value', 'min_order_amount', 'max_uses', 'valid_until']);
        $this->is_active = true;
        $this->generatePromoCode();
        $this->showPromoModal = true;
    }

    public function savePromo()
    {
        $this->validate([
            'code' => 'required|string|max:50',
            'type' => 'required|string|in:fixed,percent',
            'value' => 'required|numeric|min:0.01',
            'min_order_amount' => 'nullable|numeric|min:0',
            'max_uses' => 'nullable|integer|min:1',
            'valid_until' => 'nullable|date|after:today',
            'is_active' => 'boolean',
        ]);

        DiscountCode::updateOrCreate(
            ['id' => $this->promoId, 'shop_id' => $this->shop->id],
            [
                'code' => strtoupper($this->code),
                'type' => $this->type,
                'value' => $this->value,
                'min_order_amount' => $this->min_order_amount ?: 0,
                'max_uses' => $this->max_uses ?: null,
                'valid_until' => $this->valid_until,
                'is_active' => $this->is_active,
                'valid_from' => now(), // Assume valid immediately
            ]
        );

        $this->showPromoModal = false;
        session()->flash('message', 'Promo code saved successfully.');
    }

    public function togglePromo($id)
    {
        $promo = DiscountCode::where('shop_id', $this->shop->id)->findOrFail($id);
        $promo->update(['is_active' => !$promo->is_active]);
        session()->flash('message', 'Promo status updated.');
    }

    // --- Review Logic ---
    public function respondToReview($id)
    {
        $this->resetValidation();
        $review = Rating::where('reviewee_type', Shop::class)
                        ->where('reviewee_id', $this->shop->id)
                        ->findOrFail($id);
        
        $this->reviewId = $review->id;
        $this->vendorResponse = $review->vendor_response;
        $this->showReviewModal = true;
    }

    public function saveReviewResponse()
    {
        $this->validate([
            'vendorResponse' => 'required|string|max:1000',
        ]);

        $review = Rating::where('reviewee_type', Shop::class)
                        ->where('reviewee_id', $this->shop->id)
                        ->findOrFail($this->reviewId);
        
        $review->update([
            'vendor_response' => $this->vendorResponse,
            'vendor_responded_at' => now(),
        ]);

        $this->showReviewModal = false;
        session()->flash('message', 'Response published publically.');
    }

    #[Layout('layouts.app')]
    public function render()
    {
        $promos = null;
        $reviews = null;

        if ($this->activeTab === 'promos') {
            $promos = DiscountCode::where('shop_id', $this->shop->id)
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        } else {
            $reviews = Rating::where('reviewee_type', Shop::class)
                ->where('reviewee_id', $this->shop->id)
                ->with('reviewer')
                ->orderBy('created_at', 'desc')
                ->paginate(10);
        }

        return view('livewire.vendor.marketing-manager', [
            'promos' => $promos,
            'reviews' => $reviews,
        ]);
    }
}
