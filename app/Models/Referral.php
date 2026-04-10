<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Referral extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'referrer_id',
        'referred_id',
        'reward_type',
        'reward_value',
        'status',
        'rewarded_at',
    ];

    protected $casts = [
        'reward_value' => 'decimal:2',
        'rewarded_at'  => 'datetime',
    ];

    public function referrer()
    {
        return $this->belongsTo(User::class, 'referrer_id');
    }

    public function referredUser()
    { // Renaming to avoid conflict with relation method
        return $this->belongsTo(User::class, 'referred_id');
    }
}
