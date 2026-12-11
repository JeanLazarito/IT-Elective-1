@extends('layouts.app')

@section('title', 'My records')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>My records</h1>
        <p class="muted">Signed in as {{ auth()->user()->name }}</p>
    </header>

    @foreach ($messages as $message)
        <div class="alert alertSuccess">{{ $message }}</div>
    @endforeach

    @if (! $student)
        <div class="emptyState">Your account is not linked to a student record yet. Please contact the registrar.</div>
    @else
        <section class="panel">
            <h2>{{ $student->full_name }}</h2>
            <p class="muted">ID {{ $student->student_id }} · {{ $student->course->code }} · Year {{ $student->year }} · Section {{ $student->section }} · {{ $student->status }}</p>
            <p>General weighted average: <strong>{{ $gpa ? number_format($gpa, 2) : 'Not available yet' }}</strong></p>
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
                        <tr><td colspan="6">No enrolled subjects yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    @endif
</main>
@endsection
