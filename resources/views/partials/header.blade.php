@php
    $tutupHeader = $toko->pesanTutup();
    $kataCari = request()->routeIs('produk.index') ? request('q') : null;
    $kategoriCari = request()->routeIs('produk.index') ? request('kategori') : null;
    $waTanya = $toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.');
    // R3.1: kategori di kepala situs (pola Ocado/FairPrice/TOMIZ: barang ditemukan dalam satu klik). Urutan sama dengan katalog.
    $kategoriNav = \App\Models\Category::orderBy('nama_kategori')->get(['nama_kategori', 'slug']);
    $diKatalog = request()->routeIs('produk.index');
@endphp

{{-- Bilah info (R2): status toko, ambang gratis ongkir, dan WhatsApp. Berada di landmark bernama (aturan axe "region"). --}}
<section aria-label="Informasi toko" class="area-gelap text-sm sm:text-[15px]">
    <x-container class="flex min-h-10 flex-wrap items-center justify-between gap-x-6 gap-y-1 py-1.5">
        <span class="flex items-center gap-2 font-semibold">
            <span @class(['size-2 rounded-full', 'bg-sorot' => $tutupHeader, 'bg-[#5BD08A] ring-4 ring-[#5BD08A]/20' => ! $tutupHeader]) aria-hidden="true"></span>
            {{ $tutupHeader ? 'Pesanan online sedang tutup' : 'Pesanan online dibuka' }}
        </span>
        <span class="hidden items-center gap-2 text-teks-lemah md:flex">
            <x-icon nama="truck" ukuran="size-4 text-sorot" /> Gratis ongkir mulai @rupiah(\App\Models\Order::gratisOngkirMinimal())
        </span>
        <a href="{{ $waTanya }}" class="hidden min-h-8 items-center gap-2 rounded-md font-semibold text-sorot hover:underline focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus sm:inline-flex">
            <x-icon nama="whatsapp" ukuran="size-4" /> Tanya lewat WhatsApp
        </a>
    </x-container>
</section>

{{-- Kepala situs (R2): merek | pencarian lebar | mode gelap | keranjang; menu di baris kedua (laptop) atau laci (HP).
     Bayangan muncul setelah digulir. Ambang masuk 140 px lebih besar dari ambang keluar 30 px agar tidak berkedip. --}}
