<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Shop;
use App\Models\ShopCategory;

class Browse extends Component
{
    public $search = '';
    public $category = '';
    public $sort = 'rating';

    protected $queryString = [
        'search' => ['except' => ''],
        'category' => ['except' => ''],
        'sort' => ['except' => 'rating'],
    ];

    public function render()
    {
        $query = Shop::query()->where('is_active', true);

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%')
                  ->orWhere('description', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $query->whereHas('categories', function ($q) {
                $q->where('slug', $this->category);
            });
        }

        if ($this->sort === 'rating') {
            $query->orderBy('average_rating', 'desc');
        } elseif ($this->sort === 'newest') {
            $query->latest();
        }

        $shops = $query->paginate(12);
        $categories = ShopCategory::where('is_active', true)->get();

        return view('livewire.browse', [
            'shops' => $shops,
            'categories' => $categories,
        ]);
    }
}
