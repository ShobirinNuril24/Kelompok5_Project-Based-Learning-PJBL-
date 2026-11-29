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
        <p class="toko-eyebrow">Langkah terakhir</p>
        <h1 class="toko-judul mt-1 text-3xl md:text-[42px]">Checkout</h1>

        @if ($pesanTutup)
            <div role="alert" class="mt-5 flex items-start gap-3 rounded-2xl border border-emas/60 bg-perhatian px-5 py-4 font-semibold">
                <x-icon nama="clock" ukuran="size-5 mt-0.5 shrink-0 text-burgundy" /> {{ $pesanTutup }}
            </div>
        @endif
        @if ($bermasalah)
            <div role="alert" class="mt-5 flex items-start gap-3 rounded-2xl border border-bahaya/30 bg-bahaya-lembut px-5 py-4 font-semibold text-bahaya">
                <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" />
                <span>Ada produk yang bermasalah. <a href="{{ route('keranjang.index') }}" class="underline">Periksa keranjang</a>.</span>
            </div>
        @endif

        <form method="POST" action="{{ route('checkout.store') }}" x-data="{ ambil: @js(old('metode_pengambilan', 'Ambil di Toko')) }"
              class="mt-8 grid gap-6 lg:grid-cols-[1fr_400px] lg:gap-8">
            @csrf
            <div class="space-y-5">
                <fieldset class="toko-panel p-5 sm:p-7">
                    <legend class="sr-only">Data pelanggan</legend>
                    <p class="flex items-center gap-3" aria-hidden="true">
                        <span class="grid size-9 place-items-center rounded-full bg-aksen font-bold text-aksen-teks">1</span>
                        <span class="toko-judul text-xl">Data pelanggan</span>
                    </p>
                    <div class="mt-5 grid gap-4 sm:grid-cols-2">
                        <x-input label="Nama" name="nama_pelanggan" required autocomplete="name" />
                        <x-input label="Nomor WhatsApp" name="no_whatsapp" type="tel" inputmode="tel" placeholder="081234567890" required autocomplete="tel"
                                 bantuan="Dipakai admin untuk konfirmasi pesanan." />
                    </div>
                </fieldset>

                <fieldset class="toko-panel p-5 sm:p-7">
                    <legend class="sr-only">Metode pengambilan</legend>
                    <p class="flex items-center gap-3" aria-hidden="true">
                        <span class="grid size-9 place-items-center rounded-full bg-aksen font-bold text-aksen-teks">2</span>
                        <span class="toko-judul text-xl">Metode pengambilan</span>
                    </p>
                    <div class="mt-5 grid gap-3 sm:grid-cols-2">
                        @foreach (\App\Models\Order::METODE_PENGAMBILAN as $m)
                            <label class="toko-pilihan">
                                <input type="radio" name="metode_pengambilan" value="{{ $m }}" x-model="ambil" @checked(old('metode_pengambilan', 'Ambil di Toko') === $m) class="mt-1 size-5 shrink-0 accent-aksen">
                                <span class="min-w-0">
                                    <span class="flex items-center gap-2 font-bold"><x-icon :nama="$ikonPengambilan[$m] ?? 'box'" ukuran="size-5 text-aksen-tulisan" /> {{ $m }}</span>
                                    <span class="mt-0.5 block text-sm text-teks-lemah">{{ $ketPengambilan[$m] ?? '' }}</span>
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

                <fieldset class="toko-panel p-5 sm:p-7">
                    <legend class="sr-only">Metode pembayaran</legend>
                    <p class="flex items-center gap-3" aria-hidden="true">
                        <span class="grid size-9 place-items-center rounded-full bg-aksen font-bold text-aksen-teks">3</span>
                        <span class="toko-judul text-xl">Metode pembayaran</span>
                    </p>
                    <div class="mt-5 grid gap-3">
                        @foreach (\App\Models\Order::METODE_PEMBAYARAN as $m)
                            <label class="toko-pilihan">
                                <input type="radio" name="metode_pembayaran" value="{{ $m }}" @checked(old('metode_pembayaran', 'Tunai') === $m) class="mt-1 size-5 shrink-0 accent-aksen">
                                <span><span class="block font-bold">{{ $m }}</span><span class="text-sm text-teks-lemah">{{ $ketPembayaran[$m] }}</span></span>
                            </label>
                        @endforeach
                    </div>
                </fieldset>
            </div>

            {{-- Ringkasan pesanan --}}
            <aside class="h-fit rounded-3xl border border-garis bg-kartu p-6 lg:sticky lg:top-40">
                <h2 class="toko-judul text-2xl">Ringkasan pesanan</h2>
                <ul class="mt-5 divide-y divide-garis">
                    @foreach ($baris as $b)
                        <li class="flex justify-between gap-3 py-2.5">
                            <span>{{ $b['produk']->nama_produk }} <span class="text-teks-lemah">× {{ $b['jumlah'] }}</span></span>
                            <span class="font-semibold tabular-nums">@rupiah($b['subtotal'])</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="mt-3 space-y-2 border-t border-garis pt-4">
                    <div class="flex justify-between gap-3"><dt class="text-teks-lemah">Ongkir (jika diantar)</dt><dd class="text-right font-semibold">{{ $total >= \App\Models\Order::gratisOngkirMinimal() ? 'Gratis' : 'Ditentukan admin' }}</dd></div>
                    <div class="flex items-baseline justify-between"><dt class="text-lg font-bold">Total</dt><dd class="text-2xl font-extrabold tabular-nums">@rupiah($total)</dd></div>
                </dl>
                <x-button type="submit" ukuran="besar" class="mt-6 w-full" :disabled="$pesanTutup || $bermasalah">Kirim Pesanan</x-button>
                <p class="mt-3 text-sm text-teks-lemah">Harga dan ketersediaan barang diperiksa ulang oleh sistem saat pesanan dikirim.</p>
            </aside>
        </form>
    </x-container>
@endsection