<header x-data="{ buka: false, kecil: false }"
        @scroll.window.passive="kecil = kecil ? window.scrollY > 30 : window.scrollY > 140"
        :class="kecil && 'shadow-kartu'"
        class="sticky top-0 z-40 border-b border-garis bg-kartu/95 backdrop-blur transition-shadow duration-200">
    <x-container>
        <div class="flex items-center gap-3 py-3 md:gap-6 md:py-4">
            <button type="button" @click="buka = !buka" :aria-expanded="buka.toString()" aria-controls="menu-pelanggan" aria-label="Menu"
                    class="grid size-12 shrink-0 place-items-center rounded-xl border-[1.5px] border-garis-tegas hover:bg-netral-lembut focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus md:hidden">
                <x-icon nama="menu" x-show="!buka" />
                <x-icon nama="x" x-show="buka" x-cloak />
            </button>

            <a href="{{ route('beranda') }}" class="flex min-w-0 shrink-0 items-center gap-3 rounded-lg focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus">
                <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-10 shrink-0 md:size-12">
                <span class="min-w-0 leading-none">
                    <span class="block truncate font-display text-xl font-bold tracking-[-0.02em] md:text-2xl">{{ $toko->nama_toko }}</span>
                    <span class="mt-1 hidden text-sm font-medium text-teks-lemah lg:block">Sembako dan bahan kue</span>
                </span>
            </a>

            <form method="GET" action="{{ route('produk.index') }}" role="search" class="hidden min-w-0 flex-1 items-center gap-2 md:flex lg:mx-4">
                @if ($kategoriCari)
                    <input type="hidden" name="kategori" value="{{ $kategoriCari }}">
                @endif
                <label for="cari-atas" class="sr-only">Cari produk</label>
                <div class="relative min-w-0 flex-1">
                    <x-icon nama="search" ukuran="pointer-events-none absolute top-1/2 left-4 size-5 -translate-y-1/2 text-teks-lemah" />
                    <input id="cari-atas" type="search" name="q" value="{{ $kataCari }}" placeholder="Cari beras, tepung, minyak…" class="isian-cari">
                </div>
                <x-button type="submit" ukuran="besar" class="shrink-0">Cari</x-button>
            </form>

            <div class="ml-auto flex shrink-0 items-center gap-2">
                <button type="button"
                        x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                        @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                        :aria-label="gelap ? 'Ubah ke mode terang' : 'Ubah ke mode gelap'"
                        class="hidden size-12 place-items-center rounded-xl border-[1.5px] border-garis-tegas hover:bg-netral-lembut focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus sm:grid">
                    <x-icon nama="moon" x-show="!gelap" />
                    <x-icon nama="sun" x-show="gelap" x-cloak />
                </button>

                <a href="{{ route('keranjang.index') }}" aria-label="Keranjang, {{ $jumlahKeranjang }} item" class="tombol tombol-emas tombol-besar px-3.5 sm:px-5">
                    <x-icon nama="cart" />
                    <span class="hidden sm:inline">Keranjang</span>
                    <span @class(['grid min-w-7 place-items-center rounded-full px-1.5 py-1 text-sm leading-none font-extrabold', 'bg-forest-tua text-white' => $jumlahKeranjang > 0, 'bg-black/15 text-sorot-teks' => $jumlahKeranjang == 0])>{{ $jumlahKeranjang }}</span>
                </a>
            </div>
        </div>

        {{-- Pencarian (HP): selalu terlihat, tidak disembunyikan di balik ikon --}}
        <form method="GET" action="{{ route('produk.index') }}" role="search" class="relative pb-3 md:hidden">
            @if ($kategoriCari)
                <input type="hidden" name="kategori" value="{{ $kategoriCari }}">
            @endif
            <label for="cari-hp" class="sr-only">Cari produk</label>
            <x-icon nama="search" ukuran="pointer-events-none absolute top-6 left-4 size-5 -translate-y-1/2 text-teks-lemah" />
            <input id="cari-hp" type="search" name="q" value="{{ $kataCari }}" placeholder="Cari beras, tepung, minyak…" class="isian-cari">
        </form>
    </x-container>

    {{-- Menu laptop: kategori di kiri, halaman layanan di kanan --}}
    <nav class="hidden border-t border-garis md:block" aria-label="Menu utama">
        <x-container class="flex items-center justify-between gap-6">
            <div class="-mx-3 flex min-w-0 items-center overflow-x-auto">
                <a href="{{ route('produk.index') }}" @if ($diKatalog && ! request('kategori')) aria-current="page" @endif
                   class="relative inline-flex min-h-12 shrink-0 items-center gap-2 rounded-md px-3 text-base font-bold text-teks transition-colors hover:text-aksen-tulisan focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus after:absolute after:inset-x-3 after:bottom-0 after:h-[3px] after:rounded-full after:bg-transparent aria-[current=page]:after:bg-sorot">
                    <x-icon nama="menu" ukuran="size-5" /> Semua produk
                </a>
                @foreach ($kategoriNav as $k)
                    <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}" @if ($diKatalog && request('kategori') === $k->slug) aria-current="page" @endif
                       class="relative inline-flex min-h-12 shrink-0 items-center rounded-md px-3 text-base font-semibold whitespace-nowrap text-teks-lemah transition-colors hover:text-teks focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus after:absolute after:inset-x-3 after:bottom-0 after:h-[3px] after:rounded-full after:bg-transparent aria-[current=page]:text-teks aria-[current=page]:after:bg-sorot">{{ $k->nama_kategori }}</a>
                @endforeach
            </div>
            <div class="flex shrink-0 items-center">
                @foreach ($menu as [$label, $rute])
                    @continue(in_array($rute, ['beranda', 'produk.index'], true))
                    <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif
                       class="relative inline-flex min-h-12 items-center rounded-md px-3 text-base font-semibold whitespace-nowrap text-teks-lemah transition-colors hover:text-teks focus:outline-none focus-visible:ring-[3px] focus-visible:ring-fokus after:absolute after:inset-x-3 after:bottom-0 after:h-[3px] after:rounded-full after:bg-transparent aria-[current=page]:text-teks aria-[current=page]:after:bg-sorot">{{ $label }}</a>
                @endforeach
            </div>
        </x-container>
    </nav>

    {{-- Menu HP --}}
    <div id="menu-pelanggan" x-show="buka" x-cloak x-transition.opacity class="border-t border-garis bg-kartu md:hidden">
        <x-container class="flex flex-col py-2">
            @foreach ($menu as [$label, $rute])
                <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif
                   @class([
                       'flex min-h-12 items-center rounded-lg px-3 text-lg',
                       'bg-aksen-lembut font-bold text-aksen-tulisan' => request()->routeIs($rute),
                       'font-medium text-teks hover:bg-netral-lembut' => ! request()->routeIs($rute),
                   ])>{{ $label }}</a>
            @endforeach
            @if ($kategoriNav->isNotEmpty())
                <p class="label-atas mt-3 px-3 pb-1 text-teks-lemah">Kategori</p>
                <div class="grid grid-cols-2 gap-1">
                    @foreach ($kategoriNav as $k)
                        <a href="{{ route('produk.index', ['kategori' => $k->slug]) }}" class="flex min-h-12 items-center rounded-lg px-3 text-base font-medium text-teks hover:bg-netral-lembut">{{ $k->nama_kategori }}</a>
                    @endforeach
                </div>
                <hr class="my-2 border-garis">
            @endif
            <button type="button" x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                    @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                    class="flex min-h-12 items-center gap-3 rounded-lg px-3 text-left text-lg font-medium text-teks hover:bg-netral-lembut sm:hidden">
                <x-icon nama="moon" x-show="!gelap" /><x-icon nama="sun" x-show="gelap" x-cloak />
                <span x-text="gelap ? 'Mode terang' : 'Mode gelap'">Mode gelap</span>
            </button>
            <x-button varian="wa" ukuran="besar" :href="$waTanya" class="my-3">
                <x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Penjual
            </x-button>
        </x-container>
    </div>
</header>
