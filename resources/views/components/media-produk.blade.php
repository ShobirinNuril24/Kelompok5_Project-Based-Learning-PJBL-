@props(['produk', 'besar' => false])

{{-- Media produk (R3.1, R3.3): foto asli di atas "panggung" netral, atau ilustrasi kategori di atas lingkaran warna per jenis (R3.3),
     atau ilustrasi kategori yang SELALU berlabel "Ilustrasi" bila foto belum ada (tidak ada foto palsu).
     Penanda data-tanpa-foto dipakai tes. --}}
<div {{ $attributes->class(['relative overflow-hidden', 'bg-panggung' => $produk->gambar || $besar, 'bg-kartu' => ! $produk->gambar && ! $besar]) }} @unless ($produk->gambar) data-tanpa-foto @endunless>
    @if ($produk->gambar)
        <img src="{{ asset('storage/'.$produk->gambar) }}" alt="{{ $produk->nama_produk }}" loading="lazy"
             class="size-full object-cover transition duration-500 ease-out group-hover:scale-[1.03]">
    @elseif ($besar)
        <div class="grid size-full place-items-center p-6" role="img" aria-label="{{ $produk->nama_produk }}, foto produk belum tersedia. Gambar ilustrasi kategori {{ $produk->category?->nama_kategori }}.">
            <x-ilustrasi-produk :kategori="$produk->category?->nama_kategori ?? ''" :latar="true" class="h-[92%] max-h-[26rem] w-auto drop-shadow-[0_24px_30px_rgb(0_0_0/.12)]" />
        </div>
        <span class="absolute top-3 right-3 rounded-full bg-kartu/90 px-3 py-1 text-sm font-semibold text-teks-lemah sm:top-auto sm:right-4 sm:bottom-4">Ilustrasi · foto menyusul</span>
    @else
        <div class="grid size-full place-items-center p-[5%]" aria-hidden="true">
            <x-ilustrasi-produk :kategori="$produk->category?->nama_kategori ?? ''" :latar="true" class="size-full transition-transform duration-500 ease-out group-hover:scale-[1.06] group-hover:rotate-[-3deg]" />
        </div>
        <span class="absolute right-2.5 bottom-2.5 rounded-full bg-kartu/90 px-2.5 py-0.5 text-sm font-semibold text-teks-lemah" aria-hidden="true">Ilustrasi</span>
    @endif
</div>
