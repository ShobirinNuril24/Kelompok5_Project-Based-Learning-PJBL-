@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('konten')
    @php
        $tutup = $toko->pesanTutup();
        // Kotak "Baking Corner" menuju kategori tepung bila ada; kalau tidak, ke semua produk.
        $kategoriKue = $kategori->first(fn ($k) => str_contains(strtolower($k->nama_kategori), 'tepung'));
        $tautanKue = $kategoriKue ? route('produk.index', ['kategori' => $kategoriKue->slug]) : route('produk.index');
    @endphp

    {{-- Hero: banner kampanye + dua kotak iklan (Arah A) --}}
    <section aria-label="Promosi">
        <x-container class="grid gap-4 py-5 md:gap-5 md:py-8 lg:grid-cols-12">
            <a href="{{ route('produk.index') }}"
               class="group block overflow-hidden rounded-3xl border border-garis bg-perhatian focus:outline-none focus-visible:ring-4 focus-visible:ring-fokus/40 lg:col-span-8">
                <img src="{{ asset('images/promo/gratis-ongkir-1600.jpg') }}"
                     srcset="{{ asset('images/promo/gratis-ongkir-800.jpg') }} 800w, {{ asset('images/promo/gratis-ongkir-1600.jpg') }} 1600w"
                     sizes="(min-width: 1024px) 66vw, 100vw" width="1600" height="1195" fetchpriority="high"
                     alt="Promo Toko 10: gratis ongkir untuk belanja minimal Rp50.000, khusus wilayah Pagesangan dan Sepanjang. Belanja kebutuhanmu, kami antar sampai ke rumah. Belanja sekarang."
                     class="size-full object-cover transition duration-500 group-hover:scale-[1.01]">
            </a>

            <div class="grid gap-4 sm:grid-cols-2 md:gap-5 lg:col-span-4 lg:grid-cols-1">
                <a href="{{ route('produk.index') }}"
                   class="group relative flex min-h-56 flex-col justify-end overflow-hidden rounded-3xl bg-forest p-6 text-krem-hangat focus:outline-none focus-visible:ring-4 focus-visible:ring-fokus/40 md:p-7">
                    <x-icon nama="store" ukuran="absolute -right-6 -top-6 size-44 text-white/[0.06]" />
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-emas">Isi Dapur</span>
                    <strong class="mt-2 font-display text-[28px] font-semibold leading-[1.1] text-white">Kebutuhan harian, sekali pesan.</strong>
                    <span class="mt-4 inline-flex items-center gap-2 font-bold text-emas">Belanja sembako <x-icon nama="arrow-right" ukuran="size-4 transition group-hover:translate-x-1" /></span>
                </a>
                <a href="{{ $tautanKue }}"
                   class="group relative flex min-h-56 flex-col justify-end overflow-hidden rounded-3xl border border-emas/50 bg-krem-hangat p-6 text-[#1F2420] focus:outline-none focus-visible:ring-4 focus-visible:ring-fokus/40 md:p-7">
                    <x-icon nama="cookie" ukuran="absolute -right-6 -top-6 size-44 text-burgundy/[0.07]" />
                    <span class="text-xs font-bold uppercase tracking-[0.16em] text-burgundy">Baking Corner</span>
                    <strong class="mt-2 font-display text-[28px] font-semibold leading-[1.1]">Bahan kue, siap untuk resep Anda.</strong>
                    <span class="mt-4 inline-flex items-center gap-2 font-bold text-burgundy">Lihat bahan kue <x-icon nama="arrow-right" ukuran="size-4 transition group-hover:translate-x-1" /></span>
                </a>
            </div>
        </x-container>
    </section>

    {{-- Status toko --}}
    @if ($tutup)
        <x-container class="pb-2">
            <div role="status" class="flex items-start gap-3 rounded-2xl border border-emas/60 bg-perhatian px-5 py-4">
                <x-icon nama="clock" ukuran="size-6 mt-0.5 shrink-0 text-burgundy" />
                <p><b>{{ $tutup }}</b> Anda tetap bisa melihat produk dan mengisi keranjang.</p>
            </div>
        </x-container>
    @endif

    {{-- Layanan --}}
    <section aria-label="Layanan toko">
        <x-container class="py-4">
            <ul class="grid gap-3 rounded-2xl border border-garis bg-kartu p-4 sm:grid-cols-3 sm:p-5">
                <li class="flex items-center gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="store" ukuran="size-6" /></span>
                    <span><b class="block">Ambil di toko</b><span class="text-sm text-teks-lemah">{{ \Illuminate\Support\Str::limit($toko->alamat_toko, 40) }}</span></span>
                </li>
                <li class="flex items-center gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="truck" ukuran="size-6" /></span>
                    <span><b class="block">Pesanan diantar</b><span class="text-sm text-teks-lemah">Gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</span></span>
                </li>
                <li class="flex items-center gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="shield" ukuran="size-6" /></span>
                    <span><b class="block">Bayar mudah</b><span class="text-sm text-teks-lemah">Tunai, transfer, atau QRIS</span></span>
                </li>
            </ul>
        </x-container>
    </section>

    {{-- Kategori --}}
    @if ($kategori->isNotEmpty())
        <section class="py-10 md:py-14" aria-labelledby="judul-kategori">
            <x-container>
                <p class="toko-eyebrow">Jelajahi toko</p>
                <h2 id="judul-kategori" class="toko-judul mt-1 text-3xl md:text-4xl">Belanja per kategori</h2>
                <div class="mt-6 grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-4 lg:grid-cols-6">
                    @foreach ($kategori as $k)
                        <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}"
                           class="group flex flex-col gap-3 rounded-2xl border border-garis bg-kartu p-5 transition hover:-translate-y-0.5 hover:border-aksen focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus">
                            <span class="grid size-12 place-items-center rounded-full bg-perhatian font-display text-xl font-semibold text-aksen-tulisan ring-1 ring-emas/50" aria-hidden="true">{{ mb_substr($k->nama_kategori, 0, 1) }}</span>
                            <span>
                                <span class="block font-bold">{{ $k->nama_kategori }}</span>
                                <span class="text-sm text-teks-lemah">{{ $k->products_count }} produk</span>
                            </span>
                        </a>
                    @endforeach
                </div>
            </x-container>
        </section>
    @endif

    {{-- Produk pilihan --}}
    <section class="pb-10 md:pb-14" aria-labelledby="judul-produk">
        <x-container>
            <div class="flex flex-wrap items-end justify-between gap-x-6 gap-y-2">
                <div>
                    <p class="toko-eyebrow">Dari rak kami</p>
                    <h2 id="judul-produk" class="toko-judul mt-1 text-3xl md:text-4xl">Produk pilihan</h2>
                </div>
                <a href="{{ route('produk.index') }}" class="inline-flex min-h-11 items-center gap-2 font-bold text-aksen-tulisan hover:underline">
                    Lihat semua produk <x-icon nama="arrow-right" ukuran="size-4" />
                </a>
            </div>
            @if ($produk->isEmpty())
                <p class="mt-6 rounded-2xl border border-dashed border-garis p-10 text-center text-teks-lemah">Belum ada produk yang ditampilkan.</p>
            @else
                <div class="mt-6 grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5 lg:grid-cols-4">
                    @foreach ($produk as $p)
                        <x-kartu-produk :produk="$p" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </section>

    {{-- Cara memesan --}}
    <section aria-labelledby="judul-cara">
        <x-container>
            <div class="rounded-3xl border border-emas/40 bg-perhatian px-6 py-10 md:px-12 md:py-14">
                <p class="toko-eyebrow">Mudah dan jelas</p>
                <h2 id="judul-cara" class="toko-judul mt-1 text-3xl md:text-4xl">Cara memesan</h2>
                <ol class="mt-8 grid gap-8 md:grid-cols-3">
                    <li>
                        <span class="font-display text-5xl font-semibold italic text-aksen-tulisan" aria-hidden="true">01</span>
                        <p class="mt-2 text-lg font-bold">Pilih produk</p>
                        <p class="mt-1 text-teks-lemah">Masukkan barang yang Anda butuhkan ke keranjang.</p>
                    </li>
                    <li>
                        <span class="font-display text-5xl font-semibold italic text-aksen-tulisan" aria-hidden="true">02</span>
                        <p class="mt-2 text-lg font-bold">Checkout</p>
                        <p class="mt-1 text-teks-lemah">Isi nama dan WhatsApp, pilih ambil di toko atau diantarkan, lalu metode pembayaran.</p>
                    </li>
                    <li>
                        <span class="font-display text-5xl font-semibold italic text-aksen-tulisan" aria-hidden="true">03</span>
                        <p class="mt-2 text-lg font-bold">Tunggu konfirmasi</p>
                        <p class="mt-1 text-teks-lemah">Admin memeriksa pesanan dan menghubungi Anda lewat WhatsApp bila perlu.</p>
                    </li>
                </ol>
                <div class="mt-10 flex flex-wrap gap-3">
                    <x-button ukuran="besar" :href="route('produk.index')">Mulai belanja <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                    <x-button ukuran="besar" varian="garis" :href="route('status.cek')"><x-icon nama="receipt" ukuran="size-5" /> Cek status pesanan</x-button>
                </div>
            </div>
        </x-container>
    </section>
@endsection
