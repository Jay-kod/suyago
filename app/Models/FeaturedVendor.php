<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class FeaturedVendor extends Model
{
    use HasFactory;

    protected $fillable = [
        'shop_id',
        'position',
        'amount_paid',
        'valid_from',
        'valid_until',
        'is_active',
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'valid_from'  => 'datetime',
        'valid_until' => 'datetime',
        'is_active'   => 'boolean',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
