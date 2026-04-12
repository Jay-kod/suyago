<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Shop extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'vendor_id',
        'name',
        'slug',
        'description',
        'address',
        'latitude',
        'longitude',
        'google_place_id',
        'phone',
        'logo',
        'cover_photo',
        'years_of_service',
        'status',
        'is_featured',
        'featured_until',
        'operating_hours',
        'bank_name',
        'account_number',
        'account_name',
        'paystack_recipient_code',
        'rating_average',
        'total_orders',
    ];

    protected $casts = [
        'is_featured'     => 'boolean',
        'featured_until'  => 'datetime',
        'operating_hours' => 'array',
        'account_number'  => 'encrypted', // Encrypting bank details conceptually
        'latitude'        => 'float',
        'longitude'       => 'float',
        'rating_average'  => 'float',
    ];

    public function getIsOpenAttribute()
    {
        return $this->status === 'active';
    }

    public function getAverageRatingAttribute()
    {
        return $this->rating_average ?? 0;
    }

    public function getRatingCountAttribute()
    {
        return $this->ratings()->count();
    }

    public function getDeliveryTimeEstimateAttribute()
    {
        return 30; // Mock delivery time roughly 30 mins
    }

    public function vendor()
    {
        return $this->belongsTo(Vendor::class);
    }

    public function categories()
    {
        return $this->hasMany(ShopCategory::class); 
    }

    public function menuItems()
    {
        return $this->hasMany(MenuItem::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function ratings()
    {
        return $this->hasManyThrough(Rating::class, Order::class);
    }
}
