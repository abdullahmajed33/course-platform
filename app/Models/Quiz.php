<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Quiz extends Model
{
    protected $fillable = [
        'course_id',
        'title',
        'passing_score'
    ];

    // Load the course automatically
    protected $with = [
        'course'
    ];

    // Convert passing score to integer
    protected $casts = [
        'passing_score' => 'integer'
    ];

    // Get the course
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // Get quiz questions
    public function questions(): HasMany
    {
        return $this->hasMany(Question::class);
    }

    // Get quiz attempts
    public function attempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }
}