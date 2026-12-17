@extends('layouts.app')

@section('title', 'Grades')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>Grades</h1>
        <p class="muted">Enter a grade from 1.00 (highest) to 5.00. 3.00 and below is passing.</p>
    </header>

    <section class="panel">
        <form class="searchForm" method="GET" action="/grades" data-autosubmit>
            @include('partials.search_bar', ['placeholder' => 'Search student name or ID'])
            <select name="subject_id" aria-label="Subject">
                <option value="">All subjects</option>
                @foreach ($subjects as $sub)
                <option value="{{ $sub->id }}" @selected(request('subject_id') == $sub->id)>{{ $sub->code }}</option>
                @endforeach
            </select>
        </form>

        @if ($enrollments->isEmpty())
        <div class="emptyState">No records found.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead>
                    <tr>
                        <th class="colCheck"><x-row-check /></th>
                        <th class="colNum">#</th>
                        <x-sort-th key="student_id">Student ID</x-sort-th>
                        <x-sort-th key="student">Student</x-sort-th>
                        <x-sort-th key="subject">Subject</x-sort-th>
                        <th>Term</th>
                        <x-sort-th key="grade">Grade</x-sort-th>
                        <th>Remarks</th>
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
                        <td>{{ $e->school_year }} | {{ $e->semester }}</td>
                        <td>
                            <form class="inlineForm" method="POST" action="/grades/{{ $e->id }}">
                                @csrf @method('PUT')
                                <input class="gradeInput" type="number" name="grade" step="0.25" min="1" max="5" value="{{ $e->grade }}">
                                <button class="btn btnSmall btnCreate"><x-icon name="check" />Save</button>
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
