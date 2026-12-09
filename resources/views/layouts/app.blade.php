
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home') | Training Institute</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>

    <nav>
        @guest
            <a href="{{ route('register') }}">Register</a>
            <a href="{{ route('login') }}">Login</a>
        @endguest

        @auth
            <a href="{{ route('courses.index') }}">Courses</a>
            <a href="{{ route('students.index') }}">Students</a>

            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit">Logout</button>
            </form>
        @endauth
    </nav>

    <main class="container">
        <x-alert />
        @yield('content')
    </main>

    <x-footer />
@stack('scripts')
</body>
</html>
@push('scripts')
<script>
    console.log("Student page JavaScript is running!");

    // Student search and pagination code
</script>
@endpush
