{{-- Row selection tick box drawn with the square / check-square icons.
     <x-row-check /> in the heading selects every row of the table; <x-row-check :value="$id" /> in a row. --}}
@props(['value' => null, 'label' => null])
<label class="rowCheck" title="{{ $value === null ? 'Select all rows' : 'Select row' }}">
    <input type="checkbox" class="visuallyHidden" {{ $value === null ? 'data-check-all' : 'data-row-check' }}
        @if ($value !== null) value="{{ $value }}" @endif
        aria-label="{{ $label ?? ($value === null ? 'Select all rows' : 'Select row') }}">
    <span class="boxOff"><x-icon name="square" /></span><span class="boxOn"><x-icon name="check-square" /></span><span class="boxMixed"><x-icon name="minus-square" /></span>
</label>
