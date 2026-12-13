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
        <form class="searchForm" method="GET" action="/subjects" data-autosubmit>
            @include('partials.search_bar', ['placeholder' => 'Search code or title'])
            <select name="course_id" aria-label="Course">
                <option value="">All courses</option>
                @foreach ($courses as $c)
                <option value="{{ $c->id }}" @selected(request('course_id') == $c->id)>{{ $c->code }}</option>
                @endforeach
            </select>
        </form>

        @if ($subjects->isEmpty())
        <div class="emptyState">No subjects found.</div>
        @else
                @if (auth()->user()->isAdmin())
        <form method="POST" action="/subjects/bulk-delete" class="bulkBar" data-bulk data-confirm="Delete the selected subjects? This cannot be undone." hidden>
            @csrf
            <span class="bulkCount" aria-live="polite"></span>
            <button class="btn btnDanger bulkDelete"><x-icon name="trash" />Delete selected</button>
        </form>
        @endif
        <div class="tableWrap">
            <table class="dataTable">
                <thead>
                    <tr>
                        <th class="colCheck"><x-row-check /></th>
                        <th class="colNum">#</th>
                        <x-sort-th key="code">Code</x-sort-th>
                        <x-sort-th key="title">Title</x-sort-th>
                        <x-sort-th key="units">Units</x-sort-th>
                        <x-sort-th key="course">Course</x-sort-th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($subjects as $subject)
                    <tr>
                        <td class="colCheck"><x-row-check :value="$subject->id" :label="'Select '.$subject->code" /></td>
                        <td class="colNum">{{ $subjects->firstItem() + $loop->index }}</td>
                        <td>{{ $subject->code }}</td>
                        <td>{{ $subject->title }}</td>
                        <td>{{ $subject->units }}</td>
                        <td>{{ $subject->course->code ?? 'Any' }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall btnIcon btnEdit" href="/subjects/{{ $subject->id }}/edit" title="Edit" aria-label="Edit"><x-icon name="edit" /><span class="btnText">Edit</span></a>
                                @if (auth()->user()->isAdmin())
                                <form method="POST" action="/subjects/{{ $subject->id }}" data-confirm="Delete this subject? This cannot be undone.">
                                    @csrf @method('DELETE')
                                    <button class="btn btnSmall btnDanger btnIcon" title="Delete" aria-label="Delete"><x-icon name="trash" /><span class="btnText">Delete</span></button>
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
