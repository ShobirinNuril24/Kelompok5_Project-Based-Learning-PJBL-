{{-- Halaman error mandiri: tanpa query database dan tanpa Vite, agar tetap tampil saat aplikasi bermasalah.
     Font judul memakai Didone bawaan sistem lalu Georgia (font proyek tidak dipakai di sini karena berkas aset bisa saja yang bermasalah). --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('kode') · @yield('judul') — Toko Sepuluh</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #FBF7EE; color: #1F2420;
               border-top: 10px solid #174D35; box-sizing: border-box;
               font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        main { max-width: 30rem; padding: 2.5rem 1.5rem 3rem; text-align: center; }
        .segel { width: 4.5rem; height: 4.5rem; }
        .kode { font-family: 'Bodoni Moda', 'Bodoni 72', 'Bodoni MT', Didot, Georgia, 'Times New Roman', serif; font-weight: 700;
                font-size: 7.5rem; line-height: 1; color: #174D35; margin: 1rem 0 0; letter-spacing: -.02em; }
        .garis { display: block; width: 4.5rem; height: 4px; background: #F5C542; margin: 1.25rem auto 1.5rem; }
        h1 { font-family: 'Bodoni Moda', 'Bodoni 72', 'Bodoni MT', Didot, Georgia, 'Times New Roman', serif; font-weight: 700;
             font-size: 2rem; line-height: 1.15; margin: 0 0 .75rem; }
        p { color: #4F564E; font-size: 1.0625rem; line-height: 1.65; margin: 0 0 2rem; }
        a.kembali { display: inline-flex; align-items: center; justify-content: center; background: #174D35; color: #FFFFFF; font-weight: 700;
            text-decoration: none; padding: .75rem 1.5rem; border-radius: 6px; min-height: 48px; box-sizing: border-box; }
        a.kembali:hover { background: #0F3A27; }
        a.kembali:focus-visible { outline: 3px solid #F5C542; outline-offset: 3px; }
    </style>
</head>
<body>
<main>
    <img class="segel" src="{{ asset('images/logo-toko-10.png') }}" alt="" width="72" height="72">
    <p class="kode" style="margin-bottom: 0">@yield('kode')</p>
    <span class="garis" aria-hidden="true"></span>
    <h1>@yield('judul')</h1>
    <p>@yield('pesan')</p>
    <a class="kembali" href="{{ url('/') }}">Kembali ke beranda</a>
</main>
</body>
</html>
