<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'brand_name',
        'tagline',
        'hero_copy',
        'about_copy',
        'address',
        'phone',
        'email',
        'opening_hours',
        'instagram',
    ];
}
