<?php

namespace App\Http\Controllers;

use App\Http\Requests\SubmitQuizRequest;
use App\Models\Choice;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use Illuminate\Support\Facades\DB;

class QuizAttemptController extends Controller
{
    // Show 10 attempts per page
    public function index()
    {
        $quiz_attempts = QuizAttempt::paginate(10);

        // Pass attempts to the view
        return view(
            'quiz-attempts.index',
            compact('quiz_attempts')
        );
    }

    // Show student and quiz selection
    public function create()
    {
        $students = Student::orderBy('full_name')
            ->get();

        $quizzes = Quiz::orderBy('title')
            ->get();

        // Pass students and quizzes to the view
        return view(
            'quiz-attempts.create',
            compact(
                'students',
                'quizzes'
            )
        );
    }

    // Show one attempt
    public function show(QuizAttempt $quiz_attempt)
    {
        $quiz_attempt->load([
            'answers.question',
            'answers.choice'
        ]);

        // Pass attempt to the view
        return view(
            'quiz-attempts.show',
            compact('quiz_attempt')
        );
    }

    // Open the quiz for a student
    public function take(
        Quiz $quiz,
        Student $student
    ) {
        $quiz->load('questions.choices');

        // Pass quiz and student to the view
        return view(
            'quiz-attempts.take',
            compact(
                'quiz',
                'student'
            )
        );
    }

    // Submit and grade the quiz
    public function submit(
        SubmitQuizRequest $request,
        Quiz $quiz
    ) {
        // Get validated data
        $data = $request->validated();

        $quiz->load('questions.choices');

        // Stop if the quiz has no questions
        if ($quiz->questions->isEmpty()) {
            return back()->with(
                'error',
                'this quiz has no questions'
            );
        }

        // Require an answer for every question
        if (
            count($data['answers'])
            !== $quiz->questions->count()
        ) {
            return back()
                ->withInput()
                ->with(
                    'error',
                    'answer all questions'
                );
        }

        // Save the attempt as one transaction
        $quiz_attempt = DB::transaction(
            function () use ($quiz, $data) {
                $total_points = $quiz->questions
                    ->sum('points');

                $earned_points = 0;

                // Create the quiz attempt
                $quiz_attempt = QuizAttempt::create([
                    'quiz_id' => $quiz->id,
                    'student_id' => $data['student_id'],
                    'score' => 0,
                    'passed' => false,
                    'started_at' => now(),
                    'submitted_at' => now()
                ]);

                // Check and save every answer
                foreach (
                    $data['answers']
                    as $question_id => $choice_id
                ) {
                    $question = $quiz->questions
                        ->firstWhere(
                            'id',
                            (int) $question_id
                        );

                    // Stop if question is invalid
                    abort_if(
                        !$question,
                        422,
                        'invalid question'
                    );

                    // Get the selected choice
                    $choice = Choice::whereKey($choice_id)
                        ->where(
                            'question_id',
                            $question->id
                        )
                        ->firstOrFail();

                    // Add points for a correct answer
                    if ($choice->is_correct) {
                        $earned_points += $question->points;
                    }

                    // Save the answer
                    $quiz_attempt->answers()->create([
                        'question_id' => $question->id,
                        'choice_id' => $choice->id,
                        'is_correct' => $choice->is_correct
                    ]);
                }

                // Calculate the percentage
                $score = $total_points > 0
                    ? round(
                        ($earned_points / $total_points) * 100,
                        2
                    )
                    : 0;

                // Save final score and result
                $quiz_attempt->update([
                    'score' => $score,
                    'passed' => $score >= $quiz->passing_score
                ]);

                return $quiz_attempt;
            }
        );

        return redirect()
            ->route(
                'quiz-attempts.show',
                $quiz_attempt
            )
            ->with(
                'success',
                'quiz submitted successfully'
            );
    }

    // Delete the quiz attempt
    public function destroy(QuizAttempt $quiz_attempt)
    {
        $quiz_attempt->delete();

        return redirect()
            ->route('quiz-attempts.index')
            ->with(
                'success',
                'quiz attempt deleted successfully'
            );
    }
}