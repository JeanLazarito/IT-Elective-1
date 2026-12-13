@extends('layouts.app')

@section('title', 'Grade report')

@section('content')
<main class="appShell">
    <section class="panel">
        <h2>Grade report</h2>
        <p><strong>{{ $student->full_name }}</strong> | ID {{ $student->student_id }}<br>
            {{ $student->course->code }} – {{ $student->course->name }} | Year {{ $student->year }} | Section {{ $student->section }}</p>

        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>School year</th><th>Term</th><th>Subject</th><th>Units</th><th>Grade</th><th>Remarks</th></tr></thead>
                <tbody>
                    @forelse ($student->enrollments as $e)
                    <tr>
                        <td>{{ $e->school_year }}</td>
                        <td>{{ $e->semester }}</td>
                        <td>{{ $e->subject->code }} – {{ $e->subject->title }}</td>
                        <td>{{ $e->subject->units }}</td>
                        <td>{{ $e->grade !== null ? number_format($e->grade, 2) : '–' }}</td>
                        <td>{{ $e->remarks }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="6">No enrolled subjects.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <p>General weighted average: <strong>{{ $gpa ? number_format($gpa, 2) : 'Not available' }}</strong></p>

        <div class="noPrint">
            <button type="button" class="btn btnPrimary" onclick="window.print()"><x-icon name="printer" />Print</button>
            <a class="btn" href="{{ request('from') === 'students' ? '/students' : '/reports' }}"><x-icon name="x" />Back</a>
        </div>
    </section>
</main>
@endsection
