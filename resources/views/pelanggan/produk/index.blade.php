@extends('layouts.pelanggan')

@section('judul', 'Produk')

@section('konten')
    @php
        $aktif = $kategori->firstWhere('slug', request('kategori'));
        $cari = request('q');
    @endphp

    {{-- Kepala halaman --}}
    <section class="border-b border-garis bg-perhatian/60">
        <x-container class="py-8 md:py-10">
            <p class="toko-eyebrow">{{ $aktif ? 'Kategori' : 'Katalog' }}</p>
            <h1 class="toko-judul mt-1 text-3xl md:text-[42px] md:leading-tight">{{ $aktif?->nama_kategori ?? 'Semua produk' }}</h1>
            <p class="mt-2 text-teks-lemah" aria-live="polite">
                @if ($cari)
                    {{ $produk->total() }} produk cocok dengan “<b class="text-teks">{{ $cari }}</b>”.
                    <a href="{{ route('produk.index', array_filter(['kategori' => request('kategori')])) }}" class="font-semibold text-aksen-tulisan underline">Hapus pencarian</a>
                @else
                    {{ $produk->total() }} produk tersedia untuk dipesan.
                @endif
            </p>

            {{-- Filter kategori: bergulir ke samping di HP --}}
            <nav class="-mx-4 mt-6 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" aria-label="Filter kategori">
                <div class="flex gap-2 sm:flex-wrap">
                    <a href="{{ route('produk.index', array_filter(['q' => $cari])) }}" class="toko-chip" @if (! request('kategori')) aria-current="page" @endif>Semua</a>
                    @foreach ($kategori as $k)
                        <a href="{{ route('produk.index', array_filter(['kategori' => $k->slug, 'q' => $cari])) }}" class="toko-chip"
                           @if (request('kategori') === $k->slug) aria-current="page" @endif>{{ $k->nama_kategori }}</a>
                    @endforeach
                </div>
            </nav>
        </x-container>
    </section>

    <x-container class="py-8 md:py-10">
        @if ($produk->isEmpty())
            <div class="mx-auto max-w-lg rounded-3xl border border-dashed border-garis bg-kartu p-10 text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="search" ukuran="size-7" /></span>
                <p class="toko-judul mt-4 text-2xl">Produk tidak ditemukan</p>
                <p class="mt-1 text-teks-lemah">Coba kata kunci atau kategori lain.</p>
                <x-button :href="route('produk.index')" varian="garis" ukuran="besar" class="mt-6">Tampilkan semua produk</x-button>
            </div>
        @else
            <div class="grid grid-cols-2 gap-3 md:grid-cols-3 md:gap-5 lg:grid-cols-4">
                @foreach ($produk as $p)
                    <x-kartu-produk :produk="$p" />
                @endforeach
            </div>
            <div class="mt-10">{{ $produk->links() }}</div>
        @endif
    </x-container>
@endsection
