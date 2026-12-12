<div class="formGrid">
    <label>Course code
        <select name="code" required onchange="this.form.querySelector('[name=name]').value = this.selectedOptions[0].dataset.name || ''">
            <option value="" disabled hidden @selected(old('code', $course->code ?? '') === '')>Choose a course…</option>
            @foreach (\App\Models\Course::CHOICES as $code => $name)
            <option value="{{ $code }}" data-name="{{ $name }}" @selected(old('code', $course->code ?? '') == $code)>{{ $code }}</option>
            @endforeach
        </select>
    </label>
    <label>Course name
        <input type="text" name="name" value="{{ old('name', $course->name ?? '') }}" maxlength="120" placeholder="Filled in from the code" required>
    </label>
</div>
