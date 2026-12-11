@extends('layouts.app')

@section('title', 'Edit subject')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Edit subject</h2>
        <form method="POST" action="/subjects/{{ $subject->id }}">
            @csrf @method('PUT')
            @include('subjects._form')
            <button class="btn btnPrimary"><x-icon name="check" />Save changes</button>
            <a class="btn" href="/subjects"><x-icon name="x" />Cancel</a>
        </form>
    </section>
</main>
@endsection
