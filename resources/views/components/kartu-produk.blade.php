@props(['produk', 'urut' => 0])

<article style="--urut: {{ $urut % 8 }}" class="muncul group flex flex-col overflow-hidden rounded-2xl border border-garis bg-kartu transition duration-300 hover:-translate-y-1 hover:border-aksen/40 hover:shadow-[0_18px_36px_-18px_rgba(23,77,53,0.4)]">
    <a href="{{ route('produk.show', $produk->slug) }}" class="relative block bg-perhatian" tabindex="-1" aria-hidden="true">
        <x-gambar-produk :produk="$produk" class="aspect-square !bg-transparent" />
        @if (! $produk->tersedia)
            <span class="absolute left-3 top-3 rounded-full bg-burgundy px-3 py-1 text-xs font-bold text-white">Habis</span>
        @elseif ($produk->is_unggulan)
            <span class="absolute left-3 top-3 rounded-full bg-emas px-3 py-1 text-xs font-bold text-[#1F2420]">Pilihan toko</span>
        @endif
    </a>
    <div class="flex flex-1 flex-col p-4 sm:p-5">
        <p class="text-xs font-bold uppercase tracking-[0.12em] text-aksen-tulisan">{{ $produk->category->nama_kategori }}</p>
        <h3 class="mt-1.5 text-base font-bold leading-snug sm:text-[17px]">
            <a href="{{ route('produk.show', $produk->slug) }}" class="-my-1.5 inline-block py-1.5 hover:underline focus:outline-none focus-visible:underline">{{ $produk->nama_produk }}</a>
        </h3>
        <p class="mt-1 text-sm text-teks-lemah">per {{ $produk->satuan }}</p>
        <p class="mt-auto pt-3 font-display text-[22px] font-semibold lining-nums tabular-nums text-teks">@rupiah($produk->harga)</p>
        <p @class(['mt-0.5 text-sm font-semibold', 'text-aksen-tulisan' => $produk->tersedia, 'text-bahaya' => ! $produk->tersedia])>
            {{ $produk->tersedia ? 'Tersedia' : 'Habis' }}
        </p>

        <form method="POST" action="{{ route('keranjang.store') }}" class="mt-4">
            @csrf
            <input type="hidden" name="produk_id" value="{{ $produk->id }}">
            <x-button type="submit" ukuran="besar" class="w-full !px-3" :disabled="! $produk->tersedia" aria-label="{{ $produk->tersedia ? 'Tambah '.$produk->nama_produk.' ke keranjang' : $produk->nama_produk.' sedang habis' }}">
                <x-icon nama="cart" ukuran="size-5" /> {{ $produk->tersedia ? 'Tambah' : 'Habis' }}
            </x-button>
        </form>
    </div>
</article>
