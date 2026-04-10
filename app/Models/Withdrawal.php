<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Withdrawal extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'wallet_id',
        'amount',
        'fee',
        'net_amount',
        'bank_name',
        'account_number',
        'account_name',
        'paystack_transfer_reference',
        'status',
        'initiated_at',
        'processed_at',
    ];

    protected $casts = [
        'amount'       => 'decimal:2',
        'fee'          => 'decimal:2',
        'net_amount'   => 'decimal:2',
        'initiated_at' => 'datetime',
        'processed_at' => 'datetime',
    ];

    public function wallet()
    {
        return $this->belongsTo(Wallet::class);
    }
}
