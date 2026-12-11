@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>Dashboard</h1>
        <p class="muted">Signed in as {{ auth()->user()->name }} ({{ auth()->user()->role }})</p>
    </header>

    <div class="statGrid">
        @foreach ($stats as $label => $value)
        <div class="stat">
            <div class="statValue">{{ $value }}</div>
            <div class="muted">{{ $label }}</div>
        </div>
        @endforeach
    </div>

    <div class="twoCol">
        <section class="panel">
            <h2>Students per course</h2>
            <div class="tableWrap">
                <table class="dataTable">
                    <thead><tr><th>Course</th><th>Students</th></tr></thead>
                    <tbody>
                        @foreach ($byCourse as $row)
                        <tr><td>{{ $row->code }} – {{ $row->name }}</td><td>{{ $row->total }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <h2>Recently added students</h2>
            @forelse ($recent as $s)
                <p class="listLine">{{ $s->full_name }} <span class="muted">({{ $s->course->code }}, added {{ $s->created_at->format('M j, Y') }})</span></p>
            @empty
                <div class="emptyState">No students yet.</div>
            @endforelse
        </section>
    </div>
</main>
@endsection
