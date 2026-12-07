@if (session('ok') || session('err') || $errors->any())
    <x-container class="pt-5">
        <div class="space-y-3">
            @if (session('ok'))
                <div role="status" class="catatan catatan-sukses font-semibold">
                    <x-icon nama="check" ukuran="size-5 mt-0.5 shrink-0" /> <span>{{ session('ok') }}</span>
                </div>
            @endif
            @if (session('err'))
                <div role="alert" class="catatan catatan-bahaya font-semibold">
                    <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" /> <span>{{ session('err') }}</span>
                </div>
            @endif
            @if ($errors->any())
                <div role="alert" class="catatan catatan-bahaya">
                    <x-icon nama="alert" ukuran="size-5 mt-0.5 shrink-0" />
                    <div>
                        <p class="font-bold">Periksa kembali isian berikut:</p>
                        <ul class="mt-1 list-disc space-y-0.5 pl-5">
                            @foreach ($errors->all() as $pesan)
                                <li>{{ $pesan }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif
        </div>
    </x-container>
@endif
