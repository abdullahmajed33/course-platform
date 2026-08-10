<?php

namespace App\Http\Controllers;

use App\Models\Choice;
use App\Models\Quiz;
use App\Models\QuizAttempt;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class QuizAttemptController extends Controller
{
    // Show 10 attempts per page
    public function index()
    {
        $quiz_attempts = QuizAttempt::with([
            'student',
            'quiz.course'
        ])->latest()->paginate(10);

        return view(
            'quiz-attempts.index',
            compact('quiz_attempts')
        );
    }

    // Show student and quiz selection
    public function create()
    {
        $students = Student::orderBy('full_name')->get();
        $quizzes = Quiz::with('course')->orderBy('title')->get();

        return view(
            'quiz-attempts.create',
            compact('students', 'quizzes')
        );
    }

    // Store method mapped to process attempts submitted via POST /quiz-attempts
    public function store(Request $request){
        $quiz = Quiz::findOrFail($request->input('quiz_id'));

        return $this->submit($request, $quiz);
    }

    // Show one quiz attempt
    public function show(QuizAttempt $quiz_attempt)
    {
        $quiz_attempt->load([
            'student',
            'quiz.course',
            'answers.question',
            'answers.choice'
        ]);

        return view(
            'quiz-attempts.show',
            compact('quiz_attempt')
        );
    }

    // Open the quiz for a student
    public function take(Quiz $quiz, Student $student){
        $quiz->load('questions.choices');

        return view(
            'quiz-attempts.take',
            compact('quiz', 'student')
        );
    }

    // Submit answers and calculate the result
    public function submit(
        Request $request,
        Quiz $quiz
    ) {
        // Validate request inputs directly
        $data = $request->validate([
            'student_id' => 'required|exists:students,id',
            'answers'    => 'required|array',
            'answers.*'  => 'required|exists:choices,id',
        ]);

        // Load questions with their choices
        $quiz->load('questions.choices');

        // Stop if the quiz has no questions
        if ($quiz->questions->isEmpty()) {
            return back()->with('error', 'this quiz has no questions');
        }

        // Require an answer for every question
        if (
            count($data['answers']) !== $quiz->questions->count()
        ) {
            return back()->withInput()->with('error', 'answer all questions');
        }

        // Save the attempt and answers together
        $quiz_attempt = DB::transaction(
            function () use ($quiz, $data) {
                $total_points = $quiz->questions->sum('points');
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
                    $data['answers'] as $question_id => $choice_id
                ) {
                    // Find the question in this quiz
                    $question = $quiz->questions->firstWhere('id', (int) $question_id);

                    // Stop if the question is invalid
                    abort_if(!$question, 422, 'invalid question');

                    // Find the selected choice
                    $choice = Choice::whereKey($choice_id)    //A secure Laravel function that searches for a record using the primary key
                        ->where('question_id', $question->id)   //It verifies that this option ($choice_id) actually belongs to this specific question ($question->id).
                        ->firstOrFail(); //give The first record that meets both conditions

                    // Add points for a correct answer
                    if ($choice->is_correct) {
                        $earned_points += $question->points;
                    }

                    // Save the student answer
                    $quiz_attempt->answers()->create([
                        'question_id' => $question->id,
                        'choice_id' => $choice->id,
                        'is_correct' => $choice->is_correct
                    ]);
                }

                // Calculate the percentage score
                $score = $total_points > 0
                    ? round(($earned_points / $total_points) * 100, 2)
                    : 0;

                // Save the score and pass result
                $quiz_attempt->update([
                    'score' => $score,
                    'passed' => $score >= $quiz->passing_score
                ]);

                return $quiz_attempt;
            }
        );

        // Open the attempt result page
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

    // Delete the attempt and its answers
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