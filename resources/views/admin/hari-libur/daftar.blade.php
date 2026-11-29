<ul class="divide-y divide-garis">
    @forelse ($daftar as $h)
        <li class="flex items-center justify-between gap-3 px-5 py-3.5 text-sm">
            <div class="flex min-w-0 items-center gap-3">
                <span class="grid size-10 shrink-0 place-items-center rounded-lg border border-garis text-center leading-none">
                    <span><span class="block text-sm font-semibold tabular-nums">{{ $h->tanggal_tutup->format('d') }}</span><span class="block text-[10px] uppercase text-teks-lemah">{{ $h->tanggal_tutup->locale('id')->translatedFormat('M') }}</span></span>
                </span>
                <div class="min-w-0">
                    <p class="font-medium">{{ $h->tanggal_tutup->locale('id')->translatedFormat('l, d F Y') }}</p>
                    <p class="truncate text-teks-lemah">{{ $h->alasan ?: 'Tanpa keterangan' }}</p>
                </div>
            </div>
            <x-admin.konfirmasi :action="route('admin.hari-libur.destroy', $h)" method="DELETE" :bahaya="true"
                judul="Hapus tanggal tutup ini?" :pesan="'Pada '.$h->tanggal_tutup->locale('id')->translatedFormat('d F Y').' pelanggan kembali bisa checkout sesuai jam operasional.'" tombol="Ya, hapus">
                <x-button type="submit" varian="bahaya" ukuran="kecil" class="min-w-9" aria-label="Hapus tanggal tutup" title="Hapus"><x-icon nama="trash" ukuran="size-4" /></x-button>
            </x-admin.konfirmasi>
        </li>
    @empty
        <li class="px-5 py-6 text-center text-sm text-teks-lemah">{{ $kosong }}</li>
    @endforelse
</ul>
