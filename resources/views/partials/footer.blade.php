{{-- Footer (R2): ringkas, tiga kolom. Jadwal dan kontak dibaca dari pengaturan toko. --}}
<footer class="area-gelap mt-20 md:mt-28">
    <x-container class="grid gap-10 py-12 md:grid-cols-12 md:gap-8 md:py-16">
        <div class="md:col-span-5">
            <div class="flex items-center gap-3">
                <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-12">
                <p class="font-display text-2xl font-bold tracking-[-0.02em]">{{ $toko->nama_toko }}</p>
            </div>
            <p class="mt-4 max-w-sm text-teks-lemah">Pesan sembako dan bahan kue dari rumah, lalu ambil di toko atau minta diantarkan.</p>
            <address class="mt-4 not-italic">{{ $toko->alamat_toko }}</address>
            <x-button varian="emas" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="mt-6">
                <x-icon nama="whatsapp" ukuran="size-5" /> Tanya lewat WhatsApp
            </x-button>
        </div>

        <nav aria-label="Tautan footer" class="md:col-span-3">
            <h2 class="label-atas text-sorot">Jelajahi</h2>
            <ul class="mt-3">
                @foreach ($menu as [$label, $rute])
                    <li><a href="{{ route($rute) }}" class="inline-flex min-h-11 items-center underline-offset-4 hover:underline focus:outline-none focus-visible:underline">{{ $label }}</a></li>
                @endforeach
            </ul>
        </nav>

        <div class="md:col-span-4">
            <h2 class="label-atas text-sorot">Jam buka</h2>
            <x-jadwal :jadwal="$toko->jadwal_operasional" class="mt-3 max-w-xs space-y-1.5 tabular-nums" label-class="text-teks-lemah" nilai-class="font-semibold" />
            <h2 class="label-atas mt-8 text-sorot">Layanan</h2>
            <ul class="mt-3 space-y-1.5 text-teks-lemah">
                <li>Ambil sendiri di toko</li>
                <li>Diantar, gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</li>
                <li>Bayar tunai, transfer, atau QRIS</li>
                <li><a href="{{ $toko->waUrl() }}" class="inline-flex min-h-11 items-center font-semibold text-teks underline-offset-4 hover:underline focus:outline-none focus-visible:underline">WhatsApp {{ $toko->no_whatsapp }}</a></li>
            </ul>
        </div>
    </x-container>

    <div class="border-t border-garis">
        <x-container class="py-5 text-sm text-teks-lemah">
            © {{ date('Y') }} {{ $toko->nama_toko }}, Pasar Pagesangan. Semua hak dilindungi.
        </x-container>
    </div>
</footer>
