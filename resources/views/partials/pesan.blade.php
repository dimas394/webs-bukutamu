@if (session('sukses'))
    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3.5 text-sm text-emerald-800 shadow-sm" role="status">
        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
        <p class="flex-1">{{ session('sukses') }}</p>
    </div>
@endif

@if (session('info'))
    <div class="mb-6 flex items-start gap-3 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3.5 text-sm text-sky-800 shadow-sm" role="status">
        <x-icon name="clock" class="mt-0.5 h-5 w-5 shrink-0 text-sky-600" />
        <p class="flex-1">{{ session('info') }}</p>
    </div>
@endif
