<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lesson extends Model
{
    protected $fillable = [
        'slug',
        'module',
        'module_order',
        'position',
        'title',
        'summary',
        'content',
        'code_example',
        'exercise',
        'duration_minutes',
    ];

    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function progress(): HasMany
    {
        return $this->hasMany(LessonProgress::class);
    }
}
