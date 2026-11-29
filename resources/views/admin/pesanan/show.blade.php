@extends('layouts.admin')

@section('judul', 'Pesanan '.$order->nomor_pesanan)

@section('konten')
    @php
        $diantar = $order->metode_pengambilan === 'Diantarkan';
        $final = in_array($order->status_pesanan, ['Selesai', 'Dibatalkan', 'Kedaluwarsa']);
        $bisaUbahItem = in_array($order->status_pesanan, ['Menunggu Konfirmasi', 'Diproses']);
        $bisaMintaBayar = $order->metode_pembayaran === 'Transfer/QRIS' && $order->status_pesanan === 'Menunggu Konfirmasi' && $order->status_pembayaran !== 'Lunas';
        $pesanWa = 'Halo '.$order->nama_pelanggan.', ini '.$toko->nama_toko.' mengenai pesanan '.$order->nomor_pesanan.'.';
    @endphp

    <a href="{{ route('admin.pesanan.index') }}" class="inline-flex items-center gap-1 text-sm font-medium text-teks-lemah hover:text-teks">← Daftar pesanan</a>

    {{-- Kepala halaman: nomor, status, dan kontak --}}
    <div class="mt-3 flex flex-wrap items-start justify-between gap-4">
        <div class="min-w-0">
            <h2 class="text-xl font-semibold tracking-tight sm:text-2xl">{{ $order->nomor_pesanan }}</h2>
            <p class="mt-0.5 text-sm text-teks-lemah">Dipesan {{ $order->created_at->format('d-m-Y H:i') }} WIB · {{ $order->metode_pengambilan }} · {{ $order->metode_pembayaran }}</p>
            <div class="mt-2.5 flex flex-wrap gap-2">
                <x-badge :warna="$order->warnaStatus()">Pesanan: {{ $order->labelStatus() }}</x-badge>
                <x-badge :warna="$order->warnaPembayaran()">Pembayaran: {{ $order->status_pembayaran }}</x-badge>
            </div>
        </div>
        <x-button varian="wa" :href="$order->waUrl($pesanWa)" target="_blank" rel="noopener" class="w-full sm:w-auto"><x-icon nama="whatsapp" ukuran="size-4" /> Hubungi Pelanggan</x-button>
    </div>

    @if ($order->lewatBatasAmbil())
        <p role="note" class="mt-4 flex items-start gap-2.5 rounded-lg border border-bahaya/30 bg-bahaya-lembut px-4 py-3 text-sm text-bahaya">
            <x-icon nama="alert" ukuran="mt-0.5 size-4 shrink-0" />
            <span>Pesanan belum diambil lebih dari {{ \App\Models\Order::BATAS_AMBIL_HARI }} hari. Hubungi pelanggan lewat WhatsApp dulu; batalkan hanya jika tetap tidak diambil.</span>
        </p>
    @endif

    <div class="mt-5 grid items-start gap-5 xl:grid-cols-3">
        {{-- Tindakan: paling atas di HP, kolom kanan di laptop --}}
        <div class="space-y-5 xl:col-start-3 xl:row-start-1">
            <x-admin.panel judul="Status pesanan">
                @if ($opsiStatus)
                    <x-admin.konfirmasi :action="route('admin.pesanan.status', $order)" method="PATCH"
                        judul="Ubah status pesanan?" pesan="Status yang dipilih langsung terlihat oleh pelanggan di halaman pesanannya." tombol="Ya, ubah status">
                        <label for="status" class="admin-label">Pindahkan ke</label>
                        <div class="flex gap-2">
                            <select id="status" name="status" class="admin-input min-w-0 flex-1">
                                @foreach ($opsiStatus as $s)
                                    <option value="{{ $s }}">{{ \App\Models\Order::label($s) }}</option>
                                @endforeach
                            </select>
                            <x-button type="submit">Simpan</x-button>
                        </div>
                    </x-admin.konfirmasi>
                @else
                    <p class="text-sm text-teks-lemah">{{ $final ? 'Pesanan sudah final. Status tidak bisa diubah.' : 'Belum ada perubahan status yang tersedia.' }}</p>
                @endif
                @if (in_array($order->status_pesanan, ['Siap Diambil', 'Sedang Diantarkan']) && $order->status_pembayaran !== 'Lunas')
                    <p class="mt-3 rounded-lg bg-perhatian px-3 py-2 text-xs font-medium">Catat pembayaran Lunas terlebih dahulu agar pesanan bisa diselesaikan.</p>
                @endif
            </x-admin.panel>

            <x-admin.panel judul="Pembayaran">
                <dl class="space-y-2 text-sm">
                    <div class="flex justify-between gap-3"><dt class="text-teks-lemah">Metode</dt><dd class="font-medium">{{ $order->metode_pembayaran }}</dd></div>
                    <div class="flex justify-between gap-3"><dt class="text-teks-lemah">Jumlah</dt><dd class="font-semibold tabular-nums">@rupiah($order->total_harga)</dd></div>
                    @if ($order->status_pesanan === 'Menunggu Pembayaran' && $order->batas_bayar_at)
                        <div class="flex justify-between gap-3"><dt class="text-teks-lemah">Batas bayar</dt><dd class="font-medium">{{ $order->batas_bayar_at->format('d-m-Y H:i') }} WIB</dd></div>
                    @endif
                </dl>

                @if ($bisaMintaBayar)
                    <x-admin.konfirmasi :action="route('admin.pesanan.minta-pembayaran', $order)" class="mt-4 border-t border-garis pt-4"
                        judul="Minta pelanggan membayar sekarang?" pesan="Batas waktu pembayaran mulai dihitung. Gunakan setelah ongkir pasti, agar total yang dibayar sudah benar." tombol="Ya, minta pembayaran">
                        <x-button type="submit" varian="garis" class="w-full">Minta pembayaran</x-button>
                        <p class="admin-bantuan">Gunakan setelah ongkir pasti, agar total yang dibayar sudah benar.</p>
                    </x-admin.konfirmasi>
                @endif

                @if ($order->status_pembayaran !== 'Lunas' && ! $final)
                    <x-admin.konfirmasi :action="route('admin.pesanan.pembayaran', $order)" method="PATCH" class="mt-4 border-t border-garis pt-4"
                        judul="Simpan status pembayaran?" pesan="Pilih Lunas hanya jika uang sudah benar-benar diterima." tombol="Ya, simpan">
                        <label for="status_pembayaran" class="admin-label">Ubah status pembayaran</label>
                        <div class="flex gap-2">
                            <select id="status_pembayaran" name="status_pembayaran" class="admin-input min-w-0 flex-1">
                                @foreach (\App\Models\Order::STATUS_PEMBAYARAN as $s)
                                    <option value="{{ $s }}" @selected($order->status_pembayaran === $s)>{{ $s }}</option>
                                @endforeach
                            </select>
                            <x-button type="submit">Simpan</x-button>
                        </div>
                    </x-admin.konfirmasi>
                @endif

                @if ($order->payments->isNotEmpty())
                    <h3 class="mt-5 text-xs font-medium uppercase tracking-wide text-teks-lemah">Riwayat transaksi</h3>
                    <ul class="mt-2 space-y-2 text-xs">
                        @foreach ($order->payments as $p)
                            <li class="rounded-lg border border-garis bg-latar p-3">
                                <span class="font-semibold">{{ $p->status }}</span> · @rupiah($p->jumlah) · {{ $p->provider }}
                                <span class="block text-teks-lemah">{{ $p->created_at->format('d-m-Y H:i') }}{{ $p->dibayar_at ? ' · dibayar '.$p->dibayar_at->format('d-m-Y H:i') : '' }}</span>
                            </li>
                        @endforeach
                    </ul>
                @endif
            </x-admin.panel>
        </div>

        {{-- Rincian: kolom kiri di laptop --}}
        <div class="space-y-5 xl:col-span-2 xl:col-start-1 xl:row-start-1">
            <x-admin.panel judul="Rincian barang" :rapat="true">
                @if ($bisaUbahItem)
                    <x-slot:aksi><x-button :href="route('admin.pesanan.item', $order)" varian="garis" ukuran="kecil"><x-icon nama="pencil" ukuran="size-4" /> Ubah item &amp; total</x-button></x-slot:aksi>
                @endif

                {{-- Daftar barang: satu baris per barang, terbaca di HP maupun laptop --}}
                <ul class="divide-y divide-garis">
                    @foreach ($order->items as $i)
                        <li class="flex items-start justify-between gap-4 px-5 py-3 text-sm">
                            <span class="min-w-0">
                                <span class="block font-medium">{{ $i->nama_produk_snapshot }}</span>
                                <span class="block text-xs text-teks-lemah tabular-nums">{{ $i->kuantitas }} × @rupiah($i->harga_snapshot)</span>
                            </span>
                            <span class="shrink-0 font-semibold tabular-nums">@rupiah($i->subtotal)</span>
                        </li>
                    @endforeach
                </ul>
                <dl class="space-y-1.5 border-t border-garis bg-latar px-5 py-4 text-sm tabular-nums">
                    <div class="flex justify-between"><dt class="text-teks-lemah">Subtotal barang</dt><dd>@rupiah($order->total_harga - $order->ongkir)</dd></div>
                    @if ($diantar)
                        <div class="flex justify-between"><dt class="text-teks-lemah">Ongkir</dt><dd>@rupiah($order->ongkir)</dd></div>
                    @endif
                    <div class="flex justify-between pt-1 text-base"><dt class="font-semibold">Total</dt><dd class="font-semibold">@rupiah($order->total_harga)</dd></div>
                </dl>
            </x-admin.panel>

            <x-admin.panel judul="Pelanggan dan pengambilan">
                <dl class="grid gap-4 text-sm sm:grid-cols-2">
                    <div><dt class="text-teks-lemah">Nama</dt><dd class="mt-0.5 font-medium">{{ $order->nama_pelanggan }}</dd></div>
                    <div><dt class="text-teks-lemah">Nomor WhatsApp</dt><dd class="mt-0.5 font-medium tabular-nums">{{ $order->no_whatsapp }}</dd></div>
                    <div><dt class="text-teks-lemah">Metode pengambilan</dt><dd class="mt-0.5 font-medium">{{ $order->metode_pengambilan }}</dd></div>
                    <div><dt class="text-teks-lemah">Waktu pesan</dt><dd class="mt-0.5 font-medium">{{ $order->created_at->format('d-m-Y H:i') }} WIB</dd></div>
                    @if ($diantar)
                        <div class="sm:col-span-2"><dt class="text-teks-lemah">Alamat pengantaran</dt><dd class="mt-0.5 font-medium">{{ $order->alamat_pengantaran }}</dd></div>
                    @endif
                </dl>
            </x-admin.panel>

            <x-admin.panel judul="Catatan admin" keterangan="Catatan internal, tidak terlihat pelanggan.">
                <form method="POST" action="{{ route('admin.pesanan.catatan', $order) }}">
                    @csrf @method('PATCH')
                    <label for="catatan_admin" class="sr-only">Catatan admin</label>
                    <textarea id="catatan_admin" name="catatan_admin" rows="5" class="admin-input">{{ old('catatan_admin', $order->catatan_admin) }}</textarea>
                    <p class="admin-bantuan">Perubahan item, pembatalan, dan kedaluwarsa tercatat otomatis di sini.</p>
                    <x-button type="submit" class="mt-3">Simpan catatan</x-button>
                </form>
            </x-admin.panel>
        </div>
    </div>
@endsection
