@extends('layouts.app')

@section('title', 'Enrollment')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>Enrollment</h1>
        <p class="muted">Search for a student, choose the term, tick the subjects, then enroll.</p>
    </header>

    @php $picked = $students->firstWhere('id', old('student_id')); @endphp
    <section class="panel">
        <h2>Enroll a student</h2>
        <form method="POST" action="/enrollments" id="enrollForm">
            @csrf
            <div class="enrollLayout">
                <div>
                    <fieldset class="step">
                        <legend><b>1</b>Student</legend>
                        <input type="search" id="studentSearch" list="studentOptions" autocomplete="off"
                               placeholder="Type a student ID or name" aria-label="Student"
                               value="{{ $picked ? $picked->student_id.' – '.$picked->full_name : '' }}" required>
                        <datalist id="studentOptions">
                            @foreach ($students as $s)
                            <option value="{{ $s->student_id }} – {{ $s->full_name }}" data-id="{{ $s->id }}"></option>
                            @endforeach
                        </datalist>
                        <input type="hidden" name="student_id" id="studentId" value="{{ old('student_id') }}">
                    </fieldset>

                    <fieldset class="step">
                        <legend><b>2</b>Term</legend>
                        <div class="formGrid">
                            <label>School year
                                <input type="text" name="school_year" value="{{ old('school_year', '2026-2027') }}" pattern="\d{4}-\d{4}" placeholder="2026-2027" required>
                            </label>
                            <label>Semester
                                <select name="semester" required>
                                    <option value="" disabled hidden @selected(old('semester', '') === '')>Choose a semester…</option>
                                    @foreach (['1st', '2nd', 'Summer'] as $sem)
                                    <option value="{{ $sem }}" @selected(old('semester') == $sem)>{{ $sem }}</option>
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
                    <div class="subjectGroups">
                        @foreach ($subjects->groupBy(fn ($sub) => $sub->course?->code ?? 'Any') as $code => $group)
                        <div class="courseGroup">
                            <p class="courseGroupHead">{{ $code === 'Any' ? 'Any course' : $code.' · '.$group->first()->course->name }}</p>
                            <div class="subjectList">
                                @foreach ($group as $sub)
                                <label class="subjectPick">
                                    <input type="checkbox" name="subjects[]" value="{{ $sub->id }}" data-units="{{ $sub->units }}" @checked(in_array($sub->id, old('subjects', [])))>
                                    <span><strong>{{ $sub->code }}</strong> {{ $sub->title }}<small>{{ $sub->units }} units</small></span>
                                </label>
                                @endforeach
                            </div>
                        </div>
                        @endforeach
                    </div>
                    <p class="unitTotal" id="unitTotal">0 subjects · 0 units selected</p>
                    @endif
                </fieldset>
            </div>
            <button class="btn btnPrimary"><x-icon name="check" /><span class="btnText">Enroll</span></button>
        </form>
    </section>

    <section class="panel">
        <h2>Enrollment records</h2>
        <form class="searchForm" method="GET" action="/enrollments">
            <div class="searchInputs">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search student name or ID" aria-label="Search">
            </div>
            <button class="btn"><x-icon name="search" /><span class="btnText">Search</span></button>
            <a class="btn" href="/enrollments"><x-icon name="x" /><span class="btnText">Clear</span></a>
            @include('partials.sort_buttons')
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
                                <button class="btn btnSmall btnDanger"><x-icon name="trash" /><span class="btnText">Remove</span></button>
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
    // Count ticked subjects and units
    function countUnits() {
        const ticked = [...document.querySelectorAll('.subjectPick input:checked')];
        const units = ticked.reduce((sum, box) => sum + Number(box.dataset.units), 0);
        const total = document.getElementById('unitTotal');
        if (total) total.textContent = `${ticked.length} subject(s) · ${units} units selected`;
    }
    document.addEventListener('change', countUnits);
    countUnits();

    // The student search fills the hidden student_id only when the text matches a listed student
    const studentSearch = document.getElementById('studentSearch');
    const studentId = document.getElementById('studentId');
    function syncStudent() {
        const match = [...document.querySelectorAll('#studentOptions option')].find((o) => o.value === studentSearch.value);
        studentId.value = match ? match.dataset.id : '';
        studentSearch.setCustomValidity(!studentSearch.value || match ? '' : 'Choose a student from the list.');
    }
    studentSearch.addEventListener('input', syncStudent);
    syncStudent();
</script>
@endsection
