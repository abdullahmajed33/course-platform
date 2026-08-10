@extends('layouts.app')

@section('title', 'student details')

@section('content')

<h1>student details</h1>

<p>
    <strong>id:</strong>
    {{ $student->id }}
</p>

<p>
    <strong>full name:</strong>
    {{ $student->full_name }}
</p>

<p>
    <strong>email:</strong>
    {{ $student->email }}
</p>

<h2>enrollments</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>course</th>
            <th>status</th>
            <th>enrolled at</th>
            <th>certificate</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($student->enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->course->title }}</td>

                <td>{{ $enrollment->status }}</td>

                <td>
                    {{ $enrollment->enrolled_at->format('Y-m-d H:i') }}
                </td>

                <td>
                    @if ($enrollment->certificate)
                        {{ $enrollment->certificate->certificate_number }}
                    @else
                        no certificate
                    @endif
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="4">no enrollments found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<h2>quiz attempts</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>quiz</th>
            <th>score</th>
            <th>result</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($student->quizAttempts as $quiz_attempt)
            <tr>
                <td>{{ $quiz_attempt->quiz->title }}</td>

                <td>{{ $quiz_attempt->score }}%</td>

                <td>
                    {{ $quiz_attempt->passed ? 'passed' : 'failed' }}
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="3">no quiz attempts found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<p>
    {{-- Edit Student Link --}}
    <a href="{{ route('students.edit', $student->id) }}" style="display: inline">
        <button type="button">edit student</button>
    </a>

    {{-- Back Link --}}
    <a href="{{ route('students.index') }}" style="display: inline">
        <button type="button">back</button>
    </a>
</p>

@endsection