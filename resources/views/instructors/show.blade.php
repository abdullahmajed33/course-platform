@extends('layouts.app')

@section('title', 'instructor details')

@section('content')

<h1>instructor details</h1>

<p>
    <strong>id:</strong>
    {{ $instructor->id }}
</p>

<p>
    <strong>full name:</strong>
    {{ $instructor->full_name }}
</p>

<p>
    <strong>email:</strong>
    {{ $instructor->email }}
</p>

<p>
    <strong>monthly salary:</strong>
    {{ number_format($instructor->monthly_salary, 2) }}
</p>

<h2>courses</h2>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>title</th>
            <th>level</th>
            <th>price</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($instructor->courses as $course)
            <tr>
                <td>{{ $course->id }}</td>

                <td>{{ $course->title }}</td>

                <td>{{ $course->level }}</td>

                <td>{{ number_format($course->price, 2) }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="4">
                    no courses found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

<p>
    <a href="{{ route('instructors.edit', $instructor->id) }}">
        <button type="button">edit instructor</button>
    </a>

    <a href="{{ route('instructors.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection