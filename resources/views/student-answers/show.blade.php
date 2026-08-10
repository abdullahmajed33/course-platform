@extends('layouts.app')

@section('title', 'student answer details')

@section('content')

<h1>student answer details</h1>

<p>
    <strong>id:</strong>
    {{ $student_answer->id }}
</p>

<p>
    <strong>student:</strong>
    {{ $student_answer->quizAttempt->student->full_name }}
</p>

<p>
    <strong>course:</strong>
    {{ $student_answer->quizAttempt->quiz->course->title }}
</p>

<p>
    <strong>quiz:</strong>
    {{ $student_answer->quizAttempt->quiz->title }}
</p>

<p>
    <strong>question:</strong>
    {{ $student_answer->question->question_text }}
</p>

<p>
    <strong>selected choice:</strong>
    {{ $student_answer->choice->choice_text }}
</p>

<p>
    <strong>result:</strong>
    {{ $student_answer->is_correct ? 'correct' : 'incorrect' }}
</p>

<br>

<p>
    <a href="{{ route('student-answers.index') }}">
        <button type="button">
            back
        </button>
    </a>
</p>

@endsection