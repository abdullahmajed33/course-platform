<?php

namespace App\Http\Controllers;
use App\Models\StudentAnswer;
use Illuminate\Http\Request;

class StudentAnswerController extends Controller{
    // Show 10 answers per page
    public function index(){
        // Load relations and prevent N+1
        $student_answers = StudentAnswer::with([
            'quizAttempt.student',
            'quizAttempt.quiz',
            'question',
            'choice'
        ])->latest()->paginate(10);

        // Pass answers to the view
        return view(
            'student-answers.index',
            compact('student_answers')
        );
    }

    // Answers cannot be created manually
    public function create()
    {
        return redirect()
            ->route('student-answers.index')
            ->with('error','answers are created during quiz submission');
    }

    // Answers cannot be stored manually
    public function store(Request $request)
    {
        return redirect()
            ->route('student-answers.index')
            ->with('error','answers are created during quiz submission');
    }

    // Show one answer
    public function show(StudentAnswer $student_answer) {
        // Load answer details
        $student_answer->load([
            'quizAttempt.student',
            'quizAttempt.quiz',
            'question',
            'choice'
        ]);

        // Pass the answer to the view
        return view(
            'student-answers.show',
            compact('student_answer')
        );
    }

    // Answers cannot be edited
    public function edit(StudentAnswer $student_answer){
        return redirect()
            ->route(
                'student-answers.show',
                $student_answer
            )
            ->with('error','student answers cannot be edited');
    }

    // Answers cannot be updated
    public function update(
        Request $request,
        StudentAnswer $student_answer
    ) {
        return redirect()
            ->route(
                'student-answers.show',
                $student_answer
            )
            ->with(
                'error',
                'student answers cannot be edited'
            );
    }

    // Delete one answer
    public function destroy(StudentAnswer $student_answer)
    {
        // Delete the answer
        $student_answer->delete();

        // Return to the answers list
        return redirect()
            ->route('student-answers.index')
            ->with(
                'success',
                'student answer deleted successfully'
            );
    }
}