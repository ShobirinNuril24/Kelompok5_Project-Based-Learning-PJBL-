@extends('layouts.admin')

@section('judul', 'Kategori')

@section('konten')
    <div class="flex items-center justify-between gap-3">
        <p class="text-sm text-teks-lemah">{{ $kategori->count() }} kategori</p>
        <x-button :href="route('admin.kategori.create')"><x-icon nama="plus" ukuran="size-4" /> Tambah kategori</x-button>
    </div>

    <x-admin.panel class="mt-4" :rapat="true">
        @if ($kategori->isEmpty())
            <x-admin.kosong ikon="tag" judul="Belum ada kategori" pesan="Buat kategori dulu sebelum menambah produk." />
        @else
            <ul class="divide-y divide-garis">
                @foreach ($kategori as $k)
                    <li class="flex flex-wrap items-center gap-x-4 gap-y-3 px-5 py-4">
                        <div class="min-w-0 flex-1 basis-56">
                            <p class="font-semibold">{{ $k->nama_kategori }}</p>
                            <p class="text-sm text-teks-lemah">{{ $k->deskripsi ?: 'Tanpa deskripsi' }}</p>
                        </div>
                        <span class="text-sm text-teks-lemah tabular-nums">{{ $k->products_count }} produk</span>
                        <div class="flex gap-2">
                            <x-button :href="route('admin.kategori.edit', $k)" varian="garis" ukuran="kecil">Ubah</x-button>
                            <x-admin.konfirmasi :action="route('admin.kategori.destroy', $k)" method="DELETE" :bahaya="true"
                                :judul="'Hapus kategori '.$k->nama_kategori.'?'" pesan="Kategori yang masih punya produk tidak bisa dihapus." tombol="Ya, hapus">
                                <x-button type="submit" varian="bahaya" ukuran="kecil" class="min-w-9" aria-label="Hapus {{ $k->nama_kategori }}" title="Hapus"><x-icon nama="trash" ukuran="size-4" /></x-button>
                            </x-admin.konfirmasi>
                        </div>
                    </li>
                @endforeach
            </ul>
        @endif
    </x-admin.panel>
@endsection
