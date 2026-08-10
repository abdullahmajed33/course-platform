@extends('layouts.app')

@section('title', 'students')

@section('content')

<h1>students</h1>

<p>
    <a href="{{ route('students.create') }}">
        <button type="button">
            add student
        </button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>full name</th>
            <th>email</th>
            <th>enrollments count</th>
            <th>quiz attempts count</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($students as $student)
            <tr>
                <td>
                    {{ $student->id }}
                </td>

                <td>
                    {{ $student->full_name }}
                </td>

                <td>
                    {{ $student->email }}
                </td>

                <td>
                    {{ $student->enrollments_count }}
                </td>

                <td>
                    {{ $student->quiz_attempts_count }}
                </td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('students.show', $student->id) }}" style="display: inline">
                        <button type="button">
                            show
                        </button>
                    </a>

                    {{-- Edit Button --}}
                    <a href="{{ route('students.edit', $student->id) }}" style="display: inline">
                        <button type="button">
                            edit
                        </button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('students.destroy', $student->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this student?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    no students found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{-- Show pagination links --}}
{{ $students->links() }}

@endsection