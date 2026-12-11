@extends('layouts.app')

@section('title', 'Enrollment')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>Enrollment</h1>
        <p class="muted">Pick a student and a term, tick the subjects, then enroll.</p>
    </header>

    <section class="panel">
        <h2>Enroll a student</h2>
        <form method="POST" action="/enrollments">
            @csrf
            <div class="enrollLayout">
                <div>
                    <fieldset class="step">
                        <legend><b>1</b>Student</legend>
                        <select name="student_id" aria-label="Student" required>
                            <option value="">Choose a student…</option>
                            @foreach ($students as $s)
                            <option value="{{ $s->id }}" @selected(old('student_id') == $s->id)>{{ $s->student_id }} – {{ $s->full_name }}</option>
                            @endforeach
                        </select>
                    </fieldset>

                    <fieldset class="step">
                        <legend><b>2</b>Term</legend>
                        <div class="formGrid">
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
                        </div>
                    </fieldset>
                </div>

                <fieldset class="step">
                    <legend><b>3</b>Subjects</legend>
                    @if ($subjects->isEmpty())
                    <div class="emptyState">No subjects yet. Add some on the Subjects page.</div>
                    @else
                    <div class="subjectList">
                        @foreach ($subjects as $sub)
                        <label class="subjectPick">
                            <input type="checkbox" name="subjects[]" value="{{ $sub->id }}" data-units="{{ $sub->units }}" @checked(in_array($sub->id, old('subjects', [])))>
                            <span><strong>{{ $sub->code }}</strong> {{ $sub->title }}<small>{{ $sub->units }} units{{ $sub->course ? ' · '.$sub->course->code : '' }}</small></span>
                        </label>
                        @endforeach
                    </div>
                    <p class="unitTotal" id="unitTotal">0 subjects · 0 units selected</p>
                    @endif
                </fieldset>
            </div>
            <button class="btn btnPrimary"><x-icon name="check" />Enroll</button>
        </form>
    </section>

    <section class="panel">
        <h2>Enrollment records</h2>
        <form class="searchForm" method="GET" action="/enrollments">
            <div class="searchInputs">
                <select name="student_id" aria-label="Student">
                    <option value="">All students</option>
                    @foreach ($students as $s)
                    <option value="{{ $s->id }}" @selected(request('student_id') == $s->id)>{{ $s->full_name }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn"><x-icon name="filter" />Filter</button>
            <a class="btn" href="/enrollments"><x-icon name="x" />Clear</a>
        </form>

        @if ($enrollments->isEmpty())
        <div class="emptyState">No enrollment records found.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Student</th><th>Subject</th><th>School year</th><th>Term</th>@if (auth()->user()->isAdmin())<th>Actions</th>@endif</tr></thead>
                <tbody>
                    @foreach ($enrollments as $e)
                    <tr>
                        <td>{{ $e->student->full_name }}</td>
                        <td>{{ $e->subject->code }} – {{ $e->subject->title }}</td>
                        <td>{{ $e->school_year }}</td>
                        <td>{{ $e->semester }}</td>
                        @if (auth()->user()->isAdmin())
                        <td>
                            <form method="POST" action="/enrollments/{{ $e->id }}" data-confirm="Remove {{ $e->subject->code }} from {{ $e->student->full_name }}?">
                                @csrf @method('DELETE')
                                <button class="btn btnSmall btnDanger"><x-icon name="trash" />Remove</button>
                            </form>
                        </td>
                        @endif
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $enrollments->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>

<script>
    // Live count of ticked subjects and their units
    function countUnits() {
        const ticked = [...document.querySelectorAll('.subjectPick input:checked')];
        const units = ticked.reduce((sum, box) => sum + Number(box.dataset.units), 0);
        const total = document.getElementById('unitTotal');
        if (total) total.textContent = `${ticked.length} subject(s) · ${units} units selected`;
    }
    document.addEventListener('change', countUnits);
    countUnits();
</script>
@endsection
