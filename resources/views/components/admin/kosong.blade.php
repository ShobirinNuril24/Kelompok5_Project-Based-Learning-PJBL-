@props(['ikon' => 'box', 'judul', 'pesan' => null])

<div {{ $attributes->merge(['class' => 'px-6 py-12 text-center']) }}>
    <span class="mx-auto grid size-12 place-items-center rounded-full bg-latar text-teks-lemah"><x-icon :nama="$ikon" ukuran="size-6" /></span>
    <p class="mt-3 font-semibold text-teks">{{ $judul }}</p>
    @if ($pesan)<p class="mt-1 text-sm text-teks-lemah">{{ $pesan }}</p>@endif
    {{ $slot }}
</div>
