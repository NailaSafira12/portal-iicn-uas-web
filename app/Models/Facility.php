<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;

class Facility extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'capacity',
        'description',
        'image',
    ];
}
