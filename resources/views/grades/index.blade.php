@extends('layouts.app')

@section('title', 'Grades')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>Grades</h1>
        <p class="muted">Enter a grade from 1.00 (highest) to 5.00. 3.00 and below is passing.</p>
    </header>

    <section class="panel">
        <form class="searchForm" method="GET" action="/grades">
            <div class="searchInputs">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search student name or ID">
                <select name="subject_id">
                    <option value="">All subjects</option>
                    @foreach ($subjects as $sub)
                    <option value="{{ $sub->id }}" @selected(request('subject_id') == $sub->id)>{{ $sub->code }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn"><x-icon name="search" /><span class="btnText">Search</span></button>
            <a class="btn" href="/grades"><x-icon name="x" /><span class="btnText">Clear</span></a>
            @include('partials.sort_buttons')
        </form>

        @if ($enrollments->isEmpty())
        <div class="emptyState">No records found.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Student</th><th>Subject</th><th>Term</th><th>Grade</th><th>Remarks</th></tr></thead>
                <tbody>
                    @foreach ($enrollments as $e)
                    <tr>
                        <td>{{ $e->student->full_name }}</td>
                        <td>{{ $e->subject->code }}</td>
                        <td>{{ $e->school_year }} {{ $e->semester }}</td>
                        <td>
                            <form class="inlineForm" method="POST" action="/grades/{{ $e->id }}">
                                @csrf @method('PUT')
                                <input class="gradeInput" type="number" name="grade" step="0.25" min="1" max="5" value="{{ $e->grade }}">
                                <button class="btn btnSmall"><x-icon name="check" />Save</button>
                            </form>
                        </td>
                        <td>{{ $e->remarks }}</td>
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
