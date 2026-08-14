<?php

use App\Http\Controllers\Api\CourseController;
use Illuminate\Support\Facades\Route;

// Return the paginated course list
Route::get(
    'courses',
    [CourseController::class, 'index']
)->name('api.courses.index');