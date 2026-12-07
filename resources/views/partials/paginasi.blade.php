{{-- Paginasi halaman pelanggan (S7). Dipanggil lewat $produk->links('partials.paginasi').
     Teks berbahasa Indonesia; bawaan Laravel menampilkan "Previous", "Next", dan "Showing ... results". --}}
@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Halaman produk" class="flex flex-col items-center gap-3 border-t-2 border-teks pt-5 sm:flex-row sm:justify-between">
        <p class="text-[15px] text-teks-lemah">
            @if ($paginator->firstItem())
                Menampilkan <b class="tabular-nums text-teks">{{ $paginator->firstItem() }}–{{ $paginator->lastItem() }}</b> dari {{ $paginator->total() }} produk
            @else
                {{ $paginator->count() }} dari {{ $paginator->total() }} produk
            @endif
        </p>

        <ul class="flex flex-wrap items-center justify-center gap-x-1">
            <li>
                @if ($paginator->onFirstPage())
                    <span class="hal hal-mati" aria-disabled="true">Sebelumnya</span>
                @else
                    <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="hal">Sebelumnya</a>
                @endif
            </li>

            @foreach ($elements as $element)
                @if (is_string($element))
                    <li class="hidden sm:block"><span class="hal hal-mati" aria-hidden="true">{{ $element }}</span></li>
                @endif

                @if (is_array($element))
                    @foreach ($element as $page => $url)
                        @if ($page == $paginator->currentPage())
                            <li><span class="hal hal-aktif" aria-current="page" aria-label="Halaman {{ $page }}, halaman ini">{{ $page }}</span></li>
                        @else
                            <li class="hidden sm:block"><a href="{{ $url }}" class="hal tabular-nums" aria-label="Ke halaman {{ $page }}">{{ $page }}</a></li>
                        @endif
                    @endforeach
                @endif
            @endforeach

            <li>
                @if ($paginator->hasMorePages())
                    <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="hal">Berikutnya</a>
                @else
                    <span class="hal hal-mati" aria-disabled="true">Berikutnya</span>
                @endif
            </li>
        </ul>
    </nav>
@endif
