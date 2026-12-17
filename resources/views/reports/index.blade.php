@extends('layouts.app')

@section('title', 'Reports')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Student report</h1></header>

    <section class="panel">
        {{-- Zone 1: filters --}}
        <div class="toolbarRow reportToolbar noPrint">
        <form id="reportForm" class="searchForm" method="GET" action="/reports" data-autosubmit>
            @include('partials.search_bar', ['placeholder' => 'Search student name or ID'])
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
        </form>
            <div class="resultsActions">
                <a id="exportCsv" class="btn btnTool" data-base="/reports/students.csv?{{ http_build_query(request()->only('q', 'course_id', 'status', 'sort', 'dir')) }}" href="/reports/students.csv?{{ http_build_query(request()->only('q', 'course_id', 'status', 'sort', 'dir')) }}"><x-icon name="file-csv" /><span class="btnText">Export CSV</span></a>
                <button type="button" id="printReport" class="btn btnTool" onclick="window.print()"><x-icon name="printer" /><span class="btnText">Print</span></button>
            </div>

            <p class="muted resultsCount">Total: {{ $students->count() }} student(s) | Generated {{ now()->format('M. d, Y g:i A') }}</p>
        </div>

        {{-- Zone 3: table --}}
        @if ($students->isEmpty())
        <div class="emptyState">No students match these filters.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead>
                    <tr>
                        <th class="colCheck noPrint"><x-row-check /></th>
                        <th class="colNum">#</th>
                        <x-sort-th key="student_id">Student ID</x-sort-th>
                        <x-sort-th key="name">Full name</x-sort-th>
                        <th class="noPrint">Grade report</th>
                        <x-sort-th key="course">Course</x-sort-th>
                        <x-sort-th key="year">Year</x-sort-th>
                        <th>Section</th>
                        <x-sort-th key="status">Status</x-sort-th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $s)
                    <tr>
                        <td class="colCheck noPrint"><x-row-check :value="$s->id" :label="'Select '.$s->full_name" /></td>
                        <td class="colNum">{{ $loop->iteration }}</td>
                        <td>{{ $s->student_id }}</td>
                        <td><a href="/reports/grades/{{ $s->id }}">{{ $s->full_name }}</a></td>
                        <td class="noPrint"><a class="btn btnSmall btnView" href="/reports/grades/{{ $s->id }}" aria-label="Open grade report for {{ $s->full_name }}"><x-icon name="chart-combined" /><span>Open</span></a></td>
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
