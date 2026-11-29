@extends('layouts.pelanggan')

@section('judul', $produk->nama_produk)

@section('konten')
    <x-container class="py-6 md:py-10">
        <nav class="flex flex-wrap items-center gap-2 text-sm text-teks-lemah" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}" class="hover:text-teks hover:underline">Beranda</a> <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index') }}" class="hover:text-teks hover:underline">Produk</a> <span aria-hidden="true">/</span>
            <a href="{{ route('produk.index', ['kategori' => $produk->category->slug]) }}" class="hover:text-teks hover:underline">{{ $produk->category->nama_kategori }}</a>
        </nav>

        <div class="mt-5 grid gap-8 md:grid-cols-2 lg:gap-14">
            <div class="relative overflow-hidden rounded-3xl border border-garis bg-perhatian">
                <x-gambar-produk :produk="$produk" class="aspect-square !bg-transparent" />
                @unless ($produk->tersedia)
                    <span class="absolute left-4 top-4 rounded-full bg-burgundy px-4 py-1.5 text-sm font-bold text-white">Sedang habis</span>
                @endunless
            </div>

            <div class="flex flex-col">
                <p class="toko-eyebrow">{{ $produk->category->nama_kategori }}</p>
                <h1 class="toko-judul mt-2 text-3xl leading-tight md:text-[44px]">{{ $produk->nama_produk }}</h1>

                <p class="mt-5 flex flex-wrap items-baseline gap-x-2">
                    <span class="text-4xl font-extrabold tabular-nums">@rupiah($produk->harga)</span>
                    <span class="text-lg text-teks-lemah">/ {{ $produk->satuan }}</span>
                </p>
                <p class="mt-3">
                    @if ($produk->tersedia)
                        <span class="inline-flex items-center gap-2 rounded-full bg-aksen-lembut px-3 py-1 text-sm font-bold text-aksen-tulisan"><x-icon nama="check" ukuran="size-4" /> Tersedia</span>
                    @else
                        <span class="inline-flex items-center gap-2 rounded-full bg-bahaya-lembut px-3 py-1 text-sm font-bold text-bahaya"><x-icon nama="alert" ukuran="size-4" /> Habis</span>
                    @endif
                </p>

                @if ($produk->deskripsi)
                    <p class="mt-5 text-lg text-teks-lemah">{{ $produk->deskripsi }}</p>
                @endif

                <form method="POST" action="{{ route('keranjang.store') }}" class="mt-8 rounded-2xl border border-garis bg-kartu p-5"
                      x-data="{ n: 1, maks: {{ \App\Models\Product::MAKS_JUMLAH }} }">
                    @csrf
                    <input type="hidden" name="produk_id" value="{{ $produk->id }}">
                    <label for="jumlah" class="toko-label">Jumlah</label>
                    <div class="flex flex-wrap items-stretch gap-3">
                        <div class="flex items-stretch overflow-hidden rounded-xl border border-garis bg-kartu">
                            <button type="button" @click="n = Math.max(1, (+n || 1) - 1)" aria-label="Kurangi jumlah" @disabled(! $produk->tersedia)
                                    class="grid w-12 place-items-center hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-fokus disabled:opacity-40"><x-icon nama="minus" /></button>
                            <input id="jumlah" type="number" name="jumlah" min="1" max="{{ \App\Models\Product::MAKS_JUMLAH }}" value="1" x-model="n" @disabled(! $produk->tersedia)
                                   class="min-h-12 w-16 border-x border-garis bg-transparent text-center text-lg font-bold tabular-nums focus:outline-none focus:ring-2 focus:ring-inset focus:ring-fokus [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                            <button type="button" @click="n = Math.min(maks, (+n || 0) + 1)" aria-label="Tambah jumlah" @disabled(! $produk->tersedia)
                                    class="grid w-12 place-items-center hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-fokus disabled:opacity-40"><x-icon nama="plus" /></button>
                        </div>
                        <x-button type="submit" ukuran="besar" class="flex-1 sm:flex-none" :disabled="! $produk->tersedia">
                            <x-icon nama="cart" ukuran="size-5" /> {{ $produk->tersedia ? 'Tambah ke Keranjang' : 'Sedang Habis' }}
                        </x-button>
                    </div>
                </form>

                <ul class="mt-6 space-y-3 text-teks-lemah">
                    <li class="flex gap-3"><x-icon nama="store" ukuran="size-5 mt-0.5 shrink-0 text-aksen-tulisan" /> Ambil di toko, {{ $toko->alamat_toko }}</li>
                    <li class="flex gap-3"><x-icon nama="truck" ukuran="size-5 mt-0.5 shrink-0 text-aksen-tulisan" /> Bisa diantar; gratis ongkir untuk belanja mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</li>
                    <li class="flex gap-3"><x-icon nama="shield" ukuran="size-5 mt-0.5 shrink-0 text-aksen-tulisan" /> Harga diperiksa ulang oleh sistem saat pesanan dikirim</li>
                </ul>
            </div>
        </div>
    </x-container>
@endsection
