@props(['produk'])

@php $kelasHarga = 'b-harga text-[22px] sm:text-2xl '.($produk->tersedia ? '' : 'text-teks-lemah'); @endphp

{{-- Satu baris papan harga: foto/label | nama ........ harga | tombol tambah.
     Tombol memakai form POST biasa ke keranjang.store (perilaku keranjang tidak berubah di S7). --}}
<article class="baris group">
    <a href="{{ route('produk.show', $produk->slug) }}" class="block shrink-0" tabindex="-1" aria-hidden="true">
        <x-foto :produk="$produk" class="size-16 rounded-[3px] sm:size-[4.5rem]" />
    </a>

    <div class="baris-isi min-w-0">
        <h3 @class(['b-nama text-[17px] font-bold leading-snug sm:text-lg', 'text-teks-lemah' => ! $produk->tersedia])>
            <a href="{{ route('produk.show', $produk->slug) }}" class="-my-1.5 inline-block py-1.5 underline-offset-4 hover:underline focus:outline-none focus-visible:underline">{{ $produk->nama_produk }}</a>
        </h3>
        {{-- Di HP: "per satuan ..... harga" satu baris, status di baris berikutnya. Di layar lebar keduanya satu baris di bawah nama. --}}
        <div class="b-meta contents text-base text-teks-lemah md:flex md:flex-wrap md:items-center md:gap-x-3 md:gap-y-1.5">
            <span class="b-satuan">per {{ $produk->satuan }}</span>
            <span class="b-status flex flex-wrap items-center gap-x-3 gap-y-1.5">
                @if (! $produk->tersedia)
                    <x-cap warna="bahaya">Habis</x-cap>
                @else
                    <span class="inline-flex items-center gap-1.5 font-semibold text-aksen-tulisan"><span class="size-1.5 rounded-full bg-hijau-segar" aria-hidden="true"></span>Tersedia</span>
                    @if ($produk->is_unggulan)
                        <span class="tag-pilihan">Pilihan toko</span>
                    @endif
                @endif
            </span>
        </div>
        <span class="b-titik" aria-hidden="true"></span>
        <x-harga :nilai="$produk->harga" :class="$kelasHarga" />
    </div>

    <form method="POST" action="{{ route('keranjang.store') }}" class="col-span-2 md:col-span-1">
        @csrf
        <input type="hidden" name="produk_id" value="{{ $produk->id }}">
        <x-tombol type="submit" ukuran="besar" class="w-full md:w-auto md:min-w-32" :disabled="! $produk->tersedia"
                  aria-label="{{ $produk->tersedia ? 'Tambah '.$produk->nama_produk.' ke keranjang' : $produk->nama_produk.' sedang habis' }}">
            <x-icon nama="cart" ukuran="size-5" /> {{ $produk->tersedia ? 'Tambah' : 'Habis' }}
        </x-tombol>
    </form>
</article>
