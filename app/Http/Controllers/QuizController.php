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
        $quizzes = Quiz::withCount('questions')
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
        $courses = Course::orderBy('title')
            ->get();

        // Pass courses to the view
        return view(
            'quizzes.create',
            compact('courses')
        );
    }

    // Save a new quiz
    public function store(StoreQuizRequest $request)
    {
        Quiz::create(
            $request->validated()
        );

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
        $quiz->load('questions.choices');

        // Pass quiz to the view
        return view(
            'quizzes.show',
            compact('quiz')
        );
    }

    // Show the edit form
    public function edit(Quiz $quiz)
    {
        $courses = Course::orderBy('title')
            ->get();

        // Pass quiz and courses to the view
        return view(
            'quizzes.edit',
            compact(
                'quiz',
                'courses'
            )
        );
    }

    // Update the quiz
    public function update(
        StoreQuizRequest $request,
        Quiz $quiz
    ) {
        $quiz->update(
            $request->validated()
        );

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
        $quiz->delete();

        return redirect()
            ->route('quizzes.index')
            ->with(
                'success',
                'quiz deleted successfully'
            );
    }
}