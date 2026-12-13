{{-- Table heading with a sort icon on the right. Usage: <x-sort-th key="name">Full name</x-sort-th>
     Clicking the icon sorts A to Z, clicking again sorts Z to A. Other filters and the search stay as they are. --}}
@props(['key'])
@php
    $active = request('sort') === $key;
    $dir = $active && request('dir') !== 'desc' ? 'asc' : ($active ? 'desc' : null);
    $next = $dir === 'asc' ? 'desc' : 'asc';
    $url = request()->fullUrlWithQuery(['sort' => $key, 'dir' => $next, 'page' => null]);
    // drop every "..._page" number too (the users page has one per group)
    $url = preg_replace('/([?&])[a-z]+_page=\d+&?/', '$1', $url);
    $label = trim(strip_tags($slot));
@endphp
<th @if ($dir) aria-sort="{{ $dir === 'asc' ? 'ascending' : 'descending' }}" @endif>
    <span class="sortHead">{{ $slot }}<a href="{{ $url }}" @class(['sortLink', 'sortAsc' => $dir === 'asc', 'sortDesc' => $dir === 'desc'])
        title="Sort by {{ strtolower($label) }}{{ $next === 'asc' ? ', A to Z' : ', Z to A' }}"
        aria-label="Sort by {{ strtolower($label) }}{{ $next === 'asc' ? ', A to Z' : ', Z to A' }}"><x-icon name="arrows-up-down" /></a></span>
</th>
