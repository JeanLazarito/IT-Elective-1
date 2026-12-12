@extends('layouts.app')

@section('title', 'Change password')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Change password</h2>
        <form method="POST" action="/password">
            @csrf
            <label>Current password
                <div class="pwWrap">
                    <input type="password" name="current_password" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <label>New password (at least 8 characters)
                <div class="pwWrap">
                    <input type="password" name="password" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <label>Confirm new password
                <div class="pwWrap">
                    <input type="password" name="password_confirmation" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <button class="btn btnPrimary"><x-icon name="check" />Save password</button>
        </form>
    </section>
</main>
@endsection
