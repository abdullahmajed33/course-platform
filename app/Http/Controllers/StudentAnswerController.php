<?php

namespace App\Http\Controllers;

use App\Models\StudentAnswer;

class StudentAnswerController extends Controller
{
    // Show 10 answers per page
    public function index()
    {
        $student_answers = StudentAnswer::paginate(10);

        // Pass answers to the view
        return view(
            'student-answers.index',
            compact('student_answers')
        );
    }

    // Show one student answer
    public function show(StudentAnswer $student_answer)
    {
        return view(
            'student-answers.show',
            compact('student_answer')
        );
    }

    // Delete the student answer
    public function destroy(StudentAnswer $student_answer)
    {
        $student_answer->delete();

        return redirect()
            ->route('student-answers.index')
            ->with(
                'success',
                'student answer deleted successfully'
            );
    }
}