@extends('layouts.app')

@section('title', 'edit choice')

@section('content')

<h1>edit choice</h1>

<form
    action="{{ route('choices.update', $choice->id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <p>
        <label for="question_id">question</label>
        <br>

        <select
            id="question_id"
            name="question_id"
            required
        >
            @foreach ($questions as $question)
                <option
                    value="{{ $question->id }}"
                    @selected(
                        old(
                            'question_id',
                            $choice->question_id
                        ) == $question->id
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
            value="{{ old(
                'choice_text',
                $choice->choice_text
            ) }}"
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
                @selected(
                    old(
                        'is_correct',
                        $choice->is_correct ? '1' : '0'
                    ) == '0'
                )
            >
                no
            </option>

            <option
                value="1"
                @selected(
                    old(
                        'is_correct',
                        $choice->is_correct ? '1' : '0'
                    ) == '1'
                )
            >
                yes
            </option>
        </select>
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('choices.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection