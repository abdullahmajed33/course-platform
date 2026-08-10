<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Question extends Model{
    protected $fillable = ['quiz_id','question_text','points'];

    // Get the quiz
    public function quiz(): BelongsTo
    {
        return $this->belongsTo(Quiz::class);
    }

    // Get all choices
    public function choices(): HasMany
    {
        return $this->hasMany(Choice::class);
    }}