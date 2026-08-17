<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Certificate extends Model
{
    protected $fillable = [
        'enrollment_id',
        'certificate_number',
        'issued_at'
    ];

    // Load certificate relations automatically
    protected $with = [
        'enrollment.student',
        'enrollment.course.instructors'
    ];

    // Convert issued_at to datetime
    protected $casts = [
        'issued_at' => 'datetime'
    ];

    // Apply the default certificate order
    protected static function booted(): void
    {
        static::addGlobalScope(                 //////////////////
            'latest_issued',
            function (Builder $query) {
                $query->orderByDesc('issued_at');
            }
        );
    }

    // Get the certificate enrollment
    public function enrollment(): BelongsTo
    {
        return $this->belongsTo(Enrollment::class);
    }
}