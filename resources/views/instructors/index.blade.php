@extends('layouts.app')

@section('title', 'instructors')

@section('content')

<h1>instructors</h1>

<p>
    <a href="{{ route('instructors.create') }}">
        <button type="button">add instructor</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>full name</th>
            <th>email</th>
            <th>monthly salary</th>
            <th>courses count</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($instructors as $instructor)
            <tr>
                <td>{{ $instructor->id }}</td>

                <td>{{ $instructor->full_name }}</td>

                <td>{{ $instructor->email }}</td>

                <td>{{ number_format($instructor->monthly_salary, 2) }}</td>

                <td>{{ $instructor->courses_count }}</td>

                <td>
                    {{-- Show Link --}}
                    <a href="{{ route('instructors.show', $instructor->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Edit Link --}}
                    <a href="{{ route('instructors.edit', $instructor->id) }}" style="display: inline">
                        <button type="button">edit</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('instructors.destroy', $instructor->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this instructor?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    no instructors found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $instructors->links() }}

@endsection