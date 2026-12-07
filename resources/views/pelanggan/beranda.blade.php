@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('konten')
    @php
        $tutup = $toko->pesanTutup();
        $gratisOngkir = \App\Models\Order::gratisOngkirMinimal();
        // Kotak "Baking Corner" menuju kategori tepung bila ada; kalau tidak, ke semua produk.
        $kategoriKue = $kategori->first(fn ($k) => str_contains(strtolower($k->nama_kategori), 'tepung'));
        $tautanKue = $kategoriKue ? route('produk.index', ['kategori' => $kategoriKue->slug]) : route('produk.index');
        // Jam pesan hari ini dari pengaturan toko (strip keunggulan)
        $jamHariIni = ($toko->jadwal_operasional ?? [])[strtolower(now('Asia/Jakarta')->englishDayOfWeek)] ?? null;
        $teksJam = $jamHariIni && ($jamHariIni['is_open'] ?? false)
            ? 'Hari ini '.str_replace(':', '.', $jamHariIni['open']).'–'.str_replace(':', '.', $jamHariIni['close']).' WIB'
            : 'Hari ini tutup';
    @endphp

    {{-- Hero (R3.1): pesan utama dan tombol belanja langsung terlihat di HP. Di kanan, rak ilustrasi kategori di depan
         lengkung emas (pola visual situs referensi). Ilustrasi hanya hiasan (aria-hidden), bukan foto produk. --}}
    <x-container class="pt-4 md:pt-8">
        <section aria-labelledby="judul-hero" class="area-merek relative overflow-hidden rounded-[32px] px-6 pt-9 pb-6 sm:px-10 md:pt-14 lg:px-14 lg:py-16">
            <div class="grid items-center gap-8 lg:grid-cols-12 lg:gap-10">
                <div class="lg:col-span-7">
                    <p class="label-atas text-sorot">{{ $toko->alamat_toko }}</p>
                    <h1 id="judul-hero" class="judul-1 mt-4 lg:text-[64px]">Sembako dan bahan kue, dipesan dari rumah.</h1>
                    <p class="mt-5 max-w-xl text-lg leading-relaxed text-teks-lemah md:text-xl">Pilih barang, kirim pesanan, lalu admin menghubungi Anda lewat WhatsApp. Ambil di toko atau minta diantar.</p>
                    <div class="mt-8 flex flex-wrap gap-3">
                        <x-button varian="emas" ukuran="besar" :href="route('produk.index')" class="px-7">Mulai belanja <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                        <x-button varian="garis" ukuran="besar" :href="route('status.cek')">Cek status pesanan</x-button>
                    </div>
                </div>

                <div class="lg:col-span-5" aria-hidden="true">
                    {{-- HP: deretan kecil; laptop: rak dengan lengkung emas --}}
                    <div class="flex items-end justify-between gap-1 border-b-[6px] border-forest-tua/60 px-1 lg:hidden">
                        @foreach (['Beras', 'Minyak', 'Tepung', 'Gula', 'Bumbu'] as $i)
                            <x-ilustrasi-produk :kategori="$i" class="-mb-[3%] w-1/5" />
                        @endforeach
                    </div>
                    <div class="relative mx-auto hidden aspect-square max-w-[480px] lg:block">
                        <div class="absolute inset-x-[6%] top-0 bottom-[16%] rounded-t-full bg-sorot"></div>
                        <div class="absolute inset-x-[12%] top-[6%] bottom-[16%] rounded-t-full border-2 border-dashed border-[#12301F]/15"></div>
                        <x-ilustrasi-produk kategori="Minyak" class="absolute bottom-[12%] left-[29%] w-[42%]" />
                        <x-ilustrasi-produk kategori="Beras" class="absolute bottom-[12%] left-[-4%] w-[52%]" />
                        <x-ilustrasi-produk kategori="Tepung" class="absolute right-[-4%] bottom-[12%] w-[50%]" />
                        <div class="absolute inset-x-[-2%] bottom-[13.5%] h-3.5 rounded-full bg-forest-tua shadow-[0_12px_24px_-8px_rgb(0_0_0/.55)]"></div>
                        <x-ilustrasi-produk kategori="Gula" class="absolute bottom-[-6%] left-[8%] w-[36%]" />
                        <x-ilustrasi-produk kategori="Bumbu" class="absolute right-[10%] bottom-[-6%] w-[32%]" />
                    </div>
                </div>
            </div>
        </section>
    </x-container>

    {{-- Strip keunggulan (pola "Why shop" Ocado / blok promo King Arthur). Isi dari pengaturan toko dan aturan sistem. --}}
    <x-container class="mt-4">
        <ul class="grid grid-cols-2 gap-3 lg:grid-cols-4">
            @foreach ([
                ['truck', 'Gratis ongkir', 'Belanja mulai '.'Rp '.number_format($gratisOngkir, 0, ',', '.')],
                ['store', 'Ambil di toko', $toko->alamat_toko],
                ['shield', 'Bayar mudah', 'Tunai atau Transfer/QRIS'],
                ['clock', 'Pesan online', $teksJam],
            ] as [$ikon, $judul, $isi])
                <li class="flex flex-col items-start gap-3 rounded-2xl border border-garis bg-kartu p-4 sm:flex-row sm:items-center sm:gap-4 sm:px-5">
                    <span class="grid size-12 shrink-0 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon :nama="$ikon" ukuran="size-6" /></span>
                    <span class="min-w-0"><b class="block text-base">{{ $judul }}</b><span class="block text-[15px] text-teks-lemah">{{ $isi }}</span></span>
                </li>
            @endforeach
        </ul>
    </x-container>

    @if ($tutup)
        <x-container class="mt-6">
            <div role="status" class="flex items-start gap-3 rounded-2xl border border-peringatan/30 bg-peringatan-lembut px-5 py-4">
                <x-icon nama="clock" ukuran="size-6 mt-0.5 shrink-0 text-peringatan" />
                <p><b>{{ $tutup }}</b> Anda tetap bisa melihat produk dan mengisi keranjang.</p>
            </div>
        </x-container>
    @endif

    {{-- Kategori: lingkaran berilustrasi (pola King Arthur), bergulir di HP --}}
    @if ($kategori->isNotEmpty())
        <section class="mt-16 md:mt-24" aria-labelledby="judul-kategori">
            <x-container>
                <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                    <div>
                        <p class="label-atas text-aksen-tulisan">Cari lebih cepat</p>
                        <h2 id="judul-kategori" class="judul-2 mt-2">Belanja per kategori</h2>
                    </div>
                    <a href="{{ route('produk.index') }}" class="tautan inline-flex min-h-11 items-center">Lihat semua produk</a>
                </div>
                <ul class="-mx-4 mt-7 flex gap-3 overflow-x-auto px-4 pb-2 sm:mx-0 sm:grid sm:grid-cols-3 sm:gap-5 sm:overflow-visible sm:px-0 lg:grid-cols-6">
                    @foreach ($kategori as $k)
                        <li class="w-32 shrink-0 sm:w-auto">
                            <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}"
                               class="group flex flex-col items-center gap-3 rounded-3xl p-2 text-center focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus">
                                <span class="grid aspect-square w-full place-items-center rounded-full bg-panggung p-[11%] ring-1 ring-garis transition-colors duration-200 group-hover:bg-aksen-lembut">
                                    <x-ilustrasi-produk :kategori="$k->nama_kategori" class="size-full transition-transform duration-300 group-hover:-translate-y-1 group-hover:scale-105" />
                                </span>
                                <span>
                                    <span class="block font-display text-lg leading-tight font-bold tracking-[-0.015em] sm:text-xl">{{ $k->nama_kategori }}</span>
                                    <span class="mt-0.5 block text-[15px] tabular-nums text-teks-lemah">{{ $k->products_count }} produk</span>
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
                    <p class="label-atas text-aksen-tulisan">Pilihan toko</p>
                    <h2 id="judul-produk" class="judul-2 mt-2">Produk pilihan</h2>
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

    {{-- Dua pintu masuk (keputusan D-15): banner lebar berilustrasi --}}
    <section aria-label="Belanja menurut kebutuhan" class="mt-16 md:mt-24">
        <x-container class="grid gap-5 md:grid-cols-2">
            <a href="{{ route('produk.index') }}"
               class="group relative isolate flex min-h-64 overflow-hidden rounded-[32px] bg-emas p-7 text-[#12301F] focus:outline-none focus-visible:ring-4 focus-visible:ring-fokus focus-visible:ring-offset-2 md:min-h-72 md:p-9">
                <div class="relative z-10 flex max-w-[62%] flex-col">
                    <p class="label-atas">Kebutuhan harian</p>
                    <h2 class="mt-3 font-display text-[36px] leading-none font-bold tracking-[-0.03em] md:text-5xl">Isi Dapur</h2>
                    <p class="mt-3 text-base font-medium md:text-lg">Beras, minyak, gula, garam, mie, dan bumbu dalam sekali pesan.</p>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-base font-bold">Belanja sembako <x-icon nama="arrow-right" ukuran="size-5 transition-transform group-hover:translate-x-1" /></span>
                </div>
                <div class="pointer-events-none absolute right-[-3%] bottom-[-2%] flex w-[48%] items-end" aria-hidden="true">
                    <x-ilustrasi-produk kategori="Beras" class="w-[62%] transition-transform duration-300 group-hover:-translate-y-1" />
                    <x-ilustrasi-produk kategori="Minyak" class="-ml-[22%] w-[52%] transition-transform duration-300 group-hover:-translate-y-2" />
                </div>
            </a>
            <a href="{{ $tautanKue }}"
               class="group relative isolate flex min-h-64 overflow-hidden rounded-[32px] bg-krem-hangat p-7 text-burgundy focus:outline-none focus-visible:ring-4 focus-visible:ring-fokus focus-visible:ring-offset-2 md:min-h-72 md:p-9">
                <div class="relative z-10 flex max-w-[62%] flex-col">
                    <p class="label-atas">Untuk membuat kue</p>
                    <h2 class="mt-3 font-display text-[36px] leading-none font-bold tracking-[-0.03em] md:text-5xl">Baking Corner</h2>
                    <p class="mt-3 text-base font-medium text-[#5A2020] md:text-lg">Tepung terigu, tepung tapioka, dan gula untuk adonan Anda.</p>
                    <span class="mt-auto inline-flex items-center gap-2 pt-6 text-base font-bold">Lihat bahan kue <x-icon nama="arrow-right" ukuran="size-5 transition-transform group-hover:translate-x-1" /></span>
                </div>
                <div class="pointer-events-none absolute right-[-3%] bottom-[-2%] flex w-[48%] items-end" aria-hidden="true">
                    <x-ilustrasi-produk kategori="Tepung" class="w-[60%] transition-transform duration-300 group-hover:-translate-y-1" />
                    <x-ilustrasi-produk kategori="Gula" class="-ml-[16%] w-[54%] transition-transform duration-300 group-hover:-translate-y-2" />
                </div>
            </a>
        </x-container>
    </section>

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
