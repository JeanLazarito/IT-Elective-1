@extends('layouts.app')

@section('title', 'Register')

@section('content')
<main class="authPage">
    <section class="panel authBox">
        <h1>Student registration</h1>
        <p class="muted">Use the Student ID given by the registrar.</p>
        <form method="POST" action="/register">
            @csrf
            <label>Student ID
                <input type="text" name="student_id" value="{{ old('student_id') }}" inputmode="numeric" required>
            </label>
            <label>Full name
                <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required>
            </label>
            <label>Email
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Password (at least 8 characters)
                <input type="password" name="password" required>
            </label>
            <label>Confirm password
                <input type="password" name="password_confirmation" required>
            </label>
            <button class="btn btnPrimary btnWide">Create account</button>
        </form>
        <p class="switchText">Already registered? <a href="/login">Log in</a></p>
    </section>
</main>
@endsection
