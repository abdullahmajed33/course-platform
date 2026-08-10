@extends('layouts.app')

@section('title', 'questions')

@section('content')

<h1>questions</h1>

<p>
    <a href="{{ route('questions.create') }}">
        <button type="button">add question</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>question</th>
            <th>quiz</th>
            <th>course</th>
            <th>points</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($questions as $question)
            <tr>
                <td>{{ $question->id }}</td>

                <td>{{ $question->question_text }}</td>

                {{-- ✅ استخدام علامة الاستفهام لمنع الخطأ إذا كان الاختبار غير موجود --}}
                <td>{{ $question->quiz?->title ?? 'no quiz' }}</td>

                {{-- ✅ استخدام علامة الاستفهام لمنع الخطأ إذا كان الكورس غير موجود --}}
                <td>{{ $question->quiz?->course?->title ?? 'no course' }}</td>

                <td>{{ $question->points }}</td>

                <td>
                    {{-- Show Link --}}
                    <a href="{{ route('questions.show', $question->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Edit Link --}}
                    <a href="{{ route('questions.edit', $question->id) }}" style="display: inline">
                        <button type="button">edit</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('questions.destroy', $question->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this question?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    no questions found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $questions->links() }}

@endsection