<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreCourseRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Validate course data
    public function rules(): array{
        return ['instructor_id' => ['required','exists:instructors,id'],

            'title' => ['required','string','max:255'],
            'description' => ['nullable','string'],
            'price' => ['required','numeric','min:0'],
            'level' => ['required',Rule::in(['beginner','intermediate','advanced'])]
        ];}}