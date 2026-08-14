<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model
{
    protected $fillable = [
        'title',
        'description',
        'price',
        'level'
    ];

    // Load instructors automatically
    protected $with = [
        'instructors'
    ];

    // Convert price to decimal
    protected $casts = [
        'price' => 'decimal:2'
    ];

    // Get the course instructors
    public function instructors(): BelongsToMany
    {
        return $this->belongsToMany(Instructor::class);
    }

    // Get course enrollments
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Get course quizzes
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }
}