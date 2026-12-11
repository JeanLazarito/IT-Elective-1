@if (session('success') || $errors->any())
<div class="alertWrap">
    @if (session('success'))
        <div class="alert alertSuccess">{{ session('success') }}</div>
    @endif
    @if ($errors->any())
        <div class="alert alertError">
            @foreach ($errors->all() as $error)
                <div>{{ $error }}</div>
            @endforeach
        </div>
    @endif
</div>
@endif
