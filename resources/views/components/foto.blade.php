@props(['produk', 'besar' => false])

{{-- Foto produk, atau label kemasan bila belum ada foto (tidak ada foto palsu).
     Kecil: dipakai di daftar. Besar: halaman detail; label memuat nama produk supaya terbaca sebagai kemasan, bukan kotak kosong. --}}
<div {{ $attributes->class(['foto']) }} @unless ($produk->gambar) data-tanpa-foto @endunless>
    @if ($produk->gambar)
        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" loading="lazy" class="size-full object-cover">
    @elseif ($besar)
        <div class="label-kemasan label-kemasan-besar grid size-full place-items-center px-9 py-10 text-center" role="img" aria-label="Label {{ $produk->nama_produk }}, foto produk belum tersedia">
            <div class="flex flex-col items-center">
                <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-14">
                <p class="mt-3 text-sm font-semibold text-teks-lemah">{{ $produk->category?->nama_kategori }}</p>
                <span class="my-4 block h-px w-10 bg-current opacity-40"></span>
                <p class="toko-judul text-3xl !text-aksen-tulisan sm:text-4xl">{{ $produk->nama_produk }}</p>
                <p class="mt-4 text-sm font-semibold text-teks-lemah">per {{ $produk->satuan }}</p>
            </div>
        </div>
    @else
        <div class="label-kemasan grid size-full place-items-center" aria-hidden="true">
            <x-ikon-kategori :nama="$produk->category?->nama_kategori ?? ''" polos ukuran="size-7 [stroke-width:1.5]" />
        </div>
    @endif
</div>
