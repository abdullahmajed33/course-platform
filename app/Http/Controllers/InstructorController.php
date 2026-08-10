<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreInstructorRequest;
use App\Models\Instructor;

class InstructorController extends Controller{
    // Show 10 instructors per page
    public function index(){
        $instructors = Instructor::withCount('courses')->latest()->paginate(10);

        // Pass instructors to the view
        return view(
            'instructors.index',compact('instructors'));//create array from coursse
    }

    // Show the create form
    public function create()
    {
        return view('instructors.create');
    }

    // Save a new instructor
    public function store(StoreInstructorRequest $request){
        Instructor::create($request->validated());

        return redirect()
            ->route('instructors.index')
            ->with('success','instructor created successfully');
    }

    // Show one instructor
    public function show(Instructor $instructor){
        // Load the instructor courses
        $instructor->load('courses');

        return view(
            'instructors.show',compact('instructor'));//create array from instructor
    }

    // Show the edit form
    public function edit(Instructor $instructor)
    {
        return view(
            'instructors.edit',compact('instructor'));
    }

    // Update the instructor
    public function update(
        StoreInstructorRequest $request,Instructor $instructor) {
        $instructor->update($request->validated());

        return redirect()->route('instructors.index')->with('success','instructor updated successfully');
    }

    // Delete the instructor
    public function destroy(Instructor $instructor){
        // Delete the instructor and related courses
        $instructor->delete();

        return redirect()
            ->route('instructors.index')->with('success','instructor deleted successfully');
    }}