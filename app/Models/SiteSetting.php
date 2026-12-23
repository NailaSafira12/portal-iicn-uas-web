<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiteSetting extends Model
{
    protected $fillable = [
        'institution_name',
        'short_name',
        'tagline',
        'hero_title',
        'hero_subtitle',
        'hero_image',
        'rector_name',
        'rector_title',
        'rector_photo',
        'welcome_message',
        'vision',
        'mission',
        'address',
        'email',
        'phone',
    ];
}
