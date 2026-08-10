@extends('layouts.app')

@section('title', 'certificate details')

@section('content')

<h1>certificate details</h1>

<p>
    <strong>certificate number:</strong>
    {{ $certificate->certificate_number }}
</p>

<p>
    <strong>student:</strong>
    {{ $certificate->enrollment->student->full_name }}
</p>

<p>
    <strong>course:</strong>
    {{ $certificate->enrollment->course->title }}
</p>

<p>
    <strong>instructor:</strong>
    {{ $certificate->enrollment->course->instructor->full_name }}
</p>

<p>
    <strong>course level:</strong>
    {{ $certificate->enrollment->course->level }}
</p>

<p>
    <strong>completed at:</strong>

    @if ($certificate->enrollment->completed_at)
        {{ $certificate->enrollment->completed_at->format('Y-m-d H:i') }}
    @else
        not available
    @endif
</p>

<p>
    <strong>issued at:</strong>
    {{ $certificate->issued_at->format('Y-m-d H:i') }}
</p>

<br>

<p>
    <a href="{{ route('certificates.index') }}">
        <button type="button">back</button>
    </a>
</p>

@endsection