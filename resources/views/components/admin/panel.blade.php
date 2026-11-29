@props(['judul' => null, 'keterangan' => null, 'rapat' => false])

{{-- Kartu bagian halaman admin: judul + aksi opsional di kanan, isi di bawah. --}}
<section {{ $attributes->merge(['class' => 'overflow-hidden rounded-xl border border-garis bg-kartu shadow-[0_1px_2px_rgba(16,24,16,0.04)]']) }}>
    @if ($judul || isset($aksi))
        <div class="flex flex-wrap items-center justify-between gap-3 border-b border-garis px-5 py-4">
            <div class="min-w-0">
                @if ($judul)<h2 class="text-[15px] font-semibold text-teks">{{ $judul }}</h2>@endif
                @if ($keterangan)<p class="mt-0.5 text-sm text-teks-lemah">{{ $keterangan }}</p>@endif
            </div>
            @isset($aksi)<div class="flex flex-wrap items-center gap-2">{{ $aksi }}</div>@endisset
        </div>
    @endif
    <div @class(['p-5' => ! $rapat])>{{ $slot }}</div>
</section>
