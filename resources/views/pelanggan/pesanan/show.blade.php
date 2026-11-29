@extends('layouts.pelanggan')

@section('judul', 'Pesanan '.$order->nomor_pesanan)

@section('konten')
    @php
        $diantar = $order->metode_pengambilan === 'Diantarkan';
        $pesanWa = 'Halo '.$toko->nama_toko.', saya '.$order->nama_pelanggan.' ingin menanyakan pesanan '.$order->nomor_pesanan.'.';
    @endphp

    <x-container class="py-8 md:py-12">
        <div class="mx-auto max-w-3xl space-y-5">
            @if (session('baru'))
                <div role="status" class="flex items-start gap-4 rounded-3xl border border-hijau-segar/40 bg-aksen-lembut p-5 text-aksen-tulisan sm:p-6">
                    <span class="grid size-11 shrink-0 place-items-center rounded-full bg-aksen text-aksen-teks"><x-icon nama="check" /></span>
                    <div>
                        <p class="toko-judul text-xl !text-aksen-tulisan">Pesanan berhasil dicatat</p>
                        <p class="mt-1 text-teks">Simpan nomor pesanan Anda. Status bisa dicek kapan saja lewat menu Cek Status Pesanan dengan nomor pesanan dan nomor WhatsApp.</p>
                    </div>
                </div>
            @endif

            @if ($order->status_pesanan === 'Kedaluwarsa')
                <div role="alert" class="flex items-start gap-3 rounded-2xl border border-bahaya/30 bg-bahaya-lembut p-5 font-semibold text-bahaya">
                    <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" />
                    Pesanan ini kedaluwarsa karena pembayaran tidak diterima sebelum batas waktu. Silakan buat pesanan baru.
                </div>
            @endif

            {{-- Struk --}}
            <article class="overflow-hidden rounded-3xl border border-garis bg-kartu">
                <header class="bg-forest px-6 py-6 text-krem-hangat sm:px-8">
                    <div class="flex flex-wrap items-start justify-between gap-4">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.16em] text-emas">Nomor pesanan</p>
                            <h1 class="mt-1 font-display text-[22px] font-semibold tracking-wide text-white sm:text-4xl">{{ $order->nomor_pesanan }}</h1>
                            <p class="mt-1 text-sm text-[#C9DCCF]">{{ $order->created_at->format('d-m-Y H:i') }} WIB · {{ $toko->nama_toko }}</p>
                        </div>
                        <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="hidden size-14 rounded-full bg-white/10 p-0.5 sm:block">
                    </div>
                    <div class="mt-4 flex flex-wrap gap-2">
                        <x-badge :warna="$order->warnaStatus()" class="!px-3 !py-1 !text-sm">Pesanan: {{ $order->labelStatus() }}</x-badge>
                        <x-badge :warna="$order->warnaPembayaran()" class="!px-3 !py-1 !text-sm">Pembayaran: {{ $order->status_pembayaran }}</x-badge>
                    </div>
                </header>

                <dl class="grid gap-x-6 gap-y-4 px-6 py-6 sm:grid-cols-2 sm:px-8">
                    <div><dt class="text-sm text-teks-lemah">Nama</dt><dd class="font-semibold">{{ $order->nama_pelanggan }}</dd></div>
                    <div><dt class="text-sm text-teks-lemah">Nomor WhatsApp</dt><dd class="font-semibold">{{ $order->no_whatsapp }}</dd></div>
                    <div><dt class="text-sm text-teks-lemah">Metode pengambilan</dt><dd class="font-semibold">{{ $order->metode_pengambilan }}</dd></div>
                    <div><dt class="text-sm text-teks-lemah">Metode pembayaran</dt><dd class="font-semibold">{{ $order->metode_pembayaran }}</dd></div>
                    @if ($diantar)
                        <div class="sm:col-span-2"><dt class="text-sm text-teks-lemah">Alamat pengantaran</dt><dd class="font-semibold">{{ $order->alamat_pengantaran }}</dd></div>
                    @endif
                </dl>

                {{-- Rincian: daftar, bukan tabel, agar terbaca di HP --}}
                <div class="border-t border-dashed border-garis px-6 py-6 sm:px-8">
                    <h2 class="toko-judul text-xl">Rincian pesanan</h2>
                    <ul class="mt-3 divide-y divide-garis">
                        @foreach ($order->items as $i)
                            <li class="flex items-start justify-between gap-4 py-3">
                                <span class="min-w-0">
                                    <span class="block font-semibold">{{ $i->nama_produk_snapshot }}</span>
                                    <span class="text-sm tabular-nums text-teks-lemah">{{ $i->kuantitas }} × @rupiah($i->harga_snapshot)</span>
                                </span>
                                <span class="font-bold tabular-nums">@rupiah($i->subtotal)</span>
                            </li>
                        @endforeach
                    </ul>
                    <dl class="mt-2 space-y-2 border-t border-garis pt-4">
                        <div class="flex justify-between gap-3"><dt class="text-teks-lemah">Subtotal barang</dt><dd class="tabular-nums">@rupiah($order->total_harga - $order->ongkir)</dd></div>
                        @if ($diantar)
                            <div class="flex justify-between gap-3"><dt class="text-teks-lemah">Ongkir</dt>
                                <dd class="text-right tabular-nums">{{ ($order->ongkir == 0 && $order->status_pesanan === 'Menunggu Konfirmasi') ? 'Dikonfirmasi admin via WhatsApp' : 'Rp '.number_format($order->ongkir, 0, ',', '.') }}</dd></div>
                        @endif
                        <div class="flex items-baseline justify-between"><dt class="text-lg font-bold">Total</dt><dd class="text-2xl font-extrabold tabular-nums">@rupiah($order->total_harga)</dd></div>
                    </dl>
                </div>
            </article>

            {{-- Pembayaran Transfer/QRIS: hanya ditampilkan saat pesanan menunggu pembayaran --}}
            @if ($order->status_pesanan === 'Menunggu Pembayaran')
                <div class="rounded-3xl border border-emas/60 bg-perhatian p-6 sm:p-8">
                    <h2 class="toko-judul text-2xl">Selesaikan pembayaran</h2>
                    @if ($order->batas_bayar_at)
                        <p class="mt-2 flex items-center gap-2 font-bold text-burgundy"><x-icon nama="clock" ukuran="size-5" /> Bayar sebelum {{ $order->batas_bayar_at->format('d-m-Y H:i') }} WIB</p>
                    @endif
                    @if ($toko->nama_bank && $toko->no_rekening)
                        <div class="mt-4 rounded-2xl bg-kartu p-4">
                            <p class="text-sm text-teks-lemah">{{ $toko->nama_bank }}</p>
                            <p class="text-2xl font-extrabold tracking-wide tabular-nums">{{ $toko->no_rekening }}</p>
                            <p class="text-sm">a.n. {{ $toko->atas_nama_rekening }}</p>
                        </div>
                    @endif
                    @if ($toko->gambar_qris)
                        <img src="{{ asset('storage/'.$toko->gambar_qris) }}" alt="Kode QRIS {{ $toko->nama_toko }}" class="mt-4 size-56 rounded-2xl bg-white object-contain p-3">
                    @endif
                    @if (! ($toko->nama_bank && $toko->no_rekening) && ! $toko->gambar_qris)
                        <p class="mt-3">Hubungi admin lewat WhatsApp untuk informasi rekening atau QRIS.</p>
                    @endif
                    <p class="mt-4 text-teks-lemah">Pembayaran dicek oleh admin. Pesanan otomatis kedaluwarsa jika tidak dibayar sebelum batas waktu.</p>
                </div>
            @elseif ($order->status_pesanan === 'Menunggu Konfirmasi' && $order->metode_pembayaran === 'Transfer/QRIS')
                <div class="flex items-start gap-3 rounded-2xl border border-garis bg-kartu p-5 text-teks-lemah">
                    <x-icon nama="clock" ukuran="size-5 mt-0.5 shrink-0 text-aksen-tulisan" />
                    {{ $order->status_pembayaran === 'Lunas'
                        ? 'Pembayaran sudah diterima. Admin sedang memeriksa ketersediaan barang.'
                        : 'Admin akan menghubungi Anda lewat WhatsApp untuk konfirmasi dan ongkir, lalu meminta pembayaran.' }}
                </div>
            @endif

            <div class="flex flex-col gap-3 sm:flex-row sm:flex-wrap">
                <x-button varian="wa" ukuran="besar" :href="$toko->waUrl($pesanWa)"><x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Admin via WhatsApp</x-button>
                @if (in_array($order->status_pesanan, ['Menunggu Konfirmasi', 'Menunggu Pembayaran']) && $order->status_pembayaran === 'Belum Dibayar')
                    {{-- Dialog konfirmasi menggantikan confirm() bawaan browser (temuan T-04) --}}
                    <x-admin.konfirmasi :action="route('pesanan.batal', $order->public_token)" :bahaya="true"
                        judul="Batalkan pesanan ini?" pesan="Pesanan {{ $order->nomor_pesanan }} akan dibatalkan dan tidak diproses. Pembatalan tidak bisa diurungkan; untuk belanja lagi, buat pesanan baru."
                        tombol="Ya, batalkan">
                        <x-button type="submit" varian="garis" ukuran="besar" class="w-full sm:w-auto">Ajukan Pembatalan</x-button>
                    </x-admin.konfirmasi>
                @endif
            </div>
        </div>
    </x-container>
@endsection
