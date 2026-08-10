@extends('layouts.app')

@section('title', 'student answers')

@section('content')

<h1>student answers</h1>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>student</th>
            <th>quiz</th>
            <th>question</th>
            <th>selected choice</th>
            <th>result</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($student_answers as $student_answer)
            <tr>
                <td>{{ $student_answer->id }}</td>

                <td>
                    {{ $student_answer->quizAttempt->student->full_name }}
                </td>

                <td>
                    {{ $student_answer->quizAttempt->quiz->title }}
                </td>

                <td>
                    {{ $student_answer->question->question_text }}
                </td>

                <td>
                    {{ $student_answer->choice->choice_text }}
                </td>

                <td>
                    {{ $student_answer->is_correct ? 'correct' : 'incorrect' }}
                </td>

                <td>
                    {{-- Show Link --}}
                    <a href="{{ route('student-answers.show', $student_answer->id) }}" style="display: inline">
                        <button type="button">
                            show
                        </button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('student-answers.destroy', $student_answer->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this answer?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="7">
                    no student answers found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $student_answers->links() }}

@endsection