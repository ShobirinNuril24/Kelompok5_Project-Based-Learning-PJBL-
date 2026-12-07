@props(['teks', 'label'])

{{-- Tombol salin untuk data pembayaran (nominal, nomor rekening).
     Peningkatan progresif: tanpa JavaScript atau tanpa Clipboard API (mis. situs http non-lokal) tombol tetap
     tersembunyi, sedangkan teks aslinya tetap terlihat di halaman. Hasil diumumkan lewat role="status". --}}
<span x-data="{ tersalin: false, teks: @js((string) $teks) }" class="mt-3 flex flex-wrap items-center gap-3">
    <x-button varian="garis" ukuran="besar" hidden
              x-init="$el.hidden = ! (window.isSecureContext && navigator.clipboard)"
              @click="navigator.clipboard.writeText(teks).then(() => { tersalin = true; setTimeout(() => tersalin = false, 2500) })">
        <x-icon nama="copy" ukuran="size-5" /> {{ $label }}
    </x-button>
    <span role="status" class="text-[15px] font-bold text-aksen-tulisan" x-text="tersalin ? 'Tersalin' : ''"></span>
</span>
