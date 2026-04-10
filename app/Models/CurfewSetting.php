<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurfewSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'is_active',
        'message',
        'price_multiplier',
        'activated_by',
        'activated_at',
    ];

    protected $casts = [
        'is_active'        => 'boolean',
        'price_multiplier' => 'decimal:3',
        'activated_at'     => 'datetime',
    ];

    public function activatedBy()
    {
        return $this->belongsTo(User::class, 'activated_by');
    }
}
