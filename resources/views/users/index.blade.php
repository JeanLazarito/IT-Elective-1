@extends('layouts.app')

@section('title', 'Users')

@section('content')
<main class="appShell">
    <header class="pageHead"><h1>User accounts</h1></header>

    <section class="panel">
        <h2>Add user</h2>
        <form method="POST" action="/users">
            @csrf
            @include('users._form', ['user' => null])
            <button class="btn btnPrimary">Create user</button>
        </form>
    </section>

    <section class="panel">
        <form class="searchForm" method="GET" action="/users">
            <div class="searchInputs">
                <input type="search" name="q" value="{{ request('q') }}" placeholder="Search name or email">
            </div>
            <button class="btn">Search</button>
            <a class="btn" href="/users">Clear</a>
        </form>

        <div class="tableWrap">
            <table class="dataTable">
                <thead><tr><th>Name</th><th>Email</th><th>Role</th><th>Actions</th></tr></thead>
                <tbody>
                    @foreach ($users as $u)
                    <tr>
                        <td>{{ $u->name }}</td>
                        <td>{{ $u->email }}</td>
                        <td><span class="badge">{{ $u->role }}</span></td>
                        <td>
                            <div class="rowActions">
                                <a class="btn btnSmall" href="/users/{{ $u->id }}/edit">Edit</a>
                                @if ($u->id !== auth()->id())
                                <form method="POST" action="/users/{{ $u->id }}" onsubmit="return confirm('Delete this user?')">
                                    @csrf @method('DELETE')
                                    <button class="btn btnSmall btnDanger">Delete</button>
                                </form>
                                @endif
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $users->links('pagination::bootstrap-4') }}
    </section>
</main>
@endsection
