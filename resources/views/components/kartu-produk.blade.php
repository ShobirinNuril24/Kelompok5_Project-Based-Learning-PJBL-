@props(['produk'])

{{-- Kartu produk (R3, menggantikan papan harga bertitik). Seluruh kartu dapat diklik lewat tautan nama (after:inset-0);
     form "Tambah" berada di atasnya (z-10) dan tetap POST biasa ke keranjang.store. Produk habis memakai warna token, bukan opasitas. --}}
<article class="kartu-produk muncul group relative flex flex-col overflow-hidden rounded-3xl border border-garis bg-kartu transition-[translate,border-color,box-shadow] duration-300 ease-out hover:-translate-y-1.5 hover:border-garis-tegas hover:shadow-[0_28px_50px_-24px_rgb(23_77_53/.45)]">
    <div class="relative">
        <x-media-produk :produk="$produk" class="aspect-square sm:aspect-[4/3]" />
        @if (! $produk->tersedia)
            <x-badge warna="bahaya" class="status-besar absolute top-3 left-3">Habis</x-badge>
        @elseif ($produk->is_unggulan)
            <span class="absolute top-3 left-3 inline-flex items-center gap-1.5 rounded-full bg-sorot px-3 py-1 text-sm font-bold text-sorot-teks shadow-[0_6px_14px_-6px_rgb(0_0_0/.35)]"><svg class="size-3.5" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 0c1 6 5 11 12 12-7 1-11 6-12 12-1-6-5-11-12-12 7-1 11-6 12-12z"/></svg>Pilihan toko</span>
        @endif
    </div>

    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <p class="text-sm font-semibold text-aksen-tulisan">{{ $produk->category->nama_kategori }}</p>
        <h3 @class(['mt-1 text-base leading-snug font-bold sm:text-lg', 'text-teks-lemah' => ! $produk->tersedia])>
            <a href="{{ route('produk.show', $produk->slug) }}"
               class="rounded-sm underline-offset-4 after:absolute after:inset-0 after:content-[''] hover:underline focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus">{{ $produk->nama_produk }}</a>
        </h3>
        <p class="kartu-meta mt-1 flex flex-wrap items-center gap-x-2 text-base text-teks-lemah">
            <span>per {{ $produk->satuan }}</span>
            <span aria-hidden="true">·</span>
            @if ($produk->tersedia)
                <span class="font-semibold text-sukses">Tersedia</span>
            @else
                <span class="font-semibold text-bahaya">Habis</span>
            @endif
        </p>
        <p @class(['harga-produk mt-auto pt-4 font-display text-2xl leading-none font-extrabold tracking-[-0.02em] tabular-nums sm:text-[28px]', 'text-teks' => $produk->tersedia, 'text-teks-lemah' => ! $produk->tersedia])>@rupiah($produk->harga)</p>

        <form method="POST" action="{{ route('keranjang.store') }}" class="relative z-10 mt-4">
            @csrf
            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
            <x-button type="submit" ukuran="besar" class="w-full !px-3" :disabled="! $produk->tersedia"
                      aria-label="{{ $produk->tersedia ? 'Tambah '.$produk->nama_produk.' ke keranjang' : $produk->nama_produk.' sedang habis' }}">
                <x-icon nama="cart" ukuran="size-5" /> {{ $produk->tersedia ? 'Tambah' : 'Habis' }}
            </x-button>
        </form>
    </div>
</article>
