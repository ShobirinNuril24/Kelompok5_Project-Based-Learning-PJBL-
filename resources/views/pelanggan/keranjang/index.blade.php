@extends('layouts.pelanggan')

@section('judul', 'Keranjang')

@section('konten')
    @php
        $minimalGratis = \App\Models\Order::gratisOngkirMinimal();
        $kurangGratis = max(0, $minimalGratis - $total);
        $persenGratis = $minimalGratis > 0 ? min(100, (int) floor($total / $minimalGratis * 100)) : 100;
    @endphp

    {{-- Popup toko tutup (muncul setelah checkout ditolak di luar jam operasional) --}}
    @if (session('toko_tutup'))
        <div x-data="{ buka: true }" x-show="buka" x-cloak @keydown.escape.window="buka = false"
             class="fixed inset-0 z-50 grid place-items-center bg-black/55 p-4" role="dialog" aria-modal="true" aria-labelledby="judul-tutup">
            <div class="w-full max-w-md border-t-4 border-sorot bg-kertas p-7 shadow-2xl md:p-9">
                <h2 id="judul-tutup" class="toko-judul text-3xl">Toko sedang tutup</h2>
                <p class="mt-3 text-lg">{{ session('toko_tutup') }}</p>
                <p class="mt-2 text-lg text-teks-lemah">Keranjang Anda tetap tersimpan.</p>
                <div class="mt-7 flex flex-col gap-3">
                    <x-tombol ukuran="besar" :href="route('produk.index')">Kembali ke katalog</x-tombol>
                    <x-tombol ukuran="besar" varian="garis" @click="buka = false">Tutup</x-tombol>
                </div>
            </div>
        </div>
    @endif

    <x-container class="py-8 md:py-12">
        <h1 class="toko-judul text-5xl md:text-7xl">Keranjang</h1>
        @unless ($baris->isEmpty())
            <p class="mt-3 text-lg text-teks-lemah">{{ $baris->count() }} jenis barang. Jumlah bisa diubah langsung di bawah ini.</p>
        @endunless

        @if ($baris->isEmpty())
            <div class="mt-8 border-2 border-dashed border-garis-tegas px-6 py-16 text-center md:py-24">
                <p class="toko-judul text-3xl md:text-5xl">Keranjang masih kosong</p>
                <p class="mx-auto mt-3 max-w-sm text-lg text-teks-lemah">Pilih produk dulu di katalog.</p>
                <x-tombol ukuran="besar" :href="route('produk.index')" class="mt-8">Lihat Produk</x-tombol>
            </div>
        @else
            <div class="mt-8 grid gap-10 lg:grid-cols-[minmax(0,1fr)_400px] lg:gap-14">
                <ul class="border-t-2 border-teks">
                    @foreach ($baris as $b)
                        @php $p = $b['produk']; @endphp
                        <li @class(['flex gap-4 border-b border-garis py-5 sm:gap-5', '-mx-4 border-l-4 border-l-bahaya bg-bahaya-lembut px-4 sm:-mx-5 sm:px-5' => $b['masalah']])>
                            <a href="{{ route('produk.show', $p->slug) }}" class="block shrink-0" tabindex="-1" aria-hidden="true">
                                <x-foto :produk="$p" class="size-20 rounded-[3px] sm:size-24" />
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('produk.show', $p->slug) }}" class="-my-1.5 inline-block py-1.5 text-lg font-bold leading-snug underline-offset-4 hover:underline focus:outline-none focus-visible:underline">{{ $p->nama_produk }}</a>
                                        <p class="mt-0.5 text-base tabular-nums text-teks-lemah">@rupiah($p->harga) / {{ $p->satuan }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('keranjang.destroy', $p) }}" class="-mr-2 -mt-1">
                                        @csrf @method('DELETE')
                                        <button class="grid size-11 place-items-center rounded-md text-teks-lemah transition-colors hover:bg-bahaya-lembut hover:text-bahaya focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus"
                                                aria-label="Hapus {{ $p->nama_produk }} dari keranjang"><x-icon nama="trash" /></button>
                                    </form>
                                </div>
                                @if ($b['masalah'])
                                    <p class="mt-2 flex items-center gap-1.5 text-base font-bold text-bahaya"><x-icon nama="alert" ukuran="size-4 shrink-0" /> {{ $b['masalah'] }}</p>
                                @endif

                                <div class="mt-4 flex flex-wrap items-center justify-between gap-x-4 gap-y-3">
                                    <form method="POST" action="{{ route('keranjang.update', $p) }}" x-data class="stepper">
                                        @csrf @method('PATCH')
                                        <button type="button" aria-label="Kurangi jumlah {{ $p->nama_produk }}"
                                                @click="const i = $refs.jml; if (+i.value > 1) { i.value = +i.value - 1; $root.requestSubmit() }"><x-icon nama="minus" ukuran="size-4" /></button>
                                        <label class="sr-only" for="jumlah-{{ $p->id }}">Jumlah {{ $p->nama_produk }}</label>
                                        <input id="jumlah-{{ $p->id }}" x-ref="jml" type="number" name="jumlah" min="1" max="{{ \App\Models\Product::MAKS_JUMLAH }}" value="{{ $b['jumlah'] }}"
                                               @change="$el.form.requestSubmit()">
                                        <button type="button" aria-label="Tambah jumlah {{ $p->nama_produk }}"
                                                @click="const i = $refs.jml; if (+i.value < {{ \App\Models\Product::MAKS_JUMLAH }}) { i.value = +i.value + 1; $root.requestSubmit() }"><x-icon nama="plus" ukuran="size-4" /></button>
                                    </form>
                                    <x-harga :nilai="$b['subtotal']" class="text-[26px] text-aksen-tulisan" />
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                {{-- Ringkasan: selembar nota di sisi kanan --}}
                <aside class="h-fit lg:sticky lg:top-40" aria-label="Ringkasan keranjang">
                    <div class="nota-bungkus">
                        <div class="nota p-6 pb-8 sm:p-7 sm:pb-9">
                            <h2 class="toko-judul text-3xl">Ringkasan</h2>
                            <dl class="mt-5">
                                <div class="pos">
                                    <dt class="text-lg">Subtotal</dt>
                                    <dd><x-harga :nilai="$total" class="text-[28px] text-aksen-tulisan" /></dd>
                                </div>
                            </dl>

                            {{-- Penanda gratis ongkir (aturan D-6), hanya informasi --}}
                            <div class="mt-6 border border-dashed border-garis-tegas p-4">
                                <p class="flex items-start gap-2.5 text-[15px] font-semibold leading-snug">
                                    <x-icon nama="truck" ukuran="size-5 shrink-0 text-aksen-tulisan" />
                                    @if ($kurangGratis > 0)
                                        <span>Tambah @rupiah($kurangGratis) lagi untuk gratis ongkir bila diantar.</span>
                                    @else
                                        <span>Belanjaan Anda dapat gratis ongkir bila diantar.</span>
                                    @endif
                                </p>
                                <div class="mt-3 h-2.5 bg-garis" role="progressbar" aria-label="Menuju gratis ongkir" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persenGratis }}">
                                    <div class="h-full bg-sorot" style="width: {{ $persenGratis }}%"></div>
                                </div>
                            </div>
                            <p class="mt-4 text-[15px] leading-relaxed text-teks-lemah">Gratis ongkir untuk belanja mulai @rupiah($minimalGratis). Di bawah itu, ongkir pengantaran ditentukan admin setelah pesanan dikonfirmasi lewat WhatsApp.</p>

                            @if ($bermasalah)
                                <p class="mt-5 text-[15px] font-bold text-bahaya">Perbaiki produk yang bermasalah sebelum checkout.</p>
                                <x-tombol ukuran="besar" class="mt-3 w-full" disabled>Lanjut ke Checkout</x-tombol>
                            @else
                                <x-tombol ukuran="besar" :href="route('checkout.create')" class="mt-6 w-full">Lanjut ke Checkout</x-tombol>
                            @endif
                            <a href="{{ route('produk.index') }}" class="tautan mt-3 flex min-h-11 items-center justify-center no-underline hover:underline">Lanjut belanja</a>
                        </div>
                    </div>
                </aside>
            </div>
        @endif
    </x-container>
@endsection
