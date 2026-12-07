@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('konten')
    @php
        $tutup = $toko->pesanTutup();
        $gratisOngkir = \App\Models\Order::gratisOngkirMinimal();
        // Kotak "Baking Corner" menuju kategori tepung bila ada; kalau tidak, ke semua produk.
        $kategoriKue = $kategori->first(fn ($k) => str_contains(strtolower($k->nama_kategori), 'tepung'));
        $tautanKue = $kategoriKue ? route('produk.index', ['kategori' => $kategoriKue->slug]) : route('produk.index');
    @endphp

    {{-- Hero (R3): pesan utama dan tombol belanja langsung terlihat di HP; dua pintu masuk (Isi Dapur, Baking Corner) di sampingnya.
         Banner promo dipindah ke slot sendiri di bawah hero (keputusan PO D-UX-4, 7 Des 2026). --}}
    <x-container class="pt-4 md:pt-8">
        <section aria-labelledby="judul-hero" class="area-merek overflow-hidden rounded-[28px] px-6 py-9 sm:px-10 md:py-14 lg:px-14 lg:py-16">
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-12">
                <div class="lg:col-span-7">
                    <p class="label-atas text-sorot">{{ $toko->alamat_toko }}</p>
                    <h1 id="judul-hero" class="judul-1 mt-4">Sembako dan bahan kue, dipesan dari rumah.</h1>
                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-teks-lemah md:text-xl">Pilih barang, kirim pesanan, lalu admin menghubungi Anda lewat WhatsApp. Ambil di toko atau minta diantar.</p>
                    <div class="mt-7 flex flex-wrap gap-3">
                        <x-button varian="emas" ukuran="besar" :href="route('produk.index')">Mulai belanja <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                        <x-button varian="garis" ukuran="besar" :href="route('status.cek')">Cek status pesanan</x-button>
                    </div>
                    <ul class="mt-8 flex flex-wrap gap-2 text-sm font-semibold sm:text-[15px]">
                        <li class="inline-flex items-center gap-2 rounded-full bg-netral-lembut px-3.5 py-2"><x-icon nama="store" ukuran="size-4 text-sorot" /> Ambil di toko atau diantar</li>
                        <li class="inline-flex items-center gap-2 rounded-full bg-netral-lembut px-3.5 py-2"><x-icon nama="shield" ukuran="size-4 text-sorot" /> Bayar tunai atau Transfer/QRIS</li>
                        <li class="inline-flex items-center gap-2 rounded-full bg-netral-lembut px-3.5 py-2"><x-icon nama="truck" ukuran="size-4 text-sorot" /> Gratis ongkir mulai @rupiah($gratisOngkir)</li>
                    </ul>
                </div>

                <div class="grid gap-4 sm:grid-cols-2 lg:col-span-5 lg:grid-cols-1">
                    <a href="{{ route('produk.index') }}"
                       class="group relative isolate flex min-h-40 flex-col justify-between overflow-hidden rounded-3xl bg-emas p-6 text-[#12301F] transition-transform duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-white/70 lg:min-h-48 lg:p-7">
                        <x-icon nama="wheat" ukuran="pointer-events-none absolute -right-6 -bottom-8 -z-10 size-44 opacity-[0.16] [stroke-width:1]" />
                        <div>
                            <h2 class="font-display text-[32px] leading-none font-bold tracking-[-0.03em] lg:text-[40px]">Isi Dapur</h2>
                            <span class="mt-2 block text-base font-medium">Kebutuhan harian, sekali pesan.</span>
                        </div>
                        <span class="mt-5 inline-flex items-center gap-2 text-base font-bold">Belanja sembako <x-icon nama="arrow-right" ukuran="size-5 transition-transform group-hover:translate-x-1" /></span>
                    </a>
                    <a href="{{ $tautanKue }}"
                       class="group relative isolate flex min-h-40 flex-col justify-between overflow-hidden rounded-3xl bg-krem-hangat p-6 text-burgundy transition-transform duration-200 hover:-translate-y-0.5 focus:outline-none focus-visible:ring-4 focus-visible:ring-white/70 lg:min-h-48 lg:p-7">
                        <x-icon nama="cookie" ukuran="pointer-events-none absolute -right-6 -bottom-8 -z-10 size-44 opacity-[0.14] [stroke-width:1]" />
                        <div>
                            <h2 class="font-display text-[32px] leading-none font-bold tracking-[-0.03em] lg:text-[40px]">Baking Corner</h2>
                            <span class="mt-2 block text-base font-medium text-[#5A2020]">Bahan kue, siap untuk resep Anda.</span>
                        </div>
                        <span class="mt-5 inline-flex items-center gap-2 text-base font-bold">Lihat bahan kue <x-icon nama="arrow-right" ukuran="size-5 transition-transform group-hover:translate-x-1" /></span>
                    </a>
                </div>
            </div>
        </section>
    </x-container>

    @if ($tutup)
        <x-container class="mt-6">
            <div role="status" class="flex items-start gap-3 rounded-2xl border border-peringatan/30 bg-peringatan-lembut px-5 py-4">
                <x-icon nama="clock" ukuran="size-6 mt-0.5 shrink-0 text-peringatan" />
                <p><b>{{ $tutup }}</b> Anda tetap bisa melihat produk dan mengisi keranjang.</p>
            </div>
        </x-container>
    @endif

    {{-- Slot promo: banner buatan PO (D-15) dengan penjelasan dalam teks --}}
    <x-container class="mt-14 md:mt-20">
        <section aria-labelledby="judul-promo" class="grid items-center gap-6 overflow-hidden rounded-[28px] border border-garis bg-kartu p-4 sm:p-6 lg:grid-cols-12 lg:gap-10 lg:p-8">
            <a href="{{ route('produk.index') }}" class="block overflow-hidden rounded-2xl focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus lg:col-span-7">
                <img src="{{ asset('images/promo/gratis-ongkir-1600.jpg') }}"
                     srcset="{{ asset('images/promo/gratis-ongkir-800.jpg') }} 800w, {{ asset('images/promo/gratis-ongkir-1600.jpg') }} 1600w"
                     sizes="(min-width: 1024px) 680px, 100vw" width="1600" height="1195" loading="lazy"
                     alt="Banner promo Toko 10: gratis ongkir untuk belanja minimal Rp50.000, khusus wilayah Pagesangan dan Sepanjang."
                     class="h-auto w-full transition-transform duration-500 hover:scale-[1.02]">
            </a>
            <div class="px-2 pb-2 lg:col-span-5 lg:px-0">
                <p class="label-atas text-aksen-tulisan">Promo</p>
                <h2 id="judul-promo" class="judul-2 mt-3">Gratis ongkir mulai @rupiah($gratisOngkir)</h2>
                <p class="mt-4 text-lg text-teks-lemah">Khusus wilayah Pagesangan dan Sepanjang. Belanja kebutuhan Anda, kami antar sampai ke rumah. Ongkir dihitung dari subtotal barang.</p>
                <x-button ukuran="besar" :href="route('produk.index')" class="mt-6">Belanja sekarang</x-button>
            </div>
        </section>
    </x-container>

    {{-- Kategori --}}
    @if ($kategori->isNotEmpty())
        <section class="mt-16 md:mt-24" aria-labelledby="judul-kategori">
            <x-container>
                <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                    <h2 id="judul-kategori" class="judul-2">Belanja per kategori</h2>
                    <a href="{{ route('produk.index') }}" class="tautan inline-flex min-h-11 items-center">Lihat semua produk</a>
                </div>
                <ul class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-4 lg:grid-cols-6">
                    @foreach ($kategori as $k)
                        <li>
                            <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}"
                               class="group flex h-full items-center gap-3 rounded-2xl border border-garis bg-kartu p-3 transition-[border-color,box-shadow] duration-200 hover:border-garis-tegas hover:shadow-kartu focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus sm:flex-col sm:items-start sm:gap-4 sm:p-5">
                                <x-ikon-kategori :nama="$k->nama_kategori" class="size-12 shrink-0 rounded-xl sm:size-14" ukuran="size-6 sm:size-7" />
                                <span class="min-w-0">
                                    <span class="block font-display text-lg leading-tight font-bold tracking-[-0.015em] sm:text-xl">{{ $k->nama_kategori }}</span>
                                    <span class="mt-1 block text-[15px] tabular-nums text-teks-lemah">{{ $k->products_count }} produk</span>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-container>
        </section>
    @endif

    {{-- Produk pilihan: grid kartu --}}
    <section class="mt-16 md:mt-24" aria-labelledby="judul-produk">
        <x-container>
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                <div>
                    <h2 id="judul-produk" class="judul-2">Produk pilihan</h2>
                    <p class="mt-2 text-lg text-teks-lemah">Pilihan toko tampil lebih dulu, disusul produk terbaru.</p>
                </div>
                <a href="{{ route('produk.index') }}" class="tautan inline-flex min-h-11 items-center">Lihat semua produk</a>
            </div>
            @if ($produk->isEmpty())
                <p class="mt-7 rounded-2xl border border-dashed border-garis-tegas p-10 text-center text-teks-lemah">Belum ada produk yang ditampilkan.</p>
            @else
                <div class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                    @foreach ($produk as $p)
                        <x-kartu-produk :produk="$p" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </section>

    {{-- Cara memesan: urutan nyata, jadi bernomor --}}
    <section class="mt-16 md:mt-24" aria-labelledby="judul-cara">
        <x-container>
            <h2 id="judul-cara" class="judul-2">Cara memesan</h2>
            <ol class="mt-7 grid gap-4 md:grid-cols-3 md:gap-5">
                @foreach ([
                    ['Pilih produk', 'Masukkan barang yang Anda butuhkan ke keranjang.'],
                    ['Checkout', 'Isi nama dan WhatsApp, pilih ambil di toko atau diantarkan, lalu metode pembayaran.'],
                    ['Tunggu konfirmasi', 'Admin memeriksa pesanan dan menghubungi Anda lewat WhatsApp bila perlu.'],
                ] as [$judul, $isi])
                    <li class="rounded-2xl border border-garis bg-kartu p-6">
                        <span class="grid size-11 place-items-center rounded-full bg-aksen font-display text-xl font-bold text-aksen-teks" aria-hidden="true">{{ $loop->iteration }}</span>
                        <h3 class="judul-3 mt-5">{{ $judul }}</h3>
                        <p class="mt-2 text-lg text-teks-lemah">{{ $isi }}</p>
                    </li>
                @endforeach
            </ol>
            <div class="mt-8 flex flex-wrap gap-3">
                <x-button ukuran="besar" :href="route('produk.index')">Mulai belanja</x-button>
                <x-button ukuran="besar" varian="garis" :href="route('status.cek')">Cek status pesanan</x-button>
            </div>
        </x-container>
    </section>
@endsection
