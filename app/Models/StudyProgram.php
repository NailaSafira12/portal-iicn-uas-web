<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class StudyProgram extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
        'degree_level',
        'accreditation',
        'description',
        'career_prospects',
        'image',
    ];

    public function studentProjects(): HasMany
    {
        return $this->hasMany(StudentProject::class);
    }
}
