@extends('layouts.app')

@section('title', 'edit student')

@section('content')

<h1>edit student</h1>

<form
    action="{{ route('students.update', $student->id) }}"
    method="POST"
>
    @csrf
    @method('PUT')

    <p>
        <label for="full_name">full name</label>
        <br>

        <input
            id="full_name"
            type="text"
            name="full_name"
            value="{{ old('full_name', $student->full_name) }}"
            maxlength="255"
            required
        >
    </p>

    <p>
        <label for="email">email</label>
        <br>

        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email', $student->email) }}"
            maxlength="255"
            required
        >
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('students.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection