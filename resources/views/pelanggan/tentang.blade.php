@extends('layouts.pelanggan')

@section('judul', 'Tentang Kami')

@section('konten')
    <section class="blok-hutan blok-tua">
        <x-container class="flex flex-col items-start gap-6 py-12 md:flex-row md:items-center md:gap-10 md:py-16">
            <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-24 md:size-36">
            <div>
                <h1 class="toko-judul text-5xl md:text-7xl">Tentang {{ $toko->nama_toko }}</h1>
                <p class="mt-3 text-xl text-teks-lemah">{{ $toko->alamat_toko }}</p>
            </div>
        </x-container>
    </section>

    <x-container class="py-12 md:py-20">
        <p class="max-w-4xl font-display text-[28px] font-medium leading-snug text-balance md:text-[40px]">{{ $toko->nama_toko }} melayani kebutuhan sembako harian. Anda bisa memesan lewat website ini, lalu mengambil pesanan di toko atau meminta diantarkan oleh penjual.</p>

        <div class="mt-14 grid gap-12 md:grid-cols-2 md:gap-16">
            <section class="border-t-2 border-teks pt-5" aria-labelledby="judul-jam">
                <h2 id="judul-jam" class="toko-judul text-3xl md:text-4xl">Jam operasional</h2>
                <x-jadwal :jadwal="$toko->jadwal_operasional" class="mt-5 space-y-2.5 text-lg tabular-nums" label-class="text-teks-lemah" nilai-class="font-semibold" />
                <p class="mt-5 text-[15px] text-teks-lemah">Toko dapat tutup pada hari raya atau tanggal khusus.</p>
            </section>

            <section class="border-t-2 border-teks pt-5" aria-labelledby="judul-lokasi">
                <h2 id="judul-lokasi" class="toko-judul text-3xl md:text-4xl">Lokasi dan kontak</h2>
                <p class="mt-5 text-lg">{{ $toko->alamat_toko }}</p>
                <p class="mt-2 text-lg">WhatsApp: <b class="tabular-nums">{{ $toko->no_whatsapp }}</b></p>
                @if ($toko->catatan_pengantaran)
                    <p class="mt-2 text-lg text-teks-lemah">{{ $toko->catatan_pengantaran }}</p>
                @endif
                <x-tombol varian="wa" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="mt-6">
                    <x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Penjual
                </x-tombol>
            </section>
        </div>

        {{-- Tiga layanan: blok warna merek tanpa kotak bulat --}}
        <div class="mt-16 grid gap-4 sm:grid-cols-3">
            <div class="relative isolate overflow-hidden bg-forest p-7 text-krem-hangat">
                <x-icon nama="store" ukuran="pointer-events-none absolute -bottom-6 -right-6 -z-10 size-36 text-white/[0.08] [stroke-width:1]" />
                <p class="font-display text-3xl font-semibold leading-tight">Ambil di toko</p>
                <p class="mt-3 text-[17px] text-[#D3E2D8]">Pesanan disiapkan, Anda tinggal mengambil.</p>
            </div>
            <div class="relative isolate overflow-hidden bg-sorot p-7 text-[#12301F]">
                <x-icon nama="truck" ukuran="pointer-events-none absolute -bottom-6 -right-6 -z-10 size-36 text-black/[0.09] [stroke-width:1]" />
                <p class="font-display text-3xl font-semibold leading-tight">Diantar ke rumah</p>
                <p class="mt-3 text-[17px] font-medium">Gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal()).</p>
            </div>
            <div class="relative isolate overflow-hidden bg-burgundy p-7 text-krem-hangat">
                <x-icon nama="receipt" ukuran="pointer-events-none absolute -bottom-6 -right-6 -z-10 size-36 text-white/[0.09] [stroke-width:1]" />
                <p class="font-display text-3xl font-semibold leading-tight">Pantau pesanan</p>
                <p class="mt-3 text-[17px] text-[#F1DADA]">Cek status dengan nomor pesanan dan WhatsApp.</p>
            </div>
        </div>
    </x-container>
@endsection
