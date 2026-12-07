@props(['warna' => 'netral'])

{{-- Lencana status (R1): warna dari token peran (sukses, peringatan, bahaya, info, netral), bukan palet bawaan Tailwind,
     jadi sama di admin dan pelanggan serta benar di mode gelap. Arti warna berasal dari Order::warnaStatus(). Gaya: .status di komponen.css. --}}
@php
    $warna = in_array($warna, ['sukses', 'peringatan', 'bahaya', 'info', 'netral'], true) ? $warna : 'netral';
@endphp

<span {{ $attributes->class(['status', 'status-'.$warna]) }}>{{ $slot }}</span>
