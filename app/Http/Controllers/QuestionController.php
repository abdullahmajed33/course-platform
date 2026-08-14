<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreQuestionRequest;
use App\Models\Question;
use App\Models\Quiz;

class QuestionController extends Controller
{
    // Show 10 questions per page
    public function index()
    {
        $questions = Question::withCount('choices')
            ->paginate(10);

        // Pass questions to the view
        return view(
            'questions.index',
            compact('questions')
        );
    }

    // Show the create form
    public function create()
    {
        $quizzes = Quiz::orderBy('title')
            ->get();

        // Pass quizzes to the view
        return view(
            'questions.create',
            compact('quizzes')
        );
    }

    // Save a new question
    public function store(StoreQuestionRequest $request)
    {
        Question::create(
            $request->validated()
        );

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'question created successfully'
            );
    }

    // Show one question
    public function show(Question $question)
    {
        $question->load('choices');

        // Pass question to the view
        return view(
            'questions.show',
            compact('question')
        );
    }

    // Show the edit form
    public function edit(Question $question)
    {
        $quizzes = Quiz::orderBy('title')
            ->get();

        // Pass question and quizzes to the view
        return view(
            'questions.edit',
            compact(
                'question',
                'quizzes'
            )
        );
    }

    // Update the question
    public function update(
        StoreQuestionRequest $request,
        Question $question
    ) {
        $question->update(
            $request->validated()
        );

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'question updated successfully'
            );
    }

    // Delete the question
    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()
            ->route('questions.index')
            ->with(
                'success',
                'question deleted successfully'
            );
    }
}