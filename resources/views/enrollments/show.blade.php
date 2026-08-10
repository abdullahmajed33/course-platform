@extends('layouts.app')

@section('title', 'enrollment details')

@section('content')

<h1>enrollment details</h1>

<p>
    <strong>id:</strong>
    {{ $enrollment->id }}
</p>

<p>
    <strong>student:</strong>
    {{ $enrollment->student->full_name }}
</p>

<p>
    <strong>course:</strong>
    {{ $enrollment->course->title }}
</p>

<p>
    <strong>enrolled at:</strong>
    {{ $enrollment->enrolled_at->format('Y-m-d H:i') }}
</p>

<p>
    <strong>completed at:</strong>

    @if ($enrollment->completed_at)
        {{ $enrollment->completed_at->format('Y-m-d H:i') }}
    @else
        not completed
    @endif
</p>

<p>
    <strong>status:</strong>
    {{ $enrollment->status }}
</p>

<p>
    <strong>certificate:</strong>

    @if ($enrollment->certificate)
        {{ $enrollment->certificate->certificate_number }}
    @else
        no certificate
    @endif
</p>

<h2>course quizzes</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>title</th>
            <th>passing score</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($enrollment->course->quizzes as $quiz)
            <tr>
                <td>{{ $quiz->id }}</td>
                <td>{{ $quiz->title }}</td>
                <td>{{ $quiz->passing_score }}%</td>
            </tr>
        @empty
            <tr>
                <td colspan="3">no quizzes found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<p>
    {{-- Edit Enrollment Link --}}
    <a href="{{ route('enrollments.edit', $enrollment->id) }}" style="display: inline">
        <button type="button">edit enrollment</button>
    </a>

    {{-- Back Link --}}
    <a href="{{ route('enrollments.index') }}" style="display: inline">
        <button type="button">back</button>
    </a>
</p>

@endsection