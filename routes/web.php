<?php

use App\Http\Controllers\CertificateController;
use App\Http\Controllers\ChoiceController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\InstructorController;
use App\Http\Controllers\QuestionController;
use App\Http\Controllers\QuizAttemptController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentAnswerController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Show the home page
Route::get('/', function () {
    return view('home');
})->name('home');

// Full CRUD routes
Route::resource(
    'instructors',
    InstructorController::class
);

Route::resource(
    'students',
    StudentController::class
);

Route::resource(
    'courses',
    CourseController::class
);

Route::resource(
    'enrollments',
    EnrollmentController::class
);

Route::resource(
    'quizzes',
    QuizController::class
);

Route::resource(
    'questions',
    QuestionController::class
);

Route::resource(
    'choices',
    ChoiceController::class
);

// Certificate list, details, and deletion
Route::resource(
    'certificates',
    CertificateController::class
)->only([
    'index',
    'show',
    'destroy'
]);

// Show quiz attempt selection page
Route::get(
    'quiz-attempts/create',
    [QuizAttemptController::class, 'create']
)->name('quiz-attempts.create');

// Open a quiz for a student
Route::get(
    'quiz-attempts/{quiz}/{student}/take',
    [QuizAttemptController::class, 'take']
)->name('quiz-attempts.take');

// Submit and grade a quiz
Route::post(
    'quizzes/{quiz}/submit',
    [QuizAttemptController::class, 'submit']
)->name('quizzes.submit');

// Quiz attempt list, details, creation (store), and deletion
Route::resource(
    'quiz-attempts',
    QuizAttemptController::class
)->only([
    'index',
    'show',
    'store', 
    'destroy'
])->parameters([
    'quiz-attempts' => 'quiz_attempt'
]);

// Student answer list, details, and deletion
Route::resource(
    'student-answers',
    StudentAnswerController::class
)->only([
    'index',
    'show',
    'destroy'
])->parameters([
    'student-answers' => 'student_answer'
]);