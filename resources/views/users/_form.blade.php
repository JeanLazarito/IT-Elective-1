<div class="formGrid">
    <label>Name
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" maxlength="100" required>
    </label>
    <label>Email
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
    </label>
    <label>Password {{ $user ? '(leave empty to keep)' : '(at least 8 characters)' }}
        <input type="password" name="password" {{ $user ? '' : 'required' }}>
    </label>
    <label>Role
        <select name="role" required>
            @foreach (\App\Models\User::ROLES as $role)
            <option @selected(old('role', $user->role ?? 'staff') == $role)>{{ $role }}</option>
            @endforeach
        </select>
    </label>
</div>
