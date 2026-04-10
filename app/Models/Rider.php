<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Rider extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'user_id',
        'plate_number',
        'bike_details',
        'id_document',
        'status',
        'is_available',
        'night_pricing_enabled',
        'night_pricing_approved',
        'bank_name',
        'account_number',
        'account_name',
        'paystack_recipient_code',
        'rating_average',
        'total_deliveries',
        'cancellations_today',
    ];

    protected $casts = [
        'is_available'           => 'boolean',
        'night_pricing_enabled'  => 'boolean',
        'night_pricing_approved' => 'boolean',
        'account_number'         => 'encrypted',
        'rating_average'         => 'float',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function zones()
    {
        return $this->hasMany(RiderZone::class);
    }

    public function deliveries()
    {
        return $this->hasMany(Delivery::class);
    }

    public function locationCaches()
    {
        return $this->hasMany(LocationCache::class);
    }

    public function ratings()
    {
        return $this->hasManyThrough(Rating::class, Delivery::class);
    }
}
