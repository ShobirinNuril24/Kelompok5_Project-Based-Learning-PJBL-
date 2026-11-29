@props(['label', 'nilai', 'ket' => null, 'href' => null])

<div {{ $attributes->merge(['class' => 'group relative rounded-xl border border-garis bg-kartu p-4 shadow-[0_1px_2px_rgba(16,24,16,0.04)] transition hover:border-teks-lemah/40 sm:p-5']) }}>
    <p class="text-sm font-medium text-teks-lemah">{{ $label }}</p>
    <p class="mt-1.5 text-2xl font-semibold tracking-tight text-teks tabular-nums sm:text-[28px]">{{ $nilai }}</p>
    @if ($ket)
        <p class="mt-1 text-xs text-teks-lemah">{{ $ket }}</p>
    @endif
    @if ($href)
        <a href="{{ $href }}" class="absolute inset-0 rounded-xl focus:outline-none focus-visible:ring-2 focus-visible:ring-fokus" aria-label="Lihat {{ $label }}"></a>
    @endif
</div>
