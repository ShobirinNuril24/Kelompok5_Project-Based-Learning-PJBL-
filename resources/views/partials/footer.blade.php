@php
    $hari = ['monday' => 'Senin', 'tuesday' => 'Selasa', 'wednesday' => 'Rabu', 'thursday' => 'Kamis', 'friday' => 'Jumat', 'saturday' => 'Sabtu', 'sunday' => 'Minggu'];
@endphp

<footer class="mt-20 bg-forest-tua text-[#D9E6DD]">
    {{-- Pita warna merek --}}
    <div class="flex h-1.5" aria-hidden="true">
        <span class="flex-1 bg-forest"></span><span class="flex-1 bg-hijau-segar"></span><span class="flex-1 bg-krem-hangat"></span><span class="flex-1 bg-emas"></span><span class="flex-1 bg-burgundy"></span>
    </div>

    <x-container class="grid gap-10 py-14 sm:grid-cols-2 lg:grid-cols-4">
        {{-- Identitas --}}
        <div>
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-14">
                <span class="font-display text-2xl font-semibold text-white">{{ $toko->nama_toko }}</span>
            </div>
            <p class="mt-4 max-w-xs">Pesan sembako dan bahan kue dari rumah, lalu ambil di toko atau minta diantarkan.</p>
        </div>

        {{-- Tautan --}}
        <nav aria-label="Tautan footer">
            <h2 class="text-sm font-bold uppercase tracking-[0.14em] text-emas">Tautan</h2>
            <ul class="mt-4 space-y-1">
                @foreach ($menu as [$label, $rute])
                    <li><a href="{{ route($rute) }}" class="inline-flex min-h-10 items-center hover:text-white hover:underline focus:outline-none focus-visible:underline">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        {{-- Layanan (aturan yang berlaku di sistem) --}}
        <div>
            <h2 class="text-sm font-bold uppercase tracking-[0.14em] text-emas">Layanan</h2>
            <ul class="mt-4 space-y-3">
                <li class="flex gap-3"><x-icon nama="store" ukuran="size-5 mt-0.5 shrink-0 text-emas" /> Ambil sendiri di toko</li>
                <li class="flex gap-3"><x-icon nama="truck" ukuran="size-5 mt-0.5 shrink-0 text-emas" /> Diantar, gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</li>
                <li class="flex gap-3"><x-icon nama="shield" ukuran="size-5 mt-0.5 shrink-0 text-emas" /> Bayar tunai, transfer, atau QRIS</li>
            </ul>
        </div>

        {{-- Kontak dan jam buka (dari pengaturan toko di database) --}}
        <div>
            <h2 class="text-sm font-bold uppercase tracking-[0.14em] text-emas">Hubungi Kami</h2>
            <ul class="mt-4 space-y-3">
                <li class="flex gap-3"><x-icon nama="pin" ukuran="size-5 mt-0.5 shrink-0 text-emas" /> {{ $toko->alamat_toko }}</li>
                <li class="flex gap-3">
                    <x-icon nama="whatsapp" ukuran="size-5 mt-0.5 shrink-0 text-emas" />
                    <a href="{{ $toko->waUrl() }}" class="hover:text-white hover:underline">{{ $toko->no_whatsapp }}</a>
                </li>
                <li class="flex gap-3">
                    <x-icon nama="clock" ukuran="size-5 mt-0.5 shrink-0 text-emas" />
                    <dl class="grid grid-cols-[4.5rem_1fr] gap-x-2 gap-y-0.5 text-sm tabular-nums">
                        @foreach ($hari as $kunci => $nama)
                            @php $j = $toko->jadwal_operasional[$kunci] ?? null; @endphp
                            <dt>{{ $nama }}</dt>
                            <dd>{{ $j && $j['is_open'] ? str_replace(':', '.', $j['open']).'–'.str_replace(':', '.', $j['close']).' WIB' : 'Tutup' }}</dd>
                        @endforeach
                    </dl>
                </li>
            </ul>
        </div>
    </x-container>

    <div class="border-t border-white/10 py-5 text-center text-sm text-[#B7C9BD]">
        © {{ date('Y') }} {{ $toko->nama_toko }} · Pasar Pagesangan. Semua hak dilindungi.
    </div>
</footer>
