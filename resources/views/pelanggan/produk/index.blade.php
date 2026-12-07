@extends('layouts.pelanggan')

@section('judul', 'Produk')

@section('konten')
    @php
        $aktif = $kategori->firstWhere('slug', request('kategori'));
        $cari = request('q');
    @endphp

    {{-- Kepala halaman: kategori terpilih tampil sebagai sampul hutan, "Semua produk" tetap di atas kertas.
         Di dalam blok hutan warna teks dan tautan berbalik otomatis lewat token. --}}
    <section @class(['relative overflow-hidden', 'sampul-kategori blok-hutan blok-tua' => $aktif, 'border-b border-garis' => ! $aktif])>
        @if ($aktif)
            <x-ikon-kategori :nama="$aktif->nama_kategori" polos ukuran="pointer-events-none absolute -right-10 -top-10 size-72 text-white/[0.07] [stroke-width:1] md:-right-6 md:size-[26rem]" />
        @endif
        <x-container class="relative py-10 md:py-14">
            <h1 class="toko-judul text-5xl md:text-7xl">{{ $aktif?->nama_kategori ?? 'Semua produk' }}</h1>
            <p class="mt-3 text-lg text-teks-lemah" aria-live="polite">
                @if ($cari)
                    {{ $produk->total() }} produk cocok dengan “<b class="text-teks">{{ $cari }}</b>”.
                    <a href="{{ route('produk.index', array_filter(['kategori' => request('kategori')])) }}" class="tautan">Hapus pencarian</a>
                @else
                    {{ $produk->total() }} produk tersedia untuk dipesan.
                @endif
            </p>
        </x-container>
    </section>

    <x-container class="py-8 md:py-12">
        <div class="grid gap-6 lg:grid-cols-12 lg:gap-14">
            {{-- Filter kategori: tab bergulir di HP, daftar tegak di layar lebar --}}
            <nav class="filter-kategori -mx-4 overflow-x-auto border-b border-garis px-4 sm:-mx-6 sm:px-6 lg:sticky lg:top-40 lg:col-span-3 lg:mx-0 lg:self-start lg:overflow-visible lg:border-b-0 lg:px-0" aria-label="Filter kategori">
                <div class="flex gap-6 lg:flex-col lg:gap-0">
                    <a href="{{ route('produk.index', array_filter(['q' => $cari])) }}" @if (! request('kategori')) aria-current="page" @endif>Semua</a>
                    @foreach ($kategori as $k)
                        <a href="{{ route('produk.index', array_filter(['kategori' => $k->slug, 'q' => $cari])) }}"
                           @if (request('kategori') === $k->slug) aria-current="page" @endif>{{ $k->nama_kategori }}</a>
                    @endforeach
                </div>
            </nav>

            <div class="min-w-0 lg:col-span-9">
                @if ($produk->isEmpty())
                    <div class="border-2 border-dashed border-garis-tegas px-6 py-14 text-center md:py-20">
                        <p class="toko-judul text-3xl md:text-4xl">Produk tidak ditemukan</p>
                        <p class="mx-auto mt-3 max-w-sm text-lg text-teks-lemah">Coba kata kunci atau kategori lain.</p>
                        <x-tombol :href="route('produk.index')" varian="garis" ukuran="besar" class="mt-7">Tampilkan semua produk</x-tombol>
                    </div>
                @else
                    <h2 class="sr-only">Daftar produk</h2>
                    <div class="border-t-2 border-teks">
                        @foreach ($produk as $p)
                            <x-baris-produk :produk="$p" />
                        @endforeach
                    </div>
                    <div class="mt-8">{{ $produk->links('partials.paginasi') }}</div>
                @endif
            </div>
        </div>
    </x-container>
@endsection
