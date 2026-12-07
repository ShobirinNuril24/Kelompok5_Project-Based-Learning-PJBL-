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

    {{-- HERO (R3.3 "edisi puncak"): judul raksasa dengan "chip" ilustrasi di dalam kalimat, status buka/tutup dari jadwal toko,
         panggung matahari emas dengan rak dan label harga produk ASLI. Semua ilustrasi = hiasan (aria-hidden);
         label harga = tautan nyata ke produknya. Animasi masuk hanya sekali dan mati bila pengguna meminta gerak dikurangi. --}}
    <section aria-labelledby="judul-hero" class="area-merek relative isolate overflow-hidden">
        <div class="pointer-events-none absolute inset-0 -z-10 opacity-[0.07] [background-image:radial-gradient(#FFF5DF_1.2px,transparent_1.4px)] [background-size:24px_24px]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -top-56 -right-48 -z-10 size-[48rem] rounded-full bg-[radial-gradient(circle_at_center,#246B49,transparent_68%)]" aria-hidden="true"></div>
        <div class="pointer-events-none absolute -bottom-40 -left-40 -z-10 size-[30rem] rounded-full bg-[radial-gradient(circle_at_center,#0F3A27,transparent_70%)]" aria-hidden="true"></div>

        <x-container class="grid items-center gap-10 pt-9 pb-24 md:pt-14 lg:grid-cols-12 lg:gap-6 lg:pt-16 lg:pb-32">
            <div class="lg:col-span-7">
                <div class="flex flex-wrap items-center gap-2">
                    @if ($tutup)
                        <p class="inline-flex items-center gap-2 rounded-full bg-black/25 px-3.5 py-1.5 text-[15px] font-semibold text-krem-hangat ring-1 ring-white/10">
                            <span class="size-2.5 rounded-full bg-[#F0A1A1]" aria-hidden="true"></span> Pesanan online sedang tutup
                        </p>
                    @else
                        <p class="inline-flex items-center gap-2 rounded-full bg-black/25 px-3.5 py-1.5 text-[15px] font-semibold text-krem-hangat ring-1 ring-white/10">
                            <span class="relative flex size-2.5" aria-hidden="true"><span class="absolute inline-flex size-full rounded-full bg-[#7BE0A0] opacity-60 motion-safe:animate-ping [animation-iteration-count:3]"></span><span class="relative inline-flex size-2.5 rounded-full bg-[#7BE0A0]"></span></span>
                            Menerima pesanan<span class="hidden sm:inline"> · {{ $teksJam }}</span>
                        </p>
                    @endif
                    <p class="inline-flex items-center gap-2 rounded-full bg-black/25 px-3.5 py-1.5 text-[15px] font-semibold text-sorot ring-1 ring-white/10">
                        <x-icon nama="pin" ukuran="size-4" /> {{ $toko->alamat_toko }}
                    </p>
                </div>

                <h1 id="judul-hero" class="mt-6 font-display text-[46px] leading-[0.95] font-extrabold tracking-[-0.045em] text-balance sm:text-[64px] lg:text-[84px] xl:text-[92px]">
                    Sembako<span class="chip-judul bg-sorot" aria-hidden="true"><x-ilustrasi-produk kategori="Beras" class="h-[165%] w-auto drop-shadow-[0_6px_6px_rgb(0_0_0/.25)]" /></span>
                    dan bahan kue<span class="chip-judul bg-[#F7DEDC]" aria-hidden="true"><x-ilustrasi-produk kategori="Tepung" class="h-[165%] w-auto drop-shadow-[0_6px_6px_rgb(0_0_0/.25)]" /></span>
                    <span class="text-sorot">dipesan dari rumah.</span>
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-teks-lemah md:text-xl">Pilih barang, kirim pesanan, lalu admin menghubungi Anda lewat WhatsApp. Ambil di toko atau minta diantar.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <x-button varian="emas" ukuran="besar" :href="route('produk.index')" class="tombol-kilau px-8 text-[17px] shadow-[0_12px_30px_-10px_rgb(245_197_66/.7)]">Mulai belanja <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                    <x-button varian="garis" ukuran="besar" :href="route('status.cek')">Cek status pesanan</x-button>
                </div>
                <ul class="mt-7 flex flex-wrap gap-x-5 gap-y-2 text-[15px] font-medium text-teks-lemah">
                    @foreach (['Tanpa membuat akun', 'Bayar tunai atau QRIS', 'Ambil di toko atau diantar'] as $poin)
                        <li class="inline-flex items-center gap-1.5"><x-icon nama="check" ukuran="size-4 text-sorot" /> {{ $poin }}</li>
                    @endforeach
                </ul>
            </div>

            <div class="lg:col-span-5">
                {{-- HP dan tablet: versi ringkas panggung matahari (tanpa label harga agar tidak terpotong) --}}
                <div class="relative mx-auto aspect-[10/8] w-full max-w-md lg:hidden" aria-hidden="true">
                    <div class="absolute top-0 left-1/2 aspect-square w-[82%] -translate-x-1/2 rounded-full bg-[radial-gradient(circle_at_38%_30%,#FCE6A0,#F5C542_52%,#D99D17)]"></div>
                    <div class="absolute top-[7%] left-1/2 aspect-square w-[64%] -translate-x-1/2 rounded-full border-2 border-white/25"></div>
                    <x-ilustrasi-produk kategori="Minyak" class="absolute bottom-[26%] left-[33%] w-[34%] drop-shadow-[0_12px_12px_rgb(0_0_0/.25)]" />
                    <x-ilustrasi-produk kategori="Beras" class="absolute bottom-[26%] left-[2%] w-[42%] drop-shadow-[0_12px_12px_rgb(0_0_0/.25)]" />
                    <x-ilustrasi-produk kategori="Tepung" class="absolute right-[2%] bottom-[26%] w-[40%] drop-shadow-[0_12px_12px_rgb(0_0_0/.25)]" />
                    <div class="absolute inset-x-0 bottom-[27.5%] h-3 rounded-full bg-[linear-gradient(#24603F,#0B2419)] shadow-[0_12px_20px_-6px_rgb(0_0_0/.6)]"></div>
                    <x-ilustrasi-produk kategori="Gula" class="absolute bottom-0 left-[10%] w-[30%] drop-shadow-[0_12px_12px_rgb(0_0_0/.3)]" />
                    <x-ilustrasi-produk kategori="Mie" class="absolute bottom-[1%] left-[38%] w-[25%] drop-shadow-[0_12px_12px_rgb(0_0_0/.3)]" />
                    <x-ilustrasi-produk kategori="Bumbu" class="absolute right-[8%] bottom-0 w-[27%] drop-shadow-[0_12px_12px_rgb(0_0_0/.3)]" />
                </div>

                {{-- Laptop: panggung matahari emas, rak, dan label harga produk asli --}}
                <div class="relative mx-auto hidden aspect-square w-full max-w-[600px] lg:block">
                    <div class="absolute inset-[2%] rounded-full bg-[radial-gradient(circle_at_38%_30%,#FCE6A0,#F5C542_52%,#D99D17)] shadow-[0_40px_80px_-30px_rgb(0_0_0/.55)]" aria-hidden="true"></div>
                    <div class="absolute inset-[9%] rounded-full border-2 border-white/25" aria-hidden="true"></div>
                    <div class="absolute inset-[17%] rounded-full border-2 border-dashed border-[#12301F]/15" aria-hidden="true"></div>
                    <svg class="absolute top-[6%] left-[10%] w-[7%] text-krem-hangat" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 0c1 6 5 11 12 12-7 1-11 6-12 12-1-6-5-11-12-12 7-1 11-6 12-12z"/></svg>
                    <svg class="absolute top-[64%] right-[2%] w-[5%] text-krem-hangat" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 0c1 6 5 11 12 12-7 1-11 6-12 12-1-6-5-11-12-12 7-1 11-6 12-12z"/></svg>
                    <svg class="absolute top-[2%] right-[22%] w-[4%] text-[#12301F]/40" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 0c1 6 5 11 12 12-7 1-11 6-12 12-1-6-5-11-12-12 7-1 11-6 12-12z"/></svg>
                    <div aria-hidden="true">
                        <x-ilustrasi-produk kategori="Minyak" class="absolute bottom-[19%] left-[31%] w-[38%] drop-shadow-[0_18px_18px_rgb(0_0_0/.25)]" />
                        <x-ilustrasi-produk kategori="Beras" class="absolute bottom-[19%] left-[-2%] w-[48%] drop-shadow-[0_18px_18px_rgb(0_0_0/.25)]" />
                        <x-ilustrasi-produk kategori="Tepung" class="absolute right-[-2%] bottom-[19%] w-[46%] drop-shadow-[0_18px_18px_rgb(0_0_0/.25)]" />
                        <div class="absolute inset-x-[-4%] bottom-[20.5%] h-[18px] rounded-full bg-[linear-gradient(#24603F,#0B2419)] shadow-[0_18px_30px_-8px_rgb(0_0_0/.6)]"></div>
                        <x-ilustrasi-produk kategori="Gula" class="absolute bottom-[-2%] left-[8%] w-[34%] drop-shadow-[0_18px_18px_rgb(0_0_0/.3)]" />
                        <x-ilustrasi-produk kategori="Mie" class="absolute bottom-[-1%] left-[37%] w-[28%] drop-shadow-[0_18px_18px_rgb(0_0_0/.3)]" />
                        <x-ilustrasi-produk kategori="Bumbu" class="absolute right-[6%] bottom-[-2%] w-[30%] drop-shadow-[0_18px_18px_rgb(0_0_0/.3)]" />
                    </div>

                    @foreach ([[$tagBeras, 'top-[30%] left-[-10%] rotate-[-5deg]', '.45s'], [$tagTepung, 'top-[14%] right-[-8%] rotate-[4deg]', '.7s']] as [$tag, $posisi, $tunda])
                        @if ($tag)
                            <a href="{{ route('produk.show', $tag->slug) }}" style="--tunda: {{ $tunda }}"
                               class="masuk-label absolute {{ $posisi }} flex items-center gap-3 rounded-2xl bg-white py-2.5 pr-5 pl-2.5 text-[#1F2420] shadow-[0_24px_40px_-16px_rgb(0_0_0/.55)] transition-[rotate,scale] duration-200 hover:scale-105 hover:rotate-0 focus:outline-none focus-visible:ring-4 focus-visible:ring-sorot">
                                <span class="grid size-12 place-items-center rounded-xl bg-[#F1EDE2]" aria-hidden="true"><x-ilustrasi-produk :kategori="$tag->category->nama_kategori" class="size-11" /></span>
                                <span>
                                    <span class="block text-sm font-semibold text-[#5A6159]">{{ $tag->nama_produk }}</span>
                                    <span class="block font-display text-2xl leading-tight font-bold tabular-nums">@rupiah($tag->harga)</span>
                                </span>
                            </a>
                        @endif
                    @endforeach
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

    {{-- PITA KATEGORI (R3.3): tulisan raksasa nama kategori ASLI, hiasan saja (aria-hidden; navigasinya ada di ubin di bawah).
         Bergeser mengikuti gulir hanya bila peramban mendukung dan gerak tidak dikurangi; selain itu diam. --}}
    @if ($kategori->isNotEmpty())
        <div class="mt-14 overflow-hidden py-2 md:mt-20" aria-hidden="true">
            <div class="geser-pita flex w-max items-center gap-6 font-display text-[52px] leading-none font-extrabold tracking-[-0.045em] whitespace-nowrap text-aksen dark:text-krem-hangat md:gap-10 md:text-[104px]">
                @foreach ([1, 2] as $_)
                    @foreach ($kategori as $k)
                        <span>{{ $k->nama_kategori }}</span>
                        <svg class="size-9 shrink-0 text-sorot md:size-16" viewBox="0 0 24 24"><path fill="currentColor" d="M12 0c1 6 5 11 12 12-7 1-11 6-12 12-1-6-5-11-12-12 7-1 11-6 12-12z"/></svg>
                    @endforeach
                @endforeach
            </div>
        </div>
    @endif

    {{-- KATEGORI: ubin berwarna dengan ilustrasi besar (pola grocery modern) --}}
    @if ($kategori->isNotEmpty())
        <section class="mt-10 md:mt-16" aria-labelledby="judul-kategori">
            <x-container>
                <div class="flex flex-wrap items-end justify-between gap-x-8 gap-y-2">
                    <div>
                        <p class="label-atas text-aksen-tulisan">Cari lebih cepat</p>
                        <h2 id="judul-kategori" class="judul-2 mt-2">Belanja per <span class="coretan">kategori</span></h2>
                    </div>
                    <a href="{{ route('produk.index') }}" class="tautan inline-flex min-h-11 items-center">Lihat semua produk</a>
                </div>
                <ul class="mt-7 grid grid-cols-2 gap-3 sm:grid-cols-3 md:gap-5">
                    @foreach ($kategori as $k)
                        <li class="muncul">
                            <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}"
                               class="group relative isolate flex min-h-40 flex-col justify-between overflow-hidden rounded-[28px] p-4 sm:aspect-[4/3] sm:min-h-0 sm:p-5 ubin-kategori ubin-{{ $loop->index % 6 }} transition-transform duration-200 hover:-translate-y-1 focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus focus-visible:ring-offset-2 focus-visible:ring-offset-latar md:p-7">
                                <span class="relative z-10">
                                    <span class="block font-display text-xl leading-tight font-bold tracking-[-0.02em] sm:text-[22px] md:text-[30px]">{{ $k->nama_kategori }}</span>
                                    <span class="teks-ubin-lemah mt-1 block text-[15px] font-medium tabular-nums">{{ $k->products_count }} produk</span>
                                </span>
                                <span class="relative z-10 hidden size-11 place-items-center rounded-full bg-white/80 sm:grid text-[#12301F] transition-transform duration-200 group-hover:translate-x-1 dark:bg-kartu dark:text-teks" aria-hidden="true">
                                    <x-icon nama="arrow-right" ukuran="size-5" />
                                </span>
                                <x-ilustrasi-produk :kategori="$k->nama_kategori" class="absolute right-[-8%] bottom-[-14%] -z-0 w-[70%] transition-transform duration-500 ease-out group-hover:-translate-y-2 group-hover:rotate-[-5deg] group-hover:scale-105 sm:w-[66%] md:w-[60%]" />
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
                    <h2 id="judul-produk" class="judul-2 mt-2">Produk <span class="coretan">pilihan</span></h2>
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
                <article class="muncul relative isolate flex flex-col overflow-hidden rounded-[32px] p-7 md:p-10 {{ $warna }}">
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

    {{-- CARA MEMESAN (R3.3): panel gelap dramatis, angka emas raksasa. Urutan nyata, jadi <ol>; angka besar = hiasan. --}}
    <section class="mt-16 md:mt-24" aria-labelledby="judul-cara">
        <x-container>
            <div class="area-gelap muncul relative isolate overflow-hidden rounded-[36px] px-6 py-12 md:px-14 md:py-16">
                <div class="pointer-events-none absolute -top-32 -right-24 -z-10 size-[28rem] rounded-full bg-[radial-gradient(circle_at_center,#1F5E41,transparent_70%)]" aria-hidden="true"></div>
                <div class="pointer-events-none absolute right-6 bottom-0 -z-10 hidden w-56 items-end gap-1 opacity-90 lg:flex" aria-hidden="true">
                    <x-ilustrasi-produk kategori="Beras" class="w-1/2" />
                    <x-ilustrasi-produk kategori="Minyak" class="-ml-6 w-[42%]" />
                </div>
                <p class="label-atas text-sorot">Mudah, tanpa akun</p>
                <h2 id="judul-cara" class="mt-2 font-display text-[40px] leading-[0.98] font-extrabold tracking-[-0.04em] md:text-6xl">Cara <span class="coretan">memesan</span></h2>
                <ol class="mt-10 grid gap-8 md:grid-cols-3 md:gap-6">
                    @foreach ([
                        ['cart', 'Pilih produk', 'Masukkan barang yang Anda butuhkan ke keranjang.'],
                        ['receipt', 'Checkout', 'Isi nama dan WhatsApp, pilih ambil di toko atau diantarkan, lalu metode pembayaran.'],
                        ['whatsapp', 'Tunggu konfirmasi', 'Admin memeriksa pesanan dan menghubungi Anda lewat WhatsApp bila perlu.'],
                    ] as [$ikon, $judul, $isi])
                        <li class="relative border-t-2 border-white/15 pt-6">
                            <span class="block font-display text-[88px] leading-[0.8] font-extrabold tracking-[-0.06em] text-sorot md:text-[112px]" aria-hidden="true">0{{ $loop->iteration }}</span>
                            <h3 class="mt-4 flex items-center gap-3 font-display text-2xl font-bold tracking-[-0.02em]">
                                <span class="grid size-11 place-items-center rounded-full bg-white/10 text-sorot" aria-hidden="true"><x-icon :nama="$ikon" ukuran="size-5" /></span>
                                {{ $judul }}
                            </h3>
                            <p class="mt-3 max-w-sm text-lg text-teks-lemah">{{ $isi }}</p>
                        </li>
                    @endforeach
                </ol>
                <div class="mt-10 flex flex-wrap gap-3">
                    <x-button varian="emas" ukuran="besar" :href="route('produk.index')" class="tombol-kilau px-8">Mulai belanja <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                    <x-button ukuran="besar" varian="garis" :href="route('status.cek')">Cek status pesanan</x-button>
                </div>
            </div>
        </x-container>
    </section>
@endsection
