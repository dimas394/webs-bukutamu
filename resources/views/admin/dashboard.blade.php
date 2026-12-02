@extends('layouts.admin')

@section('title', 'Dashboard')
@section('judul', 'Dashboard')

@section('content')
    <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">{{ $tanggalHariIni->locale('id')->translatedFormat('l, j F Y') }}</p>
            <h2 class="mt-2 text-2xl font-bold tracking-tight text-slate-900 sm:text-3xl">Selamat datang, {{ auth()->user()->name }}</h2>
            <p class="mt-2 text-sm text-slate-500">Berikut ringkasan kunjungan tamu hari ini.</p>
        </div>

        <a
            href="{{ route('admin.tamu.create') }}"
            class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
        >
            <x-icon name="plus" class="h-4 w-4" />
            Tambah Tamu
        </a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Total Tamu</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                    <x-icon name="users" class="h-5 w-5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($totalTamu, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Seluruh data yang tercatat</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Tamu Hari Ini</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                    <x-icon name="calendar" class="h-5 w-5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($tamuHariIni, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Kunjungan pada tanggal ini</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Masih di Tempat</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-emerald-50 text-emerald-600">
                    <x-icon name="clock" class="h-5 w-5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($masihDiTempat, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Belum tercatat pulang</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex items-center justify-between">
                <p class="text-sm font-medium text-slate-500">Bulan Ini</p>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="chart" class="h-5 w-5" />
                </span>
            </div>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ number_format($tamuBulanIni, 0, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">Kunjungan bulan berjalan</p>
        </div>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-3">
        <section class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm lg:col-span-2">
            <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Kunjungan Terbaru</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Enam data tamu yang terakhir ditambahkan.</p>
                </div>
                <a
                    href="{{ route('admin.tamu.index') }}"
                    class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-semibold text-indigo-600 transition hover:bg-indigo-50"
                >
                    Lihat semua
                    <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                </a>
            </div>

            @if ($tamuTerbaru->isEmpty())
                <div class="flex flex-col items-center justify-center px-6 py-16 text-center">
                    <span class="flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                        <x-icon name="inbox" class="h-7 w-7" />
                    </span>
                    <p class="mt-4 text-sm font-semibold text-slate-700">Belum ada data tamu</p>
                    <p class="mt-1 text-xs text-slate-500">Mulai dengan menambahkan tamu pertama Anda.</p>
                    <a
                        href="{{ route('admin.tamu.create') }}"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                    >
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        Tambah Tamu
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100 text-sm">
                        <thead class="bg-slate-50/70 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                            <tr>
                                <th class="px-5 py-3">Tamu</th>
                                <th class="px-5 py-3">Instansi</th>
                                <th class="px-5 py-3">Tanggal</th>
                                <th class="px-5 py-3">Status</th>
                                <th class="px-5 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100">
                            @foreach ($tamuTerbaru as $tamu)
                                <tr class="transition hover:bg-slate-50/70">
                                    <td class="px-5 py-3.5">
                                        <div class="flex items-center gap-3">
                                            <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-700">
                                                {{ strtoupper(substr($tamu->nama, 0, 1)) }}
                                            </span>
                                            <div class="min-w-0">
                                                <p class="truncate text-sm font-semibold text-slate-800">{{ $tamu->nama }}</p>
                                                <p class="truncate text-xs text-slate-500">{{ $tamu->bertemu_dengan }}</p>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="max-w-40 truncate px-5 py-3.5 text-slate-600">{{ $tamu->instansi }}</td>
                                    <td class="whitespace-nowrap px-5 py-3.5 text-slate-600">{{ $tamu->tanggal_kunjungan->locale('id')->translatedFormat('d M Y') }}</td>
                                    <td class="px-5 py-3.5">
                                        @if ($tamu->status === 'di_tempat')
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                                <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                                Di tempat
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                                                <x-icon name="check" class="h-3 w-3" />
                                                Pulang
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-3.5 text-right">
                                        <a
                                            href="{{ route('admin.tamu.show', $tamu) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-indigo-50 hover:text-indigo-600"
                                            title="Lihat detail {{ $tamu->nama }}"
                                        >
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </section>

        <div class="space-y-6">
            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Aksi Cepat</h3>
                <p class="mt-0.5 text-xs text-slate-500">Pintasan yang sering digunakan.</p>

                <div class="mt-4 space-y-2">
                    <a
                        href="{{ route('admin.tamu.create') }}"
                        class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-indigo-50 text-indigo-600">
                            <x-icon name="user-plus" class="h-4 w-4" />
                        </span>
                        Tambah data tamu
                        <x-icon name="arrow-right" class="ml-auto h-4 w-4 text-slate-300" />
                    </a>

                    <a
                        href="{{ route('admin.tamu.index') }}"
                        class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-slate-100 text-slate-600">
                            <x-icon name="users" class="h-4 w-4" />
                        </span>
                        Lihat semua tamu
                        <x-icon name="arrow-right" class="ml-auto h-4 w-4 text-slate-300" />
                    </a>

                    <a
                        href="{{ route('admin.tamu.export') }}"
                        class="flex items-center gap-3 rounded-xl border border-slate-200 px-3.5 py-3 text-sm font-medium text-slate-700 transition hover:border-indigo-200 hover:bg-indigo-50/50 hover:text-indigo-700"
                    >
                        <span class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-50 text-emerald-600">
                            <x-icon name="download" class="h-4 w-4" />
                        </span>
                        Export data CSV
                        <x-icon name="arrow-right" class="ml-auto h-4 w-4 text-slate-300" />
                    </a>
                </div>
            </section>

            <section class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <h3 class="text-sm font-bold text-slate-900">Status Kunjungan</h3>
                <p class="mt-0.5 text-xs text-slate-500">Ringkasan dari seluruh data tamu.</p>

                <dl class="mt-4 space-y-3">
                    <div class="flex items-center justify-between text-sm">
                        <dt class="flex items-center gap-2 text-slate-600">
                            <span class="h-2.5 w-2.5 rounded-full bg-emerald-500"></span>
                            Masih di tempat
                        </dt>
                        <dd class="font-semibold text-slate-900">{{ number_format($masihDiTempat, 0, ',', '.') }}</dd>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <dt class="flex items-center gap-2 text-slate-600">
                            <span class="h-2.5 w-2.5 rounded-full bg-slate-400"></span>
                            Sudah pulang
                        </dt>
                        <dd class="font-semibold text-slate-900">{{ number_format($totalTamu - $masihDiTempat, 0, ',', '.') }}</dd>
                    </div>
                </dl>

                <div class="mt-4 h-2 overflow-hidden rounded-full bg-slate-100">
                    @if ($totalTamu > 0)
                        <div class="h-full rounded-full bg-emerald-500" style="width: {{ round(($masihDiTempat / max($totalTamu, 1)) * 100) }}%"></div>
                    @endif
                </div>
            </section>

            <div class="rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-800 p-5 text-white shadow-lg shadow-indigo-600/20">
                <div class="flex items-center gap-2">
                    <x-icon name="sparkles" class="h-4 w-4 text-emerald-300" />
                    <p class="text-xs font-semibold uppercase tracking-wider text-indigo-100">Tips</p>
                </div>
                <p class="mt-3 text-sm leading-relaxed text-indigo-50">
                    Tandai tamu sudah pulang agar status kunjungan dan durasi waktunya tercatat dengan akurat.
                </p>
            </div>
        </div>
    </div>
@endsection
