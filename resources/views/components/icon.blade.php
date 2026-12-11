{{-- Inline SVG icon from public/icons, drawn in the text color. Usage: <x-icon name="trash" /> --}}
@props(['name'])
{!! str_replace('<svg ', '<svg class="icon" aria-hidden="true" focusable="false" ', file_get_contents(public_path("icons/{$name}.svg"))) !!}
