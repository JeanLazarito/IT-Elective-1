@extends('layouts.app')

@section('title', 'Edit subject')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Edit subject</h2>
        <form method="POST" action="/subjects/{{ $subject->id }}">
            @csrf @method('PUT')
            @include('subjects._form')
            <button class="btn btnPrimary">Save changes</button>
            <a class="btn" href="/subjects">Cancel</a>
        </form>
    </section>
</main>
@endsection
