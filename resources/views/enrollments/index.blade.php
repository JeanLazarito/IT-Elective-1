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
                <fieldset class="step enrollStudent">
                    <legend><b>1</b>Student <span class="req" aria-hidden="true">*</span></legend>
                    <input type="text" id="studentSearch" list="studentOptions" autocomplete="off"
                           placeholder="Type a student ID or name" aria-label="Student"
                           value="{{ $picked ? $picked->student_id.' – '.$picked->full_name : '' }}" required>
                    <datalist id="studentOptions">
                        @foreach ($students as $s)
                        <option value="{{ $s->student_id }} – {{ $s->full_name }}" data-id="{{ $s->id }}" data-course="{{ $s->course_id }}"></option>
                        @endforeach
                    </datalist>
                    <input type="hidden" name="student_id" id="studentId" value="{{ old('student_id') }}">
                </fieldset>

                <fieldset class="step enrollTerm">
                    <legend><b>2</b>Term</legend>
                    <div class="formGrid">
                        <label>School year <span class="req" aria-hidden="true">*</span>
                            <input type="text" name="school_year" value="{{ old('school_year', '2026-2027') }}" pattern="\d{4}-\d{4}" placeholder="2026-2027" required>
                        </label>
                        <label>Semester <span class="req" aria-hidden="true">*</span>
                            <select name="semester" required>
                                <option value="" disabled hidden @selected(old('semester', '') === '')>Choose a semester…</option>
                                @foreach (['1st', '2nd', 'Summer'] as $sem)
                                <option value="{{ $sem }}" @selected(old('semester') == $sem)>{{ $sem }}</option>
                                @endforeach
                            </select>
                        </label>
                    </div>
                </fieldset>

                <fieldset class="step enrollSubjects">
                    <legend><b>3</b>Subjects <span class="req" aria-hidden="true">*</span></legend>
                    @if ($subjects->isEmpty())
                    <div class="emptyState">No subjects yet. Add some on the Subjects page.</div>
                    @else
                    <label class="subjectFilter">
                        <select id="subjectFilter" aria-label="Show subjects for">
                            <option value="" data-placeholder hidden>Show subjects for</option>
                            <option value="all">All courses</option>
                            @foreach ($courses as $c)
                            <option value="{{ $c->id }}">{{ $c->code }} – {{ $c->name }}</option>
                            @endforeach
                        </select>
                    </label>
                    <div class="subjectList">
                        @foreach ($subjects as $sub)
                        <label class="subjectPick" data-course="{{ $sub->course_id }}">
                            <input class="visuallyHidden" type="checkbox" name="subjects[]" value="{{ $sub->id }}" data-units="{{ $sub->units }}" @checked(in_array($sub->id, old('subjects', [])))>
                            <span class="boxOff"><x-icon name="square" /></span><span class="boxOn"><x-icon name="check-square" /></span>
                            <span><strong>{{ $sub->code }}</strong> {{ $sub->title }}<small>{{ $sub->units }} units · {{ $sub->course?->code ?? 'No course' }}</small></span>
                        </label>
                        @endforeach
                    </div>
                    <div class="emptyState" id="noSubjects" hidden>No subjects for this course yet.</div>
                    @endif
                </fieldset>

                {{-- Enroll button and the unit summary sit at the bottom: left column on wide screens, last on small ones --}}
                <div class="enrollSubmit">
                    <button class="btn btnPrimary"><x-icon name="check" /><span class="btnText">Enroll</span></button>
                    <p class="unitTotal" id="unitTotal">0 subject(s) | 0 units selected</p>
                </div>
            </div>
        </form>
    </section>

    <section class="panel">
        <h2>Enrollment records</h2>
        <form class="searchForm" method="GET" action="/enrollments">
            @include('partials.search_bar', ['placeholder' => 'Search student name or ID'])
        </form>

        @if ($enrollments->isEmpty())
        <div class="emptyState">No enrollment records found.</div>
        @else
        @if (auth()->user()->isAdmin())
        <form method="POST" action="/enrollments/bulk-delete" class="bulkBar" data-bulk data-confirm="Remove the selected enrollments?" hidden>
            @csrf
            <span class="bulkCount" aria-live="polite"></span>
            <button class="btn btnDanger bulkDelete"><x-icon name="trash" />Delete selected</button>
        </form>
        @endif
        <div class="tableWrap">
            <table class="dataTable">
                <thead>
                    <tr>
                        <th class="colCheck"><x-row-check /></th>
                        <th class="colNum">#</th>
                        <x-sort-th key="student_id">Student ID</x-sort-th>
                        <x-sort-th key="student">Student</x-sort-th>
                        <x-sort-th key="subject">Subject</x-sort-th>
                        <x-sort-th key="school_year">School year</x-sort-th>
                        <th>Term</th>
                        @if (auth()->user()->isAdmin())<th>Actions</th>@endif
                    </tr>
                </thead>
                <tbody>
                    @foreach ($enrollments as $e)
                    <tr>
                        <td class="colCheck"><x-row-check :value="$e->id" :label="'Select '.$e->student->full_name.' '.$e->subject->code" /></td>
                        <td class="colNum">{{ $enrollments->firstItem() + $loop->index }}</td>
                        <td>{{ $e->student->student_id }}</td>
                        <td>{{ $e->student->full_name }}</td>
                        <td>{{ $e->subject->code }} – {{ $e->subject->title }}</td>
                        <td>{{ $e->school_year }}</td>
                        <td>{{ $e->semester }}</td>
                        @if (auth()->user()->isAdmin())
                        <td>
                            <div class="rowActions">
                                <form method="POST" action="/enrollments/{{ $e->id }}" data-confirm="Remove {{ $e->subject->code }} from {{ $e->student->full_name }}?">
                                    @csrf @method('DELETE')
                                    <button class="btn btnSmall btnDanger btnIcon" title="Remove" aria-label="Remove"><x-icon name="trash" /><span class="btnText">Remove</span></button>
                                </form>
                            </div>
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
        if (total) total.textContent = `${ticked.length} subject(s) | ${units} units selected`;
    }
    document.addEventListener('change', countUnits);
    countUnits();

    // "Show subjects for": blank or "All courses" shows every subject; a course shows only its own
    const subjectFilter = document.getElementById('subjectFilter');
    function filterSubjects() {
        if (!subjectFilter) return;
        const choice = subjectFilter.value;
        let shown = 0;
        document.querySelectorAll('.subjectPick').forEach((pick) => {
            const show = choice === '' || choice === 'all' || pick.dataset.course === choice;
            pick.hidden = !show;
            if (show) shown++;
        });
        document.getElementById('noSubjects').hidden = shown > 0;
    }
    subjectFilter?.addEventListener('change', filterSubjects);

    // The student search fills the hidden student_id only when the text matches a listed student,
    // and switches the subject list to that student's course
    const studentSearch = document.getElementById('studentSearch');
    const studentId = document.getElementById('studentId');
    function syncStudent() {
        const match = [...document.querySelectorAll('#studentOptions option')].find((o) => o.value === studentSearch.value);
        studentId.value = match ? match.dataset.id : '';
        studentSearch.setCustomValidity(!studentSearch.value || match ? '' : 'Choose a student from the list.');
        if (match && subjectFilter && subjectFilter.querySelector(`option[value="${match.dataset.course}"]`)) {
            subjectFilter.value = match.dataset.course;
            filterSubjects();
        }
    }
    studentSearch.addEventListener('input', syncStudent);
    syncStudent();
    filterSubjects();
</script>
@endsection
