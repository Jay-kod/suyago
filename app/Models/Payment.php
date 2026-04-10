<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Payment extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'order_id',
        'customer_id',
        'amount',
        'paystack_reference',
        'paystack_response',
        'status',
        'attempts',
        'paid_at',
    ];

    protected $casts = [
        'amount'            => 'decimal:2',
        'paystack_response' => 'array',
        'paid_at'           => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function customer()
    {
        return $this->belongsTo(User::class, 'customer_id');
    }
}
