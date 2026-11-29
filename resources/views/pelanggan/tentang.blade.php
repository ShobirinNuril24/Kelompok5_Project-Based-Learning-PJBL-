@extends('layouts.pelanggan')

@section('judul', 'Tentang Kami')

@section('konten')
    @php
        $hari = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'];
    @endphp

    <section class="border-b border-garis bg-perhatian/60">
        <x-container class="flex flex-col items-start gap-6 py-10 md:flex-row md:items-center md:py-14">
            <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-24 md:size-32">
            <div>
                <p class="toko-eyebrow">Tentang kami</p>
                <h1 class="toko-judul mt-1 text-3xl md:text-[42px]">Tentang {{ $toko->nama_toko }}</h1>
                <p class="mt-2 text-lg text-teks-lemah">{{ $toko->alamat_toko }}</p>
            </div>
        </x-container>
    </section>

    <x-container class="py-10 md:py-14">
        <div class="mx-auto max-w-4xl">
            <p class="font-display text-2xl leading-snug md:text-3xl">{{ $toko->nama_toko }} melayani kebutuhan sembako harian. Anda bisa memesan lewat website ini, lalu mengambil pesanan di toko atau meminta diantarkan oleh penjual.</p>

            <div class="mt-10 grid gap-5 sm:grid-cols-2">
                <div class="toko-panel p-6">
                    <h2 class="flex items-center gap-3 text-lg font-bold">
                        <span class="grid size-10 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="clock" /></span> Jam operasional
                    </h2>
                    <dl class="mt-4 grid grid-cols-[5.5rem_1fr] gap-y-1.5 tabular-nums">
                        @foreach ($hari as $kunci => $nama)
                            @php $j = $toko->jadwal_operasional[$kunci] ?? null; @endphp
                            <dt class="text-teks-lemah">{{ $nama }}</dt>
                            <dd class="font-semibold">{{ $j && $j['is_open'] ? str_replace(':', '.', $j['open']).'–'.str_replace(':', '.', $j['close']).' WIB' : 'Tutup' }}</dd>
                        @endforeach
                    </dl>
                    <p class="mt-4 text-sm text-teks-lemah">Toko dapat tutup pada hari raya atau tanggal khusus.</p>
                </div>
                <div class="toko-panel p-6">
                    <h2 class="flex items-center gap-3 text-lg font-bold">
                        <span class="grid size-10 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="pin" /></span> Lokasi dan kontak
                    </h2>
                    <p class="mt-4">{{ $toko->alamat_toko }}</p>
                    <p class="mt-2">WhatsApp: <b>{{ $toko->no_whatsapp }}</b></p>
                    @if ($toko->catatan_pengantaran)
                        <p class="mt-2 text-teks-lemah">{{ $toko->catatan_pengantaran }}</p>
                    @endif
                    <x-button varian="wa" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="mt-5">
                        <x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Penjual
                    </x-button>
                </div>
            </div>

            <div class="mt-5 grid gap-5 sm:grid-cols-3">
                <div class="rounded-2xl bg-forest p-6 text-krem-hangat">
                    <x-icon nama="store" ukuran="size-7 text-emas" />
                    <p class="mt-3 font-bold text-white">Ambil di toko</p>
                    <p class="mt-1 text-sm text-[#C9DCCF]">Pesanan disiapkan, Anda tinggal mengambil.</p>
                </div>
                <div class="rounded-2xl bg-forest p-6 text-krem-hangat">
                    <x-icon nama="truck" ukuran="size-7 text-emas" />
                    <p class="mt-3 font-bold text-white">Diantar ke rumah</p>
                    <p class="mt-1 text-sm text-[#C9DCCF]">Gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal()).</p>
                </div>
                <div class="rounded-2xl bg-forest p-6 text-krem-hangat">
                    <x-icon nama="receipt" ukuran="size-7 text-emas" />
                    <p class="mt-3 font-bold text-white">Pantau pesanan</p>
                    <p class="mt-1 text-sm text-[#C9DCCF]">Cek status dengan nomor pesanan dan WhatsApp.</p>
                </div>
            </div>
        </div>
    </x-container>
@endsection
