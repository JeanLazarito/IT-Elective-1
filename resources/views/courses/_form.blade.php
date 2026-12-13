<div class="formGrid formGrid3">
    <label>Course code <span class="req" aria-hidden="true">*</span>
        <select name="code" required onchange="this.form.querySelector('[name=name]').value = this.selectedOptions[0].dataset.name || ''">
            <option value="" disabled hidden @selected(old('code', $course->code ?? '') === '')>Choose a course…</option>
            @foreach (\App\Models\Course::CHOICES as $code => $name)
            <option value="{{ $code }}" data-name="{{ $name }}" @selected(old('code', $course->code ?? '') == $code)>{{ $code }}</option>
            @endforeach
        </select>
    </label>
    <label>Course name <span class="req" aria-hidden="true">*</span>
        <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}" maxlength="120" placeholder="Filled in from the code" required>
    </label>
    <label>Student capacity <span class="req" aria-hidden="true">*</span>
        <input type="number" name="capacity" value="{{ old('capacity', $course->capacity ?? 50) }}"
            min="{{ max(1, $course?->students()->count() ?? 0) }}" step="1" max="1000" inputmode="numeric" placeholder="Most students allowed" required>
    </label>
</div>
<p class="reqNote"><span class="req">*</span> Required field</p>
