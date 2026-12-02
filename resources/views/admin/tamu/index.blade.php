@extends('layouts.admin')

@section('title', 'Data Tamu')
@section('judul', 'Data Tamu')

@section('content')
    @php($adaFilter = collect($filters)->filter(fn ($nilai) => filled($nilai))->isNotEmpty())

    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h2 class="text-2xl font-bold tracking-tight text-slate-900">Data Tamu</h2>
            <p class="mt-1 text-sm text-slate-500">Kelola seluruh riwayat kunjungan yang tercatat.</p>
        </div>

        <div class="flex flex-wrap gap-2">
            <a
                href="{{ route('admin.tamu.export', $filters) }}"
                class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-emerald-300 hover:text-emerald-700"
            >
                <x-icon name="download" class="h-4 w-4" />
                Export CSV
            </a>
            <a
                href="{{ route('admin.tamu.create') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
            >
                <x-icon name="plus" class="h-4 w-4" />
                Tambah Tamu
            </a>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.tamu.index') }}" class="mb-6 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm sm:p-5">
        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-12">
            <div class="xl:col-span-4">
                <label for="q" class="block text-xs font-semibold text-slate-600">Cari tamu</label>
                <div class="relative mt-1.5">
                    <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                        <x-icon name="search" class="h-4 w-4" />
                    </span>
                    <input
                        id="q"
                        type="search"
                        name="q"
                        value="{{ $filters['q'] ?? '' }}"
                        placeholder="Nama, instansi, keperluan, atau kontak..."
                        class="w-full rounded-xl border border-slate-300 bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                    >
                </div>
            </div>

            <div class="xl:col-span-2">
                <label for="dari" class="block text-xs font-semibold text-slate-600">Dari tanggal</label>
                <input
                    id="dari"
                    type="date"
                    name="dari"
                    value="{{ $filters['dari'] ?? '' }}"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="xl:col-span-2">
                <label for="sampai" class="block text-xs font-semibold text-slate-600">Sampai tanggal</label>
                <input
                    id="sampai"
                    type="date"
                    name="sampai"
                    value="{{ $filters['sampai'] ?? '' }}"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
            </div>

            <div class="xl:col-span-2">
                <label for="status" class="block text-xs font-semibold text-slate-600">Status</label>
                <select
                    id="status"
                    name="status"
                    class="mt-1.5 w-full rounded-xl border border-slate-300 bg-white px-3 py-2.5 text-sm text-slate-900 shadow-sm transition focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/20"
                >
                    <option value="">Semua status</option>
                    <option value="di_tempat" @selected(($filters['status'] ?? '') === 'di_tempat')>Masih di tempat</option>
                    <option value="pulang" @selected(($filters['status'] ?? '') === 'pulang')>Sudah pulang</option>
                </select>
            </div>

            <div class="flex items-end gap-2 xl:col-span-2">
                <button
                    type="submit"
                    class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-slate-900 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-slate-800"
                >
                    <x-icon name="search" class="h-4 w-4" />
                    Cari
                </button>
                @if ($adaFilter)
                    <a
                        href="{{ route('admin.tamu.index') }}"
                        class="inline-flex h-[42px] w-[42px] items-center justify-center rounded-xl border border-slate-300 text-slate-500 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600"
                        title="Reset filter"
                    >
                        <x-icon name="x" class="h-4 w-4" />
                    </a>
                @endif
            </div>
        </div>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
        <div class="flex items-center justify-between border-b border-slate-100 px-5 py-4">
            <div>
                <h3 class="text-sm font-bold text-slate-900">Daftar Tamu</h3>
                <p class="mt-0.5 text-xs text-slate-500">
                    @if ($daftarTamu->total() > 0)
                        Menampilkan {{ $daftarTamu->firstItem() }}&ndash;{{ $daftarTamu->lastItem() }} dari {{ number_format($daftarTamu->total(), 0, ',', '.') }} data
                    @else
                        Belum ada data yang sesuai
                    @endif
                </p>
            </div>
            @if ($adaFilter)
                <span class="hidden rounded-full bg-indigo-50 px-3 py-1 text-[11px] font-semibold text-indigo-700 sm:inline-flex">Filter aktif</span>
            @endif
        </div>

        @if ($daftarTamu->isEmpty())
            <div class="flex flex-col items-center justify-center px-6 py-20 text-center">
                <span class="flex h-16 w-16 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                    <x-icon name="inbox" class="h-8 w-8" />
                </span>
                <p class="mt-4 text-sm font-semibold text-slate-700">
                    {{ $adaFilter ? 'Tidak ada tamu yang cocok dengan filter' : 'Belum ada data tamu' }}
                </p>
                <p class="mt-1 max-w-sm text-xs leading-relaxed text-slate-500">
                    {{ $adaFilter ? 'Coba ubah kata kunci atau rentang tanggal pencarian Anda.' : 'Tambahkan tamu pertama untuk mulai mencatat kunjungan.' }}
                </p>
                @if ($adaFilter)
                    <a
                        href="{{ route('admin.tamu.index') }}"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl border border-slate-300 px-4 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        <x-icon name="x" class="h-3.5 w-3.5" />
                        Reset filter
                    </a>
                @else
                    <a
                        href="{{ route('admin.tamu.create') }}"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white transition hover:bg-indigo-700"
                    >
                        <x-icon name="plus" class="h-3.5 w-3.5" />
                        Tambah Tamu
                    </a>
                @endif
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50/70 text-left text-[11px] font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3">Tamu</th>
                            <th class="px-5 py-3">Kontak</th>
                            <th class="px-5 py-3">Instansi</th>
                            <th class="px-5 py-3">Keperluan</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Status</th>
                            <th class="px-5 py-3 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach ($daftarTamu as $tamu)
                            <tr class="transition hover:bg-slate-50/70">
                                <td class="px-5 py-4">
                                    <div class="flex items-center gap-3">
                                        <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-indigo-50 text-xs font-bold text-indigo-700">
                                            {{ strtoupper(substr($tamu->nama, 0, 1)) }}
                                        </span>
                                        <div class="min-w-0">
                                            <a href="{{ route('admin.tamu.show', $tamu) }}" class="block truncate font-semibold text-slate-800 transition hover:text-indigo-600">
                                                {{ $tamu->nama }}
                                            </a>
                                            <p class="truncate text-xs text-slate-500">{{ $tamu->email ?: 'Tanpa email' }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4 text-slate-600">{{ $tamu->telepon }}</td>
                                <td class="max-w-40 truncate px-5 py-4 text-slate-600" title="{{ $tamu->instansi }}">{{ $tamu->instansi }}</td>
                                <td class="px-5 py-4">
                                    <p class="max-w-56 truncate text-slate-700" title="{{ $tamu->keperluan }}">{{ $tamu->keperluan }}</p>
                                    <p class="mt-0.5 flex items-center gap-1 text-xs text-slate-500">
                                        <x-icon name="target" class="h-3 w-3" />
                                        <span class="max-w-52 truncate">{{ $tamu->bertemu_dengan }}</span>
                                    </p>
                                </td>
                                <td class="whitespace-nowrap px-5 py-4">
                                    <p class="text-slate-700">{{ $tamu->tanggal_kunjungan->locale('id')->translatedFormat('d M Y') }}</p>
                                    <p class="text-xs text-slate-400">{{ $tamu->created_at->format('H:i') }} WIB</p>
                                </td>
                                <td class="px-5 py-4">
                                    @if ($tamu->status === 'di_tempat')
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-emerald-50 px-2.5 py-1 text-[11px] font-semibold text-emerald-700">
                                            <span class="h-1.5 w-1.5 rounded-full bg-emerald-500"></span>
                                            Di tempat
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-full bg-slate-100 px-2.5 py-1 text-[11px] font-semibold text-slate-600">
                                            <x-icon name="check" class="h-3 w-3" />
                                            Pulang
                                        </span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <div class="flex items-center justify-end gap-1">
                                        <a
                                            href="{{ route('admin.tamu.show', $tamu) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-indigo-50 hover:text-indigo-600"
                                            title="Lihat detail"
                                        >
                                            <x-icon name="eye" class="h-4 w-4" />
                                        </a>
                                        <a
                                            href="{{ route('admin.tamu.edit', $tamu) }}"
                                            class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-amber-50 hover:text-amber-600"
                                            title="Edit data"
                                        >
                                            <x-icon name="pencil" class="h-4 w-4" />
                                        </a>
                                        @if ($tamu->status === 'di_tempat')
                                            <form method="POST" action="{{ route('admin.tamu.checkout', $tamu) }}" onsubmit="return confirm('Tandai tamu ini sudah pulang?')">
                                                @csrf
                                                <button
                                                    type="submit"
                                                    class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-emerald-50 hover:text-emerald-600"
                                                    title="Tandai sudah pulang"
                                                >
                                                    <x-icon name="check-circle" class="h-4 w-4" />
                                                </button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('admin.tamu.destroy', $tamu) }}" onsubmit="return confirm('Hapus data tamu ini? Tindakan ini tidak dapat dibatalkan.')">
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-slate-400 transition hover:bg-red-50 hover:text-red-600"
                                                title="Hapus data"
                                            >
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($daftarTamu->hasPages())
                <div class="border-t border-slate-100 px-5 py-4">
                    {{ $daftarTamu->links() }}
                </div>
            @endif
        @endif
    </div>
@endsection
