@props(['nama', 'ukuran' => 'size-7', 'polos' => false])

{{-- Ubin kategori: ikon + warna dari palet merek, dipilih dari nama kategori (bukan dari data baru di database).
     Dipakai sebagai pengganti foto produk dan pada kartu kategori. Kategori baru otomatis memakai kotak + warna bawaan. --}}
@php
    $kunci = mb_strtolower($nama);
    $ikon = match (true) {
        str_contains($kunci, 'beras') => 'wheat',
        str_contains($kunci, 'mie'), str_contains($kunci, 'bihun') => 'bowl',
        str_contains($kunci, 'tepung'), str_contains($kunci, 'kue') => 'cookie',
        str_contains($kunci, 'minyak') => 'droplet',
        str_contains($kunci, 'gula'), str_contains($kunci, 'garam') => 'jar',
        str_contains($kunci, 'bumbu'), str_contains($kunci, 'sayur') => 'leaf',
        default => 'box',
    };
    // Tiga nada dari palet; dipilih tetap (bukan acak) berdasarkan nama supaya tidak berubah-ubah tiap muat ulang
    $nada = [
        'bg-aksen-lembut text-aksen-tulisan',
        'bg-perhatian text-burgundy dark:text-sorot',
        'bg-bahaya-lembut text-bahaya',
    ][crc32($kunci) % 3];
@endphp

@if ($polos)
    {{-- Hanya ikonnya (tanpa ubin), untuk hiasan latar --}}
    <x-icon :nama="$ikon" :ukuran="$ukuran" {{ $attributes }} />
@else
<span {{ $attributes->merge(['class' => "relative grid place-items-center overflow-hidden $nada"]) }} aria-hidden="true">
    <span class="absolute inset-0 bg-gradient-to-br from-white/60 via-transparent to-transparent dark:from-white/[0.06]"></span>
    <x-icon :nama="$ikon" :ukuran="$ukuran.' relative opacity-75 [stroke-width:1.5]'" />
</span>
@endif
