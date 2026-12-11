<div class="formGrid">
    <label>Subject code
        <input type="text" name="code" value="{{ old('code', $subject->code ?? '') }}" maxlength="15" required>
    </label>
    <label>Units
        <input type="number" name="units" value="{{ old('units', $subject->units ?? 3) }}" min="1" max="6" required>
    </label>
    <label class="fieldWide">Title
        <input type="text" name="title" value="{{ old('title', $subject->title ?? '') }}" maxlength="120" required>
    </label>
    <label class="fieldWide">Course (optional)
        <select name="course_id">
            <option value="">Any course</option>
            @foreach ($courses as $course)
            <option value="{{ $course->id }}" @selected(old('course_id', $subject->course_id ?? '') == $course->id)>{{ $course->code }} – {{ $course->name }}</option>
            @endforeach
        </select>
    </label>
</div>
