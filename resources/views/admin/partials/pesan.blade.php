@if (session('ok') || session('err') || $errors->any())
    <div class="mb-5 space-y-2">
        @if (session('ok'))
            <div role="status" class="flex items-start gap-3 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-900 dark:border-green-900 dark:bg-green-950/50 dark:text-green-200">
                <x-icon nama="check" ukuran="mt-0.5 size-4 shrink-0" /> <span>{{ session('ok') }}</span>
            </div>
        @endif
        @if (session('err'))
            <div role="alert" class="flex items-start gap-3 rounded-lg border border-bahaya/30 bg-bahaya-lembut px-4 py-3 text-sm font-medium text-bahaya">
                <x-icon nama="alert" ukuran="mt-0.5 size-4 shrink-0" /> <span>{{ session('err') }}</span>
            </div>
        @endif
        @if ($errors->any())
            <div role="alert" class="flex items-start gap-3 rounded-lg border border-bahaya/30 bg-bahaya-lembut px-4 py-3 text-sm text-bahaya">
                <x-icon nama="alert" ukuran="mt-0.5 size-4 shrink-0" />
                <ul class="list-disc space-y-0.5 pl-4">
                    @foreach ($errors->all() as $pesan)
                        <li>{{ $pesan }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </div>
@endif
