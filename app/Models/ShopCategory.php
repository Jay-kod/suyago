<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ShopCategory extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'name',
        'sort_order',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }
}
