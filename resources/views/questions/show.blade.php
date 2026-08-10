@extends('layouts.app')

@section('title', 'question details')

@section('content')

<h1>question details</h1>

<p>
    <strong>id:</strong>
    {{ $question->id }}
</p>

<p>
    <strong>course:</strong>
    {{ $question->quiz->course->title }}
</p>

<p>
    <strong>quiz:</strong>
    {{ $question->quiz->title }}
</p>

<p>
    <strong>question:</strong>
    {{ $question->question_text }}
</p>

<p>
    <strong>points:</strong>
    {{ $question->points }}
</p>

<h2>choices</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>choice</th>
            <th>correct</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($question->choices as $choice)
            <tr>
                <td>{{ $choice->id }}</td>

                <td>{{ $choice->choice_text }}</td>

                <td>
                    {{ $choice->is_correct ? 'yes' : 'no' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">
                    no choices found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<p>
    {{-- Edit Question Link --}}
    <a href="{{ route('questions.edit', $question->id) }}" style="display: inline">
        <button type="button">edit question</button>
    </a>

    {{-- Back Link --}}
    <a href="{{ route('questions.index') }}" style="display: inline">
        <button type="button">back</button>
    </a>
</p>

@endsection