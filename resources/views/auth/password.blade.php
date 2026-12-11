@extends('layouts.app')

@section('title', 'Change password')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Change password</h2>
        <form method="POST" action="/password">
            @csrf
            <label>Current password
                <input type="password" name="current_password" required>
            </label>
            <label>New password (at least 8 characters)
                <input type="password" name="password" required>
            </label>
            <label>Confirm new password
                <input type="password" name="password_confirmation" required>
            </label>
            <button class="btn btnPrimary"><x-icon name="check" />Save password</button>
        </form>
    </section>
</main>
@endsection
