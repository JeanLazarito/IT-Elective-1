<div class="formGrid">
    <label>Name
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" maxlength="100" required>
    </label>
    <label>Email
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
    </label>
    <label>Password {{ $user ? '(leave empty to keep)' : '(at least 8 characters)' }}
        <div class="pwWrap">
            <input type="password" name="password" {{ $user ? '' : 'required' }}>
            <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
        </div>
    </label>
    <label>Role
        <select name="role" required>
            @foreach (\App\Models\User::ROLES as $role)
            <option value="{{ $role }}" @selected(old('role', $user->role ?? 'staff') == $role)>{{ $role }}</option>
            @endforeach
        </select>
    </label>
</div>
