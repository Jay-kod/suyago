<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class UserTheme extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'accent_color',
        'mode',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
