@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>Course management</h1></header>

    <section class="panel">
        <h2>Add course</h2>
        <form method="POST" action="/courses">
            @csrf
            @include('courses._form', ['course' => null])
            <button class="btn btnPrimary"><x-icon name="check" />Save course</button>
        </form>
    </section>

    <section class="panel">
        @if ($courses->isEmpty())
        <div class="emptyState">No courses yet.</div>
        @else
                @if (auth()->user()->isAdmin())
        <form method="POST" action="/courses/bulk-delete" class="bulkBar" data-bulk data-confirm="Delete the selected courses? Courses that still have students are skipped." hidden>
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
                        <x-sort-th key="name">Name</x-sort-th>
                        <x-sort-th key="students">Students / capacity</x-sort-th>
                        <th>Subjects</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($courses as $course)
                    <tr>
                        <td class="colCheck"><x-row-check :value="$course->id" :label="'Select '.$course->code" /></td>
                        <td class="colNum">{{ $courses->firstItem() + $loop->index }}</td>
                        <td>{{ $course->code }}</td>
                        <td>{{ $course->name }}</td>
                        <td>
                            <span @class(['capacity', 'capacityFull' => $course->students_count >= $course->capacity])>{{ $course->students_count }} / {{ $course->capacity }}</span>
                        </td>
                        <td>{{ $course->subjects_count }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall btnIcon btnEdit" href="/courses/{{ $course->id }}/edit" title="Edit" aria-label="Edit"><x-icon name="edit" /><span class="btnText">Edit</span></a>
                                @if (auth()->user()->isAdmin())
                                <form method="POST" action="/courses/{{ $course->id }}" data-confirm="Delete this course? This cannot be undone.">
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
        {{ $courses->links('pagination::bootstrap-4') }}
        @endif
    </section>
</main>
@endsection
