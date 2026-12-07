@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('konten')
    @php
        $tutup = $toko->pesanTutup();
        // Kotak "Baking Corner" menuju kategori tepung bila ada; kalau tidak, ke semua produk.
        $kategoriKue = $kategori->first(fn ($k) => str_contains(strtolower($k->nama_kategori), 'tepung'));
        $tautanKue = $kategoriKue ? route('produk.index', ['kategori' => $kategoriKue->slug]) : route('produk.index');
    @endphp

    {{-- Hero: banner kampanye (keputusan D-15) di atas blok hutan --}}
    <section aria-label="Promosi" class="blok-hutan">
        <x-container class="grid items-center gap-10 pb-28 pt-10 md:pt-14 lg:grid-cols-12 lg:gap-14 lg:pb-36 lg:pt-20">
            {{-- S8: kolom 6/6 dan judul 60 px supaya judul tiga baris pada layar 1280 px ke atas (sebelumnya 5/7, 68 px, empat baris) --}}
            <div class="lg:col-span-6">
                <h1 class="masuk font-display text-[44px] font-semibold leading-[1.02] tracking-[-0.02em] text-balance text-krem-hangat sm:text-6xl">Sembako dan bahan kue, dipesan dari rumah.</h1>
                <p class="masuk mt-6 max-w-md text-lg leading-relaxed text-teks-lemah md:text-xl" style="--n: 2">Pilih barang, kirim pesanan, lalu admin menghubungi Anda lewat WhatsApp. Ambil di toko atau minta diantar.</p>
                <div class="masuk mt-8 flex flex-wrap gap-3" style="--n: 3">
                    <x-tombol varian="emas" ukuran="besar" :href="route('produk.index')">Mulai belanja</x-tombol>
                    <x-tombol varian="garis" ukuran="besar" :href="route('status.cek')">Cek status pesanan</x-tombol>
                </div>
            </div>

            {{-- Di HP banner tampil lebih dulu (keputusan D-15: banner adalah hero); urutan baca tetap judul lalu banner. --}}
            <div class="order-first lg:order-none lg:col-span-6">
                <a href="{{ route('produk.index') }}"
                   class="group block bg-krem-hangat p-2.5 shadow-[0_40px_70px_-35px_rgba(0,0,0,0.65)] outline outline-1 outline-offset-[7px] outline-sorot/70 focus:outline-none focus-visible:ring-4 focus-visible:ring-sorot sm:p-3.5">
                    <img src="{{ asset('images/promo/gratis-ongkir-1600.jpg') }}"
                         srcset="{{ asset('images/promo/gratis-ongkir-800.jpg') }} 800w, {{ asset('images/promo/gratis-ongkir-1600.jpg') }} 1600w"
                         sizes="(min-width: 1024px) 50vw, 100vw" width="1600" height="1195" fetchpriority="high"
                         alt="Promo Toko 10: gratis ongkir untuk belanja minimal Rp50.000, khusus wilayah Pagesangan dan Sepanjang. Belanja kebutuhanmu, kami antar sampai ke rumah. Belanja sekarang."
                         class="h-auto w-full">
                </a>
            </div>
        </x-container>
    </section>

    {{-- Dua pintu masuk (keputusan D-15): menumpang di tepi hero, tanpa foto --}}
    <section aria-label="Belanja menurut kebutuhan">
        <x-container class="relative z-10 -mt-20 grid gap-4 md:-mt-24 md:grid-cols-2 md:gap-6">
            <a href="{{ route('produk.index') }}"
               class="group relative isolate flex min-h-60 flex-col justify-between overflow-hidden bg-sorot p-7 text-[#12301F] focus:outline-none focus-visible:ring-4 focus-visible:ring-forest focus-visible:ring-offset-2 md:min-h-80 md:p-10">
                <x-icon nama="wheat" ukuran="pointer-events-none absolute -bottom-10 -right-8 -z-10 size-64 opacity-[0.14] [stroke-width:1] md:size-80" />
                <div>
                    <h2 class="font-display text-5xl font-semibold leading-none tracking-tight md:text-6xl">Isi Dapur</h2>
                    <p class="mt-4 max-w-xs text-lg font-medium leading-snug">Kebutuhan harian, sekali pesan.</p>
                </div>
                <span class="mt-8 inline-flex w-fit items-center border-b-2 border-current pb-0.5 text-base font-bold transition-[padding] group-hover:pr-3">Belanja sembako</span>
            </a>
            <a href="{{ $tautanKue }}"
               class="group relative isolate flex min-h-60 flex-col justify-between overflow-hidden bg-burgundy p-7 text-krem-hangat focus:outline-none focus-visible:ring-4 focus-visible:ring-burgundy focus-visible:ring-offset-2 md:min-h-80 md:p-10">
                <x-icon nama="cookie" ukuran="pointer-events-none absolute -bottom-10 -right-8 -z-10 size-64 opacity-[0.14] [stroke-width:1] md:size-80" />
                <div>
                    <h2 class="font-display text-5xl font-semibold leading-none tracking-tight md:text-6xl">Baking Corner</h2>
                    <p class="mt-4 max-w-xs text-lg font-medium leading-snug">Bahan kue, siap untuk resep Anda.</p>
                </div>
                <span class="mt-8 inline-flex w-fit items-center border-b-2 border-current pb-0.5 text-base font-bold transition-[padding] group-hover:pr-3">Lihat bahan kue</span>
            </a>
        </x-container>
    </section>

    {{-- Status toko --}}
    @if ($tutup)
        <x-container class="mt-8">
            <div role="status" class="flex items-start gap-3 border-l-4 border-sorot bg-perhatian px-5 py-4">
                <x-icon nama="clock" ukuran="size-6 mt-0.5 shrink-0 text-burgundy dark:text-sorot" />
                <p><b>{{ $tutup }}</b> Anda tetap bisa melihat produk dan mengisi keranjang.</p>
            </div>
        </x-container>
    @endif

    {{-- Layanan --}}
    <section aria-label="Layanan toko">
        <x-container class="mt-10 md:mt-14">
            <ul class="grid divide-y divide-garis border-y border-garis sm:grid-cols-3 sm:divide-x sm:divide-y-0">
                <li class="flex items-start gap-4 py-6 sm:px-7 sm:first:pl-0 sm:last:pr-0">
                    <x-icon nama="store" ukuran="size-8 shrink-0 text-aksen-tulisan [stroke-width:1.5]" />
                    <span><b class="block text-lg">Ambil di toko</b><span class="text-teks-lemah">{{ \Illuminate\Support\Str::limit($toko->alamat_toko, 40) }}</span></span>
                </li>
                <li class="flex items-start gap-4 py-6 sm:px-7">
                    <x-icon nama="truck" ukuran="size-8 shrink-0 text-aksen-tulisan [stroke-width:1.5]" />
                    <span><b class="block text-lg">Pesanan diantar</b><span class="text-teks-lemah">Gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</span></span>
                </li>
                <li class="flex items-start gap-4 py-6 sm:px-7 sm:last:pr-0">
                    <x-icon nama="shield" ukuran="size-8 shrink-0 text-aksen-tulisan [stroke-width:1.5]" />
                    <span><b class="block text-lg">Bayar mudah</b><span class="text-teks-lemah">Tunai, transfer, atau QRIS</span></span>
                </li>
            </ul>
        </x-container>
    </section>

    {{-- Kategori: indeks bertipografi, tanpa kotak dan ikon --}}
    @if ($kategori->isNotEmpty())
        <section class="py-16 md:py-24" aria-labelledby="judul-kategori">
            <x-container>
                <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                    <h2 id="judul-kategori" class="toko-judul text-4xl md:text-6xl">Belanja per kategori</h2>
                    <a href="{{ route('produk.index') }}" class="tautan inline-flex min-h-11 items-center">Lihat semua produk</a>
                </div>
                <ul class="mt-8 grid border-t-2 border-teks md:grid-cols-2 md:gap-x-16">
                    @foreach ($kategori as $k)
                        <li class="border-b border-garis">
                            <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}"
                               class="group flex items-baseline justify-between gap-4 py-5 focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus md:py-6">
                                <span class="font-display text-[32px] font-medium leading-none tracking-tight transition-transform duration-300 group-hover:translate-x-2 md:text-[40px]">{{ $k->nama_kategori }}</span>
                                <span class="shrink-0 text-[15px] tabular-nums text-teks-lemah">{{ $k->products_count }} produk</span>
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-container>
        </section>
    @endif

    {{-- Produk pilihan: papan harga di atas blok hutan. Judul di kiri, daftar di kanan, supaya nama dan harga punya ruang. --}}
    <section class="blok-hutan py-16 md:py-24" aria-labelledby="judul-produk">
        <x-container class="grid gap-8 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-4">
                <div class="lg:sticky lg:top-40">
                    <h2 id="judul-produk" class="toko-judul text-4xl md:text-6xl">Produk pilihan</h2>
                    <p class="mt-5 max-w-xs text-lg leading-relaxed text-teks-lemah">Pilihan toko tampil lebih dulu, disusul produk terbaru.</p>
                    <a href="{{ route('produk.index') }}" class="tautan mt-4 inline-flex min-h-11 items-center">Lihat semua produk</a>
                </div>
            </div>
            <div class="lg:col-span-8">
                @if ($produk->isEmpty())
                    <p class="border border-dashed border-garis p-10 text-center text-teks-lemah">Belum ada produk yang ditampilkan.</p>
                @else
                    <div class="border-t-2 border-teks">
                        @foreach ($produk as $p)
                            <x-baris-produk :produk="$p" />
                        @endforeach
                    </div>
                @endif
            </div>
        </x-container>
    </section>

    {{-- Cara memesan: urutan nyata, jadi bernomor --}}
    <section class="pt-16 md:pt-24" aria-labelledby="judul-cara">
        <x-container>
            <h2 id="judul-cara" class="toko-judul text-4xl md:text-6xl">Cara memesan</h2>
            <ol class="mt-10 grid gap-10 md:grid-cols-3 md:gap-12">
                <li class="border-t-2 border-teks pt-5">
                    <span class="font-display text-6xl font-medium leading-none text-aksen-tulisan" aria-hidden="true">1</span>
                    <p class="mt-5 text-xl font-bold">Pilih produk</p>
                    <p class="mt-2 text-lg text-teks-lemah">Masukkan barang yang Anda butuhkan ke keranjang.</p>
                </li>
                <li class="border-t-2 border-teks pt-5">
                    <span class="font-display text-6xl font-medium leading-none text-aksen-tulisan" aria-hidden="true">2</span>
                    <p class="mt-5 text-xl font-bold">Checkout</p>
                    <p class="mt-2 text-lg text-teks-lemah">Isi nama dan WhatsApp, pilih ambil di toko atau diantarkan, lalu metode pembayaran.</p>
                </li>
                <li class="border-t-2 border-teks pt-5">
                    <span class="font-display text-6xl font-medium leading-none text-aksen-tulisan" aria-hidden="true">3</span>
                    <p class="mt-5 text-xl font-bold">Tunggu konfirmasi</p>
                    <p class="mt-2 text-lg text-teks-lemah">Admin memeriksa pesanan dan menghubungi Anda lewat WhatsApp bila perlu.</p>
                </li>
            </ol>
            <div class="mt-12 flex flex-wrap gap-3">
                <x-tombol ukuran="besar" :href="route('produk.index')">Mulai belanja</x-tombol>
                <x-tombol ukuran="besar" varian="garis" :href="route('status.cek')">Cek status pesanan</x-tombol>
            </div>
        </x-container>
    </section>
@endsection
