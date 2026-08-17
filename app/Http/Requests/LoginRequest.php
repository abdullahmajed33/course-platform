<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    // Validate login data
    public function rules(): array
    {
        return [
            'email' => ['required','email'],

            'password' => ['required','string'],

            'remember' => ['nullable','boolean']
        ];
    }
}