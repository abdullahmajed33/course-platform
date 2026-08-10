@extends('layouts.app')

@section('title', 'add enrollment')

@section('content')

<h1>add enrollment</h1>

<form action="{{ route('enrollments.store') }}" method="POST">
    @csrf

    <p>
        <label for="student_id">student</label>
        <br>

        <select
            id="student_id"
            name="student_id"
            required
        >
            <option value="">select student</option>

            @foreach ($students as $student)
                <option
                    value="{{ $student->id }}"
                    @selected(old('student_id') == $student->id)
                >
                    {{ $student->full_name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="course_id">course</label>
        <br>

        <select
            id="course_id"
            name="course_id"
            required
        >
            <option value="">select course</option>

            @foreach ($courses as $course)
                <option
                    value="{{ $course->id }}"
                    @selected(old('course_id') == $course->id)
                >
                    {{ $course->title }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="enrolled_at">enrolled at</label>
        <br>

        <input
            id="enrolled_at"
            type="datetime-local"
            name="enrolled_at"
            value="{{ old('enrolled_at') }}"
            required
        >
    </p>

    <p>
        <label for="completed_at">completed at</label>
        <br>

        <input
            id="completed_at"
            type="datetime-local"
            name="completed_at"
            value="{{ old('completed_at') }}"
        >
    </p>

    <p>
        <label for="status">status</label>
        <br>

        <select
            id="status"
            name="status"
            required
        >
            <option
                value="active"
                @selected(old('status', 'active') == 'active')
            >
                active
            </option>

            <option
                value="completed"
                @selected(old('status') == 'completed')
            >
                completed
            </option>

            <option
                value="cancelled"
                @selected(old('status') == 'cancelled')
            >
                cancelled
            </option>
        </select>
    </p>

    <button type="submit">save</button>
</form>

<br>

<p>
    <a href="{{ route('enrollments.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection