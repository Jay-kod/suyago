<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PwaSetting extends Model
{
    use HasFactory;

    protected $fillable = [
        'app_name',
        'short_name',
        'icon_192',
        'icon_512',
        'splash_screen',
        'theme_color',
        'background_color',
    ];
}
