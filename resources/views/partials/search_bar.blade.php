{{-- Rounded search field with a dark search button joined on the right. Pass $placeholder to change the hint. --}}
<div class="searchBar">
    <input type="search" name="q" value="{{ request('q') }}" placeholder="{{ $placeholder ?? 'Search...' }}" aria-label="{{ $placeholder ?? 'Search' }}">
    @if (request('q'))
    <button type="button" class="searchClear" title="Clear search" aria-label="Clear search" onclick="this.form.q.value=''; this.form.requestSubmit();"><x-icon name="x" /></button>
    @endif
    <button type="submit" class="searchBtn" title="Search" aria-label="Search"><x-icon name="search" /></button>
</div>
{{-- keep the chosen column sort when searching or filtering --}}
@if (request('sort'))
<input type="hidden" name="sort" value="{{ request('sort') }}">
<input type="hidden" name="dir" value="{{ request('dir') }}">
@endif
