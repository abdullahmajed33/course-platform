@extends('layouts.app')

@section('title', 'quizzes')

@section('content')

<h1>quizzes</h1>

<p>
    <a href="{{ route('quizzes.create') }}">
        <button type="button">add quiz</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>title</th>
            <th>course</th>
            <th>passing score</th>
            <th>questions count</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($quizzes as $quiz)
            <tr>
                <td>{{ $quiz->id }}</td>

                <td>{{ $quiz->title }}</td>

                <td>{{ $quiz->course->title }}</td>

                <td>{{ $quiz->passing_score }}%</td>

                <td>{{ $quiz->questions_count }}</td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('quizzes.show', $quiz->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Edit Button --}}
                    <a href="{{ route('quizzes.edit', $quiz->id) }}" style="display: inline">
                        <button type="button">edit</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('quizzes.destroy', $quiz->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this quiz?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">no quizzes found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $quizzes->links() }}

@endsection