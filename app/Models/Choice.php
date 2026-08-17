<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Choice extends Model
{
    protected $fillable = [
        'question_id',
        'choice_text',
        'is_correct'
    ];

    // Load the question automatically
    protected $with = [                                         ////////////////////
        'question'
    ];

    // Convert is_correct to boolean
    protected $casts = [
        'is_correct' => 'boolean'
    ];

    // Get the question
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}