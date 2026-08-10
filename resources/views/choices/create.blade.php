@extends('layouts.app')

@section('title', 'add choice')

@section('content')

<h1>add choice</h1>

<form action="{{ route('choices.store') }}" method="POST">
    @csrf

    <p>
        <label for="question_id">question</label>
        <br>

        <select
            id="question_id"
            name="question_id"
            required
        >
            <option value="">select question</option>

            @foreach ($questions as $question)
                <option
                    value="{{ $question->id }}"
                    @selected(
                        old('question_id') == $question->id
                    )
                >
                    {{ $question->quiz->title }}
                    -
                    {{ $question->question_text }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="choice_text">choice text</label>
        <br>

        <input
            id="choice_text"
            type="text"
            name="choice_text"
            value="{{ old('choice_text') }}"
            maxlength="255"
            required
        >
    </p>

    <p>
        <label for="is_correct">correct answer</label>
        <br>

        <select
            id="is_correct"
            name="is_correct"
            required
        >
            <option
                value="0"
                @selected(old('is_correct', '0') == '0')
            >
                no
            </option>

            <option
                value="1"
                @selected(old('is_correct') == '1')
            >
                yes
            </option>
        </select>
    </p>

    <button type="submit">save</button>
</form>

<br>

<p>
    <a href="{{ route('choices.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection