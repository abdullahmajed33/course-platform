@extends('layouts.app')

@section('title', 'take quiz')

@section('content')

<h1>{{ $quiz->title }}</h1>

<p>
    <strong>course:</strong>
    {{ $quiz->course->title }}
</p>

<p>
    <strong>student:</strong>
    {{ $student->full_name }}
</p>

<p>
    <strong>passing score:</strong>
    {{ $quiz->passing_score }}%
</p>

<form action="{{ route('quiz-attempts.store') }}" method="POST">
    @csrf

    <input type="hidden" name="quiz_id" value="{{ $quiz->id }}">
    <input type="hidden" name="student_id" value="{{ $student->id }}">

    @foreach ($quiz->questions as $index => $question)
        <div style="margin-bottom: 20px;">
            <p>
                <strong>Q{{ $index + 1 }}. {{ $question->question_text }}</strong>
                ({{ $question->points }} {{ Str::plural('point', $question->points) }})
            </p>

            @foreach ($question->choices as $choice)
                <div>
                    <label>
                        <input
                            type="radio"
                            name="answers[{{ $question->id }}]"
                            value="{{ $choice->id }}"
                            required
                        >
                        {{ $choice->choice_text }}
                    </label>
                </div>
            @endforeach
        </div>
    @endforeach

    <button type="submit">submit quiz</button>
</form>

<br>

<p>
    <a href="{{ route('quiz-attempts.index') }}">
        <button type="button">cancel</button>
    </a>
</p>

@endsection