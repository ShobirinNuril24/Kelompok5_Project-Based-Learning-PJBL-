@props(['href' => null, 'varian' => 'utama', 'ukuran' => 'normal'])

{{-- Tombol halaman pelanggan (S7). Tombol admin tetap memakai <x-button>.
     Varian: utama | emas | garis | bahaya | wa. Ukuran "besar" = target sentuh 48 px untuk pelanggan lanjut usia. --}}
@php
    $kelas = 'tombol tombol-'.$varian.match ($ukuran) { 'besar' => ' tombol-besar', 'kecil' => ' tombol-kecil', default => '' };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $kelas]) }}>{{ $slot }}</button>
@endif
