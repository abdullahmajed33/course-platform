@extends('layouts.app')

@section('title', 'edit quiz')

@section('content')

<h1>edit quiz</h1>

<form
    action="{{ route('quizzes.update', $quiz->id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <p>
        <label for="course_id">course</label>
        <br>

        <select
            id="course_id"
            name="course_id"
            required
        >
            @foreach ($courses as $course)
                <option
                    value="{{ $course->id }}"
                    @selected(
                        old('course_id', $quiz->course_id)
                        == $course->id
                    )
                >
                    {{ $course->title }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="title">title</label>
        <br>

        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $quiz->title) }}"
            maxlength="255"
            required
        >
    </p>

    <p>
        <label for="passing_score">passing score</label>
        <br>

        <input
            id="passing_score"
            type="number"
            name="passing_score"
            value="{{ old('passing_score', $quiz->passing_score) }}"
            min="0"
            max="100"
            required
        >
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('quizzes.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection