<?php

namespace App\Http\Controllers;

use App\Models\Question;
use App\Models\Quiz;
use Illuminate\Http\Request;

class QuestionController extends Controller
{
    
    // Display a listing of the resource.
     
    public function index()
    {
        $questions = Question::with(['quiz.course'])->paginate(10);

        return view('questions.index', compact('questions'));
    }

    
     //Show the form for creating a new resource.
     
    public function create()
    {
        $quizzes = Quiz::with('course')->get();

        return view('questions.create', compact('quizzes'));
    }

    
     //Store a newly created resource in storage.
     
    public function store(Request $request){
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
        ]);

        Question::create($validated);

        return redirect()->route('questions.index')
            ->with('success', 'Question created successfully.');
    }

    
     //Display the specified resource.
     
    public function show(Question $question)
    {
        $question->load(['quiz.course', 'choices']);

        return view('questions.show', compact('question'));
    }

    
     // Show the form for editing the specified resource.
     
    public function edit(Question $question)
    {
        $quizzes = Quiz::with('course')->get();

        return view('questions.edit', compact('question', 'quizzes'));
    }

    
     //Update the specified resource in storage.
     
    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'quiz_id' => 'required|exists:quizzes,id',
            'question_text' => 'required|string',
            'points' => 'required|integer|min:1',
        ]);

        $question->update($validated);

        return redirect()->route('questions.index')
            ->with('success', 'Question updated successfully.');
    }

    
     //Remove the specified resource from storage.
     
    public function destroy(Question $question){
        $question->delete();

        return redirect()->route('questions.index')
            ->with('success', 'Question deleted successfully.');
    }
}