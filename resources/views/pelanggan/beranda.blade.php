@extends('layouts.pelanggan')

@section('judul', 'Beranda')

@section('konten')
    @php
        $tutup = $toko->pesanTutup();
        $gratisOngkir = \App\Models\Order::gratisOngkirMinimal();
        $namaKat = fn ($p) => mb_strtolower($p->category?->nama_kategori ?? '');
        // Kotak "Baking Corner" menuju kategori tepung bila ada; kalau tidak, ke semua produk.
        $kategoriKue = $kategori->first(fn ($k) => str_contains(mb_strtolower($k->nama_kategori), 'tepung'));
        $tautanKue = $kategoriKue ? route('produk.index', ['kategori' => $kategoriKue->slug]) : route('produk.index');
        // Jam pesan hari ini dari pengaturan toko (strip keunggulan)
        $jamHariIni = ($toko->jadwal_operasional ?? [])[strtolower(now('Asia/Jakarta')->englishDayOfWeek)] ?? null;
        $teksJam = $jamHariIni && ($jamHariIni['is_open'] ?? false)
            ? 'Hari ini '.str_replace(':', '.', $jamHariIni['open']).'–'.str_replace(':', '.', $jamHariIni['close']).' WIB'
            : 'Hari ini tutup';
        // Label harga di hero dan isi panel editorial: produk ASLI dari daftar produk pilihan (tidak ada harga karangan)
        $tagBeras = $produk->first(fn ($p) => $p->tersedia && str_contains($namaKat($p), 'beras'));
        $tagTepung = $produk->first(fn ($p) => $p->tersedia && str_contains($namaKat($p), 'tepung'));
        $isiDapur = $produk->filter(fn ($p) => ! str_contains($namaKat($p), 'tepung'))->take(3);
        $bahanKue = $produk->filter(fn ($p) => str_contains($namaKat($p), 'tepung') || str_contains($namaKat($p), 'gula'))->take(3);
    @endphp

    {{-- HERO (R3.2): penuh selebar layar, judul besar, rak ilustrasi dengan label harga produk asli.
         Ilustrasi = hiasan (aria-hidden); label harga = tautan nyata ke produknya. --}}
    <section aria-labelledby="judul-hero" class="area-merek relative isolate overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.07] [background-image:radial-gradient(#FFF5DF_1.2px,transparent_1.4px)] [background-size:24px_24px]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-48 -right-40 -z-10 size-[42rem] rounded-full bg-[#1F5E41]" aria-hidden="true"></div>

        <x-container class="grid items-center gap-8 pt-10 pb-20 md:pt-16 lg:grid-cols-12 lg:gap-6 lg:pt-20 lg:pb-28">
            <div class="lg:col-span-6">
                <p class="inline-flex items-center gap-2 rounded-full bg-black/20 px-3.5 py-1.5 text-[15px] font-semibold text-sorot ring-1 ring-white/10">
                    <x-icon nama="pin" ukuran="size-4" /> {{ $toko->alamat_toko }}
                </p>
                <h1 id="judul-hero" class="mt-5 font-display text-[44px] leading-[0.98] font-bold tracking-[-0.04em] text-balance sm:text-6xl lg:text-[76px]">
                    Sembako dan bahan kue, <span class="text-sorot">dipesan dari rumah.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-teks-lemah md:text-xl">Pilih barang, kirim pesanan, lalu admin menghubungi Anda lewat WhatsApp. Ambil di toko atau minta diantar.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button varian="emas" ukuran="besar" :href="route('produk.index')" class="px-8 text-[17px]">Mulai belanja <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                    <x-button varian="garis" ukuran="besar" :href="route('status.cek')">Cek status pesanan</x-button>
                </div>
                <ul class="mt-7 flex flex-wrap gap-x-5 gap-y-2 text-[15px] font-medium text-teks-lemah">
                    @foreach (['Tanpa membuat akun', 'Bayar tunai atau QRIS', 'Ambil di toko atau diantar'] as $poin)
                        <li class="inline-flex items-center gap-1.5"><x-icon nama="check" ukuran="size-4 text-sorot" /> {{ $poin }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-6">
                {{-- HP: deretan ilustrasi di atas rak --}}
                <div class="flex items-end justify-between gap-1 border-b-[6px] border-forest-tua/70 px-1 lg:hidden" aria-hidden="true">
                    @foreach (['Beras', 'Minyak', 'Tepung', 'Gula', 'Bumbu'] as $i)
                        <x-ilustrasi-produk :kategori="$i" class="-mb-[3%] w-1/5" />
                    @endforeach
                </div>
                {{-- Laptop: rak besar di depan lengkung emas --}}
                <div class="relative mx-auto hidden aspect-square w-full max-w-[560px] lg:block">
                    <div class="absolute inset-x-[7%] top-0 bottom-[15%] rounded-t-full bg-sorot" aria-hidden="true"></div>
                    <div class="absolute inset-x-[13%] top-[6%] bottom-[15%] rounded-t-full border-2 border-dashed border-[#12301F]/15" aria-hidden="true"></div>
                    <x-ilustrasi-produk kategori="Minyak" class="absolute bottom-[11%] left-[30%] w-[40%]" />
                    <x-ilustrasi-produk kategori="Beras" class="absolute bottom-[11%] left-[-3%] w-[50%]" />
                    <x-ilustrasi-produk kategori="Tepung" class="absolute right-[-3%] bottom-[11%] w-[48%]" />
                    <div class="absolute inset-x-[-3%] bottom-[12.5%] h-4 rounded-full bg-forest-tua shadow-[0_14px_28px_-8px_rgb(0_0_0/.6)]" aria-hidden="true"></div>
                    <x-ilustrasi-produk kategori="Gula" class="absolute bottom-[-6%] left-[10%] w-[34%]" />
                    <x-ilustrasi-produk kategori="Bumbu" class="absolute right-[12%] bottom-[-6%] w-[30%]" />

                    @if ($tagBeras)
                        <a href="{{ route('produk.show', $tagBeras->slug) }}"
                           class="absolute top-[30%] left-[-8%] rotate-[-4deg] rounded-2xl bg-white px-4 py-3 text-[#1F2420] shadow-lapis transition-transform duration-200 hover:rotate-0 hover:scale-105 focus:outline-none focus-visible:ring-4 focus-visible:ring-sorot">
                            <span class="block text-sm font-semibold text-[#5A6159]">{{ $tagBeras->nama_produk }}</span>
                            <span class="block font-display text-2xl leading-tight font-bold tabular-nums">@rupiah($tagBeras->harga)</span>
                        </a>
                    @endif
                    @if ($tagTepung)
                        <a href="{{ route('produk.show', $tagTepung->slug) }}"
                           class="absolute top-[18%] right-[-6%] rotate-[3deg] rounded-2xl bg-white px-4 py-3 text-[#1F2420] shadow-lapis transition-transform duration-200 hover:rotate-0 hover:scale-105 focus:outline-none focus-visible:ring-4 focus-visible:ring-sorot">
                            <span class="block text-sm font-semibold text-[#5A6159]">{{ $tagTepung->nama_produk }}</span>
                            <span class="block font-display text-2xl leading-tight font-bold tabular-nums">@rupiah($tagTepung->harga)</span>
                        </a>
                    @endif
                </div>
            </div>
        </x-container>
    </section>

    {{-- Strip keunggulan: menumpang di tepi bawah hero (pola "Why shop" Ocado / blok King Arthur) --}}
    <x-container class="relative z-10 -mt-12 lg:-mt-16">
        <ul class="grid divide-y divide-garis overflow-hidden rounded-2xl border border-garis bg-kartu shadow-kartu sm:grid-cols-2 sm:gap-3 sm:divide-y-0 sm:overflow-visible sm:rounded-none sm:border-0 sm:bg-transparent sm:shadow-none lg:grid-cols-4">
            @foreach ([
                ['truck', 'Gratis ongkir', 'Belanja mulai '.'Rp '.number_format($gratisOngkir, 0, ',', '.')],
                ['store', 'Ambil di toko', $toko->alamat_toko],
                ['shield', 'Bayar mudah', 'Tunai atau Transfer/QRIS'],
                ['clock', 'Pesan online', $teksJam],
            ] as [$ikon, $judul, $isi])
                <li class="flex items-center gap-4 px-4 py-3.5 sm:rounded-2xl sm:border sm:border-garis sm:bg-kartu sm:p-4 sm:px-5 sm:shadow-kartu">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-sorot text-sorot-teks sm:size-12"><x-icon :nama="$ikon" ukuran="size-6" /></span>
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

    {{-- KATEGORI: ubin berwarna dengan ilustrasi besar (pola grocery modern) --}}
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
                <ul class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-5">
                    @foreach ($kategori as $k)
                        <li>
                            <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}"
                               class="group relative isolate flex min-h-40 flex-col justify-between overflow-hidden rounded-[28px] p-4 sm:aspect-[4/3] sm:min-h-0 sm:p-5 ubin-kategori ubin-{{ $loop->index % 6 }} transition-transform duration-200 hover:-translate-y-1 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus focus-visible:ring-offset-2 focus-visible:ring-offset-latar md:p-7">
                                <span class="relative z-10">
                                    <span class="block font-display text-xl leading-tight font-bold tracking-[-0.02em] sm:text-[22px] md:text-[30px]">{{ $k->nama_kategori }}</span>
                                    <span class="teks-ubin-lemah mt-1 block text-[15px] font-medium tabular-nums">{{ $k->products_count }} produk</span>
                                </span>
                                <span class="relative z-10 hidden size-11 place-items-center rounded-full bg-white/80 sm:grid text-[#12301F] transition-transform duration-200 group-hover:translate-x-1 dark:bg-kartu dark:text-teks" aria-hidden="true">
                                    <x-icon nama="arrow-right" ukuran="size-5" />
                                </span>
                                <x-ilustrasi-produk :kategori="$k->nama_kategori" class="absolute right-[-6%] bottom-[-10%] -z-0 w-[54%] sm:w-[62%] transition-transform duration-300 ease-out group-hover:-translate-y-1 group-hover:rotate-[-4deg] md:w-[56%]" />
                            </a>
                        </li>
                    @endforeach
                </ul>
            </x-container>
        </section>
    @endif

    {{-- PRODUK PILIHAN: pita putih penuh supaya kartu menonjol --}}
    <section class="mt-16 border-y border-garis bg-kartu py-14 md:mt-24 md:py-20" aria-labelledby="judul-produk">
        <x-container>
            <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-3">
                <div>
                    <p class="label-atas text-aksen-tulisan">Pilihan toko</p>
                    <h2 id="judul-produk" class="judul-2 mt-2">Produk pilihan</h2>
                    <p class="mt-2 text-lg text-teks-lemah">Pilihan toko tampil lebih dulu, disusul produk terbaru.</p>
                </div>
                <x-button varian="garis" ukuran="besar" :href="route('produk.index')">Lihat semua produk <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
            </div>
            @if ($produk->isEmpty())
                <p class="mt-8 rounded-2xl border border-dashed border-garis-tegas p-10 text-center text-teks-lemah">Belum ada produk yang ditampilkan.</p>
            @else
                <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                    @foreach ($produk as $p)
                        <x-kartu-produk :produk="$p" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </section>

    {{-- PANEL EDITORIAL (keputusan D-15: Isi Dapur, Baking Corner) berisi produk dan harga ASLI --}}
    <section aria-label="Belanja menurut kebutuhan" class="mt-16 md:mt-24">
        <x-container class="grid gap-5 lg:grid-cols-2">
            @foreach ([
                ['Isi Dapur', 'Kebutuhan harian', 'Beras, minyak, gula, garam, mie, dan bumbu dalam sekali pesan.', route('produk.index'), 'Belanja sembako', $isiDapur, 'bg-emas text-[#12301F]', 'text-[#12301F]', ['Beras', 'Minyak']],
                ['Baking Corner', 'Untuk membuat kue', 'Tepung terigu, tepung tapioka, dan gula untuk adonan Anda.', $tautanKue, 'Lihat bahan kue', $bahanKue, 'bg-burgundy text-krem-hangat', 'text-krem-hangat', ['Tepung', 'Gula']],
            ] as [$judul, $label, $isi, $tautan, $ajakan, $daftar, $warna, $tinta, $gambar])
                <article class="relative isolate flex flex-col overflow-hidden rounded-[32px] p-7 md:p-10 {{ $warna }}">
                    <div class="pointer-events-none absolute top-6 right-5 -z-10 flex w-[40%] md:top-8 md:right-8 items-end opacity-95" aria-hidden="true">
                        <x-ilustrasi-produk :kategori="$gambar[0]" class="w-[62%]" />
                        <x-ilustrasi-produk :kategori="$gambar[1]" class="-ml-[22%] w-[54%]" />
                    </div>
                    <p class="label-atas">{{ $label }}</p>
                    <h2 class="mt-3 max-w-[60%] font-display text-[40px] leading-[0.95] font-bold tracking-[-0.035em] md:text-[56px]">{{ $judul }}</h2>
                    <p class="mt-4 text-base font-medium sm:max-w-[60%] md:text-lg">{{ $isi }}</p>

                    @if ($daftar->isNotEmpty())
                        <ul class="mt-7 space-y-2.5">
                            @foreach ($daftar as $p)
                                <li>
                                    <a href="{{ route('produk.show', $p->slug) }}"
                                       class="group flex items-center gap-3 rounded-2xl bg-white p-2.5 pr-4 text-[#1F2420] shadow-sm transition-transform duration-200 hover:translate-x-1 focus:outline-none focus-visible:ring-4 focus-visible:ring-white/60">
                                        <span class="grid size-12 shrink-0 place-items-center rounded-xl bg-[#F1EDE2] p-1.5 sm:size-14" aria-hidden="true"><x-ilustrasi-produk :kategori="$p->category->nama_kategori" class="size-full" /></span>
                                        {{-- HP: nama, keterangan, harga bertumpuk (nama tidak terpotong); sm+: harga di kanan --}}
                                        <span class="min-w-0 flex-1 sm:flex sm:items-center sm:gap-4">
                                            <span class="block min-w-0 sm:flex-1">
                                                <span class="block text-base leading-snug font-bold">{{ $p->nama_produk }}</span>
                                                <span class="block text-[15px] text-[#5A6159]">per {{ $p->satuan }} · {{ $p->tersedia ? 'Tersedia' : 'Habis' }}</span>
                                            </span>
                                            <span class="mt-1 block font-display text-lg font-bold tabular-nums sm:mt-0 sm:text-xl">@rupiah($p->harga)</span>
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    <a href="{{ $tautan }}" class="mt-7 inline-flex min-h-12 w-fit items-center gap-2 rounded-xl border-2 border-current px-5 text-base font-bold {{ $tinta }} transition-colors hover:bg-white/15 focus:outline-none focus-visible:ring-4 focus-visible:ring-white/60">
                        {{ $ajakan }} <x-icon nama="arrow-right" ukuran="size-5" />
                    </a>
                </article>
            @endforeach
        </x-container>
    </section>

    {{-- Slot promo: banner buatan PO (D-15) dengan penjelasan dalam teks --}}
    <x-container class="mt-16 md:mt-24">
        <section aria-labelledby="judul-promo" class="grid items-center gap-6 overflow-hidden rounded-[32px] border border-garis bg-kartu p-4 sm:p-6 lg:grid-cols-12 lg:gap-10 lg:p-8">
            <a href="{{ route('produk.index') }}" class="block overflow-hidden rounded-2xl focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus lg:col-span-6">
                <img src="{{ asset('images/promo/gratis-ongkir-1600.jpg') }}"
                     srcset="{{ asset('images/promo/gratis-ongkir-800.jpg') }} 800w, {{ asset('images/promo/gratis-ongkir-1600.jpg') }} 1600w"
                     sizes="(min-width: 1024px) 600px, 100vw" width="1600" height="1195" loading="lazy"
                     alt="Banner promo Toko 10: gratis ongkir untuk belanja minimal Rp50.000, khusus wilayah Pagesangan dan Sepanjang."
                     class="h-auto w-full transition-transform duration-500 hover:scale-[1.02]">
            </a>
            <div class="px-2 pb-2 lg:col-span-6 lg:px-0">
                <p class="label-atas text-aksen-tulisan">Promo</p>
                <h2 id="judul-promo" class="judul-2 mt-3">Gratis ongkir mulai @rupiah($gratisOngkir)</h2>
                <p class="mt-4 text-lg text-teks-lemah">Khusus wilayah Pagesangan dan Sepanjang. Belanja kebutuhan Anda, kami antar sampai ke rumah. Ongkir dihitung dari subtotal barang.</p>
                <x-button ukuran="besar" :href="route('produk.index')" class="mt-6">Belanja sekarang</x-button>
            </div>
        </section>
    </x-container>

    {{-- CARA MEMESAN: urutan nyata, jadi bernomor --}}
    <section class="mt-16 md:mt-24" aria-labelledby="judul-cara">
        <x-container>
            <div class="rounded-[32px] bg-aksen-lembut px-6 py-10 md:px-12 md:py-14">
                <p class="label-atas text-aksen-tulisan">Mudah, tanpa akun</p>
                <h2 id="judul-cara" class="judul-2 mt-2">Cara memesan</h2>
                <ol class="mt-8 grid gap-4 md:grid-cols-3 md:gap-5">
                    @foreach ([
                        ['cart', 'Pilih produk', 'Masukkan barang yang Anda butuhkan ke keranjang.'],
                        ['receipt', 'Checkout', 'Isi nama dan WhatsApp, pilih ambil di toko atau diantarkan, lalu metode pembayaran.'],
                        ['whatsapp', 'Tunggu konfirmasi', 'Admin memeriksa pesanan dan menghubungi Anda lewat WhatsApp bila perlu.'],
                    ] as [$ikon, $judul, $isi])
                        <li class="relative rounded-3xl bg-kartu p-6 shadow-kartu">
                            <span class="absolute top-5 right-6 font-display text-6xl leading-none font-bold text-aksen-lembut" aria-hidden="true">{{ $loop->iteration }}</span>
                            <span class="relative grid size-12 place-items-center rounded-2xl bg-aksen text-aksen-teks"><x-icon :nama="$ikon" ukuran="size-6" /></span>
                            <h3 class="judul-3 relative mt-5">{{ $judul }}</h3>
                            <p class="relative mt-2 text-lg text-teks-lemah">{{ $isi }}</p>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button ukuran="besar" :href="route('produk.index')">Mulai belanja</x-button>
                    <x-button ukuran="besar" varian="garis" :href="route('status.cek')">Cek status pesanan</x-button>
                </div>
            </div>
        </x-container>
    </section>
@endsection
