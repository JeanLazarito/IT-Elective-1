@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Course management</h1></header>

    <section class="panel">
        <h2>Add course</h2>
        <form method="POST" action="/courses">
            @csrf
            @include('courses._form', ['course' => null])
            <button class="btn btnPrimary"><x-icon name="check" />Save course</button>
        </form>
    </section>

    <section class="panel">
        @if ($courses->isEmpty())
        <div class="emptyState">No courses yet.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Code</th><th>Name</th><th>Students</th><th>Subjects</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($courses as $course)
                    <tr>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td>{{ $course->students_count }}</td>
                        <td>{{ $course->subjects_count }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall" href="/courses/{{ $course->id }}/edit"><x-icon name="edit" />Edit</a>
                                @if (auth()->user()->isAdmin())
                                <form method="POST" action="/courses/{{ $course->id }}" data-confirm="Delete this course? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button class="btn btnSmall btnDanger"><x-icon name="trash" />Delete</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $courses->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>
@endsection
