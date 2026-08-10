<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
class StoreQuizRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Validate quiz data
    public function rules(): array{
        return [
            'course_id' => ['required','exists:courses,id'],
            'title' => ['required','string','max:255'],
            'passing_score' => ['required','integer','between:0,100']
];}}