<?php

namespace App\Http\Controllers;
use App\Http\Requests\StoreChoiceRequest;
use App\Models\Choice;
use App\Models\Question;

class ChoiceController extends Controller{
    // Show 10 choices per page
    public function index(){
        // Load questions and prevent N+1
        $choices = Choice::with(
            'question.quiz.course')->latest()->paginate(10);

        // Pass choices to the view
        return view('choices.index',compact('choices'));
    }

    // Show the create form
    public function create(){
        // Get questions for the select field
        $questions = Question::with('quiz')->orderBy('id')->get();

        // Pass questions to the view
        return view(
            'choices.create',
            compact('questions')
        );
    }

    // Save a new choice
    public function store(StoreChoiceRequest $request){
        // Create using validated data
        Choice::create(
            $request->validated()
        );

        // Return to the choices list
        return redirect()
            ->route('choices.index')->with('success','choice created successfully');
    }

    // Show one choice
    public function show(Choice $choice){
        // Load question and quiz data
        $choice->load(
            'question.quiz.course');

        // Pass choice to the view
        return view(
            'choices.show',
            compact('choice')
        );
    }

    // Show the edit form
    public function edit(Choice $choice) {
        // Get questions for the select field
        $questions = Question::with('quiz')->orderBy('id')->get();

        // Pass data to the edit view
        return view(
            'choices.edit',
            compact( 'choice','questions'));
    }

    // Update the choice
    public function update(StoreChoiceRequest $request,Choice $choice) {
        // Update using validated data
        $choice->update( $request->validated());

        // Return to the choices list
        return redirect()->route('choices.index')->with('success','choice updated successfully');
    }

    // Delete the choice
    public function destroy(Choice $choice){
        // Delete the choice
        $choice->delete();

        // Return to the choices list
        return redirect()
            ->route('choices.index')
            ->with('success','choice deleted successfully');
    }
}