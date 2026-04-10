<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class MenuItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'shop_id',
        'category_id',
        'name',
        'description',
        'price',
        'image',
        'quantity_available',
        'is_available',
        'special_instructions',
    ];

    protected $casts = [
        'price'                => 'decimal:2',
        'is_available'         => 'boolean',
        'special_instructions' => 'array',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function category()
    {
        return $this->belongsTo(ShopCategory::class, 'category_id');
    }
}
