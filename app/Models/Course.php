<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Course extends Model{
    // Allow these fields to be saved
    protected $fillable = ['instructor_id','title','description','price','level'];

    // Get the instructor
    public function instructor(): BelongsTo
    {
        return $this->belongsTo(Instructor::class);
    }

    // Get all enrollments
    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    // Get all quizzes
    public function quizzes(): HasMany
    {
        return $this->hasMany(Quiz::class);
    }}