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
             class="fixed inset-0 z-50 grid place-items-center bg-black/50 p-4" role="dialog" aria-modal="true" aria-labelledby="judul-tutup">
            <div class="w-full max-w-sm rounded-3xl bg-kartu p-7 text-center shadow-xl">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-perhatian text-burgundy"><x-icon nama="clock" ukuran="size-8" /></span>
                <h2 id="judul-tutup" class="toko-judul mt-4 text-2xl">Toko sedang tutup</h2>
                <p class="mt-2 text-teks-lemah">{{ session('toko_tutup') }}</p>
                <p class="mt-2 text-teks-lemah">Keranjang Anda tetap tersimpan.</p>
                <div class="mt-6 flex flex-col gap-2">
                    <x-button ukuran="besar" :href="route('produk.index')">Kembali ke katalog</x-button>
                    <x-button ukuran="besar" varian="garis" @click="buka = false">Tutup</x-button>
                </div>
            </div>
        </div>
    @endif

    <x-container class="py-8 md:py-12">
        <p class="toko-eyebrow">Belanjaan Anda</p>
        <h1 class="toko-judul mt-1 text-3xl md:text-[42px]">Keranjang</h1>

        @if ($baris->isEmpty())
            <div class="mx-auto mt-8 max-w-lg rounded-3xl border border-dashed border-garis bg-kartu p-10 text-center">
                <span class="mx-auto grid size-16 place-items-center rounded-full bg-aksen-lembut text-aksen-tulisan"><x-icon nama="cart" ukuran="size-7" /></span>
                <p class="toko-judul mt-4 text-2xl">Keranjang masih kosong</p>
                <p class="mt-1 text-teks-lemah">Pilih produk dulu di katalog.</p>
                <x-button ukuran="besar" :href="route('produk.index')" class="mt-6">Lihat Produk</x-button>
            </div>
        @else
            <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_380px] lg:gap-8">
                <ul class="space-y-3">
                    @foreach ($baris as $b)
                        @php $p = $b['produk']; @endphp
                        <li @class(['flex gap-4 rounded-2xl border bg-kartu p-4 sm:p-5', 'border-garis' => ! $b['masalah'], 'border-bahaya/50' => $b['masalah']])>
                            <a href="{{ route('produk.show', $p->slug) }}" class="shrink-0 overflow-hidden rounded-xl bg-perhatian" tabindex="-1" aria-hidden="true">
                                <x-gambar-produk :produk="$p" class="size-20 !bg-transparent sm:size-24" />
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex items-start justify-between gap-3">
                                    <div class="min-w-0">
                                        <a href="{{ route('produk.show', $p->slug) }}" class="font-bold leading-snug hover:underline">{{ $p->nama_produk }}</a>
                                        <p class="text-sm tabular-nums text-teks-lemah">@rupiah($p->harga) / {{ $p->satuan }}</p>
                                    </div>
                                    <form method="POST" action="{{ route('keranjang.destroy', $p) }}">
                                        @csrf @method('DELETE')
                                        <button class="grid size-11 place-items-center rounded-xl text-bahaya hover:bg-bahaya-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus"
                                                aria-label="Hapus {{ $p->nama_produk }} dari keranjang"><x-icon nama="trash" /></button>
                                    </form>
                                </div>
                                @if ($b['masalah'])
                                    <p class="mt-1 flex items-center gap-1.5 text-sm font-semibold text-bahaya"><x-icon nama="alert" ukuran="size-4" /> {{ $b['masalah'] }}</p>
                                @endif

                                <div class="mt-3 flex flex-wrap items-center justify-between gap-3">
                                    <form method="POST" action="{{ route('keranjang.update', $p) }}" x-data
                                          class="flex items-stretch overflow-hidden rounded-xl border border-garis">
                                        @csrf @method('PATCH')
                                        <button type="button" aria-label="Kurangi jumlah {{ $p->nama_produk }}"
                                                @click="const i = $refs.jml; if (+i.value > 1) { i.value = +i.value - 1; $root.requestSubmit() }"
                                                class="grid w-11 place-items-center hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-fokus"><x-icon nama="minus" ukuran="size-4" /></button>
                                        <label class="sr-only" for="jumlah-{{ $p->id }}">Jumlah {{ $p->nama_produk }}</label>
                                        <input id="jumlah-{{ $p->id }}" x-ref="jml" type="number" name="jumlah" min="1" max="{{ \App\Models\Product::MAKS_JUMLAH }}" value="{{ $b['jumlah'] }}"
                                               @change="$el.form.requestSubmit()"
                                               class="min-h-11 w-14 border-x border-garis bg-transparent text-center font-bold tabular-nums focus:outline-none focus:ring-2 focus:ring-inset focus:ring-fokus [appearance:textfield] [&::-webkit-inner-spin-button]:appearance-none [&::-webkit-outer-spin-button]:appearance-none">
                                        <button type="button" aria-label="Tambah jumlah {{ $p->nama_produk }}"
                                                @click="const i = $refs.jml; if (+i.value < {{ \App\Models\Product::MAKS_JUMLAH }}) { i.value = +i.value + 1; $root.requestSubmit() }"
                                                class="grid w-11 place-items-center hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-inset focus-visible:ring-fokus"><x-icon nama="plus" ukuran="size-4" /></button>
                                    </form>
                                    <span class="text-lg font-extrabold tabular-nums">@rupiah($b['subtotal'])</span>
                                </div>
                            </div>
                        </li>
                    @endforeach
                </ul>

                <aside class="h-fit rounded-3xl border border-garis bg-kartu p-6 lg:sticky lg:top-40">
                    <h2 class="toko-judul text-2xl">Ringkasan</h2>
                    <dl class="mt-5 space-y-2">
                        <div class="flex justify-between"><dt class="text-teks-lemah">Subtotal</dt><dd class="text-xl font-extrabold tabular-nums">@rupiah($total)</dd></div>
                    </dl>

                    {{-- Penanda gratis ongkir (aturan D-6), hanya informasi --}}
                    <div class="mt-5 rounded-2xl bg-perhatian p-4">
                        <p class="flex items-start gap-2 text-sm font-semibold">
                            <x-icon nama="truck" ukuran="size-5 shrink-0 text-aksen-tulisan" />
                            @if ($kurangGratis > 0)
                                <span>Tambah @rupiah($kurangGratis) lagi untuk gratis ongkir bila diantar.</span>
                            @else
                                <span>Belanjaan Anda dapat gratis ongkir bila diantar.</span>
                            @endif
                        </p>
                        <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/80 dark:bg-black/20" role="progressbar" aria-label="Menuju gratis ongkir" aria-valuemin="0" aria-valuemax="100" aria-valuenow="{{ $persenGratis }}">
                            <div class="h-full rounded-full bg-aksen" style="width: {{ $persenGratis }}%"></div>
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-teks-lemah">Gratis ongkir untuk belanja mulai @rupiah($minimalGratis). Di bawah itu, ongkir pengantaran ditentukan admin setelah pesanan dikonfirmasi lewat WhatsApp.</p>

                    @if ($bermasalah)
                        <p class="mt-4 text-sm font-semibold text-bahaya">Perbaiki produk yang bermasalah sebelum checkout.</p>
                        <x-button ukuran="besar" class="mt-4 w-full" disabled>Lanjut ke Checkout</x-button>
                    @else
                        <x-button ukuran="besar" :href="route('checkout.create')" class="mt-5 w-full">Lanjut ke Checkout <x-icon nama="arrow-right" ukuran="size-5" /></x-button>
                    @endif
                    <a href="{{ route('produk.index') }}" class="mt-3 flex min-h-11 items-center justify-center font-semibold text-aksen-tulisan hover:underline">Lanjut belanja</a>
                </aside>
            </div>
        @endif
    </x-container>
@endsection
