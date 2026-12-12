@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Subject management</h1></header>

    <section class="panel">
        <h2>Add subject</h2>
        <form method="POST" action="/subjects">
            @csrf
            @include('subjects._form', ['subject' => null])
            <button class="btn btnPrimary"><x-icon name="check" />Save subject</button>
        </form>
    </section>

    <section class="panel">
        <form class="searchForm" method="GET" action="/subjects">
            <div class="searchInputs">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search code or title">
                <select name="course_id">
                    <option value="">All courses</option>
                    @foreach ($courses as $c)
                    <option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->code }}</option>
                    @endforeach
                </select>
            </div>
            <button class="btn"><x-icon name="search" /><span class="btnText">Search</span></button>
            <a class="btn" href="/subjects"><x-icon name="x" /><span class="btnText">Clear</span></a>
            @include('partials.sort_buttons')
        </form>

        @if ($subjects->isEmpty())
        <div class="emptyState">No subjects found.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Code</th><th>Title</th><th>Units</th><th>Course</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($subjects as $subject)
                    <tr>
                        <td>{{ $subject->code }}</td>
                        <td>{{ $subject->title }}</td>
                        <td>{{ $subject->units }}</td>
                        <td>{{ $subject->course->code ?? 'Any' }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall" href="/subjects/{{ $subject->id }}/edit"><x-icon name="edit" />Edit</a>
                                @if (auth()->user()->isAdmin())
                                <form method="POST" action="/subjects/{{ $subject->id }}" data-confirm="Delete this subject? This cannot be undone.">
                                    @csrf @method('DELETE')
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
        {{ $subjects->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>
@endsection
