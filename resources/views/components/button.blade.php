@props(['href' => null, 'varian' => 'utama', 'ukuran' => 'normal'])

{{-- Warna memakai token --aksen/--fokus: hijau hutan di admin (S4) dan pelanggan (S5).
     Ukuran "besar" untuk halaman pelanggan: target sentuh 48 px, teks 16 px. --}}
@php
    $kelas = 'inline-flex items-center justify-center gap-2 font-bold transition focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus focus-visible:ring-offset-2 focus-visible:ring-offset-latar disabled:cursor-not-allowed disabled:opacity-50 '
        .match ($ukuran) {
            'kecil' => 'min-h-9 rounded-lg px-3 py-1.5 text-sm ',
            'besar' => 'min-h-12 rounded-xl px-6 py-3 text-base ',
            default => 'rounded-lg px-4 py-2.5 text-sm ',
        }
        .match ($varian) {
            'garis' => 'border border-garis bg-kartu text-teks hover:bg-aksen-lembut',
            'bahaya' => 'border border-garis bg-kartu text-bahaya hover:border-bahaya hover:bg-bahaya-lembut',
            'wa' => 'bg-green-700 text-white hover:bg-green-800',
            'emas' => 'bg-sorot text-[#1F2420] hover:brightness-95',
            default => 'bg-aksen text-aksen-teks hover:bg-aksen-hover',
        };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $kelas]) }}>{{ $slot }}</a>
@else
    <button {{ $attributes->merge(['type' => 'button', 'class' => $kelas]) }}>{{ $slot }}</button>
@endif
