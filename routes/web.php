<?php

use App\Http\Controllers\Auth\LoginController;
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

// Guest-only login routes
Route::middleware('guest')->group(function () {
    Route::get(
        'login',
        [LoginController::class, 'create']
    )->name('login');

    Route::post(
        'login',
        [LoginController::class, 'store']
    )->name('login.store');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::get('/', function () {
        return view('home');
    })->name('home');

    Route::post(
        'logout',
        [LoginController::class, 'destroy']
    )->name('logout');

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

    Route::resource(
        'certificates',
        CertificateController::class
    )->only([
        'index',
        'show',
        'destroy'
    ]);

    Route::get(
        'quiz-attempts/create',
        [QuizAttemptController::class, 'create']
    )->name('quiz-attempts.create');

    Route::get(
        'quiz-attempts/{quiz}/{student}/take',
        [QuizAttemptController::class, 'take']
    )->name('quiz-attempts.take');

    Route::post(
        'quizzes/{quiz}/submit',
        [QuizAttemptController::class, 'submit']
    )->name('quizzes.submit');

    Route::resource(
        'quiz-attempts',
        QuizAttemptController::class
    )
        ->only([
            'index',
            'show',
            'destroy'
        ])
        ->parameters([
            'quiz-attempts' => 'quiz_attempt'
        ]);

    Route::resource(
        'student-answers',
        StudentAnswerController::class
    )
        ->only([
            'index',
            'show',
            'destroy'
        ])
        ->parameters([
            'student-answers' => 'student_answer'
        ]);
});