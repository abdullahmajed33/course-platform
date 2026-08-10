@extends('layouts.app')

@section('title', 'quiz details')

@section('content')

<h1>quiz details</h1>

<p>
    <strong>id:</strong>
    {{ $quiz->id }}
</p>

<p>
    <strong>title:</strong>
    {{ $quiz->title }}
</p>

<p>
    <strong>course:</strong>
    {{ $quiz->course->title }}
</p>

<p>
    <strong>passing score:</strong>
    {{ $quiz->passing_score }}%
</p>

<h2>questions</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>question</th>
            <th>points</th>
            <th>choices</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($quiz->questions as $question)
            <tr>
                <td>
                    {{ $question->id }}
                </td>

                <td>
                    {{ $question->question_text }}
                </td>

                <td>
                    {{ $question->points }}
                </td>

                <td>
                    <ul>
                        @forelse ($question->choices as $choice)
                            <li>
                                {{ $choice->choice_text }}

                                @if ($choice->is_correct)
                                    (correct)
                                @endif
                            </li>
                        @empty
                            <li>
                                no choices found
                            </li>
                        @endforelse
                    </ul>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">
                    no questions found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<p>
    {{-- Edit Quiz Button --}}
    <a href="{{ route('quizzes.edit', $quiz->id) }}" style="display: inline">
        <button type="button">
            edit quiz
        </button>
    </a>

    {{-- Back Button --}}
    <a href="{{ route('quizzes.index') }}" style="display: inline">
        <button type="button">
            back
        </button>
    </a>
</p>

@endsection