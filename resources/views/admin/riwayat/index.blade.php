@extends('layouts.admin')

@section('judul', 'Riwayat Transaksi')

@section('konten')
    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
        <p class="text-sm text-teks-lemah">Pendapatan = total pesanan berstatus <b class="font-semibold text-teks">Selesai</b> (sudah Lunas), menurut tanggal pesanan dibuat.</p>
        <nav class="flex shrink-0 gap-2" aria-label="Periode">
            @foreach ([7 => '7 hari', 30 => '30 hari', 90 => '90 hari'] as $nilai => $label)
                <a href="{{ route('admin.riwayat.index', ['hari' => $nilai]) }}" class="admin-chip" @if ($hari === $nilai) aria-current="true" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </div>

    <section class="mt-4 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4" aria-label="Ringkasan periode">
        <x-admin.kartu-stat label="Pendapatan" :nilai="'Rp '.number_format($pendapatan, 0, ',', '.')" :ket="$hari.' hari terakhir'" class="col-span-2" />
        <x-admin.kartu-stat label="Pesanan selesai" :nilai="$jumlah" />
        <x-admin.kartu-stat label="Rata-rata per pesanan" :nilai="'Rp '.number_format($jumlah ? intdiv($pendapatan, $jumlah) : 0, 0, ',', '.')" />
    </section>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        {{-- Grafik pendapatan harian --}}
        <x-admin.panel judul="Pendapatan harian" class="xl:col-span-2">
            @if ($pendapatan === 0)
                <x-admin.kosong ikon="chart" judul="Belum ada pesanan selesai" pesan="Grafik muncul setelah ada pesanan Selesai pada periode ini." class="!py-8" />
            @else
                <div class="overflow-x-auto">
                    <div class="flex h-48 items-end gap-1 border-b border-garis" style="min-width: {{ $grafik->count() * 14 }}px" role="img"
                         aria-label="Grafik pendapatan harian {{ $hari }} hari terakhir, total Rp {{ number_format($pendapatan, 0, ',', '.') }}">
                        @foreach ($grafik as $g)
                            <div class="flex h-full flex-1 items-end" title="{{ $g['tgl']->format('d-m-Y') }}: Rp {{ number_format($g['total'], 0, ',', '.') }}">
                                <div class="w-full rounded-t-sm bg-aksen" style="height: {{ $g['total'] > 0 ? max(3, round($g['total'] / $maks * 100)) : 0 }}%"></div>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-2 flex justify-between text-xs text-teks-lemah" style="min-width: {{ $grafik->count() * 14 }}px">
                        <span>{{ $grafik->first()['tgl']->format('d-m') }}</span><span>{{ $grafik->last()['tgl']->format('d-m') }}</span>
                    </div>
                </div>
            @endif
        </x-admin.panel>

        {{-- Per metode pembayaran --}}
        <x-admin.panel judul="Per metode pembayaran" :rapat="true">
            <ul class="divide-y divide-garis">
                @forelse ($perMetode as $m)
                    <li class="flex items-center justify-between gap-3 px-5 py-3 text-sm">
                        <span><span class="font-medium">{{ $m->metode_pembayaran }}</span><span class="block text-xs text-teks-lemah">{{ $m->jumlah }} pesanan</span></span>
                        <span class="font-semibold tabular-nums">@rupiah($m->total)</span>
                    </li>
                @empty
                    <li class="px-5 py-4 text-sm text-teks-lemah">Belum ada data.</li>
                @endforelse
            </ul>
        </x-admin.panel>
    </div>

    {{-- Daftar transaksi --}}
    <x-admin.panel judul="Transaksi selesai" class="mt-5" :rapat="true">
        @if ($pesanan->isEmpty())
            <x-admin.kosong ikon="receipt" judul="Belum ada transaksi selesai" pesan="Belum ada pesanan Selesai pada periode ini." />
        @else
            <ul class="divide-y divide-garis md:hidden">
                @foreach ($pesanan as $o)
                    <li>
                        <a href="{{ route('admin.pesanan.show', $o) }}" class="flex items-start justify-between gap-3 px-5 py-3.5 hover:bg-latar focus:outline-none focus-visible:bg-latar">
                            <span class="min-w-0">
                                <span class="block truncate text-sm font-semibold">{{ $o->nama_pelanggan }}</span>
                                <span class="block text-xs text-teks-lemah">{{ $o->nomor_pesanan }}</span>
                                <span class="block text-xs text-teks-lemah">{{ $o->metode_pembayaran }} · {{ $o->metode_pengambilan }} · {{ $o->created_at->format('d-m-Y H:i') }}</span>
                            </span>
                            <span class="shrink-0 text-sm font-semibold tabular-nums">@rupiah($o->total_harga)</span>
                        </a>
                    </li>
                @endforeach
            </ul>
            <div class="hidden md:block">
                <table class="admin-tabel">
                    <thead><tr><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th class="text-right">Total</th><th>Tanggal</th></tr></thead>
                    <tbody>
                        @foreach ($pesanan as $o)
                            <tr>
                                <td class="whitespace-nowrap"><a href="{{ route('admin.pesanan.show', $o) }}" class="font-semibold hover:text-aksen-tulisan hover:underline">{{ $o->nomor_pesanan }}</a></td>
                                <td>{{ $o->nama_pelanggan }}</td>
                                <td>{{ $o->metode_pembayaran }} · {{ $o->metode_pengambilan }}</td>
                                <td class="whitespace-nowrap text-right font-medium tabular-nums">@rupiah($o->total_harga)</td>
                                <td class="whitespace-nowrap text-teks-lemah">{{ $o->created_at->format('d-m-Y H:i') }}</td>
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
