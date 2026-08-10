@extends('layouts.app')

@section('title', 'edit course')

@section('content')

<h1>edit course</h1>

<form
    action="{{ route('courses.update', $course->id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <p>
        <label for="instructor_id">instructor</label>
        <br>

        <select
            id="instructor_id"
            name="instructor_id"
            required
        >
            @foreach ($instructors as $instructor)
                <option
                    value="{{ $instructor->id }}"
                    @selected(
                        old(
                            'instructor_id',
                            $course->instructor_id
                        ) == $instructor->id
                    )
                >
                    {{ $instructor->full_name }}
                </option>
            @endforeach
        </select>
    </p>

    <p>
        <label for="title">title</label>
        <br>

        <input
            id="title"
            type="text"
            name="title"
            value="{{ old('title', $course->title) }}"
            maxlength="255"
            required
        >
    </p>

    <p>
        <label for="description">description</label>
        <br>

        <textarea
            id="description"
            name="description"
            rows="5"
        >{{ old('description', $course->description) }}</textarea>
    </p>

    <p>
        <label for="price">price</label>
        <br>

        <input
            id="price"
            type="number"
            name="price"
            value="{{ old('price', $course->price) }}"
            min="0"
            step="0.01"
            required
        >
    </p>

    <p>
        <label for="level">level</label>
        <br>

        <select id="level" name="level" required>
            <option
                value="beginner"
                @selected(
                    old('level', $course->level) == 'beginner'
                )
            >
                beginner
            </option>

            <option
                value="intermediate"
                @selected(
                    old('level', $course->level) == 'intermediate'
                )
            >
                intermediate
            </option>

            <option
                value="advanced"
                @selected(
                    old('level', $course->level) == 'advanced'
                )
            >
                advanced
            </option>
        </select>
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('courses.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection