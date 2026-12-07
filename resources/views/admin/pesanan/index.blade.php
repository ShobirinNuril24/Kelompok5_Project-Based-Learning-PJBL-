@extends('layouts.admin')

@section('judul', 'Pesanan')

@section('konten')
    {{-- Pencarian --}}
    <form method="GET" action="{{ route('admin.pesanan.index') }}" role="search" class="flex gap-2">
        @if (request('status'))
            <input type="hidden" name="status" value="{{ request('status') }}">
        @endif
        <label for="q" class="sr-only">Cari pesanan</label>
        <div class="relative min-w-0 flex-1 sm:max-w-md">
            <x-icon nama="search" ukuran="pointer-events-none absolute left-3 top-1/2 size-4 -translate-y-1/2 text-teks-lemah" />
            <input id="q" type="search" name="q" value="{{ request('q') }}" placeholder="Nomor pesanan atau nama pelanggan" class="admin-input pl-9">
        </div>
        <x-button type="submit">Cari</x-button>
    </form>

    {{-- Filter status: bergeser ke samping di HP, membungkus di laptop --}}
    <nav aria-label="Filter status" class="-mx-4 mt-4 overflow-x-auto px-4 sm:mx-0 sm:px-0">
        <div class="flex w-max gap-2 sm:w-auto sm:flex-wrap">
            <a href="{{ route('admin.pesanan.index', array_filter(['q' => request('q')])) }}" class="admin-chip shrink-0" @if (! request('status')) aria-current="true" @endif>
                Semua <span class="tabular-nums opacity-90">{{ $jumlah->sum() }}</span></a>
            @foreach (\App\Models\Order::STATUS_PESANAN as $s)
                <a href="{{ route('admin.pesanan.index', array_filter(['status' => $s, 'q' => request('q')])) }}" class="admin-chip shrink-0" @if (request('status') === $s) aria-current="true" @endif>
                    {{ \App\Models\Order::label($s) }} <span class="tabular-nums opacity-90">{{ $jumlah[$s] ?? 0 }}</span></a>
            @endforeach
        </div>
    </nav>

    <x-admin.panel class="mt-4" :rapat="true">
        @if ($pesanan->isEmpty())
            <x-admin.kosong ikon="receipt" judul="Tidak ada pesanan yang cocok" pesan="Ubah kata kunci atau filter status." />
        @else
            <p class="border-b border-garis px-5 py-3 text-sm text-teks-lemah">
                Menampilkan {{ $pesanan->firstItem() }}–{{ $pesanan->lastItem() }} dari {{ $pesanan->total() }} pesanan
            </p>

            {{-- HP: kartu per pesanan --}}
            <ul class="divide-y divide-garis md:hidden">
                @foreach ($pesanan as $o)
                    <li>
                        <a href="{{ route('admin.pesanan.show', $o) }}" class="block px-5 py-4 hover:bg-latar focus:outline-none focus-visible:bg-latar">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="truncate font-semibold">{{ $o->nama_pelanggan }}</p>
                                    <p class="text-xs text-teks-lemah">{{ $o->nomor_pesanan }}</p>
                                </div>
                                <p class="shrink-0 font-semibold tabular-nums">@rupiah($o->total_harga)</p>
                            </div>
                            <div class="mt-2 flex flex-wrap gap-1.5">
                                <x-badge :warna="$o->warnaStatus()">{{ $o->labelStatus() }}</x-badge>
                                <x-badge :warna="$o->warnaPembayaran()">{{ $o->status_pembayaran }}</x-badge>
                                @if ($o->lewatBatasAmbil())<x-badge warna="bahaya">Belum diambil &gt; 2 hari</x-badge>@endif
                            </div>
                            <p class="mt-2 text-xs text-teks-lemah">{{ $o->metode_pengambilan }} · {{ $o->metode_pembayaran }} · {{ $o->created_at->format('d-m-Y H:i') }}</p>
                        </a>
                    </li>
                @endforeach
            </ul>

            {{-- Laptop: tabel --}}
            <div class="hidden overflow-x-auto md:block">
                <table class="admin-tabel">
                    <thead>
                        <tr>
                            <th>Pesanan</th><th>Pelanggan</th><th>Penerimaan</th><th>Pembayaran</th>
                            <th class="text-right">Total</th><th>Status</th><th><span class="sr-only">Aksi</span></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pesanan as $o)
                            <tr>
                                <td class="whitespace-nowrap"><span class="font-semibold">{{ $o->nomor_pesanan }}</span>
                                    <span class="block text-xs text-teks-lemah">{{ $o->created_at->format('d-m-Y H:i') }}</span></td>
                                <td>{{ $o->nama_pelanggan }}</td>
                                <td>{{ $o->metode_pengambilan }}</td>
                                <td>{{ $o->metode_pembayaran }}<br><x-badge :warna="$o->warnaPembayaran()" class="mt-1">{{ $o->status_pembayaran }}</x-badge></td>
                                <td class="whitespace-nowrap text-right font-medium tabular-nums">@rupiah($o->total_harga)</td>
                                <td><x-badge :warna="$o->warnaStatus()">{{ $o->labelStatus() }}</x-badge>@if ($o->lewatBatasAmbil())<br><x-badge warna="bahaya" class="mt-1">Belum diambil &gt; 2 hari</x-badge>@endif</td>
                                <td class="text-right"><x-button :href="route('admin.pesanan.show', $o)" varian="garis" ukuran="kecil">Detail</x-button></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($pesanan->hasPages())
                <div class="border-t border-garis px-5 py-3">{{ $pesanan->links() }}</div>
            @endif
        @endif
    </x-admin.panel>
@endsection
