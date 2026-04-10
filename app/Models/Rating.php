<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Concerns\HasUuids;

class Rating extends Model
{
    use HasFactory, HasUuids;

    protected $fillable = [
        'order_id',
        'reviewer_id',
        'reviewee_id',
        'reviewee_type',
        'stars',
        'review_text',
        'is_public',
        'vendor_response',
        'vendor_responded_at',
        'edited_at',
        'edit_expires_at',
    ];

    protected $casts = [
        'stars'               => 'integer',
        'is_public'           => 'boolean',
        'vendor_responded_at' => 'datetime',
        'edited_at'           => 'datetime',
        'edit_expires_at'     => 'datetime',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewer_id');
    }

    public function reviewee()
    {
        return $this->morphTo();
    }
}
