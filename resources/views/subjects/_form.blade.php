<div class="formGrid">
    <label>Subject code <span class="req" aria-hidden="true">*</span>
        <input type="text" name="code" value="{{ old('code', $subject->code ?? '') }}" maxlength="15" required>
    </label>
    <label>Units <span class="req" aria-hidden="true">*</span>
        <input type="number" name="units" value="{{ old('units', $subject->units ?? 3) }}" min="1" max="6" required>
    </label>
    <label class="fieldWide">Title <span class="req" aria-hidden="true">*</span>
        <input type="text" name="title" value="{{ old('title', $subject->title ?? '') }}" maxlength="120" required>
    </label>
    <label class="fieldWide">Course <span class="req" aria-hidden="true">*</span>
        <select name="course_id" required>
            <option value="" disabled hidden @selected((string) old('course_id', $subject->course_id ?? '') === '')>Choose a course…</option>
            @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected(old('course_id', $subject->course_id ?? '') == $course->id)>{{ $course->code }} – {{ $course->name }}</option>
            @endforeach
        </select>
    </label>
</div>
<p class="reqNote"><span class="req">*</span> Required field</p>
