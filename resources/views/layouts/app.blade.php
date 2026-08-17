<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Course Platform')</title>
</head>
<body>

    <nav>
        <a href="/">Home</a> |
        <a href="/instructors">Instructors</a> |
        <a href="/students">Students</a> |
        <a href="/courses">Courses</a> |
        <a href="/enrollments">Enrollments</a> |
        <a href="/certificates">Certificates</a> |
        <a href="/quizzes">Quizzes</a> |
        <a href="/questions">Questions</a> |
        <a href="/choices">Choices</a> |
        <a href="/quiz-attempts">Quiz Attempts</a> |
        <a href="/student-answers">Student Answers</a>

        <div style="float: right; display: inline;">
            @if (Auth::check())
                <span>
                    Logged in as: <strong>{{ Auth::user()->name }}</strong>
                </span>

                <form action="{{ route('logout') }}" method="POST" style="display: inline; margin-left: 10px;">
                    @csrf
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}">Login</a>
            @endif
        </div>
    </nav>

    <hr style="clear: both;">

    {{-- Show success message --}}
    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    {{-- Show application error --}}
    @if (session('error'))
        <p style="color: red;">{{ session('error') }}</p>
    @endif

    {{-- Show validation errors --}}
    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Show the current page content --}}
    @yield('content')

</body>
</html>