<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CmsPage extends Model
{
    use HasFactory;

    protected $fillable = [
        'slug',
        'title',
        'content',
        'is_published',
        'last_edited_by',
    ];

    protected $casts = [
        'is_published' => 'boolean',
    ];

    public function lastEditedBy()
    {
        return $this->belongsTo(User::class, 'last_edited_by');
    }
}
