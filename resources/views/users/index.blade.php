@extends('layouts.app')

@section('title', 'Users')

@section('content')
<main class="appShell">
    <header class="pageHead">
        <h1>User accounts</h1>
        <p class="muted">Admins, staff and students are listed separately.</p>
    </header>

    <section class="panel">
        <h2>Add user</h2>
        <form method="POST" action="/users">
            @csrf
            @include('users._form', ['user' => null])
            <button class="btn btnPrimary"><x-icon name="check" />Create user</button>
        </form>
    </section>

    <div class="toolbarRow">
    <form class="searchForm" method="GET" action="/users">
        @include('partials.search_bar', ['placeholder' => 'Search name or email'])
        @if ($only)<input type="hidden" name="group" value="{{ $only }}">@endif
    </form>

    {{-- Pills show one group at a time; "All" shows every group --}}
    <nav class="roleTabs" aria-label="Account groups">
        <a href="{{ request()->fullUrlWithQuery(['group' => null, 'admin_page' => null, 'staff_page' => null, 'student_page' => null]) }}"
            @class(['active' => ! $only]) @if (! $only) aria-current="page" @endif>All ({{ array_sum($counts) }})</a>
        @foreach (\App\Http\Controllers\UserController::GROUPS as $role => $label)
        <a href="{{ request()->fullUrlWithQuery(['group' => $role, 'admin_page' => null, 'staff_page' => null, 'student_page' => null]) }}"
            @class(['active' => $only === $role]) @if ($only === $role) aria-current="page" @endif>{{ $label }} ({{ $counts[$role] }})</a>
        @endforeach
    </nav>
    </div>

    @foreach ($groups as $role => $group)
    <section class="panel" id="{{ $role }}s">
        <h2>{{ $group['label'] }}</h2>
        @if ($group['users']->isEmpty())
        <div class="emptyState">No {{ strtolower($group['label']) }} found.</div>
        @else
                @if (auth()->user()->isAdmin())
        <form method="POST" action="/users/bulk-delete" class="bulkBar" data-bulk data-confirm="Delete the selected accounts? This cannot be undone." hidden>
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
                        <x-sort-th key="name">Name</x-sort-th>
                        <th>Email</th>
                        @if ($role === 'student')
                        <x-sort-th key="course">Course</x-sort-th>
                        @else
                        <x-sort-th key="designation">Designation</x-sort-th>
                        @endif
                        <th>Role</th>
                        <x-sort-th key="joined">Joined</x-sort-th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($group['users'] as $u)
                    <tr>
                        <td class="colCheck"><x-row-check :value="$u->id" :label="'Select '.$u->name" /></td>
                        <td class="colNum">{{ $group['users']->firstItem() + $loop->index }}</td>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        @if ($role === 'student')
                        <td title="{{ $u->student?->course?->name }}">{{ $u->student?->course?->code ?? 'Not linked' }}</td>
                        @else
                        <td>{{ $u->designation ?? '–' }}</td>
                        @endif
                        <td><span class="badge badge{{ $u->role }}">{{ $u->role }}</span></td>
                        <td class="nowrap">{{ $u->created_at?->format('M. d, Y') }}</td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall btnIcon btnEdit" href="/users/{{ $u->id }}/edit" title="Edit" aria-label="Edit"><x-icon name="edit" /><span class="btnText">Edit</span></a>
                                @if ($u->id !== auth()->id())
                                <form method="POST" action="/users/{{ $u->id }}" data-confirm="Delete the account of {{ $u->name }}? This cannot be undone.">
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
        {{ $group['users']->fragment($role.'s')->links('pagination::bootstrap-4') }}
        @endif
    </section>
    @endforeach
</main>
@endsection
