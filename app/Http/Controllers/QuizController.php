<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuizRequest;
use App\Models\Course;
use App\Models\Quiz;

class QuizController extends Controller
{
    // Show 10 quizzes per page
    public function index()
    {
        // Load course and count questions
        $quizzes = Quiz::with('course')
            ->withCount('questions')
            ->latest()
            ->paginate(10);

        // Pass quizzes to the view
        return view(
            'quizzes.index',
            compact('quizzes')
        );
    }

    // Show the create form
    public function create()
    {
        // Get courses for the select field
        $courses = Course::orderBy('title')->get();

        // Pass courses to the view
        return view(
            'quizzes.create',
            compact('courses')
        );
    }

    // Save a new quiz
    public function store(StoreQuizRequest $request)
    {
        // Create quiz using validated data
        Quiz::create(
            $request->validated()
        );

        // Return to quizzes list
        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'quiz created successfully'
            );
    }

    // Show one quiz
    public function show(Quiz $quiz)
    {
        // Load course, questions, and choices
        $quiz->load([
            'course',
            'questions.choices'
        ]);

        // Pass quiz to the view
        return view(
            'quizzes.show',
            compact('quiz')
        );
    }

    // Show the edit form
    public function edit(Quiz $quiz)
    {
        // Get courses for the select field
        $courses = Course::orderBy('title')->get();

        // Pass quiz and courses to the view
        return view(
            'quizzes.edit',
            compact('quiz', 'courses')
        );
    }

    // Update the quiz
    public function update(
        StoreQuizRequest $request,
        Quiz $quiz
    ) {
        // Update using validated data
        $quiz->update(
            $request->validated()
        );

        // Return to quizzes list
        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'quiz updated successfully'
            );
    }

    // Delete the quiz
    public function destroy(Quiz $quiz)
    {
        // Delete quiz and related records
        $quiz->delete();

        // Return to quizzes list
        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'quiz deleted successfully'
            );
    }
}