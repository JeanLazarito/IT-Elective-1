@extends('layouts.app')

@section('title', 'Change password')

@section('content')
<main class="appShell centerPage">
    <div class="centerBox">
    <div class="appLogo" aria-hidden="true">
        <img src="{{ asset('favicon.svg') }}" alt="" width="64" height="64">
        <span>SIMS</span>
    </div>
    <section class="panel">
        <h2>Change password</h2>
        <form method="POST" action="/password">
            @csrf
            <label>Current password <span class="req" aria-hidden="true">*</span>
                <div class="pwWrap">
                    <input type="password" name="current_password" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <label>New password (at least 8 characters) <span class="req" aria-hidden="true">*</span>
                <div class="pwWrap">
                    <input type="password" name="password" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <label>Confirm new password <span class="req" aria-hidden="true">*</span>
                <div class="pwWrap">
                    <input type="password" name="password_confirmation" required>
                    <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
                </div>
            </label>
            <button class="btn btnPrimary"><x-icon name="check" />Save password</button>
        </form>
    </section>
    </div>
</main>
@endsection
