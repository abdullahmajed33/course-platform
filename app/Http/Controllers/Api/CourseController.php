<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\CourseResource;
use App\Models\Course;

class CourseController extends Controller
{
    // Return 10 courses per page
    public function index()
    {
        $courses = Course::paginate(10);

        return CourseResource::collection(
            $courses
        );
    }
}