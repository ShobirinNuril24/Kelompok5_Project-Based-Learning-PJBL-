<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login Admin — Toko Sepuluh</title>
    <script>
        try {
            if (localStorage.tema === 'gelap' || (!localStorage.tema && matchMedia('(prefers-color-scheme: dark)').matches)) {
                document.documentElement.classList.add('dark');
            }
        } catch (e) {}
    </script>
    {{-- Font dimuat dari proyek lewat app.css, tanpa Google Fonts (R1) --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="admin-ui flex min-h-screen items-center justify-center bg-latar px-4 py-10 text-teks">
    <main class="w-full max-w-sm">
        <div class="flex items-center justify-center gap-3">
            <img src="{{ asset('images/logo-toko-10.png') }}" alt="Logo Toko Sepuluh" class="size-12 rounded-xl">
            <div class="leading-tight">
                <p class="text-lg font-semibold">Toko Sepuluh</p>
                <p class="text-sm text-teks-lemah">Panel Admin</p>
            </div>
        </div>

        <form method="POST" action="{{ route('login.store') }}" x-data="{ lihat: false }"
              class="mt-6 rounded-xl border border-garis bg-kartu p-6 shadow-[0_1px_3px_rgba(16,24,16,0.06)]">
            @csrf
            <h1 class="text-lg font-semibold">Login Admin Toko 10</h1>
            <p class="mt-1 text-sm text-teks-lemah">Khusus pemilik dan pengelola toko.</p>

            @error('login')
                <p role="alert" class="mt-4 rounded-lg border border-bahaya/30 bg-bahaya-lembut px-3 py-2 text-sm text-bahaya">{{ $message }}</p>
            @enderror
            @error('password')
                <p role="alert" class="mt-4 rounded-lg border border-bahaya/30 bg-bahaya-lembut px-3 py-2 text-sm text-bahaya">{{ $message }}</p>
            @enderror

            <label for="login" class="admin-label mt-5">Email atau username</label>
            <input id="login" type="text" name="login" value="{{ old('login') }}" required autofocus autocomplete="username" class="admin-input">

            <label for="password" class="admin-label mt-4">Password</label>
            <div class="relative">
                <input id="password" :type="lihat ? 'text' : 'password'" type="password" name="password" required autocomplete="current-password" class="admin-input pr-28">
                <button type="button" @click="lihat = !lihat" x-text="lihat ? 'Sembunyikan' : 'Lihat'" :aria-pressed="lihat.toString()"
                        class="absolute inset-y-0 right-1 my-1 rounded-md px-3 text-xs font-semibold text-teks-lemah hover:bg-latar hover:text-teks focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus">Lihat</button>
            </div>

            <label class="mt-4 flex items-center gap-2 text-sm">
                <input type="checkbox" name="ingat_saya" class="admin-cek"> Ingat saya
            </label>

            {{-- CAPTCHA penjumlahan: soal dibuat di server, jawabannya hanya ada di session (LoginController). --}}
            <label for="captcha" class="admin-label mt-5">Berapa hasil {{ $soalCaptcha }}?</label>
            <p id="captcha-bantuan" class="admin-bantuan mt-0 mb-2">Ketik hasil penjumlahan dengan angka.</p>
            <input id="captcha" type="text" name="captcha" required inputmode="numeric" pattern="[0-9]*" maxlength="2"
                   autocomplete="off" class="admin-input w-28 text-lg"
                   aria-describedby="captcha-bantuan{{ $errors->has('captcha') ? ' captcha-galat' : '' }}"
                   @error('captcha') aria-invalid="true" @enderror>
            @error('captcha')
                <p id="captcha-galat" role="alert" class="admin-galat font-medium">{{ $message }}</p>
            @enderror

            <x-button type="submit" class="mt-5 w-full">Login</x-button>
        </form>
    </main>
</body>
</html>
