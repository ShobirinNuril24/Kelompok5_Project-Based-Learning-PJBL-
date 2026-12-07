@props(['kategori' => '', 'latar' => false])

{{-- Ilustrasi kategori (R3.1, 7 Des 2026). Gambar generik per kategori, BUKAN foto produk: selalu ditampilkan bersama
     label "Ilustrasi" atau teks "foto belum tersedia" oleh pemakainya. Dipilih dari nama kategori (tanpa data baru),
     sama seperti x-ikon-kategori. Warna tetap dari palet merek supaya seragam di tema terang dan gelap. --}}
@php
    $k = mb_strtolower($kategori);
    $jenis = match (true) {
        str_contains($k, 'beras') => 'beras',
        str_contains($k, 'mie'), str_contains($k, 'bihun') => 'mie',
        str_contains($k, 'tepung'), str_contains($k, 'kue') => 'tepung',
        str_contains($k, 'minyak') => 'minyak',
        str_contains($k, 'gula'), str_contains($k, 'garam') => 'gula',
        str_contains($k, 'bumbu') => 'bumbu',
        default => 'lain',
    };
    // R3.3: id unik per gambar. Gradien/mask yang dirujuk lintas SVG gagal tampil bila SVG pertama tersembunyi (display:none).
    $u = 'il'.\Illuminate\Support\Str::lower(\Illuminate\Support\Str::random(8));
    // Warna "panggung" bundar per jenis (dipakai kartu dan detail produk bila latar = true)
    $warnaLatar = [
        'beras' => '#FBE6A6', 'minyak' => '#D5EBDC', 'tepung' => '#F7DEDC', 'gula' => '#D8E9F3',
        'mie' => '#FFE1C2', 'bumbu' => '#EADFF0', 'lain' => '#EDE4D0',
    ][$jenis];
@endphp

