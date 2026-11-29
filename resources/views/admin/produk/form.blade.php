@extends('layouts.admin')

@section('judul', $produk->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('konten')
    <a href="{{ route('admin.produk.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-teks-lemah hover:text-teks">← Daftar produk</a>

    @if ($kategori->isEmpty())
        <x-admin.panel class="mt-4 max-w-xl">
            <x-admin.kosong ikon="tag" judul="Belum ada kategori" pesan="Produk harus punya kategori. Buat kategori dulu.">
                <x-button :href="route('admin.kategori.create')" class="mt-4">Tambah kategori</x-button>
            </x-admin.kosong>
        </x-admin.panel>
    @else
        <form method="POST" enctype="multipart/form-data"
              action="{{ $produk->exists ? route('admin.produk.update', $produk) : route('admin.produk.store') }}"
              class="mt-4 max-w-3xl space-y-5">
            @csrf
            @if ($produk->exists) @method('PUT') @endif

            <x-admin.panel judul="Informasi produk">
                <div class="grid gap-4 sm:grid-cols-2">
                    <div class="sm:col-span-2"><x-admin.isian label="Nama produk" name="nama_produk" :value="$produk->nama_produk" required maxlength="150" /></div>
                    <div>
                        <label for="category_id" class="admin-label">Kategori</label>
                        <select id="category_id" name="category_id" required class="admin-input">
                            <option value="">Pilih kategori</option>
                            @foreach ($kategori as $k)
                                <option value="{{ $k->id }}" @selected(old('category_id', $produk->category_id) == $k->id)>{{ $k->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('category_id') <p class="admin-galat">{{ $message }}</p> @enderror
                    </div>
                    <x-admin.isian label="Satuan (kg, pouch, dus, ...)" name="satuan" :value="$produk->satuan" required maxlength="50" />
                    <x-admin.isian label="Harga (Rp)" name="harga" type="number" :value="$produk->harga" min="0" max="100000000" step="1" inputmode="numeric" required />
                    <div class="sm:col-span-2">
                        <label for="deskripsi" class="admin-label">Deskripsi (opsional)</label>
                        <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="2000" class="admin-input">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        @error('deskripsi') <p class="admin-galat">{{ $message }}</p> @enderror
                    </div>
                </div>
            </x-admin.panel>

            <x-admin.panel judul="Ketersediaan dan tampilan">
                @php $ada = (bool) old('tersedia', $produk->tersedia ?? true); @endphp
                <fieldset>
                    <legend class="admin-label">Ketersediaan</legend>
                    <div class="grid grid-cols-2 gap-2 sm:max-w-sm">
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-lg border border-garis px-3 text-sm has-checked:border-aksen has-checked:bg-aksen-lembut"><input type="radio" name="tersedia" value="1" @checked($ada) class="admin-cek"> Ada</label>
                        <label class="flex min-h-11 cursor-pointer items-center gap-2 rounded-lg border border-garis px-3 text-sm has-checked:border-aksen has-checked:bg-aksen-lembut"><input type="radio" name="tersedia" value="0" @checked(! $ada) class="admin-cek"> Habis</label>
                    </div>
                    <p class="admin-bantuan">Produk Habis tetap tampil di katalog, tetapi tidak bisa dipesan.</p>
                </fieldset>

                <div class="mt-5 space-y-3 border-t border-garis pt-5 text-sm">
                    <input type="hidden" name="is_active" value="0">
                    <label class="flex items-start gap-3"><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $produk->is_active)) class="admin-cek mt-0.5">
                        <span><span class="font-medium">Aktif</span><span class="block text-teks-lemah">Tampil di katalog pelanggan.</span></span></label>
                    <input type="hidden" name="is_unggulan" value="0">
                    <label class="flex items-start gap-3"><input type="checkbox" name="is_unggulan" value="1" @checked(old('is_unggulan', $produk->is_unggulan)) class="admin-cek mt-0.5">
                        <span><span class="font-medium">Produk unggulan</span><span class="block text-teks-lemah">Ditampilkan di beranda.</span></span></label>
                </div>
            </x-admin.panel>

            <x-admin.panel judul="Gambar produk">
                <div class="flex flex-wrap items-start gap-4">
                    <x-gambar-produk :produk="$produk" class="size-24 shrink-0 rounded-lg border border-garis" />
                    <div class="min-w-0 flex-1">
                        <label for="gambar" class="admin-label">Pilih gambar</label>
                        <input id="gambar" type="file" name="gambar" accept="image/jpeg,image/png,image/webp"
                               class="block w-full text-sm text-teks-lemah file:mr-3 file:min-h-10 file:rounded-lg file:border file:border-garis file:bg-kartu file:px-4 file:text-sm file:font-semibold file:text-teks hover:file:bg-latar">
                        <p class="admin-bantuan">JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                        @error('gambar') <p class="admin-galat">{{ $message }}</p> @enderror
                        @if ($produk->gambar)
                            <label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="hapus_gambar" value="1" class="admin-cek"> Hapus gambar saat ini</label>
                        @endif
                    </div>
                </div>
            </x-admin.panel>

            <div class="flex flex-col-reverse gap-3 sm:flex-row">
                <x-button :href="route('admin.produk.index')" varian="garis">Batal</x-button>
                <x-button type="submit">Simpan</x-button>
            </div>
        </form>
    @endif
@endsection
