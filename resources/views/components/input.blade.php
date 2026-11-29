@props(['label', 'name', 'type' => 'text', 'value' => null, 'bantuan' => null])

{{-- Isian formulir pelanggan: label tetap terlihat, teks bantuan dan galat terhubung lewat aria-describedby. --}}
@php
    $idBantuan = $bantuan ? $name.'-bantuan' : null;
    $idGalat = $errors->has($name) ? $name.'-galat' : null;
    $terkait = trim($idBantuan.' '.$idGalat) ?: null;
@endphp

<div>
    <label for="{{ $name }}" class="toko-label">{{ $label }}</label>
    <input id="{{ $name }}" type="{{ $type }}" name="{{ $name }}" value="{{ old($name, $value) }}"
           @if ($terkait) aria-describedby="{{ $terkait }}" @endif
           @error($name) aria-invalid="true" @enderror
           {{ $attributes->merge(['class' => 'toko-input'.($errors->has($name) ? ' border-bahaya' : '')]) }}>
    @if ($bantuan)
        <p id="{{ $idBantuan }}" class="mt-1.5 text-sm text-teks-lemah">{{ $bantuan }}</p>
    @endif
    @error($name)
        <p id="{{ $idGalat }}" class="mt-1.5 text-sm font-medium text-bahaya">{{ $message }}</p>
    @enderror
</div>
