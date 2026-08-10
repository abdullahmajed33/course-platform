@extends('layouts.app')

@section('title', 'quiz attempts')

@section('content')

<h1>quiz attempts</h1>

<p>
    <a href="{{ route('quiz-attempts.create') }}">
        <button type="button">start quiz</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>student</th>
            <th>quiz</th>
            <th>course</th>
            <th>score</th>
            <th>result</th>
            <th>submitted at</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($quiz_attempts as $quiz_attempt)
            <tr>
                <td>{{ $quiz_attempt->id }}</td>

                <td>{{ $quiz_attempt->student->full_name }}</td>

                <td>{{ $quiz_attempt->quiz->title }}</td>

                <td>{{ $quiz_attempt->quiz->course->title }}</td>

                <td>{{ $quiz_attempt->score }}%</td>

                <td>
                    {{ $quiz_attempt->passed ? 'passed' : 'failed' }}
                </td>

                <td>
                    @if ($quiz_attempt->submitted_at)
                        {{ $quiz_attempt->submitted_at->format('Y-m-d H:i') }}
                    @else
                        not submitted
                    @endif
                </td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('quiz-attempts.show', $quiz_attempt->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('quiz-attempts.destroy', $quiz_attempt->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this attempt?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">no quiz attempts found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $quiz_attempts->links() }}

@endsection