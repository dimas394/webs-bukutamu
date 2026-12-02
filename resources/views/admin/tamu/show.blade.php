@extends('layouts.admin')

@section('title', 'Detail Tamu')
@section('judul', 'Detail Tamu')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.tamu.index') }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke data tamu
        </a>
    </div>

    <div class="mb-6 flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
        <div class="flex items-center gap-4">
            <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-2xl bg-indigo-600 text-xl font-bold text-white shadow-lg shadow-indigo-600/25">
                {{ strtoupper(substr($tamu->nama, 0, 1)) }}
            </span>
            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-2">
                    <h2 class="truncate text-2xl font-bold tracking-tight text-slate-900">{{ $tamu->nama }}</h2>
                    @if ($tamu->status === 'di_tempat')
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                            Masih di Tempat
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                            <x-icon name="check" class="h-3 w-3" />
                            Sudah Pulang
                        </span>
                    @endif
                </div>
                <p class="mt-1 text-sm text-slate-500">{{ $tamu->instansi }} &middot; bertemu {{ $tamu->bertemu_dengan }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-2">
            @if ($tamu->status === 'di_tempat')
                <form method="POST" action="{{ route('admin.tamu.checkout', $tamu) }}" onsubmit="return confirm('Tandai tamu ini sudah pulang?')">
                    @csrf
                    <button
                        type="submit"
                        class="inline-flex items-center gap-2 rounded-xl border border-emerald-300 bg-white px-4 py-2.5 text-sm font-semibold text-emerald-700 shadow-sm transition hover:bg-emerald-50"
                    >
                        <x-icon name="check-circle" class="h-4 w-4" />
                        Tandai Pulang
                    </button>
                </form>
            @endif

            <a
                href="{{ route('admin.tamu.edit', $tamu) }}"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
            >
                <x-icon name="pencil" class="h-4 w-4" />
                Edit
            </a>

            <form method="POST" action="{{ route('admin.tamu.destroy', $tamu) }}" onsubmit="return confirm('Hapus data tamu ini? Tindakan ini tidak dapat dibatalkan.')">
                @csrf
                @method('DELETE')
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 shadow-sm transition hover:bg-red-50"
                >
                    <x-icon name="trash" class="h-4 w-4" />
                    Hapus
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="border-b border-slate-100 px-5 py-4 sm:px-6">
                <h3 class="text-sm font-bold text-slate-900">Informasi Tamu</h3>
                <p class="mt-0.5 text-xs text-slate-500">Data identitas dan tujuan kunjungan.</p>
            </div>

            <dl class="divide-y divide-slate-100">
                <div class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="mail" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Email</dt>
                        <dd class="mt-0.5 break-words text-sm font-semibold text-slate-800">{{ $tamu->email ?: '-' }}</dd>
                    </div>
                </div>

                <div class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="phone" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Nomor Telepon</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $tamu->telepon }}</dd>
                    </div>
                </div>

                <div class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="building" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Instansi / Asal</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $tamu->instansi }}</dd>
                    </div>
                </div>

                <div class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="target" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0">
                        <dt class="text-xs font-medium text-slate-500">Ingin Bertemu Dengan</dt>
                        <dd class="mt-0.5 text-sm font-semibold text-slate-800">{{ $tamu->bertemu_dengan }}</dd>
                    </div>
                </div>

                <div class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="clipboard" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <dt class="text-xs font-medium text-slate-500">Keperluan</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-800">{{ $tamu->keperluan }}</dd>
                    </div>
                </div>

                <div class="flex gap-4 px-5 py-4 sm:px-6">
                    <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-lg bg-slate-100 text-slate-500">
                        <x-icon name="pencil" class="h-4 w-4" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <dt class="text-xs font-medium text-slate-500">Catatan Tambahan</dt>
                        <dd class="mt-1 whitespace-pre-line text-sm leading-relaxed text-slate-800">{{ $tamu->catatan ?: '-' }}</dd>
                    </div>
                </div>
            </dl>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="border-b border-slate-100 px-5 py-4">
                <h3 class="text-sm font-bold text-slate-900">Detail Kunjungan</h3>
                <p class="mt-0.5 text-xs text-slate-500">Waktu dan status kunjungan tamu.</p>
            </div>

            <dl class="space-y-4 p-5">
                <div>
                    <dt class="text-xs font-medium text-slate-500">Tanggal Kunjungan</dt>
                    <dd class="mt-1 flex items-center gap-2 text-sm font-semibold text-slate-800">
                        <x-icon name="calendar" class="h-4 w-4 text-indigo-500" />
                        {{ $tamu->tanggal_kunjungan->locale('id')->translatedFormat('l, j F Y') }}
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Waktu Dicatat</dt>
                    <dd class="mt-1 flex items-center gap-2 text-sm font-semibold text-slate-800">
                        <x-icon name="clock" class="h-4 w-4 text-indigo-500" />
                        {{ $tamu->created_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                    </dd>
                </div>

                <div>
                    <dt class="text-xs font-medium text-slate-500">Status</dt>
                    <dd class="mt-1">
                        @if ($tamu->status === 'di_tempat')
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                Masih di Tempat
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                                <x-icon name="check" class="h-3 w-3" />
                                Sudah Pulang
                            </span>
                        @endif
                    </dd>
                </div>

                @if ($tamu->check_out_at)
                    <div>
                        <dt class="text-xs font-medium text-slate-500">Waktu Pulang</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">
                            {{ $tamu->check_out_at->locale('id')->translatedFormat('d F Y, H:i') }} WIB
                        </dd>
                    </div>

                    <div>
                        <dt class="text-xs font-medium text-slate-500">Durasi Kunjungan</dt>
                        <dd class="mt-1 text-sm font-semibold text-slate-800">{{ $tamu->durasi }}</dd>
                    </div>
                @endif
            </dl>

            @if ($tamu->status === 'di_tempat')
                <div class="border-t border-slate-100 p-5">
                    <form method="POST" action="{{ route('admin.tamu.checkout', $tamu) }}" onsubmit="return confirm('Tandai tamu ini sudah pulang?')">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-emerald-600/20 transition hover:bg-emerald-700"
                        >
                            <x-icon name="check-circle" class="h-4 w-4" />
                            Tandai Sudah Pulang
                        </button>
                    </form>
                    <p class="mt-2 text-center text-[11px] text-slate-400">Waktu kepulangan akan dicatat otomatis.</p>
                </div>
            @endif

            <div class="border-t border-slate-100 px-5 py-3 text-[11px] text-slate-400">
                Terakhir diperbarui {{ $tamu->updated_at->locale('id')->diffForHumans() }}.
            </div>
        </section>
    </div>
@endsection
