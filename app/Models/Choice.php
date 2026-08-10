<?php

namespace App\Models;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Choice extends Model{
    // Allow these fields to be saved
    protected $fillable = ['question_id','choice_text','is_correct'];

    // Convert is_correct to boolean
    protected $casts = ['is_correct' => 'boolean'];   //cast convert 1 0 to true false

    // Get the related question
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }
}