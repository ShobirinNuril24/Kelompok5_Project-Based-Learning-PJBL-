@extends('layouts.pelanggan')

@section('judul', 'Pesanan '.$order->nomor_pesanan)

@section('konten')
    @php
        $diantar = $order->metode_pengambilan === 'Diantarkan';
        $pesanWa = 'Halo '.$toko->nama_toko.', saya '.$order->nama_pelanggan.' ingin menanyakan pesanan '.$order->nomor_pesanan.'.';
    @endphp

    <x-container class="py-8 md:py-12">
        <div class="mx-auto max-w-3xl">
            {{-- Pesanan baru dibuat: cap "Pesanan tercatat" menempel satu kali. Teksnya tetap ada untuk pembaca layar. --}}
            @if (session('baru'))
                <div role="status" class="mb-9 grid grid-cols-[minmax(0,1fr)_auto] items-center gap-x-4 gap-y-3 md:gap-x-6">
                    <p class="toko-judul text-3xl md:text-5xl">Pesanan berhasil dicatat</p>
                    <svg viewBox="0 0 200 200" aria-hidden="true" focusable="false"
                         class="cap-mendarat col-start-2 row-start-1 size-24 shrink-0 text-burgundy dark:text-[#E9A1A1] sm:size-32 md:row-span-2 md:size-40" style="filter: url(#tinta-cap)">
                        <defs>
                            <path id="busur-atas" d="M 32,100 A 68,68 0 0 1 168,100" />
                            <path id="busur-bawah" d="M 21,100 A 79,79 0 0 0 179,100" />
                            <filter id="tinta-cap" x="-5%" y="-5%" width="110%" height="110%">
                                <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="7" result="bising" />
                                <feColorMatrix in="bising" type="matrix" values="0 0 0 0 0  0 0 0 0 0  0 0 0 0 0  9 0 0 0 -3.1" result="bintik" />
                                <feComposite in="SourceGraphic" in2="bintik" operator="in" />
                            </filter>
                        </defs>
                        <circle cx="100" cy="100" r="95" fill="none" stroke="currentColor" stroke-width="5" />
                        <circle cx="100" cy="100" r="87" fill="none" stroke="currentColor" stroke-width="1.5" />
                        <circle cx="100" cy="100" r="60" fill="none" stroke="currentColor" stroke-width="1.5" />
                        <text fill="currentColor" font-size="15.5" font-weight="800" letter-spacing="2.2" style="font-family: var(--font-sans)">
                            <textPath href="#busur-atas" startOffset="50%" text-anchor="middle">PESANAN TERCATAT</textPath>
                        </text>
                        <text fill="currentColor" font-size="15.5" font-weight="800" letter-spacing="3.4" style="font-family: var(--font-sans)">
                            <textPath href="#busur-bawah" startOffset="50%" text-anchor="middle">TOKO SEPULUH</textPath>
                        </text>
                        <circle cx="25" cy="100" r="3" fill="currentColor" />
                        <circle cx="175" cy="100" r="3" fill="currentColor" />
                        <text x="100" y="121" fill="currentColor" font-size="62" font-weight="700" text-anchor="middle" style="font-family: var(--font-display); font-variation-settings: 'opsz' 28">10</text>
                    </svg>
                    <p class="col-span-2 text-lg text-teks-lemah md:col-span-1">Simpan nomor pesanan Anda. Status bisa dicek kapan saja lewat menu Cek Status Pesanan dengan nomor pesanan dan nomor WhatsApp.</p>
                </div>
            @endif

            @if ($order->status_pesanan === 'Kedaluwarsa')
                <div role="alert" class="catatan catatan-bahaya mb-6 font-semibold">
                    <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" />
                    <span>Pesanan ini kedaluwarsa karena pembayaran tidak diterima sebelum batas waktu. Silakan buat pesanan baru.</span>
                </div>
            @endif

            {{-- Struk --}}
            <article class="nota-bungkus">
                <div class="nota px-6 pb-11 pt-7 sm:px-10 sm:pt-9">
                    <header class="flex items-start justify-between gap-4">
                        <div class="min-w-0">
                            <p class="text-[15px] font-semibold text-teks-lemah">Nomor pesanan</p>
                            <h1 class="mt-1 break-words text-2xl font-extrabold tabular-nums tracking-wide text-teks sm:text-4xl">{{ $order->nomor_pesanan }}</h1>
                            <p class="mt-1.5 text-[15px] tabular-nums text-teks-lemah">{{ $order->created_at->format('d-m-Y H:i') }} WIB, {{ $toko->nama_toko }}</p>
                        </div>
                        <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="hidden size-16 shrink-0 sm:block">
                    </header>
                    <div class="mt-5 flex flex-wrap gap-x-5 gap-y-3">
                        <x-cap :warna="$order->warnaStatus()">Pesanan: {{ $order->labelStatus() }}</x-cap>
                        <x-cap :warna="$order->warnaPembayaran()">Pembayaran: {{ $order->status_pembayaran }}</x-cap>
                    </div>

                    <hr class="my-7 border-t-2 border-dashed border-garis-tegas/60">

                    <dl class="grid gap-x-8 gap-y-4 sm:grid-cols-2">
                        <div><dt class="text-[15px] text-teks-lemah">Nama</dt><dd class="text-lg font-semibold">{{ $order->nama_pelanggan }}</dd></div>
                        <div><dt class="text-[15px] text-teks-lemah">Nomor WhatsApp</dt><dd class="text-lg font-semibold tabular-nums">{{ $order->no_whatsapp }}</dd></div>
                        <div><dt class="text-[15px] text-teks-lemah">Metode pengambilan</dt><dd class="text-lg font-semibold">{{ $order->metode_pengambilan }}</dd></div>
                        <div><dt class="text-[15px] text-teks-lemah">Metode pembayaran</dt><dd class="text-lg font-semibold">{{ $order->metode_pembayaran }}</dd></div>
                        @if ($diantar)
                            <div class="sm:col-span-2"><dt class="text-[15px] text-teks-lemah">Alamat pengantaran</dt><dd class="text-lg font-semibold">{{ $order->alamat_pengantaran }}</dd></div>
                        @endif
                    </dl>

                    <hr class="my-7 border-t-2 border-dashed border-garis-tegas/60">

                    {{-- Rincian: daftar, bukan tabel, agar terbaca di HP --}}
                    <h2 class="toko-judul text-3xl">Rincian pesanan</h2>
                    <ul class="mt-4 divide-y divide-garis border-y border-garis">
                        @foreach ($order->items as $i)
                            <li class="py-3.5">
                                <div class="flex items-baseline gap-2">
                                    <span class="min-w-0 text-lg font-semibold">{{ $i->nama_produk_snapshot }}</span>
                                    <span class="titik" aria-hidden="true"></span>
                                    <span class="shrink-0 whitespace-nowrap font-bold tabular-nums">@rupiah($i->subtotal)</span>
                                </div>
                                <p class="mt-0.5 text-[15px] tabular-nums text-teks-lemah">{{ $i->kuantitas }} × @rupiah($i->harga_snapshot)</p>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="mt-4 space-y-3">
                        <div class="pos"><dt class="text-teks-lemah">Subtotal barang</dt><dd class="tabular-nums">@rupiah($order->total_harga - $order->ongkir)</dd></div>
                        @if ($diantar)
                            <div class="pos"><dt class="text-teks-lemah">Ongkir</dt>
                                <dd class="whitespace-normal text-right tabular-nums">{{ ($order->ongkir == 0 && $order->status_pesanan === 'Menunggu Konfirmasi') ? 'Dikonfirmasi admin via WhatsApp' : 'Rp '.number_format($order->ongkir, 0, ',', '.') }}</dd></div>
                        @endif
                        <div class="pos pt-1"><dt class="text-lg font-bold">Total</dt><dd><x-harga :nilai="$order->total_harga" class="text-[40px] leading-none text-aksen-tulisan" /></dd></div>
                    </dl>
                </div>
            </article>

            {{-- Pembayaran Transfer/QRIS: hanya ditampilkan saat pesanan menunggu pembayaran.
                 Nominal dihitung backend (Order::nominalTagihan); halaman ini tidak mengubah status pembayaran. --}}
            @if ($order->status_pesanan === 'Menunggu Pembayaran')
                @php $nominal = $order->nominalTagihan(); @endphp
                <section class="mt-10 border-2 border-sorot bg-perhatian p-6 sm:p-8" aria-labelledby="judul-bayar">
                    <h2 id="judul-bayar" class="toko-judul text-3xl">Selesaikan pembayaran</h2>
                    @if ($order->batas_bayar_at)
                        <p class="mt-3 flex items-center gap-2 text-lg font-bold text-burgundy dark:text-sorot"><x-icon nama="clock" ukuran="size-5 shrink-0" /> Bayar sebelum {{ $order->batas_bayar_at->format('d-m-Y H:i') }} WIB</p>
                    @endif
                    @if ($nominal !== null)
                        <div class="mt-5 border-2 border-aksen bg-kartu p-5">
                            <p class="text-[15px] text-teks-lemah">Jumlah yang harus dibayar</p>
                            <p class="mt-1 text-4xl font-extrabold tabular-nums text-aksen-tulisan">@rupiah($nominal)</p>
                            <p class="mt-2 text-[17px] leading-relaxed">Bayar tepat sejumlah ini agar admin mudah mencocokkan pembayaran Anda.</p>
                            <x-tombol-salin :teks="$nominal" label="Salin nominal" />
                        </div>
                    @else
                        <p class="mt-5 text-lg font-bold">Nominal pembayaran sedang diperiksa. Hubungi admin lewat WhatsApp sebelum membayar.</p>
                    @endif
                    @if ($toko->nama_bank && $toko->no_rekening)
                        <div class="mt-5 border border-dashed border-garis-tegas bg-kertas p-5">
                            <p class="text-[15px] text-teks-lemah">{{ $toko->nama_bank }}</p>
                            <p class="mt-1 break-all text-3xl font-extrabold tracking-wide tabular-nums">{{ $toko->no_rekening }}</p>
                            <p class="mt-1">a.n. {{ $toko->atas_nama_rekening }}</p>
                            @if (preg_replace('/\D/', '', $toko->no_rekening) !== '')
                                <x-tombol-salin :teks="preg_replace('/\D/', '', $toko->no_rekening)" label="Salin nomor rekening" />
                            @endif
                        </div>
                    @endif
                    @if ($toko->gambar_qris)
                        <img src="{{ asset('storage/'.$toko->gambar_qris) }}" alt="Kode QRIS {{ $toko->nama_toko }}" class="mt-5 size-56 bg-white object-contain p-3 outline outline-1 outline-garis-tegas/40">
                        @if ($nominal !== null)
                            <p class="mt-3 text-[17px]">QRIS toko belum berisi nominal. Saat memindai, ketik <b class="tabular-nums">@rupiah($nominal)</b>.</p>
                        @endif
                    @endif
                    @if (! ($toko->nama_bank && $toko->no_rekening) && ! $toko->gambar_qris)
                        <p class="mt-4 text-lg">Hubungi admin lewat WhatsApp untuk informasi rekening atau QRIS.</p>
                    @endif
                    <p class="mt-5 text-[17px] leading-relaxed text-teks-lemah">Pembayaran dicek oleh admin. Pesanan otomatis kedaluwarsa jika tidak dibayar sebelum batas waktu.</p>
                </section>
            @elseif ($order->status_pesanan === 'Menunggu Konfirmasi' && $order->metode_pembayaran === 'Transfer/QRIS')
                <div class="catatan mt-10 text-[17px]">
                    <x-icon nama="clock" ukuran="size-5 mt-1 shrink-0 text-aksen-tulisan" />
                    <span>{{ $order->status_pembayaran === 'Lunas'
                        ? 'Pembayaran sudah diterima. Admin sedang memeriksa ketersediaan barang.'
                        : 'Admin akan menghubungi Anda lewat WhatsApp untuk konfirmasi dan ongkir, lalu meminta pembayaran.' }}</span>
                </div>
            @endif

            <div class="mt-8 flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <x-tombol varian="wa" ukuran="besar" :href="$toko->waUrl($pesanWa)"><x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Admin via WhatsApp</x-tombol>
                @if (in_array($order->status_pesanan, ['Menunggu Konfirmasi', 'Menunggu Pembayaran']) && $order->status_pembayaran === 'Belum Dibayar')
                    {{-- Dialog konfirmasi menggantikan confirm() bawaan browser (temuan T-04) --}}
                    <x-admin.konfirmasi :action="route('pesanan.batal', $order->public_token)" :bahaya="true"
                        judul="Batalkan pesanan ini?" pesan="Pesanan {{ $order->nomor_pesanan }} akan dibatalkan dan tidak diproses. Pembatalan tidak bisa diurungkan; untuk belanja lagi, buat pesanan baru."
                        tombol="Ya, batalkan">
                        <x-tombol type="submit" varian="garis" ukuran="besar" class="w-full sm:w-auto">Ajukan Pembatalan</x-tombol>
                    </x-admin.konfirmasi>
                @endif
            </div>
        </div>
    </x-container>
@endsection
