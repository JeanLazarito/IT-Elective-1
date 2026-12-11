@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Student report</h1></header>

    <section class="panel">
        <form id="reportForm" class="searchForm noPrint" method="GET" action="/reports">
            <div class="searchInputs">
                <select name="course_id">
                    <option value="">All courses</option>
                    @foreach ($courses as $c)
                    <option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->code }}</option>
                    @endforeach
                </select>
                <select name="status">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Student::STATUSES as $st)
                    <option @selected(request('status') == $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn"><x-icon name="file-sparkle" />Generate</button>
            <a id="exportCsv" class="btn" href="/reports/students.csv?{{ http_build_query(request()->only('course_id', 'status')) }}"><x-icon name="file-csv" />Export CSV</a>
            <button type="button" id="printReport" class="btn" onclick="window.print()"><x-icon name="printer" />Print</button>
        </form>

        <p class="muted">Total: {{ $students->count() }} student(s) · Generated {{ now()->format('M j, Y g:i A') }}</p>

        @if ($students->isEmpty())
        <div class="emptyState">No students match these filters.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Student ID</th><th>Full name</th><th>Course</th><th>Year</th><th>Section</th><th>Status</th><th class="noPrint">Grade report</th></tr></thead>
                <tbody>
                    @foreach ($students as $s)
                    <tr>
                        <td>{{ $s->student_id }}</td>
                        <td>{{ $s->full_name }}</td>
                        <td>{{ $s->course->code }}</td>
                        <td>{{ $s->year }}</td>
                        <td>{{ $s->section }}</td>
                        <td>{{ $s->status }}</td>
                        <td class="noPrint"><a class="btn btnSmall" href="/reports/grades/{{ $s->id }}"><x-icon name="chart-combined" />Open</a></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </section>
</main>
@endsection
