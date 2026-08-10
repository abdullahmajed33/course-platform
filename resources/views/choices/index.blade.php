@extends('layouts.app')

@section('title', 'choices')

@section('content')

<h1>choices</h1>

<p>
    <a href="{{ route('choices.create') }}">
        <button type="button">add choice</button>
    </a>
</p>

<br>

<table border="1" cellpadding="8">
    <thead>
        <tr>
            <th>id</th>
            <th>choice</th>
            <th>question</th>
            <th>quiz</th>
            <th>correct</th>
            <th>actions</th>
        </tr>
    </thead>

    <tbody>
        @forelse ($choices as $choice)
            <tr>
                <td>{{ $choice->id }}</td>

                <td>{{ $choice->choice_text }}</td>

                <td>{{ $choice->question->question_text }}</td>

                <td>{{ $choice->question->quiz->title }}</td>

                <td>
                    {{ $choice->is_correct ? 'yes' : 'no' }}
                </td>

                <td>
                    {{-- Show Button --}}
                    <a href="{{ route('choices.show', $choice->id) }}" style="display: inline">
                        <button type="button">show</button>
                    </a>

                    {{-- Edit Button --}}
                    <a href="{{ route('choices.edit', $choice->id) }}" style="display: inline">
                        <button type="button">edit</button>
                    </a>

                    {{-- Delete Form --}}
                    <form
                        action="{{ route('choices.destroy', $choice->id) }}"
                        method="POST"
                        style="display: inline"
                    >
                        @csrf
                        @method('DELETE')

                        <button
                            type="submit"
                            onclick="return confirm('delete this choice?')"
                        >
                            delete
                        </button>
                    </form>
                </td>
            </tr>
        @empty
            <tr>
                <td colspan="6">
                    no choices found
                </td>
            </tr>
        @endforelse
    </tbody>
</table>

<br>

{{ $choices->links() }}

@endsection