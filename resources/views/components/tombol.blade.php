@props(['href' => null, 'varian' => 'utama', 'ukuran' => 'normal'])

{{-- Alias <x-button> (R1): nama lama yang masih dipakai halaman pelanggan. Dihapus setelah semua halaman pindah ke <x-button>. --}}
<x-button :href="$href" :varian="$varian" :ukuran="$ukuran" {{ $attributes }}>{{ $slot }}</x-button>
