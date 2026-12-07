@props(['produk'])

{{-- Bingkai foto seragam: semua foto dipotong persegi di tengah pada latar krem, jadi foto dari HP yang berbeda-beda tetap tampak sejajar.
     Skeleton tampil sampai gambar selesai dimuat. Tanpa foto: ubin ikon sesuai kategori (bukan ikon kotak generik). --}}
<div x-data="{ ok: false }" {{ $attributes->merge(['class' => 'relative overflow-hidden bg-perhatian']) }}>
    @if ($produk->gambar)
        <x-skeleton x-show="!ok" class="absolute inset-0" />
        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" loading="lazy"
             class="size-full object-cover transition duration-700 ease-out group-hover:scale-[1.06]" @load="ok = true" x-init="if ($el.complete) ok = true">
    @else
        <x-ikon-kategori :nama="$produk->category?->nama_kategori ?? ''" ukuran="size-2/5" class="size-full transition duration-700 ease-out group-hover:scale-[1.04]" />
    @endif
</div>
