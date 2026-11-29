@props([
    'action',
    'method' => 'POST',
    'judul' => 'Lanjutkan?',
    'pesan' => null,
    'tombol' => 'Ya, lanjutkan',
    'bahaya' => false,
])

{{--
    Form dengan dialog konfirmasi (pengganti confirm() bawaan browser).
    Tekan tombol submit -> dialog terbuka -> "Ya" mengirim form, "Batal"/Esc menutup.
    Tanpa JavaScript, form tetap terkirim langsung (tanpa dialog).
--}}
@php $idDialog = 'konfirmasi-'.\Illuminate\Support\Str::random(8); @endphp

<form method="POST" action="{{ $action }}" x-data
      @submit.prevent="$refs.dialog.showModal()" {{ $attributes }}>
    @csrf
    @if (strtoupper($method) !== 'POST') @method($method) @endif
    {{ $slot }}

    <dialog x-ref="dialog" aria-labelledby="{{ $idDialog }}-judul"
            class="m-auto w-[calc(100%-2rem)] max-w-md rounded-xl border border-garis bg-kartu p-0 text-teks shadow-xl backdrop:bg-black/40">
        <div class="p-5">
            <h2 id="{{ $idDialog }}-judul" class="text-base font-semibold">{{ $judul }}</h2>
            @if ($pesan)<p class="mt-2 text-sm leading-relaxed text-teks-lemah">{{ $pesan }}</p>@endif
        </div>
        <div class="flex flex-col-reverse gap-2 border-t border-garis bg-latar px-5 py-3 sm:flex-row sm:justify-end">
            <x-button varian="garis" @click="$refs.dialog.close()">Batal</x-button>
            @if ($bahaya)
                <button type="button" @click="$refs.dialog.close(); $root.submit()"
                        class="inline-flex items-center justify-center rounded-lg bg-burgundy px-4 py-2.5 text-sm font-bold text-white transition hover:bg-burgundy/90 focus:outline-none focus-visible:ring-2 focus-visible:ring-burgundy focus-visible:ring-offset-2">{{ $tombol }}</button>
            @else
                <x-button @click="$refs.dialog.close(); $root.submit()">{{ $tombol }}</x-button>
            @endif
        </div>
    </dialog>
</form>
