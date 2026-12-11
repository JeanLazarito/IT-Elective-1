<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SIMS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
@auth
<nav class="navbar">
    <a class="brand" href="/dashboard">SIMS</a>
    <div class="navLinks">
        @if (auth()->user()->isStudent())
            <a href="/my-records">My records</a>
        @else
            <a href="/dashboard">Dashboard</a>
            <a href="/students">Students</a>
            <a href="/courses">Courses</a>
            <a href="/subjects">Subjects</a>
            <a href="/enrollments">Enrollment</a>
            <a href="/grades">Grades</a>
            <a href="/reports">Reports</a>
            @if (auth()->user()->isAdmin())
                <a href="/users">Users</a>
            @endif
        @endif
        <a href="/password">Password</a>
    </div>
    <form method="POST" action="/logout">
        @csrf
        <button id="logoutBtn" class="btn btnSmall">Log out</button>
    </form>
</nav>
@endauth

@include('partials.alerts')

@yield('content')
</body>
</html>
