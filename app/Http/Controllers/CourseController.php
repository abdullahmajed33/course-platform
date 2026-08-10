<?php
namespace App\Http\Controllers;
use App\Http\Requests\StoreCourseRequest;
use App\Models\Course;
use App\Models\Instructor;

class CourseController extends Controller{
    // Show all courses
    public function index(){
        // Load instructors and show 10 rows per page
        $courses = Course::with('instructor')->latest()->paginate(10);

        return view('courses.index',compact('courses'));//create array from coursse
    }

    // Show create form
    public function create(){
        $instructors = Instructor::orderBy('full_name')->get();

        return view('courses.create',compact('instructors'));
    }

    // Save new course
    public function store(StoreCourseRequest $request){
        Course::create($request->validated());

        return redirect()->route('courses.index')->with('success','course created successfully');
    }

    // Show one course
    public function show(Course $course){
        $course->load('instructor');

        return view('courses.show',compact('course'));
    }

    // Show edit form
    public function edit(Course $course){
        $instructors = Instructor::orderBy('full_name')->get();

        return view(
            'courses.edit',
            compact('course','instructors'));
    }

    // Update course
    public function update(
        StoreCourseRequest $request,
        Course $course
    ) {
        $course->update($request->validated());

        return redirect()->route('courses.index')->with('success','course updated successfully');
    }

    // Delete course
    public function destroy(Course $course){
        $course->delete();

        return redirect()->route('courses.index')->with('success','course deleted successfully');}}