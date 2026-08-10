<?php
namespace App\Http\Requests;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
class StoreEnrollmentRequest extends FormRequest{
    // Allow the request
    public function authorize(): bool
    {
        return true;
    }
    // Validate enrollment data
    public function rules(): array{
        // Get the current enrollment on update
        $enrollment = $this->route('enrollment');

        return ['student_id' => ['required','exists:students,id'],

            'course_id' => ['required','exists:courses,id',

                // Prevent duplicate course enrollment
                Rule::unique('enrollments', 'course_id')->where(fn ($query) => $query->where('student_id',$this->student_id))->ignore($enrollment?->id)
            ],

            'enrolled_at' => ['required','date'],

            'completed_at' => ['nullable','date','after_or_equal:enrolled_at'],

            'status' => [
                'required',
                Rule::in(['active','completed','cancelled'])
            ]
        ];
}}