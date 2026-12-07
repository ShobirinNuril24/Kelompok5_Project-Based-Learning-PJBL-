@extends('layouts.pelanggan')

@section('judul', 'Checkout')

@section('konten')
    @php
        $bermasalah = $baris->contains(fn ($b) => $b['masalah']);
        $ketPembayaran = [
            'Tunai' => 'Bayar tunai saat ambil di toko, atau saat barang diantar (COD).',
            'Transfer/QRIS' => 'Rekening dan QRIS ditampilkan setelah pesanan dibuat. Admin memverifikasi pembayaran secara manual.',
        ];
        $ketPengambilan = [
            'Ambil di Toko' => $toko->alamat_toko,
            'Diantarkan' => 'Gratis ongkir mulai '.'Rp '.number_format(\App\Models\Order::gratisOngkirMinimal(), 0, ',', '.'),
        ];
        $ikonPengambilan = ['Ambil di Toko' => 'store', 'Diantarkan' => 'truck'];
    @endphp

    <x-container class="py-8 md:py-12">
        <h1 class="toko-judul text-5xl md:text-7xl">Checkout</h1>
        <p class="mt-3 text-lg text-teks-lemah">Langkah terakhir sebelum pesanan dikirim ke admin.</p>

        @if ($pesanTutup)
            <div role="alert" class="catatan mt-6 font-semibold">
                <x-icon nama="clock" ukuran="size-5 mt-0.5 shrink-0 text-burgundy dark:text-sorot" /> <span>{{ $pesanTutup }}</span>
            </div>
        @endif
        @if ($bermasalah)
            <div role="alert" class="catatan catatan-bahaya mt-4 font-semibold">
                <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" />
                <span>Ada produk yang bermasalah. <a href="{{ route('keranjang.index') }}" class="underline">Periksa keranjang</a>.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" x-data="{ ambil: @js(old('metode_pengambilan', 'Ambil di Toko')) }"
              class="mt-8 grid gap-10 lg:grid-cols-[minmax(0,1fr)_400px] lg:gap-14">
            @csrf

            {{-- Tiga langkah yang memang berurutan, jadi bernomor --}}
            <div>
                <fieldset class="min-w-0 border-t-2 border-teks pb-9 pt-5">
                    <legend class="sr-only">Data pelanggan</legend>
                    <p class="flex items-baseline gap-4" aria-hidden="true">
                        <span class="font-display text-5xl leading-none text-aksen-tulisan">1</span>
                        <span class="toko-judul text-2xl md:text-3xl">Data pelanggan</span>
                    </p>
                    <div class="mt-6 grid gap-5 sm:grid-cols-2">
                        <x-input label="Nama" name="nama_pelanggan" required autocomplete="name" />
                        <x-input label="Nomor WhatsApp" name="no_whatsapp" type="tel" inputmode="tel" placeholder="081234567890" required autocomplete="tel"
                                 bantuan="Dipakai admin untuk konfirmasi pesanan." />
                    </div>
                </fieldset>

                <fieldset class="min-w-0 border-t-2 border-teks pb-9 pt-5">
                    <legend class="sr-only">Metode pengambilan</legend>
                    <p class="flex items-baseline gap-4" aria-hidden="true">
                        <span class="font-display text-5xl leading-none text-aksen-tulisan">2</span>
                        <span class="toko-judul text-2xl md:text-3xl">Metode pengambilan</span>
                    </p>
                    <div class="mt-6 grid gap-3 sm:grid-cols-2">
                        @foreach (\App\Models\Order::METODE_PENGAMBILAN as $m)
                            <label class="toko-pilihan">
                                <input type="radio" name="metode_pengambilan" value="{{ $m }}" x-model="ambil" @checked(old('metode_pengambilan', 'Ambil di Toko') === $m) class="mt-1 size-5 shrink-0 accent-aksen-tulisan">
                                <span class="min-w-0">
                                    <span class="flex items-center gap-2 text-lg font-bold"><x-icon :nama="$ikonPengambilan[$m] ?? 'box'" ukuran="size-5 text-aksen-tulisan" /> {{ $m }}</span>
                                    <span class="mt-1 block text-[15px] text-teks-lemah">{{ $ketPengambilan[$m] ?? '' }}</span>
                                </span>
                            </label>
                        @endforeach
                    </div>
                    <div x-show="ambil === 'Diantarkan'" x-cloak class="mt-5">
                        <label for="alamat_pengantaran" class="toko-label">Alamat pengantaran</label>
                        <textarea id="alamat_pengantaran" name="alamat_pengantaran" rows="3" aria-describedby="alamat-bantuan"
                                  class="toko-input">{{ old('alamat_pengantaran') }}</textarea>
                        <p id="alamat-bantuan" class="mt-1.5 text-sm text-teks-lemah">Admin memeriksa jarak dan kesanggupan pengantaran, lalu menghubungi Anda lewat WhatsApp. Ongkir ditentukan admin.</p>
                    </div>
                </fieldset>

                <fieldset class="min-w-0 border-t-2 border-teks pt-5">
                    <legend class="sr-only">Metode pembayaran</legend>
                    <p class="flex items-baseline gap-4" aria-hidden="true">
                        <span class="font-display text-5xl leading-none text-aksen-tulisan">3</span>
                        <span class="toko-judul text-2xl md:text-3xl">Metode pembayaran</span>
                    </p>
                    <div class="mt-6 grid gap-3">
                        @foreach (\App\Models\Order::METODE_PEMBAYARAN as $m)
                            <label class="toko-pilihan">
                                <input type="radio" name="metode_pembayaran" value="{{ $m }}" @checked(old('metode_pembayaran', 'Tunai') === $m) class="mt-1 size-5 shrink-0 accent-aksen-tulisan">
                                <span><span class="block text-lg font-bold">{{ $m }}</span><span class="mt-0.5 block text-[15px] text-teks-lemah">{{ $ketPembayaran[$m] }}</span></span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            {{-- Ringkasan pesanan: selembar nota --}}
            <aside class="h-fit lg:sticky lg:top-40" aria-label="Ringkasan pesanan">
                <div class="nota-bungkus">
                    <div class="nota p-6 pb-8 sm:p-7 sm:pb-9">
                        <h2 class="toko-judul text-3xl">Ringkasan pesanan</h2>
                        <ul class="mt-5 divide-y divide-garis border-y border-garis">
                            @foreach ($baris as $b)
                                <li class="flex items-baseline gap-2 py-3">
                                    <span class="min-w-0">{{ $b['produk']->nama_produk }} <span class="whitespace-nowrap text-teks-lemah">× {{ $b['jumlah'] }}</span></span>
                                    <span class="titik" aria-hidden="true"></span>
                                    <span class="shrink-0 whitespace-nowrap font-semibold tabular-nums">@rupiah($b['subtotal'])</span>
                                </li>
                            @endforeach
                        </ul>
                        <dl class="mt-4 space-y-3">
                            <div class="pos"><dt class="text-teks-lemah">Ongkir (jika diantar)</dt><dd class="font-semibold">{{ $total >= \App\Models\Order::gratisOngkirMinimal() ? 'Gratis' : 'Ditentukan admin' }}</dd></div>
                            <div class="pos"><dt class="text-lg font-bold">Total</dt><dd><x-harga :nilai="$total" class="text-[32px] text-aksen-tulisan" /></dd></div>
                        </dl>
                        <x-tombol type="submit" ukuran="besar" class="mt-7 w-full" :disabled="$pesanTutup || $bermasalah">Kirim Pesanan</x-tombol>
                        <p class="mt-3 text-[15px] leading-relaxed text-teks-lemah">Harga dan ketersediaan barang diperiksa ulang oleh sistem saat pesanan dikirim.</p>
                    </div>
                </div>
            </aside>
        </form>
    </x-container>
@endsection
