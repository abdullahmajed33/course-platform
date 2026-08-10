<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreStudentRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool{
        return true;
    }

    // Validate student data
    public function rules(): array{
        $student = $this->route('student');

        return [
            'full_name' => ['required','string','max:255'],

            'email' => ['required','email','max:255',

                // Ignore the current student on update
                Rule::unique('students', 'email')->ignore($student?->id)]];
}}