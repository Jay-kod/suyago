<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LocationCache extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference_type',
        'reference_id',
        'latitude',
        'longitude',
        'cached_at',
    ];

    protected $casts = [
        'latitude'  => 'float',
        'longitude' => 'float',
        'cached_at' => 'datetime',
    ];
}
