@extends('layouts.app')

@section('title', 'Edit user')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Edit user</h2>
        <form method="POST" action="/users/{{ $user->id }}">
            @csrf @method('PUT')
            @include('users._form')
            <button class="btn btnPrimary"><x-icon name="check" />Save changes</button>
            <a class="btn" href="/users"><x-icon name="x" />Cancel</a>
        </form>
    </section>
</main>
@endsection
