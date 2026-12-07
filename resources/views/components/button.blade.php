@props(['href' => null, 'varian' => 'utama', 'ukuran' => 'normal'])

{{-- Satu komponen tombol untuk pelanggan dan admin (R1 redesain; menggantikan dua gaya lama).
     Varian: utama | emas | garis | bahaya | wa. Ukuran: kecil (40 px, aksi tabel admin) | normal (44 px) | besar (48 px, pelanggan).
     Gaya ada di resources/css/komponen.css (.tombol). Nonaktif memakai token warna, bukan opasitas. --}}
@php
    $varian = in_array($varian, ['utama', 'emas', 'garis', 'bahaya', 'wa'], true) ? $varian : 'utama';
    $kelas = 'tombol tombol-'.$varian.match ($ukuran) { 'besar' => ' tombol-besar', 'kecil' => ' tombol-kecil', default => '' };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $kelas]) }}>{{ $slot }}</button>
@endif
