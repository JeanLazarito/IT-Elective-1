@extends('layouts.app')

@section('title', 'Register')

@section('content')
<main class="authPage">
    <section class="panel authBox">
        <h1>Student registration</h1>
        <p class="muted">Use the Student ID given by the registrar.</p>
        <form method="POST" action="/register">
            @csrf
            <label>Student ID <span class="req" aria-hidden="true">*</span>
                <input type="text" name="student_id" value="{{ old('student_id') }}" inputmode="numeric" required>
            </label>
            <label>Full name <span class="req" aria-hidden="true">*</span>
                <input type="text" name="name" value="{{ old('name') }}" maxlength="100" required>
            </label>
            <label>Email <span class="req" aria-hidden="true">*</span>
                <input type="email" name="email" value="{{ old('email') }}" required>
            </label>
            <label>Password (at least 8 characters) <span class="req" aria-hidden="true">*</span>
                <div class="pwWrap">
                    <input type="password" name="password" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <label>Confirm password <span class="req" aria-hidden="true">*</span>
                <div class="pwWrap">
                    <input type="password" name="password_confirmation" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <button class="btn btnPrimary btnWide">Create account</button>
        </form>
        <p class="switchText">Already registered? <a href="/login">Log in</a></p>
    </section>
</main>
@endsection
