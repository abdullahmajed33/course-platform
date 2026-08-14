<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreChoiceRequest;
use App\Models\Choice;
use App\Models\Question;

class ChoiceController extends Controller
{
    // Show 10 choices per page
    public function index()
    {
        $choices = Choice::paginate(10);

        // Pass choices to the view
        return view(
            'choices.index',
            compact('choices')
        );
    }

    // Show the create form
    public function create()
    {
        $questions = Question::orderBy('id')
            ->get();

        // Pass questions to the view
        return view(
            'choices.create',
            compact('questions')
        );
    }

    // Save a new choice
    public function store(StoreChoiceRequest $request)
    {
        Choice::create(
            $request->validated()
        );

        return redirect()
            ->route('choices.index')
            ->with(
                'success',
                'choice created successfully'
            );
    }

    // Show one choice
    public function show(Choice $choice)
    {
        return view(
            'choices.show',
            compact('choice')
        );
    }

    // Show the edit form
    public function edit(Choice $choice)
    {
        $questions = Question::orderBy('id')
            ->get();

        // Pass choice and questions to the view
        return view(
            'choices.edit',
            compact(
                'choice',
                'questions'
            )
        );
    }

    // Update the choice
    public function update(
        StoreChoiceRequest $request,
        Choice $choice
    ) {
        $choice->update(
            $request->validated()
        );

        return redirect()
            ->route('choices.index')
            ->with(
                'success',
                'choice updated successfully'
            );
    }

    // Delete the choice
    public function destroy(Choice $choice)
    {
        $choice->delete();

        return redirect()
            ->route('choices.index')
            ->with(
                'success',
                'choice deleted successfully'
            );
    }
}