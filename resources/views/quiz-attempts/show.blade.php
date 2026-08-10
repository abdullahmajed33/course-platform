@extends('layouts.app')

@section('title', 'quiz attempt result')

@section('content')

<h1>quiz attempt result</h1>

<p>
    <strong>attempt id:</strong>
    {{ $quiz_attempt->id }}
</p>

<p>
    <strong>student:</strong>
    {{ $quiz_attempt->student->full_name }}
</p>

<p>
    <strong>course:</strong>
    {{ $quiz_attempt->quiz->course->title }}
</p>

<p>
    <strong>quiz:</strong>
    {{ $quiz_attempt->quiz->title }}
</p>

<p>
    <strong>score:</strong>
    {{ $quiz_attempt->score }}%
</p>

<p>
    <strong>result:</strong>
    {{ $quiz_attempt->passed ? 'passed' : 'failed' }}
</p>

<p>
    <strong>started at:</strong>
    {{ $quiz_attempt->started_at->format('Y-m-d H:i') }}
</p>

<p>
    <strong>submitted at:</strong>

    @if ($quiz_attempt->submitted_at)
        {{ $quiz_attempt->submitted_at->format('Y-m-d H:i') }}
    @else
        not submitted
    @endif
</p>

<h2>answers</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>question</th>
            <th>selected choice</th>
            <th>result</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($quiz_attempt->answers as $answer)
            <tr>
                <td>{{ $answer->question->question_text }}</td>

                <td>{{ $answer->choice->choice_text }}</td>

                <td>
                    {{ $answer->is_correct ? 'correct' : 'incorrect' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">no answers found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<p>
    <a href="{{ route('quiz-attempts.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection