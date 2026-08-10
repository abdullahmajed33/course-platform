<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StudentAnswer extends Model{
    protected $fillable = ['quiz_attempt_id','question_id','choice_id','is_correct'];

    // Get the quiz attempt
    public function quizAttempt(): BelongsTo
    {
        return $this->belongsTo(QuizAttempt::class);
    }

    // Get the question
    public function question(): BelongsTo
    {
        return $this->belongsTo(Question::class);
    }

    // Get the choice
    public function choice(): BelongsTo
    {
        return $this->belongsTo(Choice::class);
    }}