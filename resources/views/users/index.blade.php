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

    <form class="searchForm" method="GET" action="/users">
        <div class="searchInputs">
            <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email">
        </div>
        <button class="btn"><x-icon name="search" /><span class="btnText">Search</span></button>
        <a class="btn" href="/users"><x-icon name="x" /><span class="btnText">Clear</span></a>
            @include('partials.sort_buttons')
    </form>

    <nav class="roleTabs" aria-label="Account groups">
        @foreach ($groups as $role => $group)
        <a href="#{{ $role }}s">{{ $group['label'] }} ({{ $group['users']->total() }})</a>
        @endforeach
    </nav>

    @foreach ($groups as $role => $group)
    <section class="panel" id="{{ $role }}s">
        <h2>{{ $group['label'] }}</h2>
        @if ($group['users']->isEmpty())
        <div class="emptyState">No {{ strtolower($group['label']) }} found.</div>
        @else
        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($group['users'] as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge badge{{ $u->role }}">{{ $u->role }}</span></td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall" href="/users/{{ $u->id }}/edit"><x-icon name="edit" />Edit</a>
                                @if ($u->id !== auth()->id())
                                <form method="POST" action="/users/{{ $u->id }}" data-confirm="Delete the account of {{ $u->name }}? This cannot be undone.">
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
        {{ $group['users']->fragment($role.'s')->links('pagination::bootstrap-4') }}
        @endif
    </section>
    @endforeach
</main>
@endsection
