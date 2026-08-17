<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login</title>
</head>
<body>

<h1>Login</h1>

@if (session('success'))
    <p style="color: green;">{{ session('success') }}</p>
@endif

@if ($errors->any())
    <ul style="color: red;">
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
@endif

<!-- 🛠️ تم إصلاح فتحة الـ form وتوجيهها لرابط اللوجن -->
<form action="{{ route('login') }}" method="POST">
    @csrf

    <p>
        <label for="email">Email</label>
        <br>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email') }}"
            required
            autofocus
        >
    </p>

    <p>
        <label for="password">Password</label>
        <br>
        <input
            id="password"
            type="password"
            name="password"
            required
        >
    </p>

    <p>
        <label>
            <input
                type="checkbox"
                name="remember"
                value="1"
            >
            Remember me
        </label>
    </p>

    <button type="submit">
        Login
    </button>
</form>

</body>
</html>