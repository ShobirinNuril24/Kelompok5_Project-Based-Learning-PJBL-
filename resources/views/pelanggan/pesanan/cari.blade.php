@extends('layouts.pelanggan')

@section('judul', 'Cek Status Pesanan')

@section('konten')
    <x-container class="py-10 md:py-16">
        <div class="mx-auto grid max-w-5xl items-center gap-10 md:grid-cols-2">
            <div>
                <p class="toko-eyebrow">Pantau pesanan</p>
                <h1 class="toko-judul mt-1 text-3xl md:text-[42px] md:leading-tight">Cek Status Pesanan</h1>
                <p class="mt-3 text-lg text-teks-lemah">Masukkan nomor pesanan dan nomor WhatsApp yang Anda pakai saat checkout.</p>
                <ul class="mt-6 space-y-3 text-teks-lemah">
                    <li class="flex gap-3"><x-icon nama="receipt" ukuran="size-5 mt-0.5 shrink-0 text-aksen-tulisan" /> <span>Nomor pesanan ada di struk setelah checkout, contoh SBK-20261123-ABCD.</span></li>
                    <li class="flex gap-3"><x-icon nama="whatsapp" ukuran="size-5 mt-0.5 shrink-0 text-aksen-tulisan" /> <span>Lupa nomor pesanan? <a href="{{ $toko->waUrl('Halo '.$toko->nama_toko.', saya lupa nomor pesanan saya.') }}" class="font-semibold text-aksen-tulisan underline">Tanya admin lewat WhatsApp</a>.</span></li>
                </ul>
            </div>

            <form method="POST" action="{{ route('status.temukan') }}" class="space-y-5 rounded-3xl border border-garis bg-kartu p-6 shadow-[0_20px_40px_-28px_rgba(23,77,53,0.35)] sm:p-8">
                @csrf
                <x-input label="Nomor pesanan" name="nomor_pesanan" placeholder="SBK-20261123-ABCD" required autocapitalize="characters" />
                <x-input label="Nomor WhatsApp" name="no_whatsapp" type="tel" inputmode="tel" placeholder="081234567890" required autocomplete="tel" />
                <x-button type="submit" ukuran="besar" class="w-full"><x-icon nama="search" ukuran="size-5" /> Cek Status</x-button>
            </form>
        </div>
    </x-container>
@endsection
