@props(['produk', 'besar' => false])

{{-- Media produk (R3): foto asli, atau ubin berwarna kategori yang jujur bertanda "belum ada foto" (tidak ada foto palsu).
     Penanda data-tanpa-foto dipakai tes. Warna ubin dari token -lembut, jadi benar di mode gelap. --}}
@php
    [$latar, $tinta] = [
        ['bg-aksen-lembut', 'text-aksen-tulisan'],
        ['bg-peringatan-lembut', 'text-peringatan'],
        ['bg-info-lembut', 'text-info'],
        ['bg-netral-lembut', 'text-teks-lemah'],
    ][crc32(mb_strtolower($produk->category?->nama_kategori ?? '')) % 4];
@endphp

<div {{ $attributes->class(['relative overflow-hidden', $produk->gambar ? 'bg-netral-lembut' : $latar]) }} @unless ($produk->gambar) data-tanpa-foto @endunless>
    @if ($produk->gambar)
        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" loading="lazy"
             class="size-full object-cover transition duration-500 ease-out group-hover:scale-[1.03]">
    @elseif ($besar)
        <div class="flex size-full flex-col items-center justify-center gap-2 p-4 text-center sm:gap-4 sm:p-8 {{ $tinta }}" role="img" aria-label="{{ $produk->nama_produk }}, foto produk belum tersedia">
            <x-ikon-kategori :nama="$produk->category?->nama_kategori ?? ''" polos ukuran="size-12 [stroke-width:1.25] sm:size-20 md:size-28" />
            <span class="text-base font-semibold">Foto produk belum tersedia</span>
        </div>
    @else
        <div class="flex size-full flex-col items-center justify-center gap-2 {{ $tinta }}" aria-hidden="true">
            <x-ikon-kategori :nama="$produk->category?->nama_kategori ?? ''" polos ukuran="size-12 [stroke-width:1.25] sm:size-14" />
            <span class="text-sm font-semibold">Belum ada foto</span>
        </div>
    @endif
</div>
