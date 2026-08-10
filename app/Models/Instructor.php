<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Instructor extends Model{
    // Allow these fields to be saved
    protected $fillable = ['full_name','email','monthly_salary'];

    // Get all courses for this instructor
    public function courses(): HasMany
    {
        return $this->hasMany(Course::class);
    }}