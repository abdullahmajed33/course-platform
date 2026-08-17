@extends('layouts.app')

@section('title', 'courses')

@section('content')

<h1>courses</h1>

<p>
    <a href="{{ route('courses.create') }}">
        <button type="button">add course</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>title</th>
            <th>instructor</th>
            <th>price</th>
            <th>level</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($courses as $course)
            <tr>
                <td>{{ $course->id }}</td>
                <td>{{ $course->title }}</td>
<td>
    @forelse ($course->instructors as $instructor)
        {{ $instructor->full_name }}

        @if (!$loop->last)
            ,
        @endif
    @empty
        no instructors
    @endforelse
</td>                <td>{{ number_format($course->price, 2) }}</td>
                <td>{{ $course->level }}</td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('courses.show', $course->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Edit Button --}}
                    <a href="{{ route('courses.edit', $course->id) }}" style="display: inline">
                        <button type="button">edit</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('courses.destroy', $course->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this course?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">no courses found</td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $courses->links() }}

@endsection