<?php

namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInstructorRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }

    // Validate instructor data
    public function rules(): array{
        $instructor = $this->route('instructor');

        return [
            'full_name' => ['required','string','max:255'],

            'email' => ['required','email','max:255',

                // Ignore the current instructor on update
                Rule::unique('instructors', 'email')->ignore($instructor?->id)],'monthly_salary' => ['required','numeric','min:0']];
    }}