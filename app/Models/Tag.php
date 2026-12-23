<?php

namespace App\Models;

use App\Models\Concerns\HasUniqueSlug;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Tag extends Model
{
    use HasUniqueSlug;

    protected $fillable = [
        'name',
        'slug',
    ];

    public function studentProjects(): BelongsToMany
    {
        return $this->belongsToMany(StudentProject::class, 'student_project_tag');
    }
}
