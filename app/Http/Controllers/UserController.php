<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    // Accounts are listed in three groups: admins, staff and students, each with its own pages
    public function index(Request $request)
    {
        $groups = [];
        foreach (['admin' => 'Admins', 'staff' => 'Staff', 'student' => 'Students'] as $role => $label) {
            $query = User::where('role', $role)->orderBy('name', $request->sort === 'za' ? 'desc' : 'asc');
            if ($request->filled('q')) {
                $query->where(fn ($w) => $w->where('name', 'like', "%{$request->q}%")->orWhere('email', 'like', "%{$request->q}%"));
            }
            $groups[$role] = ['label' => $label, 'users' => $query->paginate(10, ['*'], "{$role}_page")->withQueryString()];
        }

        return view('users.index', compact('groups'));
    }

    public function store(Request $request)
    {
        User::create($request->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8',
            'role' => ['required', Rule::in(User::ROLES)],
        ]));

        return redirect('/users')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => 'nullable|min:8', // leave empty to keep the current password
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        if (empty($data['password'])) {
            unset($data['password']);
        }
        $user->update($data);

        return redirect('/users')->with('success', 'User updated.');
    }

    public function destroy(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->withErrors(['user' => 'You cannot delete your own account.']);
        }
        $user->delete();

        return redirect('/users')->with('success', 'User deleted.');
    }
}
