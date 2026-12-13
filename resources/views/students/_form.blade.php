{{-- Inputs shared by the Add form and the Edit page. $student is null when adding. $courses comes from the controller.
     Fields marked with a red asterisk are required. --}}
<div class="formGrid formGrid3">
    <label>Student ID <span class="req" aria-hidden="true">*</span>
        <input type="text" name="student_id" value="{{ old('student_id', $student->student_id ?? '') }}"
            inputmode="numeric" pattern="[0-9]{8}" maxlength="8" minlength="8" placeholder="8 digits, e.g. 20240001" title="Exactly 8 digits"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
    </label>
    <fieldset class="radioGroup">
        <legend>Gender <span class="req" aria-hidden="true">*</span></legend>
        <div class="radioRow">
        @foreach (\App\Models\Student::GENDERS as $i => $g)
        <label class="radioPick">
            <input class="visuallyHidden" type="radio" name="gender" value="{{ $g }}" @checked(old('gender', $student->gender ?? '') == $g) @if ($i === 0) required @endif>
            <span class="boxOff"><x-icon name="circle" /></span><span class="boxOn"><x-icon name="check-circle" /></span>
            <span>{{ $g }}</span>
        </label>
        @endforeach
        </div>
    </fieldset>
    <label>Date of birth <span class="req" aria-hidden="true">*</span>
        <span class="dateWrap">
            <input type="date" name="birth_date" value="{{ old('birth_date', optional($student?->birth_date)->format('Y-m-d')) }}"
                max="{{ now()->subDay()->format('Y-m-d') }}" min="1900-01-01" required onclick="this.showPicker && this.showPicker()">
            <x-icon name="calendar" />
        </span>
    </label>
    <label>Last name <span class="req" aria-hidden="true">*</span>
        <input type="text" name="last_name" value="{{ old('last_name', $student->last_name ?? '') }}" maxlength="50" placeholder="e.g. Dela Cruz" required>
    </label>
    <label>First name <span class="req" aria-hidden="true">*</span>
        <input type="text" name="first_name" value="{{ old('first_name', $student->first_name ?? '') }}" maxlength="50" placeholder="e.g. Juan" required>
    </label>
    <label>Middle name
        <input type="text" name="middle_name" value="{{ old('middle_name', $student->middle_name ?? '') }}" maxlength="50" placeholder="Optional">
    </label>
    <label>Contact number <span class="req" aria-hidden="true">*</span>
        <input type="tel" name="contact_number" value="{{ old('contact_number', $student->contact_number ?? '') }}"
            maxlength="13" pattern="(09|\+639)[0-9]{9}" placeholder="09171234567" title="11 digits starting with 09, or +639 and 9 digits"
            oninput="this.value = this.value.replace(/[^0-9+]/g, '')" required>
    </label>
    <label class="fieldSpan2">Email <span class="req" aria-hidden="true">*</span>
        <input type="email" name="email" value="{{ old('email', $student->email ?? '') }}" maxlength="100" placeholder="name@example.com" required>
    </label>
    <label class="fieldSpan2">Course <span class="req" aria-hidden="true">*</span>
        <select name="course_id" required>
            <option value="" disabled hidden @selected((string) old('course_id', $student->course_id ?? '') === '')>Choose a course…</option>
            @foreach ($courses as $course)
            @php $taken = $course->students()->count(); $full = $taken >= $course->capacity && ($student->course_id ?? null) != $course->id; @endphp
            <option value="{{ $course->id }}" @selected(old('course_id', $student->course_id ?? '') == $course->id) @disabled($full)>{{ $course->code }} – {{ $course->name }} ({{ $taken }}/{{ $course->capacity }}{{ $full ? ', full' : '' }})</option>
            @endforeach
        </select>
    </label>
    <label>Section <span class="req" aria-hidden="true">*</span>
        <input type="text" name="section" value="{{ old('section', $student->section ?? '') }}"
            maxlength="1" placeholder="One capital letter" pattern="[A-Z]" title="One capital letter, A-Z"
            oninput="this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '')" required>
    </label>
    <label>Year <span class="req" aria-hidden="true">*</span>
        <select name="year" required>
            @foreach (range(1, 5) as $y)
            <option value="{{ $y }}" @selected(old('year', $student->year ?? 1) == $y)>Year {{ $y }}</option>
            @endforeach
        </select>
    </label>
    <label>Status <span class="req" aria-hidden="true">*</span>
        <select name="status" required>
            @foreach (\App\Models\Student::STATUSES as $st)
            <option value="{{ $st }}" @selected(old('status', $student->status ?? 'Enrolled') == $st)>{{ $st }}</option>
            @endforeach
        </select>
    </label>
    <label>Photo (optional, up to 2 MB)
        <input type="file" name="photo" accept="image/*">
    </label>
</div>
<p class="reqNote"><span class="req">*</span> Required field</p>
