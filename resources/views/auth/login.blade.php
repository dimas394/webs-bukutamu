@extends('layouts.publik')

@section('title', 'Masuk Admin')

@section('content')
    <div class="relative flex min-h-screen items-center justify-center overflow-hidden px-4 py-10 sm:px-6">
        <div class="pointer-events-none absolute -left-32 -top-24 h-96 w-96 rounded-full bg-indigo-200/50 blur-3xl"></div>
        <div class="pointer-events-none absolute -bottom-32 -right-24 h-96 w-96 rounded-full bg-emerald-200/50 blur-3xl"></div>

        <div class="relative grid w-full max-w-4xl overflow-hidden rounded-3xl border border-white/60 bg-white shadow-2xl shadow-slate-300/50 lg:grid-cols-2">
            <div class="relative hidden flex-col justify-between overflow-hidden bg-slate-900 p-10 text-white lg:flex">
                <div class="pointer-events-none absolute -right-16 -top-16 h-56 w-56 rounded-full bg-indigo-500/20 blur-2xl"></div>
                <div class="pointer-events-none absolute -bottom-20 -left-16 h-56 w-56 rounded-full bg-emerald-500/20 blur-2xl"></div>

                <div class="relative">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-500 text-white shadow-lg shadow-indigo-500/30">
                            <x-icon name="clipboard" class="h-5 w-5" />
                        </span>
                        <span>
                            <span class="block text-base font-bold leading-tight">Buku Tamu</span>
                            <span class="block text-xs text-slate-400">Guest Book Digital</span>
                        </span>
                    </a>

                    <h2 class="mt-16 text-3xl font-bold leading-tight">Kelola kunjungan dengan lebih mudah.</h2>
                    <p class="mt-4 text-sm leading-relaxed text-slate-300">
                        Satu dashboard untuk mencatat tamu, memantau kunjungan, dan membuat laporan kapan pun dibutuhkan.
                    </p>

                    <ul class="mt-8 space-y-4 text-sm text-slate-300">
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400">
                                <x-icon name="check" class="h-3.5 w-3.5" />
                            </span>
                            Pencatatan tamu yang cepat dan terstruktur.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400">
                                <x-icon name="check" class="h-3.5 w-3.5" />
                            </span>
                            Data hanya dapat diakses oleh admin.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-emerald-500/15 text-emerald-400">
                                <x-icon name="check" class="h-3.5 w-3.5" />
                            </span>
                            Laporan CSV siap diunduh kapan saja.
                        </li>
                    </ul>
                </div>

                <p class="relative mt-12 text-xs text-slate-500">&copy; {{ now()->year }} Buku Tamu Digital</p>
            </div>

            <div class="p-8 sm:p-10">
                <a href="{{ route('home') }}" class="inline-flex items-center gap-2 text-xs font-semibold text-slate-500 transition hover:text-indigo-600">
                    <x-icon name="arrow-left" class="h-4 w-4" />
                    Kembali ke beranda
                </a>

                <div class="mt-8">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600 lg:hidden">
                        <x-icon name="clipboard" class="h-5 w-5" />
                    </span>
                    <h1 class="mt-4 text-2xl font-bold tracking-tight text-slate-900">Masuk ke akun admin</h1>
                    <p class="mt-2 text-sm text-slate-500">Silakan masukkan email dan password untuk melanjutkan.</p>
                </div>

                @if (session('sukses'))
                    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800" role="status">
                        <x-icon name="check-circle" class="mt-0.5 h-5 w-5 shrink-0 text-emerald-600" />
                        <p>{{ session('sukses') }}</p>
                    </div>
                @endif

                <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="mail" class="h-4 w-4" />
                            </span>
                            <input
                                id="email"
                                type="email"
                                name="email"
                                value="{{ old('email') }}"
                                autocomplete="email"
                                autofocus
                                required
                                placeholder="admin@bukutamu.test"
                                class="w-full rounded-xl border bg-white py-2.5 pl-10 pr-4 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('email') border-red-400 focus:border-red-500 focus:ring-red-500/20 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20 @enderror"
                            >
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="block text-sm font-semibold text-slate-700">Password</label>
                        <div class="relative mt-2">
                            <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-3.5 text-slate-400">
                                <x-icon name="shield" class="h-4 w-4" />
                            </span>
                            <input
                                id="password"
                                type="password"
                                name="password"
                                autocomplete="current-password"
                                required
                                placeholder="Masukkan password"
                                class="w-full rounded-xl border bg-white py-2.5 pl-10 pr-12 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2 @error('password') border-red-400 focus:border-red-500 focus:ring-red-500/20 @else border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20 @enderror"
                            >
                            <button
                                type="button"
                                class="absolute inset-y-0 right-0 flex items-center pr-3.5 text-slate-400 transition hover:text-slate-600"
                                data-toggle-password="password"
                                aria-label="Tampilkan password"
                            >
                                <x-icon name="eye" class="h-4 w-4" data-password-show />
                                <x-icon name="eye-off" class="hidden h-4 w-4" data-password-hide />
                            </button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2.5 text-sm text-slate-600">
                        <input
                            type="checkbox"
                            name="remember"
                            value="1"
                            class="h-4 w-4 rounded border-slate-300 text-indigo-600 shadow-sm focus:ring-indigo-500"
                        >
                        Ingat saya di perangkat ini
                    </label>

                    <button
                        type="submit"
                        class="inline-flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-indigo-600/25 transition hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2"
                    >
                        <x-icon name="login" class="h-4 w-4" />
                        Masuk ke Dashboard
                    </button>
                </form>

                <div class="mt-6 rounded-2xl border border-slate-200 bg-slate-50 px-4 py-3">
                    <p class="text-[11px] font-semibold uppercase tracking-wider text-slate-500">Akun demo</p>
                    <p class="mt-1 text-xs text-slate-600">
                        Email: <span class="font-semibold text-slate-800">admin@bukutamu.test</span><br>
                        Password: <span class="font-semibold text-slate-800">password</span>
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
