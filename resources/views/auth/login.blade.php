@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<main class="authPage">
    <section class="panel authBox">
        <h1>Student Information Management System</h1>
        <p class="muted">Log in to continue.</p>
        <form method="POST" action="/login">
            @csrf
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>
            <label>Password
                <input type="password" name="password" required>
            </label>
            <button class="btn btnPrimary btnWide">Log in</button>
        </form>
        <p class="switchText">Student without an account? <a href="/register">Register here</a></p>
    </section>
</main>
@endsection
