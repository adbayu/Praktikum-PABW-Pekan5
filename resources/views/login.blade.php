<!DOCTYPE html>
    <html lang="id">
    <head>
    <meta charset="UTF-8">
    <title>Login</title>
    </head>
    <body>
    <h2>Login</h2>

    @if (session('error'))
        <p>{{ session('error') }}</p>
    @endif

    @if ($errors->any())
        <ul>
        @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('login.process') }}">
        @csrf
        <label for="username">Username</label><br>
        <input id="username" type="text" name="username" value="{{ old('username') }}" required><br><br>

        <label for="password">Password</label><br>
        <input id="password" type="password" name="password" required><br><br>

        <button type="submit">Masuk</button>
    </form>
    </body>
</html>
