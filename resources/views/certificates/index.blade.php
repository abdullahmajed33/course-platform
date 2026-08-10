@extends('layouts.app')

@section('title', 'certificates')

@section('content')

<h1>certificates</h1>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>certificate number</th>
            <th>student</th>
            <th>course</th>
            <th>issued at</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($certificates as $certificate)
            <tr>
                <td>{{ $certificate->id }}</td>

                <td>
                    {{ $certificate->certificate_number }}
                </td>

                <td>
                    {{ $certificate->enrollment->student->full_name }}
                </td>

                <td>
                    {{ $certificate->enrollment->course->title }}
                </td>

                <td>
                    {{ $certificate->issued_at->format('Y-m-d H:i') }}
                </td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('certificates.show', $certificate->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('certificates.destroy', $certificate->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this certificate?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    no certificates found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $certificates->links() }}

@endsection