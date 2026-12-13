<div class="formGrid">
    <label>Name <span class="req" aria-hidden="true">*</span>
        <input type="text" name="name" value="{{ old('name', $user->name ?? '') }}" maxlength="100" required>
    </label>
    <label>Email <span class="req" aria-hidden="true">*</span>
        <input type="email" name="email" value="{{ old('email', $user->email ?? '') }}" required>
    </label>
    <label>Password {{ $user ? '(leave empty to keep)' : '(at least 8 characters)' }} @unless ($user)<span class="req" aria-hidden="true">*</span>@endunless
        <div class="pwWrap">
            <input type="password" name="password" {{ $user ? '' : 'required' }}>
            <button type="button" class="pwToggle" data-toggle-password aria-label="Show password" aria-pressed="false"><span class="iconShow"><x-icon name="eye" /></span><span class="iconHide"><x-icon name="eye-closed" /></span></button>
        </div>
    </label>
    <label>Role <span class="req" aria-hidden="true">*</span>
        <select name="role" required data-role-select>
            @foreach (\App\Models\User::ROLES as $role)
            <option value="{{ $role }}" @selected(old('role', $user->role ?? 'staff') == $role)>{{ $role }}</option>
            @endforeach
        </select>
    </label>
    {{-- Job title for admins and staff (e.g. Registrar, Clerk). Hidden for students. --}}
    <label class="fieldWide" data-designation>Designation <span class="req" aria-hidden="true">*</span>
        <span class="comboWrap">
        <input type="text" name="designation" value="{{ old('designation', $user->designation ?? '') }}" maxlength="60"
            list="designationOptions" placeholder="e.g. Registrar" autocomplete="off">
        <x-icon name="chevron-down" />
        </span>
        <datalist id="designationOptions">
            @foreach (['System Administrator', 'Registrar', 'Assistant Registrar', 'Records Clerk', 'Enrollment Officer', 'Program Head', 'Dean'] as $d)
            <option value="{{ $d }}"></option>
            @endforeach
        </datalist>
    </label>
</div>
<p class="reqNote"><span class="req">*</span> Required field</p>
