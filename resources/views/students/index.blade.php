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
        <form id="searchForm" class="searchForm" method="GET" action="/students">
            <div class="searchInputs">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search ID, name or course">
                <select name="status">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Student::STATUSES as $st)
                    <option @selected(request('status') == $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <select name="sort">
                <option value="">Newest first</option>
                <option value="az" @selected(request('sort') == 'az')>Name A–Z</option>
                <option value="za" @selected(request('sort') == 'za')>Name Z–A</option>
            </select>
            <button class="btn"><x-icon name="search" />Search</button>
            <a class="btn" href="/students"><x-icon name="x" />Clear</a>
        </form>

        @if ($students->isEmpty())
        <div class="emptyState">No students found. Add one above to get started.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead>
                    <tr>
                        <th>Photo</th>
                        <th>Student ID</th>
                        <th>Full name</th>
                        <th>Course</th>
                        <th>Year</th>
                        <th>Section</th>
                        <th>Status</th>
                        <th>Added</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                    <tr>
                        <td>
                            @if ($student->photo)
                            <img class="avatar" src="{{ asset('storage/'.$student->photo) }}" alt="Photo of {{ $student->full_name }}">
                            @endif
                        </td>
                        <td>{{ $student->student_id }}</td>
                        <td>{{ $student->full_name }}</td>
                        <td title="{{ $student->course->name }}">{{ $student->course->code }}</td>
                        <td>Year {{ $student->year }}</td>
                        <td>{{ $student->section }}</td>
                        <td><span class="badge badge{{ str_replace(' ', '', $student->status) }}">{{ $student->status }}</span></td>
                        <td>{{ $student->created_at->format('M j, Y') }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall" href="/students/{{ $student->id }}/edit"><x-icon name="edit" />Edit</a>
                                <a class="btn btnSmall" href="/reports/grades/{{ $student->id }}"><x-icon name="chart-combined" />Grades</a>
                                @if (auth()->user()->isAdmin())
                                <form method="POST" action="/students/{{ $student->id }}" data-confirm="Delete this student? This cannot be undone.">
                                    @csrf
                                    @method('DELETE')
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
        {{ $students->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>
@endsection
