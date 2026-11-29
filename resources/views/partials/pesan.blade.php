@if (session('ok') || session('err') || $errors->any())
    <x-container class="pt-5">
        @if (session('ok'))
            <div role="status" class="flex items-start gap-3 rounded-xl border border-hijau-segar/40 bg-aksen-lembut px-4 py-3 font-semibold text-aksen-tulisan">
                <x-icon nama="check" ukuran="size-5 mt-0.5 shrink-0" /> <span>{{ session('ok') }}</span>
            </div>
        @endif
        @if (session('err'))
            <div role="alert" class="flex items-start gap-3 rounded-xl border border-bahaya/30 bg-bahaya-lembut px-4 py-3 font-semibold text-bahaya">
                <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" /> <span>{{ session('err') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="flex items-start gap-3 rounded-xl border border-bahaya/30 bg-bahaya-lembut px-4 py-3 text-bahaya">
                <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" />
                <div>
                    <p class="font-semibold">Periksa kembali isian berikut:</p>
                    <ul class="mt-1 list-disc space-y-0.5 pl-5">
                        @foreach ($errors->all() as $pesan)
                            <li>{{ $pesan }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif
    </x-container>
@endif
