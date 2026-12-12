@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Student report</h1></header>

    <section class="panel">
        {{-- Zone 1: filters --}}
        <form id="reportForm" class="searchForm noPrint" method="GET" action="/reports" data-autosubmit>
            <div class="searchInputs">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or ID" aria-label="Search">
                <select name="course_id" aria-label="Course">
                    <option value="">All courses</option>
                    @foreach ($courses as $c)
                    <option value="{{ $c->id }}" @selected((string) request('course_id') === (string) $c->id)>{{ $c->code }}</option>
                    @endforeach
                </select>
                <select name="status" aria-label="Status">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Student::STATUSES as $st)
                    <option value="{{ $st }}" @selected(request('status') == $st)>{{ $st }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn"><x-icon name="search" /><span class="btnText">Search</span></button>
            <a class="btn" href="/reports"><x-icon name="x" /><span class="btnText">Clear</span></a>
        </form>

        {{-- Zone 2: results and actions --}}
        <div class="resultsBar noPrint">
            <p class="muted">Total: {{ $students->count() }} student(s) · Generated {{ now()->format('M j, Y g:i A') }}</p>
            <div class="resultsActions">
                @include('partials.sort_buttons', ['formId' => 'reportForm'])
                <a id="exportCsv" class="btn" href="/reports/students.csv?{{ http_build_query(request()->only('q', 'course_id', 'status', 'sort')) }}"><x-icon name="file-csv" /><span class="btnText">Export CSV</span></a>
                <button type="button" id="printReport" class="btn" onclick="window.print()"><x-icon name="printer" /><span class="btnText">Print</span></button>
            </div>
        </div>

        {{-- Zone 3: table --}}
        @if ($students->isEmpty())
        <div class="emptyState">No students match these filters.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Student ID</th><th>Full name</th><th>Grade report</th><th>Course</th><th>Year</th><th>Section</th><th>Status</th></tr></thead>
                <tbody>
                    @foreach ($students as $s)
                    <tr>
                        <td>{{ $s->student_id }}</td>
                        <td><a href="/reports/grades/{{ $s->id }}">{{ $s->full_name }}</a></td>
                        <td><a class="btn btnSmall" href="/reports/grades/{{ $s->id }}" aria-label="Open grade report for {{ $s->full_name }}"><x-icon name="chart-combined" /><span>Open</span></a></td>
                        <td>{{ $s->course->code }}</td>
                        <td>{{ $s->year }}</td>
                        <td>{{ $s->section }}</td>
                        <td>{{ $s->status }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </section>
</main>
@endsection
