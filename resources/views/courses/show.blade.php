@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<h1>Course Details</h1>

<p>
    <strong>ID:</strong>
    {{ $course->id }}
</p>

<p>
    <strong>Title:</strong>
    {{ $course->title }}
</p>

<p>
    <strong>Description:</strong>
    {{ $course->description ?? 'No description' }}
</p>

<p>
    <strong>Price:</strong>
    ${{ number_format($course->price, 2) }}
</p>

<p>
    <strong>Level:</strong>
    {{ ucfirst($course->level) }}
</p>

<h2>Instructors</h2>

<ul>
    @forelse ($course->instructors as $instructor)
        <li>
            {{ $instructor->full_name }}
            -
            {{ $instructor->email }}
        </li>
    @empty
        <li>No instructors found</li>
    @endforelse
</ul>

<h2>Quizzes</h2>

<ul>
    @forelse ($course->quizzes as $quiz)
        <li>
            {{ $quiz->title }}
            -
            Passing Score:
            {{ $quiz->passing_score }}%
        </li>
    @empty
        <li>No quizzes found</li>
    @endforelse
</ul>

<br>

{{-- 🛠️ تم إكمال الجزء المقطوع وإضافة أزرار التحكم والرجوع --}}
<div style="display: flex; gap: 10px; align-items: center;">
    <a href="{{ route('courses.edit', $course) }}">
        <button type="button">Edit Course</button>
    </a>

    <a href="{{ route('courses.index') }}">
        <button type="button">Back to Courses</button>
    </a>

    <form 
        action="{{ route('courses.destroy', $course) }}" 
        method="POST" 
        style="display: inline;"
    >
        @csrf
        @method('DELETE')

        <button 
            type="submit" 
            onclick="return confirm('Are you sure you want to delete this course?')"
        >
            Delete Course
        </button>
    </form>
</div>

@endsection