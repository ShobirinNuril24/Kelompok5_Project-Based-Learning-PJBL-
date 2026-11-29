@props(['label', 'name', 'type' => 'text', 'value' => null, 'bantuan' => null])

{{-- Isian form admin: label di atas, bantuan dan galat di bawah isian. API sama dengan x-input. --}}
<div>
    <label for="{{ $name }}" class="admin-label">{{ $label }}</label>
    <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
           @error($name) aria-invalid="true" aria-describedby="{{ $name }}-galat" @enderror
           {{ $attributes->merge(['class' => 'admin-input']) }}>
    @if ($bantuan)<p class="admin-bantuan">{{ $bantuan }}</p>@endif
    @error($name)
        <p id="{{ $name }}-galat" class="admin-galat">{{ $message }}</p>
    @enderror
</div>