<svg viewBox="0 0 120 120" fill="none" aria-hidden="true" focusable="false" data-jenis="{{ $jenis }}" {{ $attributes }}>
    {{-- R3.3: cahaya studio. Gradien terang (kiri atas) ke bayangan (kanan bawah) ditempel hanya pada bentuk produk
         lewat mask dari salinan bentuk yang diputihkan; bayangan lantai diburamkan. --}}
    <defs>
        <linearGradient id="{{ $u }}-c" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="#fff" stop-opacity=".5"/>
            <stop offset=".42" stop-color="#fff" stop-opacity="0"/>
            <stop offset=".62" stop-color="#000" stop-opacity="0"/>
            <stop offset="1" stop-color="#000" stop-opacity=".3"/>
        </linearGradient>
        <filter id="{{ $u }}-p" color-interpolation-filters="sRGB"><feColorMatrix values="0 0 0 0 1  0 0 0 0 1  0 0 0 0 1  0 0 0 1 0"/></filter>
        <mask id="{{ $u }}-m" maskUnits="userSpaceOnUse" x="0" y="0" width="120" height="120"><use href="#{{ $u }}-isi" filter="url(#{{ $u }}-p)"/></mask>
        <filter id="{{ $u }}-b" x="-30%" y="-100%" width="160%" height="300%"><feGaussianBlur stdDeviation="2.4"/></filter>
        @if ($latar)
            <radialGradient id="{{ $u }}-l" cx=".38" cy=".3" r=".75">
                <stop offset="0" stop-color="#fff" stop-opacity=".75"/>
                <stop offset=".55" stop-color="#fff" stop-opacity="0"/>
            </radialGradient>
        @endif
    </defs>
    @if ($latar)
        <circle cx="60" cy="58" r="52" fill="{{ $warnaLatar }}"/>
        <circle cx="60" cy="58" r="52" fill="url(#{{ $u }}-l)"/>
    @endif
    <g id="{{ $u }}-isi">
    @switch($jenis)
        @case('beras')
            <ellipse cx="60" cy="104" rx="36" ry="6" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <path d="M30 44c-3 20-3 38 0 56 20 6 40 6 60 0 3-18 3-36 0-56-20-5-40-5-60 0z" fill="#EADFC6"/>
            <path d="M30 44c20-5 40-5 60 0l-5-10c-17-5-33-5-50 0z" fill="#D9C8A0"/>
            <path d="M47 34c9-3 17-3 26 0l-3-9c-7-2-13-2-20 0z" fill="#C9B482"/>
            <rect x="45" y="31" width="30" height="5" rx="2.5" fill="#7D2929"/>
            <rect x="40" y="56" width="40" height="30" rx="7" fill="#174D35"/>
            <g fill="#F5C542">
                <ellipse cx="53" cy="72" rx="3" ry="5.5" transform="rotate(-22 53 72)"/>
                <ellipse cx="60" cy="69" rx="3" ry="5.5"/>
                <ellipse cx="67" cy="72" rx="3" ry="5.5" transform="rotate(22 67 72)"/>
            </g>
            <path d="M37 52c-1 14-1 28 1 42" stroke="#fff" stroke-opacity=".55" stroke-width="3" stroke-linecap="round"/>
            <g fill="#FFFDF6" stroke="#C9B482" stroke-width=".9">
                <ellipse cx="94" cy="101" rx="2.2" ry="3.5" transform="rotate(30 94 101)"/>
                <ellipse cx="100" cy="103" rx="2.2" ry="3.5" transform="rotate(-25 100 103)"/>
                <ellipse cx="88" cy="104" rx="2.2" ry="3.5" transform="rotate(75 88 104)"/>
            </g>
            @break
        @case('minyak')
            <ellipse cx="60" cy="106" rx="26" ry="5" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <rect x="50" y="13" width="20" height="11" rx="3" fill="#174D35"/>
            <path d="M52 24h16v8c0 4 12 8 12 18v50c0 4-3 7-7 7H47c-4 0-7-3-7-7V50c0-10 12-14 12-18z" fill="#F5C542"/>
            <path d="M52 24h16v8c0 4 12 8 12 18v4H40v-4c0-10 12-14 12-18z" fill="#FBE6A8"/>
            <rect x="40" y="60" width="40" height="28" fill="#FFFDF6"/>
            <path d="M61 64c-7 4-9 11-7 17 7-1 11-7 11-13 0-2-1-3-4-4z" fill="#319653"/>
            <path d="M57 83c1-6 3-10 6-13" stroke="#174D35" stroke-width="1.6" stroke-linecap="round"/>
            <path d="M46 50v46" stroke="#fff" stroke-opacity=".6" stroke-width="3.5" stroke-linecap="round"/>
            @break
        @case('tepung')
            <ellipse cx="60" cy="106" rx="36" ry="6" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <path d="M33 38h54l4 64H29z" fill="#FFFDF6" stroke="#DCD2BC" stroke-width="1.5"/>
            <path d="M33 38l6-13h42l6 13z" fill="#EFE7D6" stroke="#DCD2BC" stroke-width="1.5" stroke-linejoin="round"/>
            <path d="M39 25l4-7h34l4 7z" fill="#E2D8C3"/>
            <circle cx="60" cy="70" r="18" fill="#7D2929"/>
            <path d="M60 83V58" stroke="#F5C542" stroke-width="2.2" stroke-linecap="round"/>
            <g fill="#F5C542">
                <ellipse cx="55.5" cy="63" rx="2.6" ry="4.4" transform="rotate(-32 55.5 63)"/>
                <ellipse cx="64.5" cy="63" rx="2.6" ry="4.4" transform="rotate(32 64.5 63)"/>
                <ellipse cx="55.5" cy="71" rx="2.6" ry="4.4" transform="rotate(-32 55.5 71)"/>
                <ellipse cx="64.5" cy="71" rx="2.6" ry="4.4" transform="rotate(32 64.5 71)"/>
            </g>
            <path d="M38 46l-2 50" stroke="#EFE7D6" stroke-width="3" stroke-linecap="round"/>
            <g fill="#FFFDF6" stroke="#DCD2BC" stroke-width="1">
                <circle cx="96" cy="99" r="5"/><circle cx="103" cy="95" r="3.5"/><circle cx="104" cy="103" r="3"/>
            </g>
            @break
        @case('gula')
            <ellipse cx="60" cy="104" rx="40" ry="6" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <rect x="24" y="40" width="36" height="60" rx="11" fill="#FFFDF6" stroke="#D8D2C4" stroke-width="1.5"/>
            <rect x="28" y="56" width="28" height="40" rx="8" fill="#F3E9D2"/>
            <rect x="22" y="31" width="40" height="12" rx="4.5" fill="#174D35"/>
            <rect x="32" y="64" width="20" height="10" rx="3" fill="#F5C542"/>
            <rect x="62" y="56" width="34" height="44" rx="10" fill="#FFFDF6" stroke="#D8D2C4" stroke-width="1.5"/>
            <rect x="66" y="68" width="26" height="28" rx="7" fill="#EAF0F1"/>
            <rect x="60" y="47" width="38" height="11" rx="4.5" fill="#7D2929"/>
            <rect x="69" y="75" width="20" height="9" rx="3" fill="#F5C542"/>
            <path d="M30 48v44M68 64v28" stroke="#fff" stroke-opacity=".8" stroke-width="2.5" stroke-linecap="round"/>
            @break
        @case('mie')
            <ellipse cx="60" cy="104" rx="38" ry="6" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <path d="M51 22l30 22M57 17l30 22" stroke="#7D2929" stroke-width="3.5" stroke-linecap="round"/>
            <path d="M57 60c-2-11 2-19 0-28M64 60c2-11-2-19 0-28" stroke="#F5C542" stroke-width="3.2" stroke-linecap="round"/>
            <path d="M22 60h76c0 23-17 40-38 40S22 83 22 60z" fill="#174D35"/>
            <ellipse cx="60" cy="60" rx="38" ry="7.5" fill="#0F3A27"/>
            <ellipse cx="60" cy="59" rx="33" ry="5" fill="#F5C542"/>
            <path d="M36 58c4-4 8 4 12 0s8 4 12 0 8 4 12 0 8 4 10 0" stroke="#D99B1C" stroke-width="2" stroke-linecap="round"/>
            <path d="M30 76h60" stroke="#F5C542" stroke-width="3" stroke-linecap="round" opacity=".85"/>
            @break
        @case('bumbu')
            <ellipse cx="60" cy="104" rx="38" ry="6" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <path d="M47 46c-15 6-20 27-9 40 7 8 23 8 30 0 11-13 6-34-9-40-4-2-8-2-12 0z" fill="#9C3B4A"/>
            <path d="M53 46c0-9 3-16 7-20" stroke="#319653" stroke-width="3.2" stroke-linecap="round"/>
            <path d="M51 52c-7 10-7 26 0 36M59 52c5 10 5 26 0 36" stroke="#7A2A38" stroke-width="1.6"/>
            <path d="M42 60c-3 7-3 15 0 21" stroke="#fff" stroke-opacity=".45" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M79 64c-10 4-13 18-6 26 5 5 15 5 20 0 7-8 4-22-6-26-3-1-5-1-8 0z" fill="#B34A5A"/>
            <path d="M83 64c0-6 2-11 5-14" stroke="#319653" stroke-width="2.6" stroke-linecap="round"/>
            <path d="M83 69c-4 7-4 17 0 23" stroke="#7A2A38" stroke-width="1.4"/>
            <path d="M18 98c8-9 18-11 22-9-2 7-10 13-22 9z" fill="#319653"/>
            @break
        @default
            <ellipse cx="60" cy="104" rx="36" ry="6" fill="#1F2420" opacity=".26" filter="url(#{{ $u }}-b)"/>
            <path d="M28 46l32-13 32 13v42l-32 15-32-15z" fill="#E9DCC0"/>
            <path d="M28 46l32-13 32 13-32 13z" fill="#F3EAD7"/>
            <path d="M60 59v44l32-15V46z" fill="#D9C8A0"/>
            <path d="M43 40l32 13" stroke="#174D35" stroke-width="5"/>
    @endswitch
    </g>
    <rect width="120" height="120" fill="url(#{{ $u }}-c)" mask="url(#{{ $u }}-m)"/>
</svg>
