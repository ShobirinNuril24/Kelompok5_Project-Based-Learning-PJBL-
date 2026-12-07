@props(['nilai'])

{{-- Harga dengan "Rp" kecil di atas angka. Format angka sama dengan @rupiah (titik ribuan, tanpa desimal). --}}
<span {{ $attributes->class(['harga']) }}><span class="rp">Rp</span>{{ number_format((int) $nilai, 0, ',', '.') }}</span>
