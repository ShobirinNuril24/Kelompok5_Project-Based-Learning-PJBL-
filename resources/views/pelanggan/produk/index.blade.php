@extends('layouts.pelanggan')

@section('judul', 'Produk')

@section('konten')
    @php
        $aktif = $kategori->firstWhere('slug', request('kategori'));
        $cari = request('q');
    @endphp

    <x-container class="pt-6 md:pt-10">
        <nav class="flex flex-wrap items-center gap-x-2 text-[15px] text-teks-lemah" aria-label="Breadcrumb">
            <a href="{{ route('beranda') }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">Beranda</a>
            <span aria-hidden="true">/</span>
            @if ($aktif)
                <a href="{{ route('produk.index') }}" class="inline-flex min-h-8 items-center underline-offset-4 hover:text-teks hover:underline">Produk</a>
                <span aria-hidden="true">/</span>
                <span class="text-teks">{{ $aktif->nama_kategori }}</span>
            @else
                <span class="text-teks">Produk</span>
            @endif
        </nav>

        {{-- Kepala halaman (R3). Saat kategori dipilih tampil sebagai sampul kategori berwarna dengan ikon kategori. --}}
        <div @class(['mt-4 flex items-center gap-5', 'sampul-kategori rounded-[28px] bg-aksen-lembut p-6 md:p-8' => $aktif])>
            @if ($aktif)
                <span class="hidden size-24 shrink-0 place-items-center rounded-full bg-kartu p-3 sm:grid" aria-hidden="true"><x-ilustrasi-produk :kategori="$aktif->nama_kategori" class="size-full" /></span>
            @endif
            <div class="min-w-0">
                <h1 class="judul-1">{{ $aktif?->nama_kategori ?? 'Semua produk' }}</h1>
                <p class="mt-2 text-lg text-teks-lemah" aria-live="polite">
                    @if ($cari)
                        {{ $produk->total() }} produk cocok dengan “<b class="text-teks">{{ $cari }}</b>”.
                        <a href="{{ route('produk.index', array_filter(['kategori' => request('kategori')])) }}" class="tautan">Hapus pencarian</a>
                    @else
                        {{ $produk->total() }} produk tersedia untuk dipesan. Harga tertera per satuan.
                    @endif
                </p>
            </div>
        </div>

        {{-- Filter kategori: chip bergulir di HP, terbungkus di layar lebar --}}
        <nav class="-mx-4 mt-6 overflow-x-auto px-4 pb-1 sm:mx-0 sm:px-0" aria-label="Filter kategori">
            <div class="flex w-max gap-2 sm:w-auto sm:flex-wrap">
                <a href="{{ route('produk.index', array_filter(['q' => $cari])) }}" class="chip" @if (! request('kategori')) aria-current="page" @endif>Semua</a>
                @foreach ($kategori as $k)
                    <a href="{{ route('produk.index', array_filter(['kategori' => $k->slug, 'q' => $cari])) }}" class="chip pl-2"
                       @if (request('kategori') === $k->slug) aria-current="page" @endif><span class="grid size-8 place-items-center rounded-full bg-panggung"><x-ilustrasi-produk :kategori="$k->nama_kategori" class="size-6" /></span>{{ $k->nama_kategori }}</a>
                @endforeach
            </div>
        </nav>

        <div class="mt-7">
            @if ($produk->isEmpty())
                <div class="rounded-[28px] border-2 border-dashed border-garis-tegas px-6 py-14 text-center md:py-20">
                    <x-icon nama="search" ukuran="mx-auto size-10 text-teks-lemah" />
                    <h2 class="judul-3 mt-4">Produk tidak ditemukan</h2>
                    <p class="mx-auto mt-2 max-w-sm text-lg text-teks-lemah">Coba kata kunci atau kategori lain.</p>
                    <x-button :href="route('produk.index')" varian="garis" ukuran="besar" class="mt-7">Tampilkan semua produk</x-button>
                </div>
            @else
                <h2 class="sr-only">Daftar produk</h2>
                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3 sm:gap-5 lg:grid-cols-4">
                    @foreach ($produk as $p)
                        <x-kartu-produk :produk="$p" />
                    @endforeach
                </div>
                <div class="mt-10">{{ $produk->links('partials.paginasi') }}</div>
            @endif
        </div>
    </x-container>
@endsection
