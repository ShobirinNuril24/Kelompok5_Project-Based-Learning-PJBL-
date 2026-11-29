@extends('layouts.admin')

@section('judul', $kategori->exists ? 'Ubah Kategori' : 'Tambah Kategori')

@section('konten')
    <a href="{{ route('admin.kategori.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-teks-lemah hover:text-teks">← Daftar kategori</a>

    <form method="POST" action="{{ $kategori->exists ? route('admin.kategori.update', $kategori) : route('admin.kategori.store') }}" class="mt-4 max-w-xl space-y-5">
        @csrf
        @if ($kategori->exists) @method('PUT') @endif

        <x-admin.panel judul="Informasi kategori">
            <div class="space-y-4">
                <x-admin.isian label="Nama kategori" name="nama_kategori" :value="$kategori->nama_kategori" required maxlength="100" />
                <div>
                    <label for="deskripsi" class="admin-label">Deskripsi (opsional)</label>
                    <textarea id="deskripsi" name="deskripsi" rows="3" maxlength="500" class="admin-input">{{ old('deskripsi', $kategori->deskripsi) }}</textarea>
                    @error('deskripsi') <p class="admin-galat">{{ $message }}</p> @enderror
                </div>
            </div>
        </x-admin.panel>

        <div class="flex flex-col-reverse gap-3 sm:flex-row">
            <x-button :href="route('admin.kategori.index')" varian="garis">Batal</x-button>
            <x-button type="submit">Simpan</x-button>
        </div>
    </form>
@endsection
