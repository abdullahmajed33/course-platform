<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Enrollment extends Model
{
    protected $fillable = [
        'student_id',
        'course_id',
        'enrolled_at',
        'completed_at',
        'status'
    ];

    // Load student and course automatically
    protected $with = [
        'student',
        'course'
    ];

    // Convert dates to datetime objects
    protected $casts = [
        'enrolled_at' => 'datetime',
        'completed_at' => 'datetime'
    ];

    // Get the student
    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    // Get the course
    public function course(): BelongsTo
    {
        return $this->belongsTo(Course::class);
    }

    // Get the certificate
    public function certificate(): HasOne
    {
        return $this->hasOne(Certificate::class);
    }
}