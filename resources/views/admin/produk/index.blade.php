@extends('layouts.admin')

@section('judul', 'Produk')

@section('konten')
    <div class="flex flex-col gap-3 lg:flex-row lg:items-center lg:justify-between">
        <form method="GET" action="{{ route('admin.produk.index') }}" role="search" class="grid flex-1 grid-cols-2 gap-2 sm:flex sm:flex-wrap">
            <label for="q" class="sr-only">Cari produk</label>
            <div class="relative col-span-2 sm:w-64">
                <x-icon nama="search" ukuran="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-teks-lemah" />
                <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Cari nama produk" class="admin-input pl-9">
            </div>
            <label for="kategori" class="sr-only">Kategori</label>
            <select id="kategori" name="kategori" class="admin-input sm:w-auto">
                <option value="">Semua kategori</option>
                @foreach ($kategori as $k)
                    <option value="{{ $k->id }}" @selected(request('kategori') == $k->id)>{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
            <label for="status" class="sr-only">Status</label>
            <select id="status" name="status" class="admin-input sm:w-auto">
                <option value="">Semua status</option>
                @foreach (['aktif' => 'Aktif', 'nonaktif' => 'Nonaktif', 'habis' => 'Habis'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
            <x-button type="submit" varian="garis" class="col-span-2 sm:col-span-1">Terapkan</x-button>
        </form>
        <x-button :href="route('admin.produk.create')"><x-icon nama="plus" ukuran="size-4" /> Tambah produk</x-button>
    </div>

    <x-admin.panel class="mt-4" :rapat="true">
        @if ($produk->isEmpty())
            <x-admin.kosong ikon="box" judul="Tidak ada produk yang cocok" pesan="Ubah pencarian atau filter, atau tambah produk baru." />
        @else
            <p class="border-b border-garis px-5 py-3 text-sm text-teks-lemah">
                Menampilkan {{ $produk->firstItem() }}–{{ $produk->lastItem() }} dari {{ $produk->total() }} produk
            </p>

            {{-- HP: kartu per produk --}}
            <ul class="divide-y divide-garis md:hidden">
                @foreach ($produk as $p)
                    <li class="px-5 py-4">
                        <div class="flex gap-3">
                            <x-gambar-produk :produk="$p" class="size-16 shrink-0 rounded-lg border border-garis" />
                            <div class="min-w-0 flex-1">
                                <p class="font-semibold">{{ $p->nama_produk }}</p>
                                <p class="text-xs text-teks-lemah">{{ $p->category->nama_kategori }} · per {{ $p->satuan }}</p>
                                <p class="mt-1 font-semibold tabular-nums">@rupiah($p->harga)</p>
                            </div>
                        </div>
                        <div class="mt-2 flex flex-wrap gap-1.5">
                            <x-badge :warna="$p->tersedia ? 'sukses' : 'bahaya'">{{ $p->tersedia ? 'Ada' : 'Habis' }}</x-badge>
                            <x-badge :warna="$p->is_active ? 'sukses' : 'netral'">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge>
                            @if ($p->is_unggulan)<x-badge warna="info">Unggulan</x-badge>@endif
                        </div>
                        <div class="mt-3 grid grid-cols-[1fr_1fr_auto] gap-2">
                            <x-button :href="route('admin.produk.edit', $p)" varian="garis" ukuran="kecil" class="min-h-11">Ubah</x-button>
                            <form method="POST" action="{{ route('admin.produk.aktif', $p) }}">
                                @csrf @method('PATCH')
                                <x-button type="submit" varian="garis" ukuran="kecil" class="min-h-11 w-full">{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</x-button>
                            </form>
                            <x-admin.konfirmasi :action="route('admin.produk.destroy', $p)" method="DELETE" :bahaya="true"
                                :judul="'Hapus produk '.$p->nama_produk.'?'" pesan="Produk yang pernah dipesan tidak bisa dihapus; nonaktifkan saja agar riwayat pesanan tetap utuh." tombol="Ya, hapus">
                                <x-button type="submit" varian="bahaya" ukuran="kecil" class="min-h-11 min-w-11" aria-label="Hapus {{ $p->nama_produk }}"><x-icon nama="trash" ukuran="size-4" /></x-button>
                            </x-admin.konfirmasi>
                        </div>
                    </li>
                @endforeach
            </ul>

            {{-- Laptop: tabel --}}
            <div class="hidden md:block">
                <table class="admin-tabel">
                    <thead>
                        <tr><th>Produk</th><th>Kategori</th><th class="text-right">Harga</th><th>Ketersediaan</th><th>Tampil</th><th><span class="sr-only">Aksi</span></th></tr>
                    </thead>
                    <tbody>
                        @foreach ($produk as $p)
                            <tr>
                                <td>
                                    <div class="flex items-center gap-3">
                                        <x-gambar-produk :produk="$p" class="size-11 shrink-0 rounded-lg border border-garis" />
                                        <div class="min-w-0"><span class="font-semibold">{{ $p->nama_produk }}</span>
                                            @if ($p->is_unggulan)<x-badge warna="info" class="ml-1">Unggulan</x-badge>@endif
                                            <span class="block text-xs text-teks-lemah">per {{ $p->satuan }}</span></div>
                                    </div>
                                </td>
                                <td>{{ $p->category->nama_kategori }}</td>
                                <td class="whitespace-nowrap text-right font-medium tabular-nums">@rupiah($p->harga)</td>
                                <td><x-badge :warna="$p->tersedia ? 'sukses' : 'bahaya'">{{ $p->tersedia ? 'Ada' : 'Habis' }}</x-badge></td>
                                <td><x-badge :warna="$p->is_active ? 'sukses' : 'netral'">{{ $p->is_active ? 'Aktif' : 'Nonaktif' }}</x-badge></td>
                                <td>
                                    <div class="flex justify-end gap-2">
                                        <x-button :href="route('admin.produk.edit', $p)" varian="garis" ukuran="kecil">Ubah</x-button>
                                        <form method="POST" action="{{ route('admin.produk.aktif', $p) }}">
                                            @csrf @method('PATCH')
                                            <x-button type="submit" varian="garis" ukuran="kecil">{{ $p->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</x-button>
                                        </form>
                                        <x-admin.konfirmasi :action="route('admin.produk.destroy', $p)" method="DELETE" :bahaya="true"
                                            :judul="'Hapus produk '.$p->nama_produk.'?'" pesan="Produk yang pernah dipesan tidak bisa dihapus; nonaktifkan saja agar riwayat pesanan tetap utuh." tombol="Ya, hapus">
                                            <x-button type="submit" varian="bahaya" ukuran="kecil" aria-label="Hapus {{ $p->nama_produk }}" title="Hapus"><x-icon nama="trash" ukuran="size-4" /></x-button>
                                        </x-admin.konfirmasi>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($produk->hasPages())
                <div class="border-t border-garis px-5 py-3">{{ $produk->links() }}</div>
            @endif
        @endif
    </x-admin.panel>
@endsection
