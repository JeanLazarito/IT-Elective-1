@extends('layouts.app')

@section('title', 'Edit course')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Edit course</h2>
        <form method="POST" action="/courses/{{ $course->id }}">
            @csrf @method('PUT')
            @include('courses._form')
            <button class="btn btnPrimary"><x-icon name="check" />Save changes</button>
            <a class="btn" href="/courses"><x-icon name="x" />Cancel</a>
        </form>
    </section>
</main>
@endsection
