@php
    $tutupHeader = $toko->pesanTutup();
    $kataCari = request()->routeIs('produk.index') ? request('q') : null;
@endphp

{{-- Bilah info: status toko dan aturan pengantaran yang paling sering ditanyakan --}}
<section aria-label="Informasi toko" class="blok-hutan blok-tua text-sm sm:text-[15px]">
    <x-container class="flex min-h-10 flex-wrap items-center justify-between gap-x-6 gap-y-1 py-2">
        <span class="flex items-center gap-2">
            <span @class(['size-2 rounded-full', 'bg-emas' => $tutupHeader, 'bg-hijau-segar ring-2 ring-hijau-segar/30' => ! $tutupHeader]) aria-hidden="true"></span>
            {{ $tutupHeader ? 'Pesanan online sedang tutup' : 'Pesanan online dibuka' }}
        </span>
        <span class="hidden items-center gap-2 md:flex">
            <x-icon nama="truck" ukuran="size-4 text-emas" /> Gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())
        </span>
        <a href="{{ $toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.') }}" class="hidden items-center gap-2 font-semibold text-emas hover:underline focus:outline-none focus-visible:underline sm:flex">
            <x-icon nama="whatsapp" ukuran="size-4" /> Tanya lewat WhatsApp
        </a>
    </x-container>
</section>

{{-- Kepala situs bergaya toko serba ada: merek di tengah, pencarian di kiri, keranjang di kanan, menu di baris bawah.
     Mengecil setelah digulir. Ambang masuk (140px) lebih besar dari ambang keluar (30px) agar tidak berkedip di batasnya. --}}
<header x-data="{ buka: false, kecil: false }"
        @scroll.window.passive="kecil = kecil ? window.scrollY > 30 : window.scrollY > 140"
        :class="kecil && 'shadow-[0_12px_28px_-20px_rgba(15,58,39,0.55)]'"
        class="sticky top-0 z-40 border-b border-garis bg-latar/95 backdrop-blur transition-shadow duration-300">
    <x-container>
        <div class="grid grid-cols-[1fr_auto_1fr] items-center gap-3 py-3 transition-[padding] duration-300 md:gap-6" :class="kecil ? 'md:py-2' : 'md:py-4'">
            {{-- Kiri: tombol menu (HP) atau pencarian (laptop) --}}
            <div class="flex items-center">
                <button type="button" @click="buka = !buka" :aria-expanded="buka.toString()" aria-controls="menu-pelanggan" aria-label="Menu"
                        class="grid size-11 place-items-center rounded-md border border-garis-tegas hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus md:hidden">
                    <x-icon nama="menu" x-show="!buka" />
                    <x-icon nama="x" x-show="buka" x-cloak />
                </button>

                <form method="GET" action="{{ route('produk.index') }}" role="search" class="hidden w-full max-w-sm md:flex">
                    @if (request()->routeIs('produk.index') && request('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <label for="cari-atas" class="sr-only">Cari produk</label>
                    <input id="cari-atas" type="search" name="q" value="{{ $kataCari }}" placeholder="Cari beras, tepung, minyak…"
                           class="toko-input min-h-11 rounded-r-none border-r-0 py-2">
                    <button aria-label="Cari" class="grid size-11 shrink-0 place-items-center rounded-r-md bg-aksen text-aksen-teks hover:bg-aksen-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus focus-visible:ring-offset-2 focus-visible:ring-offset-latar">
                        <x-icon nama="search" />
                    </button>
                </form>
            </div>

            {{-- Tengah: merek --}}
            <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 rounded-md focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus md:gap-3.5">
                <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-9 shrink-0 transition-[width,height] duration-300 md:size-14" :class="kecil && 'md:size-11!'">
                <span class="text-left leading-none">
                    <span class="block font-display text-xl font-semibold tracking-tight md:text-[32px]">{{ $toko->nama_toko }}</span>
                    <span class="mt-1 hidden text-sm font-medium text-teks-lemah md:block" x-show="!kecil" x-transition.opacity>Sembako dan bahan kue</span>
                </span>
            </a>

            {{-- Kanan: mode gelap dan keranjang --}}
            <div class="flex items-center justify-end gap-2">
                <button type="button"
                        x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                        @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                        :aria-label="gelap ? 'Ubah ke mode terang' : 'Ubah ke mode gelap'"
                        class="hidden size-11 place-items-center rounded-md border border-garis-tegas hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus sm:grid">
                    <x-icon nama="moon" x-show="!gelap" />
                    <x-icon nama="sun" x-show="gelap" x-cloak />
                </button>

                <a href="{{ route('keranjang.index') }}" aria-label="Keranjang, {{ $jumlahKeranjang }} item"
                   class="tombol tombol-utama relative px-3 sm:px-4">
                    <x-icon nama="cart" />
                    <span class="hidden sm:inline">Keranjang</span>
                    <span @class(['grid min-w-7 place-items-center rounded-full px-1.5 py-1 text-sm font-extrabold leading-none', 'bg-emas text-[#1F2420]' => $jumlahKeranjang > 0, 'bg-black/25' => $jumlahKeranjang == 0])>{{ $jumlahKeranjang }}</span>
                </a>
            </div>
        </div>

        {{-- Pencarian (HP): selalu terlihat, tidak disembunyikan di balik ikon --}}
        <form method="GET" action="{{ route('produk.index') }}" role="search" class="relative pb-3 md:hidden">
            @if (request()->routeIs('produk.index') && request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <label for="cari-hp" class="sr-only">Cari produk</label>
            <x-icon nama="search" ukuran="pointer-events-none absolute left-4 top-[1.55rem] size-5 -translate-y-1/2 text-teks-lemah" />
            <input id="cari-hp" type="search" name="q" value="{{ $kataCari }}" placeholder="Cari beras, tepung, minyak…" class="toko-input pl-12">
        </form>
    </x-container>

    {{-- Menu desktop --}}
    <nav class="hidden border-t border-garis md:block" aria-label="Menu utama">
        <x-container class="flex justify-center gap-10 lg:gap-14">
            @foreach ($menu as [$label, $rute])
                <a href="{{ route($rute) }}" class="tab" @if (request()->routeIs($rute)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </x-container>
    </nav>

    {{-- Menu mobile --}}
    <div id="menu-pelanggan" x-show="buka" x-cloak x-transition.opacity class="border-t border-garis bg-latar md:hidden">
        <x-container class="flex flex-col py-2">
            @foreach ($menu as [$label, $rute])
                <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif
                   @class([
                       'flex min-h-12 items-center border-b border-garis text-base',
                       'border-l-4 border-l-sorot pl-3 font-bold text-teks' => request()->routeIs($rute),
                       'font-medium text-teks-lemah hover:text-teks' => ! request()->routeIs($rute),
                   ])>{{ $label }}</a>
            @endforeach
            <button type="button" x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                    @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                    class="flex min-h-12 items-center gap-3 border-b border-garis text-left text-base font-medium text-teks-lemah hover:text-teks sm:hidden">
                <x-icon nama="moon" x-show="!gelap" /><x-icon nama="sun" x-show="gelap" x-cloak />
                <span x-text="gelap ? 'Mode terang' : 'Mode gelap'">Mode gelap</span>
            </button>
            <x-tombol varian="wa" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="my-3">
                <x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Penjual
            </x-tombol>
        </x-container>
    </div>
</header>
