<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Delivery extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'order_id',
        'rider_id',
        'status',
        'rider_latitude',
        'rider_longitude',
        'picked_up_at',
        'delivered_at',
        'delivery_attempts',
    ];

    protected $casts = [
        'rider_latitude'    => 'float',
        'rider_longitude'   => 'float',
        'picked_up_at'      => 'datetime',
        'delivered_at'      => 'datetime',
        'delivery_attempts' => 'integer',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function rider()
    {
        return $this->belongsTo(Rider::class);
    }
}
