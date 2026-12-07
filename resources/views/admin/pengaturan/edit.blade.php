@extends('layouts.admin')

@section('judul', 'Pengaturan Toko')

@section('konten')
    @php $jadwal = $toko->jadwal_operasional ?? []; @endphp

    <form method="POST" action="{{ route('admin.pengaturan.update') }}" enctype="multipart/form-data" class="max-w-4xl space-y-5">
        @csrf @method('PUT')

        {{-- Status toko --}}
        <x-admin.panel judul="Status toko">
            <input type="hidden" name="toko_buka" value="0">
            <label class="flex items-start gap-3 text-sm">
                <input type="checkbox" name="toko_buka" value="1" @checked(old('toko_buka', $toko->toko_buka)) class="admin-cek mt-0.5">
                <span><span class="font-medium">Toko menerima pesanan online</span><span class="mt-0.5 block text-teks-lemah">Matikan untuk menutup pemesanan seketika (di luar jadwal). Jika dimatikan, checkout ditolak walau jam operasional sedang buka.</span></span>
            </label>
        </x-admin.panel>

        {{-- Identitas --}}
        <x-admin.panel judul="Informasi toko">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.isian label="Nama toko" name="nama_toko" :value="$toko->nama_toko" required maxlength="100" />
                <x-admin.isian label="Nomor WhatsApp toko" name="no_whatsapp" type="tel" inputmode="tel" :value="$toko->no_whatsapp" placeholder="081234567890" required
                    bantuan="Dipakai untuk tombol WhatsApp di halaman pelanggan." />
                <div class="sm:col-span-2">
                    <label for="alamat_toko" class="admin-label">Alamat toko</label>
                    <textarea id="alamat_toko" name="alamat_toko" rows="2" maxlength="500" class="admin-input">{{ old('alamat_toko', $toko->alamat_toko) }}</textarea>
                    @error('alamat_toko') <p class="admin-galat">{{ $message }}</p> @enderror
                </div>
            </div>
        </x-admin.panel>

        {{-- Jadwal --}}
        <x-admin.panel judul="Jam operasional" keterangan="Jam buka termasuk, jam tutup tidak termasuk. Zona waktu WIB." :rapat="true">
            <ul class="divide-y divide-garis">
                @foreach ($hari as $kunci => $nama)
                    <li class="grid grid-cols-2 items-center gap-x-3 gap-y-2 px-5 py-3 sm:grid-cols-[8rem_6rem_1fr_1fr]">
                        <span class="text-sm font-medium">{{ $nama }}</span>
                        <div class="justify-self-end sm:justify-self-start">
                            <input type="hidden" name="jadwal[{{ $kunci }}][is_open]" value="0">
                            <label class="flex min-h-10 items-center gap-2 text-sm"><input type="checkbox" name="jadwal[{{ $kunci }}][is_open]" value="1" @checked(old("jadwal.$kunci.is_open", $jadwal[$kunci]['is_open'] ?? true)) class="admin-cek"> Buka</label>
                        </div>
                        <div>
                            <label for="open_{{ $kunci }}" class="mb-1 block text-xs text-teks-lemah sm:sr-only">Jam buka {{ $nama }}</label>
                            <input id="open_{{ $kunci }}" type="time" name="jadwal[{{ $kunci }}][open]" value="{{ old("jadwal.$kunci.open", $jadwal[$kunci]['open'] ?? '05:30') }}" required class="admin-input tabular-nums">
                        </div>
                        <div>
                            <label for="close_{{ $kunci }}" class="mb-1 block text-xs text-teks-lemah sm:sr-only">Jam tutup {{ $nama }}</label>
                            <input id="close_{{ $kunci }}" type="time" name="jadwal[{{ $kunci }}][close]" value="{{ old("jadwal.$kunci.close", $jadwal[$kunci]['close'] ?? '11:30') }}" required class="admin-input tabular-nums">
                        </div>
                    </li>
                @endforeach
            </ul>
            <p class="border-t border-garis px-5 py-3 text-sm text-teks-lemah">Tanggal tutup khusus (Idulfitri, dll.) diatur di menu <a href="{{ route('admin.hari-libur.index') }}" class="font-medium text-aksen-tulisan underline">Hari Libur</a>.</p>
        </x-admin.panel>

        {{-- Pembayaran --}}
        <x-admin.panel judul="Pembayaran Transfer/QRIS" keterangan="Ditampilkan kepada pelanggan di halaman pesanan yang menunggu pembayaran. Verifikasi tetap manual oleh admin.">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.isian label="Nama bank" name="nama_bank" :value="$toko->nama_bank" placeholder="BCA" maxlength="100" />
                <x-admin.isian label="Nomor rekening" name="no_rekening" inputmode="numeric" :value="$toko->no_rekening" maxlength="50" />
                <div class="sm:col-span-2"><x-admin.isian label="Atas nama" name="atas_nama_rekening" :value="$toko->atas_nama_rekening" maxlength="255" /></div>
                <x-admin.isian label="Batas waktu pembayaran (menit)" name="batas_pembayaran_menit" type="number" :value="$toko->batas_pembayaran_menit" min="5" max="1440" required />
            </div>
            <div class="mt-5 flex flex-wrap items-start gap-4 border-t border-garis pt-5">
                <div class="grid size-28 shrink-0 place-items-center overflow-hidden rounded-lg border border-garis {{ $toko->gambar_qris ? 'bg-white' : 'bg-kartu' }}">
                    @if ($toko->gambar_qris)
                        <img src="{{ asset('storage/'.$toko->gambar_qris) }}" alt="Kode QRIS saat ini" class="size-full object-contain p-1">
                    @else
                        <span class="px-2 text-center text-xs text-teks-lemah">Belum ada QRIS</span>
                    @endif
                </div>
                <div class="min-w-0 flex-1">
                    <label for="gambar_qris" class="admin-label">Gambar QRIS</label>
                    <input id="gambar_qris" type="file" name="gambar_qris" accept="image/jpeg,image/png,image/webp"
                           class="block w-full text-sm text-teks-lemah file:mr-3 file:min-h-10 file:rounded-lg file:border file:border-garis file:bg-kartu file:px-4 file:text-sm file:font-semibold file:text-teks hover:file:bg-latar">
                    <p class="admin-bantuan">JPG, PNG, atau WEBP, maksimal 2 MB.</p>
                    @error('gambar_qris') <p class="admin-galat">{{ $message }}</p> @enderror
                    @if ($toko->gambar_qris)
                        <label class="mt-3 flex items-center gap-2 text-sm"><input type="checkbox" name="hapus_qris" value="1" class="admin-cek"> Hapus QRIS saat ini</label>
                    @endif
                </div>
            </div>
        </x-admin.panel>

        {{-- Operasional --}}
        <x-admin.panel judul="Aturan pesanan dan pengantaran">
            <div class="grid gap-4 sm:grid-cols-2">
                <x-admin.isian label="Minimum pesanan (Rp, 0 = tanpa minimum)" name="minimum_pesanan" type="number" :value="$toko->minimum_pesanan" min="0" required />
                <x-admin.isian label="Radius pengantaran (km, keterangan)" name="radius_antar_km" type="number" step="0.1" min="0" max="99.9" :value="$toko->radius_antar_km" />
                <div class="sm:col-span-2">
                    <label for="catatan_pengantaran" class="admin-label">Catatan pengantaran (tampil di halaman Tentang Kami)</label>
                    <textarea id="catatan_pengantaran" name="catatan_pengantaran" rows="2" maxlength="1000" class="admin-input">{{ old('catatan_pengantaran', $toko->catatan_pengantaran) }}</textarea>
                    @error('catatan_pengantaran') <p class="admin-galat">{{ $message }}</p> @enderror
                </div>
            </div>
            <p class="admin-bantuan mt-3">Radius hanya keterangan. Pesanan antar selalu menunggu konfirmasi admin lewat WhatsApp, termasuk bila alamat di luar jangkauan.</p>
        </x-admin.panel>

        <div class="sticky bottom-0 -mx-4 border-t border-garis bg-kartu/95 px-4 py-3 backdrop-blur lg:-mx-8 lg:px-8">
            <x-button type="submit" class="w-full sm:w-auto">Simpan pengaturan</x-button>
        </div>
    </form>
@endsection
