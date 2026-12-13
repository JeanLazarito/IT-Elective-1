@extends('layouts.app')

@section('title', 'Students')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>Student management</h1>
        <p class="muted">Signed in as {{ auth()->user()->name }}</p>
    </header>

    <section class="panel">
        <h2>Add student</h2>
        <form id="addStudentForm" method="POST" action="/students" enctype="multipart/form-data">
            @csrf
            @include('students._form', ['student' => null])
            <button id="saveStudent" class="btn btnPrimary"><x-icon name="check" />Save student</button>
        </form>
    </section>

    <section class="panel">
        <form id="searchForm" class="searchForm" method="GET" action="/students" data-autosubmit>
            @include('partials.search_bar', ['placeholder' => 'Search ID, name or course'])
            <select name="status" aria-label="Status">
                <option value="">All statuses</option>
                @foreach (\App\Models\Student::STATUSES as $st)
                <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                @endforeach
            </select>
        </form>

        @if ($students->isEmpty())
        <div class="emptyState">No students found. Add one above to get started.</div>
        @else
                @if (auth()->user()->isAdmin())
        <form method="POST" action="/students/bulk-delete" class="bulkBar" data-bulk data-confirm="Delete the selected students? This cannot be undone." hidden>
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
                        <x-sort-th key="name">Full name</x-sort-th>
                        <x-sort-th key="course">Course</x-sort-th>
                        <x-sort-th key="year">Year &amp; section</x-sort-th>
                        <x-sort-th key="status">Status</x-sort-th>
                        <x-sort-th key="joined">Joined</x-sort-th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                    <tr>
                        <td class="colCheck"><x-row-check :value="$student->id" :label="'Select '.$student->full_name" /></td>
                        <td class="colNum">{{ $students->firstItem() + $loop->index }}</td>
                        <td>{{ $student->student_id }}</td>
                        <td>
                            <span class="nameCell">
                                @if ($student->photo)
                                <img class="avatar" src="{{ asset('storage/'.$student->photo) }}" alt="Photo of {{ $student->full_name }}">
                                @else
                                <span class="avatar avatarBlank" aria-hidden="true">{{ mb_substr($student->first_name ?: $student->full_name, 0, 1) }}</span>
                                @endif
                                <span class="studentName">{{ $student->full_name }}</span>
                            </span>
                        </td>
                        <td title="{{ $student->course->name }}">{{ $student->course->code }}</td>
                        <td class="nowrap">{{ $student->year }}-{{ $student->section }}</td>
                        <td><span class="badge badge{{ str_replace(' ', '', $student->status) }}">{{ $student->status }}</span></td>
                        <td class="nowrap">{{ $student->created_at->format('M. d, Y') }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall btnIcon btnEdit" href="/students/{{ $student->id }}/edit" title="Edit" aria-label="Edit"><x-icon name="edit" /><span class="btnText">Edit</span></a>
                                <a class="btn btnSmall btnIcon btnView" href="/reports/grades/{{ $student->id }}?from=students" title="Grades" aria-label="Grades"><x-icon name="chart-combined" /><span class="btnText">Grades</span></a>
                                @if (auth()->user()->isAdmin())
                                <form method="POST" action="/students/{{ $student->id }}" data-confirm="Delete this student? This cannot be undone.">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btnSmall btnDanger btnIcon" title="Delete" aria-label="Delete"><x-icon name="trash" /><span class="btnText">Delete</span></button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $students->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>
@endsection
