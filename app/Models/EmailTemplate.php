<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EmailTemplate extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'subject',
        'html_body',
        'variables',
        'is_active',
        'last_edited_by',
    ];

    protected $casts = [
        'variables' => 'array',
        'is_active' => 'boolean',
    ];

    public function lastEditedBy()
    {
        return $this->belongsTo(User::class, 'last_edited_by');
    }
}
