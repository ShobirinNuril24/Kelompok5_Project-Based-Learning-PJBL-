<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dasbor') — Admin Toko Sepuluh</title>

    <script>
        try {
            if (localStorage.tema === 'gelap' || (!localStorage.tema && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>

    {{-- Inter bila ada internet; tanpa internet jatuh ke font sistem (Segoe UI di Windows) --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-ui bg-latar text-teks" x-data="{ menu: false }" @keydown.escape.window="menu = false">
    @php
        // Menu sidebar dikelompokkan: [judul grup => [[label, route, ikon, pola route aktif], ...]]
        $grupMenu = [
            'Operasional' => [
                ['Dasbor', 'admin.dashboard', 'home', 'admin.dashboard'],
                ['Pesanan', 'admin.pesanan.index', 'receipt', 'admin.pesanan.*'],
                ['Riwayat', 'admin.riwayat.index', 'chart', 'admin.riwayat.*'],
            ],
            'Katalog' => [
                ['Produk', 'admin.produk.index', 'box', 'admin.produk.*'],
                ['Kategori', 'admin.kategori.index', 'tag', 'admin.kategori.*'],
            ],
            'Toko' => [
                ['Hari Libur', 'admin.hari-libur.index', 'calendar', 'admin.hari-libur.*'],
                ['Pengaturan', 'admin.pengaturan.edit', 'settings', 'admin.pengaturan.*'],
            ],
        ];
        $namaAdmin = auth()->user()->name;
    @endphp

    <a href="#konten" class="sr-only z-50 rounded-lg bg-kartu px-4 py-2 focus:not-sr-only focus:fixed focus:left-4 focus:top-4 focus:ring-2 focus:ring-fokus">Lewati ke konten</a>

    <div class="flex min-h-screen">
        {{-- Latar gelap saat menu HP terbuka --}}
        <div x-show="menu" x-cloak x-transition.opacity @click="menu = false" class="fixed inset-0 z-30 bg-black/40 lg:hidden"></div>

        {{-- Sidebar: tetap di laptop, laci (drawer) di HP --}}
        <aside id="menu-admin" :class="{ '!translate-x-0 max-lg:!visible': menu }"
               class="fixed inset-y-0 left-0 z-40 flex w-64 -translate-x-full flex-col border-r border-garis bg-kartu transition-[translate,visibility] duration-200 max-lg:invisible lg:sticky lg:top-0 lg:h-screen lg:w-60 lg:translate-x-0">
            <div class="flex h-16 items-center gap-3 border-b border-garis px-4">
                <img src="{{ asset('images/logo-toko-10.png') }}" alt="" class="size-9 rounded-lg">
                <div class="min-w-0 leading-tight">
                    <p class="truncate text-[15px] font-semibold">Toko Sepuluh</p>
                    <p class="text-xs text-teks-lemah">Panel Admin</p>
                </div>
                <button type="button" @click="menu = false" aria-label="Tutup menu"
                        class="ml-auto grid size-10 place-items-center rounded-lg text-teks-lemah hover:bg-latar focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus lg:hidden">
                    <x-icon nama="x" ukuran="size-5" />
                </button>
            </div>

            <nav class="flex-1 overflow-y-auto px-3 py-4" aria-label="Menu admin">
                @foreach ($grupMenu as $grup => $menuAdmin)
                    <p class="px-3 pb-1.5 text-[11px] font-semibold uppercase tracking-wider text-teks-lemah @if (! $loop->first) pt-5 @endif">{{ $grup }}</p>
                    <ul class="space-y-0.5">
                        @foreach ($menuAdmin as [$label, $rute, $ikon, $pola])
                            @php $aktif = request()->routeIs($pola); @endphp
                            <li>
                                <a href="{{ route($rute) }}" @if ($aktif) aria-current="page" @endif
                                   @class([
                                       'relative flex min-h-10 items-center gap-3 rounded-lg px-3 text-sm transition focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus',
                                       'bg-aksen-lembut font-semibold text-aksen-tulisan before:absolute before:inset-y-2 before:-left-3 before:w-[3px] before:rounded-r before:bg-aksen' => $aktif,
                                       'font-medium text-teks-lemah hover:bg-latar hover:text-teks' => ! $aktif,
                                   ])>
                                    <x-icon :nama="$ikon" ukuran="size-[18px]" /> {{ $label }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                @endforeach
            </nav>

            <div class="border-t border-garis p-3">
                <div class="flex items-center gap-3 px-3 py-2">
                    <span class="grid size-8 shrink-0 place-items-center rounded-full bg-aksen-lembut text-sm font-semibold text-aksen-tulisan" aria-hidden="true">{{ strtoupper(substr($namaAdmin, 0, 1)) }}</span>
                    <span class="min-w-0 truncate text-sm font-medium">{{ $namaAdmin }}</span>
                </div>
                <a href="{{ route('beranda') }}" target="_blank" rel="noopener"
                   class="flex min-h-10 items-center gap-3 rounded-lg px-3 text-sm font-medium text-teks-lemah hover:bg-latar hover:text-teks focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus">
                    <x-icon nama="external" ukuran="size-[18px]" /> Lihat toko
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="flex min-h-10 w-full items-center gap-3 rounded-lg px-3 text-sm font-medium text-teks-lemah hover:bg-latar hover:text-teks focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus">
                        <x-icon nama="logout" ukuran="size-[18px]" /> Logout
                    </button>
                </form>
            </div>
        </aside>

        <div class="flex min-w-0 flex-1 flex-col">
            {{-- Header: judul halaman + aksi global --}}
            <header class="sticky top-0 z-20 flex h-14 items-center gap-3 border-b border-garis bg-kartu/90 px-4 backdrop-blur sm:h-16 lg:px-8">
                <button type="button" @click="menu = true" aria-label="Buka menu" aria-controls="menu-admin" :aria-expanded="menu.toString()"
                        class="-ml-1 grid size-10 place-items-center rounded-lg text-teks hover:bg-latar focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus lg:hidden">
                    <x-icon nama="menu" />
                </button>
                <h1 class="min-w-0 truncate text-base font-semibold sm:text-lg">@yield('judul', 'Dasbor')</h1>

                <div class="ml-auto flex items-center gap-2">
                    <span class="hidden text-sm text-teks-lemah md:inline">{{ now('Asia/Jakarta')->locale('id')->translatedFormat('l, d F Y') }}</span>
                    <button type="button"
                            x-data="{ gelap: document.documentElement.classList.contains('dark') }"
                            @click="gelap = !gelap; document.documentElement.classList.toggle('dark', gelap); try { localStorage.tema = gelap ? 'gelap' : 'terang' } catch (e) {}"
                            :aria-label="gelap ? 'Ubah ke mode terang' : 'Ubah ke mode gelap'"
                            class="grid size-10 place-items-center rounded-lg text-teks-lemah hover:bg-latar hover:text-teks focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus">
                        <x-icon nama="moon" x-show="!gelap" />
                        <x-icon nama="sun" x-show="gelap" x-cloak />
                    </button>
                </div>
            </header>

            <main id="konten" class="mx-auto w-full max-w-[1400px] flex-1 px-4 py-5 sm:py-6 lg:px-8 lg:py-8">
                @include('admin.partials.pesan')
                @yield('konten')
            </main>
        </div>
    </div>
</body>
</html>
