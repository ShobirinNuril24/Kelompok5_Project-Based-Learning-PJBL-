@extends('layouts.pelanggan')

@section('judul', $produk->nama_produk)

@section('konten')
    <x-container class="pt-6 md:pt-10">
        <nav class="flex flex-wrap items-center gap-x-2 text-[15px] text-teks-lemah" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">Beranda</a> <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index') }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">Produk</a> <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index', ['kategori' => $produk->category->slug]) }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">{{ $produk->category->nama_kategori }}</a>
        </nav>

        {{-- Detail produk (R3): di HP media diperkecil supaya nama, harga, jumlah, dan tombol tampil di layar pertama --}}
        <div class="mt-4 grid gap-5 sm:gap-7 lg:grid-cols-12 lg:gap-14">
            <div class="lg:col-span-6">
                <div class="relative overflow-hidden rounded-[28px] border border-garis">
                    <x-media-produk :produk="$produk" besar class="aspect-[5/2] sm:aspect-[16/10] lg:aspect-square" />
                    @unless ($produk->tersedia)
                        <x-badge warna="bahaya" class="status-besar absolute top-4 left-4">Sedang habis</x-badge>
                    @endunless
                </div>
            </div>

            <div class="flex flex-col lg:col-span-6 lg:pt-2">
                <p class="text-base font-semibold text-aksen-tulisan">{{ $produk->category->nama_kategori }}</p>
                <h1 class="judul-1 mt-2">{{ $produk->nama_produk }}</h1>

                <div class="mt-5 flex flex-wrap items-center gap-x-4 gap-y-3">
                    <p class="font-display text-[40px] leading-none font-bold tracking-[-0.02em] tabular-nums md:text-5xl">@rupiah($produk->harga)</p>
                    <span class="text-lg text-teks-lemah">per {{ $produk->satuan }}</span>
                    @if ($produk->tersedia)
                        <x-badge warna="sukses" class="status-besar">Tersedia</x-badge>
                    @else
                        <x-badge warna="bahaya" class="status-besar">Habis</x-badge>
                    @endif
                </div>

                <form method="POST" action="{{ route('keranjang.store') }}" class="mt-5 rounded-3xl border border-garis bg-kartu p-4 sm:mt-7 sm:p-6"
                      x-data="{ n: 1, maks: {{ \App\Models\Product::MAKS_JUMLAH }} }">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                    <label for="jumlah" class="mb-2 block text-base font-semibold">Jumlah</label>
                    <div class="flex flex-wrap items-stretch gap-3">
                        <div class="stepper">
                            <button type="button" @click="n = Math.max(1, (+n || 1) - 1)" aria-label="Kurangi jumlah" @disabled(! $produk->tersedia)><x-icon nama="minus" /></button>
                            <input id="jumlah" type="number" name="jumlah" min="1" max="{{ \App\Models\Product::MAKS_JUMLAH }}" value="1" x-model="n" @disabled(! $produk->tersedia)>
                            <button type="button" @click="n = Math.min(maks, (+n || 0) + 1)" aria-label="Tambah jumlah" @disabled(! $produk->tersedia)><x-icon nama="plus" /></button>
                        </div>
                        <x-button type="submit" ukuran="besar" class="w-full sm:w-auto sm:min-w-64 sm:flex-1" :disabled="! $produk->tersedia">
                            <x-icon nama="cart" ukuran="size-5" /> {{ $produk->tersedia ? 'Tambah ke Keranjang' : 'Sedang Habis' }}
                        </x-button>
                    </div>
                </form>

                @if ($produk->deskripsi)
                    <div class="mt-7">
                        <h2 class="judul-3">Keterangan</h2>
                        <p class="mt-2 max-w-prose text-lg leading-relaxed text-teks-lemah">{{ $produk->deskripsi }}</p>
                    </div>
                @endif

                <ul class="mt-7 grid gap-3 text-base sm:grid-cols-3">
                    <li class="flex gap-3 rounded-2xl bg-netral-lembut p-4 sm:flex-col"><x-icon nama="store" ukuran="size-6 shrink-0 text-aksen-tulisan" /> <span>Ambil di toko, {{ $toko->alamat_toko }}</span></li>
                    <li class="flex gap-3 rounded-2xl bg-netral-lembut p-4 sm:flex-col"><x-icon nama="truck" ukuran="size-6 shrink-0 text-aksen-tulisan" /> <span>Bisa diantar; gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</span></li>
                    <li class="flex gap-3 rounded-2xl bg-netral-lembut p-4 sm:flex-col"><x-icon nama="shield" ukuran="size-6 shrink-0 text-aksen-tulisan" /> <span>Harga diperiksa ulang oleh sistem saat pesanan dikirim</span></li>
                </ul>
            </div>
        </div>
    </x-container>
@endsection
