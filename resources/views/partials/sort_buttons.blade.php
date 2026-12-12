{{-- Icon-only sort buttons. Pass formId to submit a form elsewhere on the page. --}}
@php $attr = isset($formId) ? ' form="'.e($formId).'"' : ''; @endphp
<button type="submit" name="sort" value="az" class="btn sortBtn{{ request('sort') === 'az' ? ' btnActive' : '' }}"{!! $attr !!} title="Sort A to Z" aria-label="Sort A to Z"><x-icon name="sort-a-z" /><span class="btnText">A to Z</span></button>
<button type="submit" name="sort" value="za" class="btn sortBtn{{ request('sort') === 'za' ? ' btnActive' : '' }}"{!! $attr !!} title="Sort Z to A" aria-label="Sort Z to A"><x-icon name="sort-z-a" /><span class="btnText">Z to A</span></button>
