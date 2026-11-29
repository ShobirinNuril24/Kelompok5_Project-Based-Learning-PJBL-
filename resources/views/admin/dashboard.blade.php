@extends('layouts.admin')

@section('judul', 'Dasbor')

@section('konten')
    @php
        $diproses = $hitung['Diproses'] + $hitung['Siap Diambil'] + $hitung['Sedang Diantarkan'];
        // Alur pesanan aktif, urut sesuai langkah kerja (D-1)
        $alur = ['Menunggu Konfirmasi', 'Menunggu Pembayaran', 'Diproses', 'Siap Diambil', 'Sedang Diantarkan'];
        $perluTindakan = [
            ['Menunggu konfirmasi', $hitung['Menunggu Konfirmasi'], 'Periksa barang lalu proses', route('admin.pesanan.index', ['status' => 'Menunggu Konfirmasi'])],
            ['Menunggu pembayaran', $hitung['Menunggu Pembayaran'], 'Belum dibayar pelanggan', route('admin.pesanan.index', ['status' => 'Menunggu Pembayaran'])],
            ['Produk habis', $habis, 'Tandai Ada lagi bila stok datang', route('admin.produk.index', ['status' => 'habis'])],
        ];
    @endphp

    {{-- Perlu tindakan: hal pertama yang dicari admin setiap pagi --}}
    <section aria-labelledby="judul-tindakan" class="rounded-xl border border-emas/40 bg-perhatian p-4 sm:p-5">
        <h2 id="judul-tindakan" class="flex items-center gap-2 text-sm font-semibold"><span class="size-2 rounded-full bg-emas" aria-hidden="true"></span> Perlu tindakan Anda</h2>
        <div class="mt-3 grid gap-3 sm:grid-cols-3">
            @foreach ($perluTindakan as [$label, $jumlah, $ket, $href])
                <a href="{{ $href }}"
                   class="group flex items-center justify-between gap-3 rounded-lg border border-garis bg-kartu px-4 py-3 transition hover:border-aksen focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus">
                    <span class="min-w-0">
                        <span class="block text-sm font-semibold">{{ $label }}</span>
                        <span class="block text-xs text-teks-lemah">{{ $ket }}</span>
                    </span>
                    <span @class(['text-2xl font-semibold tabular-nums', 'text-aksen-tulisan' => $jumlah > 0, 'text-teks-lemah' => $jumlah === 0])>{{ $jumlah }}</span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- Ringkasan angka --}}
    <section class="mt-5 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4" aria-label="Ringkasan">
        <x-admin.kartu-stat label="Pesanan masuk" :nilai="$total" :ket="$hariIni.' hari ini'" :href="route('admin.pesanan.index')" />
        <x-admin.kartu-stat label="Sedang diproses" :nilai="$diproses" ket="Disiapkan, siap diambil, diantar" />
        <x-admin.kartu-stat label="Selesai" :nilai="$hitung['Selesai']" :ket="'Pendapatan Rp '.number_format($pendapatan, 0, ',', '.')" :href="route('admin.riwayat.index')" />
        <x-admin.kartu-stat label="Dibatalkan" :nilai="$hitung['Dibatalkan']" :ket="$hitung['Kedaluwarsa'].' kedaluwarsa'" :href="route('admin.pesanan.index', ['status' => 'Dibatalkan'])" />
    </section>

    <div class="mt-5 grid gap-5 xl:grid-cols-3">
        {{-- Pesanan terbaru --}}
        <x-admin.panel judul="Pesanan terbaru" :rapat="true" class="xl:col-span-2">
            <x-slot:aksi><x-button :href="route('admin.pesanan.index')" varian="garis" ukuran="kecil">Lihat semua</x-button></x-slot:aksi>

            @if ($terbaru->isEmpty())
                <x-admin.kosong ikon="receipt" judul="Belum ada pesanan masuk" pesan="Pesanan dari pelanggan akan muncul di sini." />
            @else
                {{-- HP: daftar --}}
                <ul class="divide-y divide-garis md:hidden">
                    @foreach ($terbaru as $o)
                        <li>
                            <a href="{{ route('admin.pesanan.show', $o) }}" class="flex items-start justify-between gap-3 px-5 py-3.5 hover:bg-latar focus:outline-none focus-visible:bg-latar">
                                <span class="min-w-0">
                                    <span class="block truncate text-sm font-semibold">{{ $o->nama_pelanggan }}</span>
                                    <span class="block text-xs text-teks-lemah">{{ $o->nomor_pesanan }}</span>
                                    <span class="block text-xs text-teks-lemah">{{ $o->created_at->format('d-m-Y H:i') }}</span>
                                </span>
                                <span class="shrink-0 text-right">
                                    <span class="block text-sm font-semibold tabular-nums">@rupiah($o->total_harga)</span>
                                    <x-badge :warna="$o->warnaStatus()" class="mt-1">{{ $o->labelStatus() }}</x-badge>
                                </span>
                            </a>
                        </li>
                    @endforeach
                </ul>
                {{-- Laptop: tabel --}}
                <table class="admin-tabel hidden md:table">
                    <thead><tr><th>Pesanan</th><th>Pelanggan</th><th class="text-right">Total</th><th>Status</th></tr></thead>
                    <tbody>
                        @foreach ($terbaru as $o)
                            <tr>
                                <td><a href="{{ route('admin.pesanan.show', $o) }}" class="font-semibold hover:text-aksen-tulisan hover:underline">{{ $o->nomor_pesanan }}</a>
                                    <span class="block text-xs text-teks-lemah">{{ $o->created_at->format('d-m-Y H:i') }}</span></td>
                                <td>{{ $o->nama_pelanggan }}</td>
                                <td class="text-right tabular-nums">@rupiah($o->total_harga)</td>
                                <td><x-badge :warna="$o->warnaStatus()">{{ $o->labelStatus() }}</x-badge></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif
        </x-admin.panel>

        <div class="space-y-5">
            {{-- Alur pesanan aktif --}}
            <x-admin.panel judul="Alur pesanan aktif" keterangan="Jumlah pesanan di setiap langkah" :rapat="true">
                <ol class="divide-y divide-garis">
                    @foreach ($alur as $s)
                        <li>
                            <a href="{{ route('admin.pesanan.index', ['status' => $s]) }}" class="flex items-center justify-between gap-3 px-5 py-2.5 text-sm hover:bg-latar focus:outline-none focus-visible:bg-latar">
                                <span class="flex items-center gap-2.5"><span class="grid size-5 place-items-center rounded-full border border-garis text-[11px] font-semibold text-teks-lemah">{{ $loop->iteration }}</span> {{ \App\Models\Order::label($s) }}</span>
                                <span @class(['font-semibold tabular-nums', 'text-teks-lemah' => $hitung[$s] === 0])>{{ $hitung[$s] }}</span>
                            </a>
                        </li>
                    @endforeach
                </ol>
            </x-admin.panel>

            {{-- Ketersediaan produk --}}
            <x-admin.panel judul="Ketersediaan produk">
                <div class="grid grid-cols-2 gap-3">
                    <div class="rounded-lg border border-garis p-3"><p class="text-xs font-medium text-teks-lemah">Ada</p><p class="mt-0.5 text-xl font-semibold tabular-nums">{{ $tersedia }}</p></div>
                    <div class="rounded-lg border border-garis p-3"><p class="text-xs font-medium text-teks-lemah">Habis</p><p @class(['mt-0.5 text-xl font-semibold tabular-nums', 'text-bahaya' => $habis > 0])>{{ $habis }}</p></div>
                </div>
                <h3 class="mt-4 text-xs font-medium uppercase tracking-wide text-teks-lemah">Sedang habis</h3>
                @forelse ($daftarHabis as $p)
                    <p class="mt-2 flex items-center justify-between gap-3 text-sm"><span class="truncate">{{ $p->nama_produk }}</span><x-badge warna="bahaya">Habis</x-badge></p>
                @empty
                    <p class="mt-2 text-sm text-teks-lemah">Semua produk aktif tersedia.</p>
                @endforelse
            </x-admin.panel>
        </div>
    </div>
@endsection
