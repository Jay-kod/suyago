<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'customer_id',
        'shop_id',
        'rider_id',
        'status',
        'subtotal',
        'delivery_fee',
        'night_surcharge',
        'commission_amount',
        'commission_rate',
        'total_amount',
        'special_instructions',
        'delivery_address',
        'delivery_latitude',
        'delivery_longitude',
        'distance_km',
        'is_scheduled',
        'scheduled_for',
        'is_night_order',
        'payment_method',
        'payment_reference',
        'escrow_released_at',
        'vendor_notified_at',
        'rider_assigned_at',
        'picked_up_at',
        'delivered_at',
        'confirmed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'subtotal'           => 'decimal:2',
        'delivery_fee'       => 'decimal:2',
        'night_surcharge'    => 'decimal:2',
        'commission_amount'  => 'decimal:2',
        'commission_rate'    => 'decimal:2',
        'total_amount'       => 'decimal:2',
        'delivery_latitude'  => 'float',
        'delivery_longitude' => 'float',
        'distance_km'        => 'float',
        'is_scheduled'       => 'boolean',
        'is_night_order'     => 'boolean',
        'scheduled_for'      => 'datetime',
        'escrow_released_at' => 'datetime',
        'vendor_notified_at' => 'datetime',
        'rider_assigned_at'  => 'datetime',
        'picked_up_at'       => 'datetime',
        'delivered_at'       => 'datetime',
        'confirmed_at'       => 'datetime',
        'cancelled_at'       => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }

    public function rider()
    {
        return $this->belongsTo(Rider::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusHistories()
    {
        return $this->hasMany(OrderStatusHistory::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function delivery()
    {
        return $this->hasOne(Delivery::class);
    }

    public function rating()
    {
        return $this->hasOne(Rating::class);
    }

    public function dispute()
    {
        return $this->hasOne(Dispute::class);
    }
}
