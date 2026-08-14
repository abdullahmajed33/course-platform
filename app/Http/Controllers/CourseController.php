<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use App\Models\Instructor;
use Illuminate\Support\Facades\DB;

class CourseController extends Controller
{
    // Show 10 courses per page
    public function index()
    {
        $courses = Course::paginate(10);

        // Pass courses to the view
        return view(
            'courses.index',
            compact('courses')
        );
    }

    // Show the create form
    public function create()
    {
        $instructors = Instructor::orderBy('full_name')
            ->get();

        // Pass instructors to the view
        return view(
            'courses.create',
            compact('instructors')
        );
    }

    // Save a new course
    public function store(StoreCourseRequest $request)
    {
        DB::transaction(function () use ($request) {
            // Get validated data
            $data = $request->validated();

            // Get selected instructor IDs
            $instructor_ids = $data['instructor_ids'];

            // Remove IDs from course data
            unset($data['instructor_ids']);

            // Create the course
            $course = Course::create($data);

            // Assign instructors to the course
            $course->instructors()->sync(
                $instructor_ids
            );
        });

        return redirect()
            ->route('courses.index')
            ->with(
                'success',
                'course created successfully'
            );
    }

    // Show one course
    public function show(Course $course)
    {
        // Load course quizzes
        $course->load('quizzes');

        // Pass the course to the view
        return view(
            'courses.show',
            compact('course')
        );
    }

    // Show the edit form
    public function edit(Course $course)
    {
        $instructors = Instructor::orderBy('full_name')
            ->get();

        // Pass course and instructors to the view
        return view(
            'courses.edit',
            compact(
                'course',
                'instructors'
            )
        );
    }

    // Update the course
    public function update(
        StoreCourseRequest $request,
        Course $course
    ) {
        DB::transaction(function () use (
            $request,
            $course
        ) {
            // Get validated data
            $data = $request->validated();

            // Get selected instructor IDs
            $instructor_ids = $data['instructor_ids'];

            // Remove IDs from course data
            unset($data['instructor_ids']);

            // Update the course
            $course->update($data);

            // Update assigned instructors
            $course->instructors()->sync(
                $instructor_ids
            );
        });

        return redirect()
            ->route('courses.index')
            ->with(
                'success',
                'course updated successfully'
            );
    }

    // Delete the course
    public function destroy(Course $course)
    {
        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with(
                'success',
                'course deleted successfully'
            );
    }
}