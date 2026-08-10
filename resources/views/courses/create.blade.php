@extends('layouts.app')

@section('title', 'add course')

@section('content')

<h1>add course</h1>

<form action="{{ route('courses.store') }}" method="POST">
    @csrf

    <p>
        <label for="instructor_id">instructor</label>
        <br>

        <select
            id="instructor_id"
            name="instructor_id"
            required
        >
            <option value="">select instructor</option>

            @foreach ($instructors as $instructor)
                <option
                    value="{{ $instructor->id }}"
                    @selected(
                        old('instructor_id') == $instructor->id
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
            value="{{ old('title') }}"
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
        >{{ old('description') }}</textarea>
    </p>

    <p>
        <label for="price">price</label>
        <br>

        <input
            id="price"
            type="number"
            name="price"
            value="{{ old('price') }}"
            min="0"
            step="0.01"
            required
        >
    </p>

    <p>
        <label for="level">level</label>
        <br>

        <select id="level" name="level" required>
            <option value="">select level</option>

            <option
                value="beginner"
                @selected(old('level') == 'beginner')
            >
                beginner
            </option>

            <option
                value="intermediate"
                @selected(old('level') == 'intermediate')
            >
                intermediate
            </option>

            <option
                value="advanced"
                @selected(old('level') == 'advanced')
            >
                advanced
            </option>
        </select>
    </p>

    <button type="submit">save</button>
</form>

<br>

<p>
    <a href="{{ route('courses.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection