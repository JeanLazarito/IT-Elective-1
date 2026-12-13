@extends('layouts.app')

@section('title', 'Log in')

@section('content')
<main class="authPage">
    <section class="panel authBox">
            <h1>Student Information Management System</h1>
            <p class="muted">Log in to continue.</p>
        <form method="POST" action="/login">
            @csrf
            <label>Email <span class="req" aria-hidden="true">*</span>
                <input type="email" name="email" value="{{ old('email') }}" required autofocus>
            </label>
            <label>Password <span class="req" aria-hidden="true">*</span>
                <div class="pwWrap">
                    <input type="password" name="password" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <button class="btn btnPrimary btnWide">Log in</button>
        </form>
        <p class="switchText">Student without an account? <a href="/register">Register here</a></p>
    </section>
</main>
@endsection