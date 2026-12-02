@extends('layouts.publik')

@section('title', 'Buku Tamu Digital')

@section('content')
    <header class="sticky top-0 z-30 border-b border-slate-200/80 bg-white/80 backdrop-blur">
        <div class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/25">
                    <x-icon name="clipboard" class="h-5 w-5" />
                </span>
                <span>
                    <span class="block text-sm font-bold leading-tight text-slate-900">Buku Tamu</span>
                    <span class="block text-xs text-slate-500">Guest Book Digital</span>
                </span>
            </a>

            @auth
                <a
                    href="{{ route('admin.dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-indigo-600/20 transition hover:bg-indigo-700"
                >
                    Buka Dashboard
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-indigo-300 hover:text-indigo-700"
                >
                    <x-icon name="login" class="h-4 w-4" />
                    Masuk Admin
                </a>
            @endauth
        </div>
    </header>

    <section class="relative overflow-hidden">
        <div class="pointer-events-none absolute -left-32 top-10 h-96 w-96 rounded-full bg-indigo-200/40 blur-3xl"></div>
        <div class="pointer-events-none absolute -right-24 top-48 h-80 w-80 rounded-full bg-emerald-200/40 blur-3xl"></div>

        <div class="relative mx-auto grid max-w-6xl items-center gap-14 px-4 pb-20 pt-14 sm:px-6 lg:grid-cols-2 lg:pb-28 lg:pt-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-indigo-200 bg-indigo-50 px-3.5 py-1.5 text-xs font-semibold text-indigo-700">
                    <x-icon name="sparkles" class="h-4 w-4" />
                    Pencatatan tamu yang lebih modern
                </span>

                <h1 class="mt-6 text-4xl font-bold leading-tight tracking-tight text-slate-900 sm:text-5xl">
                    Catat setiap kunjungan dengan
                    <span class="bg-gradient-to-r from-indigo-600 to-emerald-500 bg-clip-text text-transparent">rapi dan profesional.</span>
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-slate-600">
                    Kelola data tamu dalam satu tempat. Mulai dari nama, kontak, instansi, keperluan, hingga siapa yang ingin ditemui — semuanya tercatat aman dan mudah dicari kembali.
                </p>

                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a
                        href="{{ route('login') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700"
                    >
                        <x-icon name="login" class="h-4 w-4" />
                        Masuk sebagai Admin
                    </a>
                    <a
                        href="#fitur"
                        class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-300 bg-white px-6 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-slate-400"
                    >
                        Lihat Fitur
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <dl class="mt-10 grid max-w-md grid-cols-2 gap-4">
                    <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm">
                        <dt class="text-xs font-medium text-slate-500">Total tamu tercatat</dt>
                        <dd class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($totalTamu, 0, ',', '.') }}</dd>
                    </div>
                    <div class="rounded-2xl border border-slate-200 bg-white/80 p-4 shadow-sm">
                        <dt class="text-xs font-medium text-slate-500">Kunjungan hari ini</dt>
                        <dd class="mt-1 text-2xl font-bold text-slate-900">{{ number_format($tamuHariIni, 0, ',', '.') }}</dd>
                    </div>
                </dl>
            </div>

            <div class="relative mx-auto w-full max-w-md" aria-hidden="true">
                <div class="absolute -right-4 -top-4 h-24 w-24 rounded-3xl bg-emerald-400/20 blur-xl"></div>
                <div class="absolute -bottom-6 -left-6 h-32 w-32 rounded-full bg-indigo-400/20 blur-2xl"></div>

                <div class="relative rounded-3xl border border-white/60 bg-white/90 p-6 shadow-2xl shadow-slate-300/50 backdrop-blur">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-xs font-medium text-slate-500">Kunjungan hari ini</p>
                            <p class="mt-1 text-lg font-bold text-slate-900">Daftar Tamu</p>
                        </div>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                            <x-icon name="users" class="h-5 w-5" />
                        </span>
                    </div>

                    <div class="mt-5 flex items-center gap-2 rounded-xl border border-slate-200 bg-slate-50 px-3 py-2.5">
                        <x-icon name="search" class="h-4 w-4 text-slate-400" />
                        <span class="text-xs text-slate-400">Cari nama, instansi, atau keperluan...</span>
                    </div>

                    <div class="mt-4 space-y-3">
                        <div class="flex items-center gap-3 rounded-2xl border border-slate-100 p-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-bold text-indigo-700">AR</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-800">Ayu Ramadhani</p>
                                <p class="truncate text-xs text-slate-500">Dinas Pendidikan</p>
                            </div>
                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Di tempat</span>
                        </div>

                        <div class="flex items-center gap-3 rounded-2xl border border-slate-100 p-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-amber-100 text-sm font-bold text-amber-700">BP</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-800">Bima Pratama</p>
                                <p class="truncate text-xs text-slate-500">PT Maju Bersama</p>
                            </div>
                            <span class="rounded-full bg-emerald-100 px-2.5 py-1 text-[10px] font-semibold text-emerald-700">Di tempat</span>
                        </div>

                        <div class="flex items-center gap-3 rounded-2xl border border-slate-100 p-3">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-emerald-100 text-sm font-bold text-emerald-700">SN</span>
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-slate-800">Sinta Nurhaliza</p>
                                <p class="truncate text-xs text-slate-500">Universitas Nusantara</p>
                            </div>
                            <span class="rounded-full bg-slate-100 px-2.5 py-1 text-[10px] font-semibold text-slate-600">Pulang</span>
                        </div>
                    </div>

                    <div class="mt-5 flex items-center justify-between rounded-2xl bg-slate-900 px-4 py-3 text-white">
                        <div class="flex items-center gap-2 text-xs font-medium">
                            <x-icon name="shield" class="h-4 w-4 text-emerald-400" />
                            Data aman & terpusat
                        </div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-400">Admin only</span>
                    </div>
                </div>

                <div class="absolute -right-3 bottom-16 hidden rounded-2xl border border-slate-100 bg-white px-4 py-3 shadow-xl sm:block">
                    <div class="flex items-center gap-2">
                        <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100 text-emerald-600">
                            <x-icon name="check" class="h-4 w-4" />
                        </span>
                        <div>
                            <p class="text-[10px] font-medium text-slate-500">Kepulangan</p>
                            <p class="text-xs font-bold text-slate-800">Tercatat otomatis</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="fitur" class="border-y border-slate-200 bg-white py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="mx-auto max-w-2xl text-center">
                <p class="text-xs font-semibold uppercase tracking-widest text-indigo-600">Fitur utama</p>
                <h2 class="mt-3 text-3xl font-bold tracking-tight text-slate-900">Semua kebutuhan pencatatan tamu dalam satu aplikasi</h2>
                <p class="mt-4 text-sm leading-relaxed text-slate-600">
                    Dirancang sederhana agar resepsionis atau admin bisa bekerja cepat, tanpa mengorbankan kerapian data.
                </p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-3">
                <article class="rounded-3xl border border-slate-200 bg-slate-50/60 p-6 transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/70">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-indigo-600 text-white shadow-lg shadow-indigo-600/20">
                        <x-icon name="users" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-base font-bold text-slate-900">Data tamu terpusat</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Nama, email, nomor telepon, instansi, keperluan, dan orang yang ditemui tersimpan dalam satu database.
                    </p>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-slate-50/60 p-6 transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/70">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-emerald-600 text-white shadow-lg shadow-emerald-600/20">
                        <x-icon name="shield" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-base font-bold text-slate-900">Akses khusus admin</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Hanya admin yang dapat masuk dan mengelola data. Setiap perubahan tercatat dengan aman.
                    </p>
                </article>

                <article class="rounded-3xl border border-slate-200 bg-slate-50/60 p-6 transition hover:-translate-y-1 hover:shadow-lg hover:shadow-slate-200/70">
                    <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-slate-900 text-white shadow-lg shadow-slate-900/20">
                        <x-icon name="search" class="h-6 w-6" />
                    </span>
                    <h3 class="mt-5 text-base font-bold text-slate-900">Pencarian & laporan</h3>
                    <p class="mt-2 text-sm leading-relaxed text-slate-600">
                        Temukan tamu berdasarkan nama, instansi, atau tanggal, lalu unduh datanya dalam format CSV.
                    </p>
                </article>
            </div>
        </div>
    </section>

    <section class="py-20">
        <div class="mx-auto max-w-6xl px-4 sm:px-6">
            <div class="grid gap-10 rounded-3xl bg-slate-900 p-8 text-white sm:p-12 lg:grid-cols-2 lg:items-center">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-widest text-emerald-400">Alur sederhana</p>
                    <h2 class="mt-3 text-3xl font-bold tracking-tight">Tiga langkah, kunjungan tercatat.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        Admin masuk ke dashboard, menambahkan data tamu, lalu memantau status kunjungan. Selesai.
                    </p>
                </div>

                <ol class="space-y-4">
                    <li class="flex gap-4 rounded-2xl bg-white/5 p-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold">1</span>
                        <div>
                            <p class="text-sm font-semibold">Masuk sebagai admin</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-400">Gunakan akun admin untuk membuka dashboard.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 rounded-2xl bg-white/5 p-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold">2</span>
                        <div>
                            <p class="text-sm font-semibold">Tambahkan data tamu</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-400">Isi identitas, instansi, keperluan, dan siapa yang ingin ditemui.</p>
                        </div>
                    </li>
                    <li class="flex gap-4 rounded-2xl bg-white/5 p-4">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500 text-sm font-bold">3</span>
                        <div>
                            <p class="text-sm font-semibold">Pantau & ekspor</p>
                            <p class="mt-1 text-xs leading-relaxed text-slate-400">Cari riwayat kunjungan, tandai kepulangan, atau unduh laporan CSV.</p>
                        </div>
                    </li>
                </ol>
            </div>
        </div>
    </section>

    <footer class="border-t border-slate-200 bg-white">
        <div class="mx-auto flex max-w-6xl flex-col items-center justify-between gap-3 px-4 py-8 text-sm text-slate-500 sm:flex-row sm:px-6">
            <div class="flex items-center gap-2">
                <span class="flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white">
                    <x-icon name="clipboard" class="h-4 w-4" />
                </span>
                <span class="font-semibold text-slate-700">{{ config('app.name') }}</span>
            </div>
            <p>&copy; {{ now()->year }} Buku Tamu Digital. Semua hak dilindungi.</p>
        </div>
    </footer>
@endsection
