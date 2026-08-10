@extends('layouts.app')

@section('title', 'edit enrollment')

@section('content')

<h1>edit enrollment</h1>

<form
    action="{{ route('enrollments.update', $enrollment->id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <p>
        <label for="student_id">student</label>
        <br>

        <select
            id="student_id"
            name="student_id"
            required
        >
            @foreach ($students as $student)
                <option
                    value="{{ $student->id }}"
                    @selected(
                        old(
                            'student_id',
                            $enrollment->student_id
                        ) == $student->id
                    )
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
            @foreach ($courses as $course)
                <option
                    value="{{ $course->id }}"
                    @selected(
                        old(
                            'course_id',
                            $enrollment->course_id
                        ) == $course->id
                    )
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
            value="{{ old(
                'enrolled_at',
                $enrollment->enrolled_at->format('Y-m-d\TH:i')
            ) }}"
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
            value="{{ old(
                'completed_at',
                $enrollment->completed_at
                    ? $enrollment->completed_at->format('Y-m-d\TH:i')
                    : ''
            ) }}"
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
                @selected(
                    old('status', $enrollment->status) == 'active'
                )
            >
                active
            </option>

            <option
                value="completed"
                @selected(
                    old('status', $enrollment->status) == 'completed'
                )
            >
                completed
            </option>

            <option
                value="cancelled"
                @selected(
                    old('status', $enrollment->status) == 'cancelled'
                )
            >
                cancelled
            </option>
        </select>
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('enrollments.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection