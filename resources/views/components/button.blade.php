@props(['href' => null, 'varian' => 'utama', 'ukuran' => 'normal'])

{{-- Warna memakai token --aksen/--fokus: kuning di halaman pelanggan, hijau hutan di admin (S4). --}}
@php
    $kelas = 'inline-flex items-center justify-center gap-2 rounded-lg font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus focus-visible:ring-offset-2 focus-visible:ring-offset-latar disabled:cursor-not-allowed disabled:opacity-50 '
        .($ukuran === 'kecil' ? 'min-h-9 px-3 py-1.5 text-sm ' : 'px-4 py-2.5 text-sm ')
        .match ($varian) {
            'garis' => 'border border-garis bg-kartu text-teks hover:bg-aksen-lembut',
            'bahaya' => 'border border-garis bg-kartu text-bahaya hover:border-bahaya hover:bg-bahaya-lembut',
            'wa' => 'bg-green-700 text-white hover:bg-green-800',
            default => 'bg-aksen text-aksen-teks hover:bg-aksen-hover',
        };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $kelas]) }}>{{ $slot }}</button>
@endif
