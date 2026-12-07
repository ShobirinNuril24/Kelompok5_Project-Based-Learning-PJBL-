@extends('layouts.pelanggan')

@section('judul', 'Cek Status Pesanan')

@section('konten')
    <x-container class="py-10 md:py-16">
        <div class="grid items-start gap-10 lg:grid-cols-12 lg:gap-16">
            <div class="lg:col-span-6">
                <h1 class="toko-judul text-5xl md:text-7xl">Cek Status Pesanan</h1>
                <p class="mt-4 max-w-md text-lg leading-relaxed text-teks-lemah">Masukkan nomor pesanan dan nomor WhatsApp yang Anda pakai saat checkout.</p>
                <ul class="mt-8 divide-y divide-garis border-y border-garis text-[17px]">
                    <li class="flex gap-4 py-4"><x-icon nama="receipt" ukuran="size-6 mt-0.5 shrink-0 text-aksen-tulisan [stroke-width:1.5]" /> <span>Nomor pesanan ada di struk setelah checkout, contoh SBK-20261123-ABCD.</span></li>
                    <li class="flex gap-4 py-4"><x-icon nama="whatsapp" ukuran="size-6 mt-0.5 shrink-0 text-aksen-tulisan [stroke-width:1.5]" /> <span>Lupa nomor pesanan? <a href="{{ $toko->waUrl('Halo '.$toko->nama_toko.', saya lupa nomor pesanan saya.') }}" class="tautan">Tanya admin lewat WhatsApp</a>.</span></li>
                </ul>
            </div>

            {{-- Formulir selembar kertas nota --}}
            <form method="POST" action="{{ route('status.temukan') }}" class="nota-bungkus lg:col-span-6">
                @csrf
                <div class="nota space-y-5 p-6 pb-11 sm:p-9 sm:pb-12">
                    <x-input label="Nomor pesanan" name="nomor_pesanan" placeholder="SBK-20261123-ABCD" required autocapitalize="characters" />
                    <x-input label="Nomor WhatsApp" name="no_whatsapp" type="tel" inputmode="tel" placeholder="081234567890" required autocomplete="tel" />
                    <x-tombol type="submit" ukuran="besar" class="w-full"><x-icon nama="search" ukuran="size-5" /> Cek Status</x-tombol>
                </div>
            </form>
        </div>
    </x-container>
@endsection
