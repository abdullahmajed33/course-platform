@extends('layouts.app')

@section('title', 'enrollments')

@section('content')

<h1>enrollments</h1>

<p>
    <a href="{{ route('enrollments.create') }}">
        <button type="button">add enrollment</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>student</th>
            <th>course</th>
            <th>enrolled at</th>
            <th>completed at</th>
            <th>status</th>
            <th>certificate</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($enrollments as $enrollment)
            <tr>
                <td>{{ $enrollment->id }}</td>

                <td>{{ $enrollment->student->full_name }}</td>

                <td>{{ $enrollment->course->title }}</td>

                <td>
                    {{ $enrollment->enrolled_at->format('Y-m-d H:i') }}
                </td>

                <td>
                    @if ($enrollment->completed_at)
                        {{ $enrollment->completed_at->format('Y-m-d H:i') }}
                    @else
                        not completed
                    @endif
                </td>

                <td>{{ $enrollment->status }}</td>

                <td>
                    @if ($enrollment->certificate)
                        {{ $enrollment->certificate->certificate_number }}
                    @else
                        no certificate
                    @endif
                </td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('enrollments.show', $enrollment->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Edit Button --}}
                    <a href="{{ route('enrollments.edit', $enrollment->id) }}" style="display: inline">
                        <button type="button">edit</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('enrollments.destroy', $enrollment->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this enrollment?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="8">no enrollments found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $enrollments->links() }}

@endsection