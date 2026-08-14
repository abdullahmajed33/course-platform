<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreStudentRequest;
use App\Models\Student;

class StudentController extends Controller
{
    // Show 10 students per page
    public function index()
    {
        $students = Student::withCount([
            'enrollments',
            'quizAttempts'
        ])
            ->paginate(10);

        return view(
            'students.index',
            compact('students')
        );
    }

    // Show the create form
    public function create()
    {
        return view('students.create');
    }

    // Save a new student
    public function store(StoreStudentRequest $request)
    {
        Student::create(
            $request->validated()
        );

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'student created successfully'
            );
    }

    // Show one student
    public function show(Student $student)
    {
        $student->load([
            'enrollments.course',
            'enrollments.certificate',
            'quizAttempts.quiz'
        ]);

        return view(
            'students.show',
            compact('student')
        );
    }

    // Show the edit form
    public function edit(Student $student)
    {
        return view(
            'students.edit',
            compact('student')
        );
    }

    // Update the student
    public function update(
        StoreStudentRequest $request,
        Student $student
    ) {
        $student->update(
            $request->validated()
        );

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'student updated successfully'
            );
    }

    // Delete the student
    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with(
                'success',
                'student deleted successfully'
            );
    }
}