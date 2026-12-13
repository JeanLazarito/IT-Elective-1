<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title') | SIMS</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <script src="{{ asset('js/app.js') }}" defer></script>
</head>
<body class="{{ auth()->check() ? 'hasSidebar' : 'guest' }}">
@auth
@php
    // [url, label, icon]. The item whose url matches the current page is highlighted.
    $me = auth()->user();
    $main = $me->isStudent()
        ? [['my-records', 'My records', 'file-analytics']]
        : [
            // in the order a student is enrolled: add the student, check the course and subjects, enroll, grade, report
            ['dashboard', 'Dashboard', 'dashboard'],
            ['students', 'Students', 'graduation-hat'],
            ['courses', 'Courses', 'book'],
            ['subjects', 'Subjects', 'article'],
            ['enrollments', 'Enrollment', 'clipboard-list'],
            ['grades', 'Grades', 'field-number'],
            ['reports', 'Reports', 'file-analytics'],
        ];
    $account = array_filter([
        $me->isAdmin() ? ['users', 'Users', 'users'] : null,
        ['password', 'Password', 'key'],
    ]);
@endphp
<nav class="sidebar" aria-label="Main">
    <a class="brand" href="/dashboard"><span>SIMS</span></a>

    <div class="navGroup">
        @foreach ($main as [$url, $label, $icon])
        <a href="/{{ $url }}" title="{{ $label }}" @class(['navItem', 'active' => request()->is($url, "$url/*")])>
            <x-icon :name="$icon" /><span>{{ $label }}</span>
        </a>
        @endforeach
    </div>

    <div class="navGroup">
        <p class="navHeading" title="Account management"><span>Account</span></p>
        @foreach ($account as [$url, $label, $icon])
        <a href="/{{ $url }}" title="{{ $label }}" @class(['navItem', 'active' => request()->is($url, "$url/*")])>
            <x-icon :name="$icon" /><span>{{ $label }}</span>
        </a>
        @endforeach
    </div>

    <form class="navBottom" method="POST" action="/logout">
        @csrf
        <button id="logoutBtn" class="navItem" title="Log out"><x-icon name="sign-out" /><span>Log out</span></button>
    </form>
</nav>
@endauth

@include('partials.alerts')

@yield('content')

<div class="offlineBar" role="status">You are offline. Changes can't be saved until the connection is back.</div>

{{-- Shared confirmation box for every form with data-confirm (see public/js/app.js) --}}
<dialog id="confirmBox" class="panel confirmBox">
    <form method="dialog">
        <h2>Please confirm</h2>
        <p id="confirmText"></p>
        <div class="rowActions">
            <button class="btn btnDanger" value="yes"><x-icon name="trash" />Delete</button>
            <button class="btn" value="no" autofocus><x-icon name="x" />Cancel</button>
        </div>
    </form>
</dialog>
</body>
</html>
