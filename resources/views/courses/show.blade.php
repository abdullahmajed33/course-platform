@extends('layouts.app')

@section('title', 'course details')

@section('content')

<h1>course details</h1>

<p>
    <strong>id:</strong>
    {{ $course->id }}
</p>

<p>
    <strong>title:</strong>
    {{ $course->title }}
</p>

<p>
    <strong>instructor:</strong>
    {{ $course->instructor->full_name }}
</p>

<p>
    <strong>description:</strong>
    {{ $course->description ?? 'no description' }}
</p>

<p>
    <strong>price:</strong>
    {{ number_format($course->price, 2) }}
</p>

<p>
    <strong>level:</strong>
    {{ $course->level }}
</p>

<br>

<p>
    {{-- Edit Course Button --}}
    <a href="{{ route('courses.edit', $course->id) }}" style="display: inline">
        <button type="button">edit course</button>
    </a>

    {{-- Back Button --}}
    <a href="{{ route('courses.index') }}" style="display: inline">
        <button type="button">back</button>
    </a>
</p>

@endsection