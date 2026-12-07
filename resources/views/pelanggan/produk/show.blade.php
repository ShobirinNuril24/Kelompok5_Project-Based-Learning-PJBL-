@extends('layouts.pelanggan')

@section('judul', $produk->nama_produk)

@section('konten')
    <x-container class="py-6 md:py-10">
        <nav class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[15px] text-teks-lemah" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">Beranda</a> <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index') }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">Produk</a> <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index', ['kategori' => $produk->category->slug]) }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">{{ $produk->category->nama_kategori }}</a>
        </nav>

        <div class="mt-6 grid gap-10 lg:grid-cols-12 lg:gap-16">
            {{-- Foto produk, atau label kemasan bila belum ada foto --}}
            <div class="lg:col-span-5">
                <div class="relative bg-kertas p-2.5 shadow-[0_34px_50px_-36px_rgba(23,77,53,0.55)] outline outline-1 outline-offset-[7px] outline-garis-tegas/50 sm:p-3">
                    <x-foto :produk="$produk" besar class="aspect-[4/5]" />
                    @unless ($produk->tersedia)
                        <x-cap warna="bahaya" class="absolute left-6 top-6 bg-kertas px-3 py-1 text-base sm:left-7 sm:top-7">Sedang habis</x-cap>
                    @endunless
                </div>
            </div>

            <div class="flex flex-col lg:col-span-7">
                <h1 class="toko-judul text-4xl md:text-6xl">{{ $produk->nama_produk }}</h1>

                <div class="mt-6 flex flex-wrap items-baseline gap-x-3 gap-y-1 border-y border-garis py-5">
                    <x-harga :nilai="$produk->harga" class="text-[52px] leading-none text-aksen-tulisan md:text-6xl" />
                    <span class="text-lg text-teks-lemah">/ {{ $produk->satuan }}</span>
                </div>

                <p class="mt-4 flex flex-wrap items-center gap-3">
                    @if ($produk->tersedia)
                        <span class="inline-flex items-center gap-2 text-lg font-bold text-aksen-tulisan"><span class="size-2.5 rounded-full bg-hijau-segar" aria-hidden="true"></span>Tersedia</span>
                    @else
                        <x-cap warna="bahaya">Habis</x-cap>
                    @endif
                </p>

                @if ($produk->deskripsi)
                    <p class="mt-5 max-w-prose text-lg leading-relaxed text-teks-lemah">{{ $produk->deskripsi }}</p>
                @endif

                <form method="POST" action="{{ route('keranjang.store') }}" class="mt-8 border-t-2 border-teks pt-6"
                      x-data="{ n: 1, maks: {{ \App\Models\Product::MAKS_JUMLAH }} }">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                    <label for="jumlah" class="toko-label">Jumlah</label>
                    <div class="flex flex-wrap items-stretch gap-3">
                        <div class="stepper">
                            <button type="button" @click="n = Math.max(1, (+n || 1) - 1)" aria-label="Kurangi jumlah" @disabled(! $produk->tersedia)><x-icon nama="minus" /></button>
                            <input id="jumlah" type="number" name="jumlah" min="1" max="{{ \App\Models\Product::MAKS_JUMLAH }}" value="1" x-model="n" @disabled(! $produk->tersedia)>
                            <button type="button" @click="n = Math.min(maks, (+n || 0) + 1)" aria-label="Tambah jumlah" @disabled(! $produk->tersedia)><x-icon nama="plus" /></button>
                        </div>
                        <x-tombol type="submit" ukuran="besar" class="w-full sm:w-auto sm:min-w-64" :disabled="! $produk->tersedia">
                            <x-icon nama="cart" ukuran="size-5" /> {{ $produk->tersedia ? 'Tambah ke Keranjang' : 'Sedang Habis' }}
                        </x-tombol>
                    </div>
                </form>

                <ul class="mt-8 divide-y divide-garis border-y border-garis text-[17px]">
                    <li class="flex gap-4 py-4"><x-icon nama="store" ukuran="size-6 mt-0.5 shrink-0 text-aksen-tulisan [stroke-width:1.5]" /> <span>Ambil di toko, {{ $toko->alamat_toko }}</span></li>
                    <li class="flex gap-4 py-4"><x-icon nama="truck" ukuran="size-6 mt-0.5 shrink-0 text-aksen-tulisan [stroke-width:1.5]" /> <span>Bisa diantar; gratis ongkir untuk belanja mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</span></li>
                    <li class="flex gap-4 py-4"><x-icon nama="shield" ukuran="size-6 mt-0.5 shrink-0 text-aksen-tulisan [stroke-width:1.5]" /> <span>Harga diperiksa ulang oleh sistem saat pesanan dikirim</span></li>
                </ul>
            </div>
        </div>
    </x-container>
@endsection
