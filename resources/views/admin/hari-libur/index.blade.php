@extends('layouts.admin')

@section('judul', 'Hari Libur')

@section('konten')
    <div class="grid items-start gap-5 lg:grid-cols-3">
        <x-admin.panel judul="Tambah tanggal tutup" keterangan="Checkout ditolak pada tanggal ini walau jam operasional biasanya buka. Pesanan yang sudah masuk tidak berubah.">
            <form method="POST" action="{{ route('admin.hari-libur.store') }}" class="space-y-4">
                @csrf
                <x-admin.isian label="Tanggal" name="tanggal_tutup" type="date" :min="today()->toDateString()" required />
                <x-admin.isian label="Alasan (opsional)" name="alasan" placeholder="Contoh: Idulfitri" maxlength="255" />
                <x-button type="submit" class="w-full sm:w-auto"><x-icon nama="plus" ukuran="size-4" /> Tambah</x-button>
            </form>
        </x-admin.panel>

        <div class="space-y-5 lg:col-span-2">
            <x-admin.panel judul="Mendatang" :rapat="true">
                @include('admin.hari-libur.daftar', ['daftar' => $mendatang, 'kosong' => 'Belum ada tanggal tutup yang dijadwalkan.'])
            </x-admin.panel>
            <x-admin.panel judul="Sudah lewat" keterangan="10 terakhir" :rapat="true">
                @include('admin.hari-libur.daftar', ['daftar' => $lalu, 'kosong' => 'Belum ada riwayat.'])
            </x-admin.panel>
        </div>
    </div>
@endsection
