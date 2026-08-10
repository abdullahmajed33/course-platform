@extends('layouts.app')

@section('title', 'add instructor')

@section('content')

<h1>add instructor</h1>

<form
    action="{{ route('instructors.store') }}"
    method="POST"
>
    @csrf

    <p>
        <label for="full_name">full name</label>

        <br>

        <input
            id="full_name"
            type="text"
            name="full_name"
            value="{{ old('full_name') }}"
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
            value="{{ old('email') }}"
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
            value="{{ old('monthly_salary') }}"
            min="0"
            step="0.01"
            required
        >
    </p>

    <button type="submit">save</button>
</form>

<br>

<p>
    <a href="{{ route('instructors.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection