<div class="formGrid">
    <label>Course code
        <input type="text" name="code" value="{{ old('code', $course->code ?? '') }}" maxlength="15" placeholder="e.g. BSIT" required>
    </label>
    <label>Course name
        <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}" maxlength="120" placeholder="e.g. BS Information Technology" required>
    </label>
</div>
