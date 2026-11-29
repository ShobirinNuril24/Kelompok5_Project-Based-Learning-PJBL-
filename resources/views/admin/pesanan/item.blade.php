@extends('layouts.admin')

@section('judul', 'Ubah item '.$order->nomor_pesanan)

@section('konten')
    <a href="{{ route('admin.pesanan.show', $order) }}" class="inline-flex items-center gap-1 text-sm font-medium text-teks-lemah hover:text-teks">← Detail pesanan</a>
    <h2 class="mt-3 text-xl font-semibold tracking-tight sm:text-2xl">Ubah item &amp; total</h2>

    <div role="note" class="mt-4 max-w-3xl rounded-lg border border-emas/40 bg-perhatian px-4 py-3 text-sm leading-relaxed">
        Jumlah hanya bisa ditambah untuk barang yang berstatus Ada. Ubah hanya setelah pelanggan setuju lewat WhatsApp.
        @if ($order->status_pembayaran === 'Lunas')
            <b>Pembayaran sudah Lunas</b>: selisih total diselesaikan manual dengan pelanggan dan wajib dicatat di bawah.
        @endif
    </div>

    <form method="POST" action="{{ route('admin.pesanan.item.update', $order) }}" class="mt-5 max-w-3xl space-y-5">
        @csrf @method('PUT')

        <x-admin.panel judul="Barang dalam pesanan" keterangan="Isi 0 untuk menghapus barang. Harga tetap memakai harga saat checkout." :rapat="true">
            <ul class="divide-y divide-garis">
                @foreach ($order->items as $i)
                    @php $ada = $tersedia[$i->product_id] ?? false; @endphp
                    <li class="flex flex-wrap items-center justify-between gap-3 px-5 py-3">
                        <div class="min-w-0 flex-1">
                            <label for="kuantitas-{{ $i->id }}" class="block text-sm font-medium">{{ $i->nama_produk_snapshot }}</label>
                            <p class="text-xs text-teks-lemah tabular-nums">@rupiah($i->harga_snapshot) per item ·
                                <span @class(['font-medium', 'text-bahaya' => ! $ada])>{{ $ada ? 'Ada' : 'Habis' }}</span></p>
                        </div>
                        <input id="kuantitas-{{ $i->id }}" type="number" min="0" max="999" inputmode="numeric" name="kuantitas[{{ $i->id }}]" value="{{ old('kuantitas.'.$i->id, $i->kuantitas) }}" class="admin-input w-24 text-right tabular-nums">
                    </li>
                @endforeach
            </ul>
        </x-admin.panel>

        <x-admin.panel judul="Tambah barang pengganti">
            <div class="grid gap-4 sm:grid-cols-3">
                <div class="sm:col-span-2">
                    <label for="tambah_product_id" class="admin-label">Produk</label>
                    <select id="tambah_product_id" name="tambah_product_id" class="admin-input">
                        <option value="">— tidak menambah —</option>
                        @foreach ($produkTambah as $p)
                            <option value="{{ $p->id }}" @selected(old('tambah_product_id') == $p->id)>{{ $p->nama_produk }} — Rp {{ number_format($p->harga, 0, ',', '.') }} </option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="tambah_kuantitas" class="admin-label">Jumlah</label>
                    <input id="tambah_kuantitas" type="number" min="1" max="999" inputmode="numeric" name="tambah_kuantitas" value="{{ old('tambah_kuantitas', 1) }}" class="admin-input">
                </div>
            </div>
        </x-admin.panel>

        @if ($order->metode_pengambilan === 'Diantarkan')
            <x-admin.panel judul="Ongkir">
                <label for="ongkir" class="admin-label">Ongkos kirim (Rp)</label>
                <input id="ongkir" type="number" min="0" inputmode="numeric" name="ongkir" value="{{ old('ongkir', $order->ongkir) }}" class="admin-input sm:w-48">
                <p class="admin-bantuan">Tentukan setelah memeriksa jarak dan kesanggupan pengantaran, lalu sepakati dengan pelanggan lewat WhatsApp.
                    Ongkir otomatis Rp 0 bila subtotal barang mulai Rp {{ number_format(\App\Models\Order::gratisOngkirMinimal(), 0, ',', '.') }}.</p>
            </x-admin.panel>
        @endif

        @if ($order->status_pembayaran === 'Lunas')
            <x-admin.panel>
                <label for="catatan_selisih" class="admin-label">Penyelesaian selisih pembayaran (wajib)</label>
                <textarea id="catatan_selisih" name="catatan_selisih" rows="2" maxlength="500" required class="admin-input"
                    placeholder="Contoh: selisih Rp 9.000 dikembalikan tunai saat pengambilan">{{ old('catatan_selisih') }}</textarea>
                <p class="admin-bantuan">Total lama, total baru, dan selisihnya dicatat otomatis bersama catatan ini.</p>
            </x-admin.panel>
        @endif

        <label class="flex items-start gap-3 rounded-xl border border-garis bg-kartu p-5 text-sm">
            <input type="checkbox" name="disetujui" value="1" class="admin-cek mt-0.5" @checked(old('disetujui'))>
            <span><b class="font-semibold">Pelanggan sudah menyetujui perubahan ini lewat WhatsApp.</b><br><span class="text-teks-lemah">Waktu dan ringkasan perubahan dicatat otomatis di catatan admin.</span></span>
        </label>

        <div class="flex flex-col-reverse gap-3 sm:flex-row">
            <x-button :href="route('admin.pesanan.show', $order)" varian="garis">Batal</x-button>
            <x-button type="submit">Simpan perubahan</x-button>
        </div>
    </form>
@endsection
