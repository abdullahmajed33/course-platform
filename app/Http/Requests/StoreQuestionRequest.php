<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreQuestionRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Validate question data
    public function rules(): array{
        return [
            'quiz_id' => ['required','exists:quizzes,id'],
            'question_text' => ['required','string'],
            'points' => ['required','integer','min:1']];
}}