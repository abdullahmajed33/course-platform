<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Instructor extends Model
{
    protected $fillable = [
        'full_name',
        'email',
        'monthly_salary'
    ];

    // Get the instructor courses
    public function courses(): BelongsToMany
    {
        return $this->belongsToMany(Course::class);
    }
}