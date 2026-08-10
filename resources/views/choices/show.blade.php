@extends('layouts.app')

@section('title', 'choice details')

@section('content')

<h1>choice details</h1>

<p>
    <strong>id:</strong>
    {{ $choice->id }}
</p>

<p>
    <strong>course:</strong>
    {{ $choice->question->quiz->course->title }}
</p>

<p>
    <strong>quiz:</strong>
    {{ $choice->question->quiz->title }}
</p>

<p>
    <strong>question:</strong>
    {{ $choice->question->question_text }}
</p>

<p>
    <strong>choice:</strong>
    {{ $choice->choice_text }}
</p>

<p>
    <strong>correct:</strong>
    {{ $choice->is_correct ? 'yes' : 'no' }}
</p>

<br>

<p>
    {{-- Edit Choice Link --}}
    <a href="{{ route('choices.edit', $choice->id) }}" style="display: inline">
        <button type="button">edit choice</button>
    </a>

    {{-- Back Link --}}
    <a href="{{ route('choices.index') }}" style="display: inline">
        <button type="button">back</button>
    </a>
</p>

@endsection