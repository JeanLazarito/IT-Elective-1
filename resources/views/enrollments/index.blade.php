@extends('layouts.app')

@section('title', 'Enrollment')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Enrollment</h1></header>

    <section class="panel">
        <h2>Enroll a student</h2>
        <form method="POST" action="/enrollments">
            @csrf
            <div class="formGrid">
                <label class="fieldWide">Student
                    <select name="student_id" required>
                        <option value="">Choose a student…</option>
                        @foreach ($students as $s)
                        <option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->student_id }} – {{ $s->full_name }}</option>
                        @endforeach
                    </select>
                </label>
                <label>School year
                    <input type="text" name="school_year" value="{{ old('school_year', '2026-2027') }}" pattern="\d{4}-\d{4}" placeholder="2026-2027" required>
                </label>
                <label>Semester
                    <select name="semester" required>
                        @foreach (['1st', '2nd', 'Summer'] as $sem)
                        <option @selected(old('semester') == $sem)>{{ $sem }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="fieldWide">Subjects (hold Ctrl or Cmd to pick several)
                    <select name="subjects[]" multiple size="6" required>
                        @foreach ($subjects as $sub)
                        <option value="{{ $sub->id }}">{{ $sub->code }} – {{ $sub->title }} ({{ $sub->units }} units)</option>
                        @endforeach
                    </select>
                </label>
            </div>
            <button class="btn btnPrimary">Enroll</button>
        </form>
    </section>

    <section class="panel">
        <form class="searchForm" method="GET" action="/enrollments">
            <div class="searchInputs">
                <select name="student_id">
                    <option value="">All students</option>
                    @foreach ($students as $s)
                    <option value="{{ $s->id }}" @selected(request('student_id') == $s->id)>{{ $s->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn">Filter</button>
            <a class="btn" href="/enrollments">Clear</a>
        </form>

        @if ($enrollments->isEmpty())
        <div class="emptyState">No enrollment records found.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Student</th><th>Subject</th><th>School year</th><th>Term</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($enrollments as $e)
                    <tr>
                        <td>{{ $e->student->full_name }}</td>
                        <td>{{ $e->subject->code }} – {{ $e->subject->title }}</td>
                        <td>{{ $e->school_year }}</td>
                        <td>{{ $e->semester }}</td>
                        <td>
                            @if (auth()->user()->isAdmin())
                            <form method="POST" action="/enrollments/{{ $e->id }}" onsubmit="return confirm('Remove this enrollment?')">
                                @csrf @method('DELETE')
                                <button class="btn btnSmall btnDanger">Remove</button>
                            </form>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $enrollments->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>
@endsection
