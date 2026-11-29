{{-- Halaman error mandiri: tanpa query database dan tanpa Vite, agar tetap tampil saat aplikasi bermasalah. --}}
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>@yield('kode') · @yield('judul') — Toko Sepuluh</title>
    <style>
        body { margin: 0; min-height: 100vh; display: grid; place-items: center; background: #FBF7EE; color: #1F2420;
               font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; }
        main { max-width: 28rem; padding: 2rem 1.5rem; text-align: center; }
        .kode { font-size: 3.5rem; font-weight: 700; color: #174D35; margin: 0; font-family: Fraunces, Georgia, serif; }
        h1 { font-size: 1.375rem; margin: .5rem 0; }
        p { color: #5F665E; line-height: 1.6; margin: 0 0 1.5rem; }
        a { display: inline-block; background: #174D35; color: #FFFFFF; font-weight: 700; text-decoration: none;
            padding: .75rem 1.25rem; border-radius: .5rem; min-height: 24px; }
        a:focus-visible { outline: 3px solid #F5C542; outline-offset: 2px; }
    </style>
</head>
<body>
<main>
    <p class="kode">@yield('kode')</p>
    <h1>@yield('judul')</h1>
    <p>@yield('pesan')</p>
    <a href="{{ url('/') }}">Kembali ke beranda</a>
</main>
</body>
</html>
