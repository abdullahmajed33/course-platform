@extends('layouts.app')

@section('title', 'start quiz')

@section('content')

<h1>start quiz</h1>

<p>
    <label for="student_id">student</label>
    <br>

    <select id="student_id" required>
        <option value="">select student</option>

        @foreach ($students as $student)
            <option value="{{ $student->id }}">
                {{ $student->full_name }}
            </option>
        @endforeach
    </select>
</p>

<p>
    <label for="quiz_id">quiz</label>
    <br>

    <select id="quiz_id" required>
        <option value="">select quiz</option>

        @foreach ($quizzes as $quiz)
            <option value="{{ $quiz->id }}">
                {{ $quiz->course->title }}
                -
                {{ $quiz->title }}
            </option>
        @endforeach
    </select>
</p>

<button type="button" onclick="openQuiz()">
    open quiz
</button>

<br><br>

<p>
    <a href="{{ route('quiz-attempts.index') }}">
        <button type="button">back</button>
    </a>
</p>

<script>
    function openQuiz() {
        const studentId = document.getElementById('student_id').value;
        const quizId = document.getElementById('quiz_id').value;

        if (!studentId || !quizId) {
            alert('select a student and quiz');
            return;
        }

        window.location.href =
            '/quiz-attempts/' + quizId + '/' + studentId + '/take';
    }
</script>

@endsection