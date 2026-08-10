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

class EnrollmentController extends Controller{
    // Show 10 enrollments per page
    public function index(){
        // Load relations and prevent N+1
        $enrollments = Enrollment::with(['student','course','certificate'])->latest()->paginate(10);

        // Pass enrollments to the view
        return view(
            'enrollments.index',compact('enrollments'));//create array from enrollments
    }

    // Show the create form
    public function create(){
        // Get all students
        $students = Student::orderBy('full_name')->get();

        // Get all courses
        $courses = Course::orderBy('title')->get();

        // Pass data to the form
        return view(
            'enrollments.create',
            compact('students','courses'));
    }

    // Save a new enrollment
    public function store(StoreEnrollmentRequest $request){
        // Get validated data
        $data = $request->validated();

        // Set completion time automatically
        if (
            $data['status'] === 'completed'
            && empty($data['completed_at'])
        ) {
            $data['completed_at'] = now();
        }

        // Remove completion time when not completed
        if ($data['status'] !== 'completed') {
            $data['completed_at'] = null;
        }

        // Create the enrollment        insert
        $enrollment = Enrollment::create($data);

        // Issue certificate when eligible                                                         للتحقق هل الطالب يستحق شهادة
        $this->issueCertificateIfEligible($enrollment);

        // Return to the list
        return redirect()
            ->route('enrollments.index')
            ->with('success','enrollment created successfully');
    }

    // Show one enrollment
    public function show(Enrollment $enrollment){
        // Load related enrollment data
        $enrollment->load([
            'student',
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
    public function edit(Enrollment $enrollment){
        // Get all students
        $students = Student::orderBy('full_name')->get();

        // Get all courses
        $courses = Course::orderBy('title')->get();

        // Pass data to the edit form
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
        // Run operations as one transaction
        DB::transaction(function () use ($request,$enrollment) {
            // Get validated data
            $data = $request->validated();

            // Set completion time automatically
            if (
                $data['status'] === 'completed'
                && empty($data['completed_at'])
            ) {
                $data['completed_at'] = now();
            }

            // Remove completion time when not completed
            if ($data['status'] !== 'completed') {
                $data['completed_at'] = null;
            }

            // Save enrollment changes
            $enrollment->update($data);

            // Issue certificate when eligible
            $this->issueCertificateIfEligible(
                $enrollment->fresh()                 //نسخة جديدة
            );
        });

        // Return to the list
        return redirect()
            ->route('enrollments.index')->with('success','enrollment updated successfully');
    }

    // Delete the enrollment
    public function destroy(Enrollment $enrollment){
        // Delete enrollment and its certificate
        $enrollment->delete();

        // Return to the list
        return redirect()
            ->route('enrollments.index')->with('success','enrollment deleted successfully');
    }

    // Issue a certificate when requirements are met
    private function issueCertificateIfEligible(
        Enrollment $enrollment
    ): void {
        // Stop if the course is not completed
        if ($enrollment->status !== 'completed') {
            return;
        }

        // Stop if a certificate already exists
        if ($enrollment->certificate()->exists()) {
            return;
        }

        // Get all quiz IDs for the course
        $quiz_ids = Quiz::where('course_id',$enrollment->course_id)->pluck('id');               //يجيب قيم عامود id

        // Stop if the course has no quizzes
        if ($quiz_ids->isEmpty()) {
            return;
        }

        // Count passed quizzes for the student
        $passed_quiz_count = QuizAttempt::where(
            'student_id',
            $enrollment->student_id
        )
            ->whereIn('quiz_id', $quiz_ids)
            ->where('passed', true)
            ->distinct()
            ->count('quiz_id');

        // Stop until all quizzes are passed
        if ($passed_quiz_count !== $quiz_ids->count()) {
            return;
        }

        // Create the certificate
        $enrollment->certificate()->create([
            'certificate_number' => strtoupper('cert-' . Str::random(12)  //string uppercase     uineq  
            ),
            'issued_at' => now()
        ]);
}}