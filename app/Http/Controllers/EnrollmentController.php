<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreEnrollmentRequest;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class EnrollmentController extends Controller
{
    // Show 10 enrollments per page
    public function index()
    {
        $enrollments = Enrollment::with('certificate')
            ->paginate(10);

        // Pass enrollments to the view
        return view(
            'enrollments.index',
            compact('enrollments')
        );
    }

    // Show the create form
    public function create()
    {
        $students = Student::orderBy('full_name')
            ->get();

        $courses = Course::orderBy('title')
            ->get();

        // Pass students and courses to the view
        return view(
            'enrollments.create',
            compact(
                'students',
                'courses'
            )
        );
    }

    // Save a new enrollment
    public function store(StoreEnrollmentRequest $request)
    {
        // Get validated data
        $data = $request->validated();

        // Set completion time automatically
        if (
            $data['status'] === 'completed'
            && empty($data['completed_at'])
        ) {
            $data['completed_at'] = now();
        }

        // Clear completion time if not completed
        if ($data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        // Create the enrollment
        $enrollment = Enrollment::create($data);

        // Issue certificate if eligible
        $this->issueCertificateIfEligible(
            $enrollment
        );

        return redirect()
            ->route('enrollments.index')
            ->with(
                'success',
                'enrollment created successfully'
            );
    }

    // Show one enrollment
    public function show(Enrollment $enrollment)
    {
        // Load quizzes and certificate
        $enrollment->load([
            'course.quizzes',
            'certificate'
        ]);

        // Pass enrollment to the view
        return view(
            'enrollments.show',
            compact('enrollment')
        );
    }

    // Show the edit form
    public function edit(Enrollment $enrollment)
    {
        $students = Student::orderBy('full_name')
            ->get();

        $courses = Course::orderBy('title')
            ->get();

        // Pass data to the edit view
        return view(
            'enrollments.edit',
            compact(
                'enrollment',
                'students',
                'courses'
            )
        );
    }

    // Update the enrollment
    public function update(
        StoreEnrollmentRequest $request,
        Enrollment $enrollment
    ) {
        DB::transaction(function () use (
            $request,
            $enrollment
        ) {
            // Get validated data
            $data = $request->validated();

            // Set completion time automatically
            if (
                $data['status'] === 'completed'
                && empty($data['completed_at'])
            ) {
                $data['completed_at'] = now();
            }

            // Clear completion time if not completed
            if ($data['status'] !== 'completed') {
                $data['completed_at'] = null;
            }

            // Update the enrollment
            $enrollment->update($data);

            // Check eligibility using updated data
            $this->issueCertificateIfEligible(
                $enrollment->fresh()
            );
        });

        return redirect()
            ->route('enrollments.index')
            ->with(
                'success',
                'enrollment updated successfully'
            );
    }

    // Delete the enrollment
    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return redirect()
            ->route('enrollments.index')
            ->with(
                'success',
                'enrollment deleted successfully'
            );
    }

    // Issue a certificate if all requirements are met
    private function issueCertificateIfEligible(
        Enrollment $enrollment
    ): void {
        // Stop if enrollment is not completed
        if ($enrollment->status !== 'completed') {
            return;
        }

        // Stop if certificate already exists
        if ($enrollment->certificate()->exists()) {
            return;
        }

        // Get all quiz IDs for the course
        $quiz_ids = Quiz::where(
            'course_id',
            $enrollment->course_id
        )->pluck('id');

        // Stop if the course has no quizzes
        if ($quiz_ids->isEmpty()) {
            return;
        }

        // Count different quizzes passed by the student
        $passed_quiz_count = QuizAttempt::where(
            'student_id',
            $enrollment->student_id
        )
            ->whereIn('quiz_id', $quiz_ids)
            ->where('passed', true)
            ->distinct()
            ->count('quiz_id');

        // Stop until all course quizzes are passed
        if ($passed_quiz_count !== $quiz_ids->count()) {
            return;
        }

        // Create the certificate
        $enrollment->certificate()->create([
            'certificate_number' => strtoupper(
                'cert-' . Str::random(12)
            ),
            'issued_at' => now()
        ]);
    }
}