@extends('layouts.app')

@section('title', 'edit instructor')

@section('content')

<h1>edit instructor</h1>

<form
    action="{{ route('instructors.update', $instructor->id) }}"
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
            value="{{ old('full_name', $instructor->full_name) }}"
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
            value="{{ old('email', $instructor->email) }}"
            maxlength="255"
            required
        >
    </p>

    <p>
        <label for="monthly_salary">monthly salary</label>

        <br>

        <input
            id="monthly_salary"
            type="number"
            name="monthly_salary"
            value="{{ old('monthly_salary', $instructor->monthly_salary) }}"
            min="0"
            step="0.01"
            required
        >
    </p>

    <button type="submit">update</button>
</form>

<br>

<p>
    <a href="{{ route('instructors.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection