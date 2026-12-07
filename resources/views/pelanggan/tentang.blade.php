@extends('layouts.pelanggan')

@section('judul', 'Tentang Kami')

@section('konten')
    <x-container class="pt-4 md:pt-8">
        <section aria-labelledby="judul-tentang" class="area-merek flex flex-col items-start gap-6 rounded-[28px] px-6 py-10 sm:px-10 md:flex-row md:items-center md:gap-10 md:py-14 lg:px-14">
            <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-24 shrink-0 md:size-32">
            <div>
                <h1 id="judul-tentang" class="judul-1">Tentang {{ $toko->nama_toko }}</h1>
                <p class="mt-3 text-xl text-teks-lemah">{{ $toko->alamat_toko }}</p>
            </div>
        </section>

        <p class="mt-12 max-w-4xl font-display text-[26px] leading-snug font-semibold tracking-[-0.015em] text-balance md:mt-16 md:text-[34px]">{{ $toko->nama_toko }} melayani kebutuhan sembako harian. Anda bisa memesan lewat website ini, lalu mengambil pesanan di toko atau meminta diantarkan oleh penjual.</p>

        <div class="mt-12 grid gap-5 md:grid-cols-2">
            <section class="rounded-3xl border border-garis bg-kartu p-6 md:p-8" aria-labelledby="judul-jam">
                <h2 id="judul-jam" class="judul-3">Jam operasional</h2>
                <x-jadwal :jadwal="$toko->jadwal_operasional" class="mt-5 space-y-2.5 text-lg tabular-nums" label-class="text-teks-lemah" nilai-class="font-semibold" />
                <p class="mt-5 text-[15px] text-teks-lemah">Toko dapat tutup pada hari raya atau tanggal khusus.</p>
            </section>

            <section class="rounded-3xl border border-garis bg-kartu p-6 md:p-8" aria-labelledby="judul-lokasi">
                <h2 id="judul-lokasi" class="judul-3">Lokasi dan kontak</h2>
                <p class="mt-5 text-lg">{{ $toko->alamat_toko }}</p>
                <p class="mt-2 text-lg">WhatsApp: <b class="tabular-nums">{{ $toko->no_whatsapp }}</b></p>
                @if ($toko->catatan_pengantaran)
                    <p class="mt-2 text-lg text-teks-lemah">{{ $toko->catatan_pengantaran }}</p>
                @endif
                <x-button varian="wa" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="mt-6">
                    <x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Penjual
                </x-button>
            </section>
        </div>

        <ul class="mt-5 grid gap-5 sm:grid-cols-3">
            @foreach ([
                ['store', 'Ambil di toko', 'Pesanan disiapkan, Anda tinggal mengambil.'],
                ['truck', 'Diantar ke rumah', 'Gratis ongkir mulai '.'Rp '.number_format(\App\Models\Order::gratisOngkirMinimal(), 0, ',', '.').'.'],
                ['receipt', 'Pantau pesanan', 'Cek status dengan nomor pesanan dan WhatsApp.'],
            ] as [$ikon, $judul, $isi])
                <li class="rounded-3xl bg-aksen-lembut p-6 md:p-7">
                    <x-icon :nama="$ikon" ukuran="size-8 text-aksen-tulisan" />
                    <p class="mt-4 font-display text-2xl leading-tight font-bold tracking-[-0.015em]">{{ $judul }}</p>
                    <p class="mt-2 text-[17px] text-teks-lemah">{{ $isi }}</p>
                </li>
            @endforeach
        </ul>
    </x-container>
@endsection
