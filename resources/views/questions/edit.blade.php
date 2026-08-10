@extends('layouts.app')

@section('title', 'edit question')

@section('content')

<h1>edit question</h1>

<form
    action="{{ route('questions.update', $question->id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <p>
        <label for="quiz_id">quiz</label>
        <br>

        <select
            id="quiz_id"
            name="quiz_id"
            required
        >
            @foreach ($quizzes as $quiz)
                <option
                    value="{{ $quiz->id }}"
                    @selected(
                        old('quiz_id', $question->quiz_id)
                        == $quiz->id
                    )
                >
                    {{ $quiz->course->title }}
                    -
                    {{ $quiz->title }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="question_text">question</label>
        <br>

        <textarea
            id="question_text"
            name="question_text"
            rows="4"
            required
        >{{ old('question_text', $question->question_text) }}</textarea>
    </p>

    <p>
        <label for="points">points</label>
        <br>

        <input
            id="points"
            type="number"
            name="points"
            value="{{ old('points', $question->points) }}"
            min="1"
            required
        >
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('questions.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection