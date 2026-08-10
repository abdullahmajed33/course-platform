<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Student extends Model{
    // Allow these fields to be saved
    protected $fillable = ['full_name','email'];

    // Get all student enrollments
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Get all quiz attempts
    public function quizAttempts(): HasMany
    {
        return $this->hasMany(QuizAttempt::class);
    }}