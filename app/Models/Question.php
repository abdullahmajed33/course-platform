<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model
{
    protected $fillable = [
        'quiz_id',
        'question_text',
        'points'
    ];

    // Load the quiz automatically
    protected $with = [
        'quiz'
    ];

    // Convert points to integer
    protected $casts = [
        'points' => 'integer'
    ];

    // Get the quiz
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    // Get question choices
    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class);
    }
}