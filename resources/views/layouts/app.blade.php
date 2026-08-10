<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta
        name="viewport"
        content="width=device-width, initial-scale=1.0"
    >

    <title>@yield('title', 'course platform')</title>
</head>

<body>

    <nav>
        /home</a>
        /instructorsinstructors</a>
        /studentsstudents</a>
        /coursescourses</a>
        /enrollmentsenrollments</a>
        /certificatescertificates</a>
        /quizzesquizzes</a>
        /questionsquestions</a>
        /choiceschoices</a>
        /quiz-attemptsquiz attempts</a>
        /student-answersstudent answers</a>
    </nav>

    <hr>

    {{-- Show success message --}}
    @if (session('success'))
        <p>{{ session('success') }}</p>
    @endif

    {{-- Show application error --}}
    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    {{-- Show validation errors --}}
    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    {{-- Show the current page content --}}
    @yield('content')

</body>
</html>