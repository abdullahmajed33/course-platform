<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreChoiceRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Validate choice data
    public function rules(): array{             //in database
        return ['question_id' => ['required','exists:questions,id'],
            'choice_text' => ['required','string','max:255'],
            'is_correct' => ['required','boolean']];
}}