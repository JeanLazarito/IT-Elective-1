@extends('layouts.app')

@section('title', 'Edit student')

@section('content')
<main class="appShell narrow">
    <section class="panel">
        <h2>Edit student</h2>
        <form method="POST" action="/students/{{ $student->id }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('students._form')
            <button class="btn btnPrimary"><x-icon name="check" />Save changes</button>
            <a class="btn" href="/students"><x-icon name="x" />Cancel</a>
        </form>
    </section>
</main>
@endsection
