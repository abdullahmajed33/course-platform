<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QuizAttempt extends Model
{
    protected $fillable = [
        'quiz_id',
        'student_id',
        'score',
        'passed',
        'started_at',
        'submitted_at'
    ];

    // Load student and quiz automatically
    protected $with = [
        'student',
        'quiz'
    ];

    // Convert values to correct data types
    protected $casts = [
        'score' => 'decimal:2',
        'passed' => 'boolean',
        'started_at' => 'datetime',
        'submitted_at' => 'datetime'
    ];

    // Get the quiz
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    // Get the student
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // Get attempt answers
    public function answers(): HasMany
    {
        return $this->hasMany(StudentAnswer::class);
    }
}