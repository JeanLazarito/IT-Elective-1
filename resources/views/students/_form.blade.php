{{-- Inputs shared by the Add form and the Edit page. $student is null when adding. $courses comes from the controller. --}}
<div class="formGrid">
    <label>Student ID
        <input type="text" name="student_id" value="{{ old('student_id', $student->student_id ?? '') }}"
            inputmode="numeric" pattern="[0-9]{1,20}" maxlength="20" placeholder="Enter the ID number"
            oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
    </label>
    <label>Section
        <input type="text" name="section" value="{{ old('section', $student->section ?? '') }}"
            maxlength="1" placeholder="One capital letter" pattern="[A-Z]" title="One capital letter, A-Z"
            oninput="this.value = this.value.toUpperCase().replace(/[^A-Z]/g, '')" required>
    </label>
    <label class="fieldWide">Full name
        <input type="text" name="full_name" value="{{ old('full_name', $student->full_name ?? '') }}" maxlength="100" placeholder="Enter the full name" required>
    </label>
    <label class="fieldWide">Course
        <select name="course_id" required>
            <option value="" disabled hidden @selected((string) old('course_id', $student->course_id ?? '') === '')>Choose a course…</option>
            @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected(old('course_id', $student->course_id ?? '') == $course->id)>{{ $course->code }} – {{ $course->name }}</option>
            @endforeach
        </select>
    </label>
    <label>Year
        <select name="year" required>
            @foreach (range(1, 5) as $y)
            <option value="{{ $y }}" @selected(old('year', $student->year ?? 1) == $y)>Year {{ $y }}</option>
            @endforeach
        </select>
    </label>
    <label>Status
        <select name="status" required>
            @foreach (\App\Models\Student::STATUSES as $st)
            <option value="{{ $st }}" @selected(old('status', $student->status ?? 'Enrolled') == $st)>{{ $st }}</option>
            @endforeach
        </select>
    </label>
    <label class="fieldWide">Photo (optional, image up to 2 MB)
        <input type="file" name="photo" accept="image/*">
    </label>
</div>
