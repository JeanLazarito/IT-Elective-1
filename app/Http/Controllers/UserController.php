<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public const GROUPS = ['admin' => 'Admins', 'staff' => 'Staff', 'student' => 'Students'];

    // Accounts are listed in three groups: admins, staff and students, each with its own pages.
    // ?group=admin|staff|student shows only that group; no group shows all three.
    public function index(Request $request)
    {
        $only = array_key_exists((string) $request->group, self::GROUPS) ? $request->group : null;

        $groups = [];
        $counts = [];
        foreach (self::GROUPS as $role => $label) {
            $query = User::with('student.course')->where('role', $role);
            if ($request->filled('q')) {
                $query->where(fn ($w) => $w->where('name', 'like', "%{$request->q}%")->orWhere('email', 'like', "%{$request->q}%"));
            }
            $counts[$role] = (clone $query)->count();
            if ($only && $only !== $role) {
                continue;
            }
            $this->applySort($query, $request, [
                'name' => 'name',
                'designation' => 'designation',
                'course' => '(SELECT courses.code FROM students JOIN courses ON courses.id = students.course_id WHERE students.user_id = users.id LIMIT 1)',
                'joined' => 'created_at',
            ], 'name');
            $groups[$role] = ['label' => $label, 'users' => $query->paginate(10, ['*'], "{$role}_page")->withQueryString()];
        }

        return view('users.index', compact('groups', 'counts', 'only'));
    }

    public function store(Request $request)
    {
        User::create($this->clean($request->validate($this->rules())));

        return redirect('/users')->with('success', 'User created.');
    }

    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $this->clean($request->validate($this->rules($user)));

        if (empty($data['password'])) {
            unset($data['password']); // left empty: keep the current password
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

    private function rules(?User $user = null): array
    {
        return [
            'name' => 'required|string|max:100',
            'email' => ['required', 'email', Rule::unique('users', 'email')->ignore($user?->id)],
            'password' => [$user ? 'nullable' : 'required', 'min:8'],
            'role' => ['required', Rule::in(User::ROLES)],
            // Job title such as Registrar or Clerk; admins and staff need one, students don't have one
            'designation' => ['nullable', 'required_unless:role,student', 'string', 'max:60'],
        ];
    }

    private function clean(array $data): array
    {
        if ($data['role'] === 'student') {
            $data['designation'] = null;
        }

        return $data;
    }

    /** Delete every ticked account except the signed-in admin's own. */
    public function bulkDestroy(Request $request)
    {
        $ids = array_values(array_filter((array) $request->input('ids', []), 'is_numeric'));
        $ids = array_diff($ids, [$request->user()->id]);
        $count = User::whereIn('id', $ids)->delete();

        return back()->with('success', $count.' account(s) deleted.');
    }
}
