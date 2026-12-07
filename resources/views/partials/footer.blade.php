<footer class="blok-hutan blok-tua mt-20 border-t-4 border-sorot md:mt-28">
    <x-container class="grid gap-12 py-14 md:py-20 lg:grid-cols-[1.15fr_1.5fr] lg:gap-20">
        {{-- Merek --}}
        <div>
            <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-16">
            <p class="mt-5 font-display text-4xl font-semibold leading-none tracking-tight text-krem-hangat sm:text-5xl">{{ $toko->nama_toko }}</p>
            <p class="mt-5 max-w-sm text-lg text-blok-lemah">Pesan sembako dan bahan kue dari rumah, lalu ambil di toko atau minta diantarkan.</p>
            <x-tombol varian="emas" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="mt-7">
                <x-icon nama="whatsapp" ukuran="size-5" /> Tanya lewat WhatsApp
            </x-tombol>
        </div>

        <div class="grid gap-10 sm:grid-cols-2">
            {{-- Tautan dan layanan --}}
            <div class="space-y-10">
                <nav aria-label="Tautan footer">
                    <h2 class="font-display text-xl font-semibold text-emas">Jelajahi</h2>
                    <ul class="mt-3">
                        @foreach ($menu as [$label, $rute])
                            <li><a href="{{ route($rute) }}" class="inline-flex min-h-11 items-center text-lg underline-offset-4 hover:underline focus:outline-none focus-visible:underline">{{ $label }}</a></li>
                        @endforeach
                    </ul>
                </nav>
                <div>
                    <h2 class="font-display text-xl font-semibold text-emas">Layanan</h2>
                    <ul class="mt-3 space-y-2.5 text-blok-lemah">
                        <li>Ambil sendiri di toko</li>
                        <li>Diantar, gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())</li>
                        <li>Bayar tunai, transfer, atau QRIS</li>
                    </ul>
                </div>
            </div>

            {{-- Kontak dan jam buka (dari pengaturan toko di database) --}}
            <div>
                <h2 class="font-display text-xl font-semibold text-emas">Hubungi kami</h2>
                <address class="mt-3 not-italic">
                    <p>{{ $toko->alamat_toko }}</p>
                    <p class="mt-2"><a href="{{ $toko->waUrl() }}" class="-my-1.5 inline-block py-1.5 font-semibold underline-offset-4 hover:underline focus:outline-none focus-visible:underline">WhatsApp {{ $toko->no_whatsapp }}</a></p>
                </address>

                <h2 class="mt-8 font-display text-xl font-semibold text-emas">Jam buka</h2>
                <x-jadwal :jadwal="$toko->jadwal_operasional" class="mt-3 space-y-1.5 text-base tabular-nums" />
            </div>
        </div>
    </x-container>

    <div class="border-t border-white/10 py-5 text-center text-sm text-blok-lemah">
        © {{ date('Y') }} {{ $toko->nama_toko }}, Pasar Pagesangan. Semua hak dilindungi.
    </div>
</footer>
