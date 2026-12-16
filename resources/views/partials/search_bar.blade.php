{{-- Rounded search field with a dark search button joined on the right. Pass $placeholder to change the hint. --}}
<div class="searchBar">
    <div class="searchField">
        <input type="search" name="q" value="{{ request('q') }}"
            placeholder="{{ $placeholder ?? 'Search...' }}"
            aria-label="{{ $placeholder ?? 'Search' }}"
            autocomplete="off" data-search-input
            data-testid="search-input">
        <button type="button" class="searchClear" title="Clear search" aria-label="Clear search"
            data-search-clear data-testid="search-clear" @if (!request('q')) hidden @endif>
            <x-icon name="x" />
        </button>
    </div>
    <button type="submit" class="searchBtn" title="Search" aria-label="Search"
        data-testid="search-submit"><x-icon name="search" /></button>
</div>

{{-- keep the chosen column sort when searching or filtering --}}
@if (request('sort'))
<input type="hidden" name="sort" value="{{ request('sort') }}">
<input type="hidden" name="dir" value="{{ request('dir') }}">
@endif

@once
<script>
    // Show the clear button while typing, hide it when the field is empty
    document.addEventListener('input', function (e) {
        if (!e.target.matches('[data-search-input]')) return;
        var btn = e.target.parentElement.querySelector('[data-search-clear]');
        if (btn) btn.hidden = e.target.value === '';
    });

    // Clear the text and run the search again
    document.addEventListener('click', function (e) {
        var clear = e.target.closest('[data-search-clear]');
        if (!clear) return;
        var input = clear.parentElement.querySelector('[data-search-input]');
        input.value = '';
        clear.hidden = true;
        input.form.requestSubmit();
    });
</script>
@endonce
