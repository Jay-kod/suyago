<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RiderZone extends Model
{
    use HasFactory;

    protected $fillable = [
        'rider_id',
        'area_name',
        'price_per_km',
        'night_price_per_km',
        'is_active',
    ];

    protected $casts = [
        'price_per_km'       => 'decimal:2',
        'night_price_per_km' => 'decimal:2',
        'is_active'          => 'boolean',
    ];

    public function rider()
    {
        return $this->belongsTo(Rider::class);
    }
}
