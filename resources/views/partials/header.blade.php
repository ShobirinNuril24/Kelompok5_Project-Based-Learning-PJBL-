@php
    $tutupHeader = $toko->pesanTutup();
    $kataCari = request()->routeIs('produk.index') ? request('q') : null;
@endphp

{{-- Bilah info: status toko dan aturan pengantaran yang paling sering ditanyakan --}}
<div class="bg-forest text-krem-hangat dark:bg-forest-tua">
    <x-container class="flex min-h-10 flex-wrap items-center justify-between gap-x-6 gap-y-1 py-2 text-sm">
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
</div>

<header x-data="{ buka: false }" class="sticky top-0 z-40 border-b border-garis bg-kartu/95 backdrop-blur">
    <x-container class="flex items-center gap-3 py-3 md:gap-6 md:py-4">
        {{-- Logo --}}
        <a href="{{ route('beranda') }}" class="flex min-w-0 items-center gap-3 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus md:shrink-0">
            <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-11 shrink-0 md:size-12">
            <span class="min-w-0 leading-tight">
                <span class="block truncate font-display text-lg font-semibold md:text-xl">{{ $toko->nama_toko }}</span>
                <span class="hidden text-xs font-medium text-teks-lemah sm:block">Sembako &amp; bahan kue</span>
            </span>
        </a>

        {{-- Pencarian (desktop) --}}
        <form method="GET" action="{{ route('produk.index') }}" role="search" class="hidden flex-1 md:flex">
            @if (request()->routeIs('produk.index') && request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <label for="cari-atas" class="sr-only">Cari produk</label>
            <div class="relative flex-1">
                <x-icon nama="search" ukuran="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-teks-lemah" />
                <input id="cari-atas" type="search" name="q" value="{{ $kataCari }}" placeholder="Cari beras, tepung, minyak…"
                       class="toko-input rounded-r-none border-r-0 pl-12">
            </div>
            <button class="min-h-12 rounded-r-xl bg-aksen px-6 font-bold text-aksen-teks hover:bg-aksen-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus focus-visible:ring-offset-2">Cari</button>
        </form>

        {{-- Aksi kanan --}}
        <div class="ml-auto flex shrink-0 items-center gap-2">
            <a href="{{ route('status.cek') }}" class="hidden min-h-12 items-center gap-2 rounded-xl px-3 font-semibold hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus lg:flex">
                <x-icon nama="receipt" /> Cek Pesanan
            </a>

            {{-- Tombol mode terang/gelap --}}
            <button type="button"
                    x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                    @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                    :aria-label="gelap ? 'Ubah ke mode terang' : 'Ubah ke mode gelap'"
                    class="hidden size-12 place-items-center rounded-xl border border-garis hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus sm:grid">
                <x-icon nama="moon" x-show="!gelap" />
                <x-icon nama="sun" x-show="gelap" x-cloak />
            </button>

            {{-- Keranjang dengan jumlah item --}}
            <a href="{{ route('keranjang.index') }}" aria-label="Keranjang belanja, {{ $jumlahKeranjang }} item"
               class="relative flex min-h-12 items-center gap-2 rounded-xl bg-aksen px-3.5 font-bold text-aksen-teks hover:bg-aksen-hover focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus focus-visible:ring-offset-2 sm:px-4">
                <x-icon nama="cart" />
                <span class="hidden sm:inline">Keranjang</span>
                <span @class(['grid min-w-6 place-items-center rounded-full px-1.5 text-xs font-extrabold', 'bg-emas text-[#1F2420]' => $jumlahKeranjang > 0, 'bg-white/20' => $jumlahKeranjang == 0])>{{ $jumlahKeranjang }}</span>
            </a>

            {{-- Tombol menu mobile --}}
            <button type="button" @click="buka = !buka" :aria-expanded="buka.toString()" aria-controls="menu-pelanggan" aria-label="Menu"
                    class="grid size-12 place-items-center rounded-xl border border-garis hover:bg-aksen-lembut focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus md:hidden">
                <x-icon nama="menu" x-show="!buka" />
                <x-icon nama="x" x-show="buka" x-cloak />
            </button>
        </div>
    </x-container>

    {{-- Pencarian (HP): selalu terlihat, tidak disembunyikan di balik ikon --}}
    <x-container class="pb-3 md:hidden">
        <form method="GET" action="{{ route('produk.index') }}" role="search" class="relative">
            @if (request()->routeIs('produk.index') && request('kategori'))
                <input type="hidden" name="kategori" value="{{ request('kategori') }}">
            @endif
            <label for="cari-hp" class="sr-only">Cari produk</label>
            <x-icon nama="search" ukuran="pointer-events-none absolute left-4 top-1/2 size-5 -translate-y-1/2 text-teks-lemah" />
            <input id="cari-hp" type="search" name="q" value="{{ $kataCari }}" placeholder="Cari beras, tepung, minyak…" class="toko-input pl-12">
        </form>
    </x-container>

    {{-- Menu desktop --}}
    <nav class="hidden border-t border-garis md:block" aria-label="Menu utama">
        <x-container class="flex gap-8">
            @foreach ($menu as [$label, $rute])
                <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif
                   @class([
                       'border-b-[3px] py-3 text-[15px] font-semibold transition focus:outline-none focus-visible:text-aksen-tulisan',
                       'border-aksen text-teks' => request()->routeIs($rute),
                       'border-transparent text-teks-lemah hover:text-teks' => ! request()->routeIs($rute),
                   ])>{{ $label }}</a>
            @endforeach
        </x-container>
    </nav>

    {{-- Menu mobile --}}
    <div id="menu-pelanggan" x-show="buka" x-cloak x-transition.opacity class="border-t border-garis md:hidden">
        <x-container class="flex flex-col gap-1 py-3">
            @foreach ($menu as [$label, $rute])
                <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif
                   @class([
                       'flex min-h-12 items-center rounded-xl px-4 text-base',
                       'bg-aksen-lembut font-bold text-aksen-tulisan' => request()->routeIs($rute),
                       'font-medium hover:bg-aksen-lembut' => ! request()->routeIs($rute),
                   ])>{{ $label }}</a>
            @endforeach
            <button type="button" x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                    @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                    class="flex min-h-12 items-center gap-3 rounded-xl px-4 text-left text-base font-medium hover:bg-aksen-lembut sm:hidden">
                <x-icon nama="moon" x-show="!gelap" /><x-icon nama="sun" x-show="gelap" x-cloak />
                <span x-text="gelap ? 'Mode terang' : 'Mode gelap'">Mode gelap</span>
            </button>
            <x-button varian="wa" ukuran="besar" :href="$toko->waUrl('Halo '.$toko->nama_toko.', saya ingin bertanya.')" class="mt-2">
                <x-icon nama="whatsapp" ukuran="size-5" /> Hubungi Penjual
            </x-button>
        </x-container>
    </div>
</header>
