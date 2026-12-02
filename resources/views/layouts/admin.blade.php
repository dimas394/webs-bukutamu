<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>@yield('title', 'Dashboard') &middot; {{ config('app.name') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-slate-100 font-sans text-slate-800 antialiased">
        <div class="min-h-screen lg:flex">
            <div
                id="sidebar-backdrop"
                class="fixed inset-0 z-30 hidden bg-slate-950/50 backdrop-blur-sm lg:hidden"
                data-close-sidebar
            ></div>

            <aside
                id="sidebar"
                class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-slate-900 text-slate-300 transition-transform duration-300 lg:static lg:translate-x-0"
            >
                <div class="flex h-20 items-center gap-3 border-b border-white/10 px-6">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-white shadow-lg shadow-indigo-500/30">
                        <x-icon name="clipboard" class="h-5 w-5" />
                    </span>
                    <div>
                        <p class="text-sm font-semibold tracking-wide text-white">Buku Tamu</p>
                        <p class="text-xs text-slate-400">Guest Book Digital</p>
                    </div>
                    <button
                        type="button"
                        class="ml-auto inline-flex h-9 w-9 items-center justify-center rounded-lg text-slate-400 transition hover:bg-white/10 hover:text-white lg:hidden"
                        data-close-sidebar
                        aria-label="Tutup menu"
                    >
                        <x-icon name="x" class="h-5 w-5" />
                    </button>
                </div>

                <nav class="flex-1 space-y-1 overflow-y-auto px-4 py-6">
                    <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Menu Utama</p>

                    <a
                        href="{{ route('admin.dashboard') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' => request()->routeIs('admin.dashboard'),
                            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.dashboard'),
                        ])
                    >
                        <x-icon name="dashboard" class="h-5 w-5" />
                        Dashboard
                    </a>

                    <a
                        href="{{ route('admin.tamu.index') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' => request()->routeIs('admin.tamu.index', 'admin.tamu.show', 'admin.tamu.edit'),
                            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.tamu.index', 'admin.tamu.show', 'admin.tamu.edit'),
                        ])
                    >
                        <x-icon name="users" class="h-5 w-5" />
                        Data Tamu
                    </a>

                    <a
                        href="{{ route('admin.tamu.create') }}"
                        @class([
                            'flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition',
                            'bg-indigo-500 text-white shadow-lg shadow-indigo-500/20' => request()->routeIs('admin.tamu.create'),
                            'text-slate-300 hover:bg-white/5 hover:text-white' => ! request()->routeIs('admin.tamu.create'),
                        ])
                    >
                        <x-icon name="user-plus" class="h-5 w-5" />
                        Tambah Tamu
                    </a>

                    <div class="pt-6">
                        <p class="px-3 pb-2 text-[11px] font-semibold uppercase tracking-widest text-slate-500">Laporan</p>

                        <a
                            href="{{ route('admin.tamu.export') }}"
                            class="flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-300 transition hover:bg-white/5 hover:text-white"
                        >
                            <x-icon name="download" class="h-5 w-5" />
                            Export CSV
                        </a>
                    </div>
                </nav>

                <div class="border-t border-white/10 p-4">
                    <div class="flex items-center gap-3 rounded-xl bg-white/5 px-3 py-3">
                        <span class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-indigo-500/20 text-sm font-semibold text-indigo-300">
                            {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                        </span>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-medium text-white">{{ auth()->user()->name }}</p>
                            <p class="truncate text-xs text-slate-400">{{ auth()->user()->email }}</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="mt-2">
                        @csrf
                        <button
                            type="submit"
                            class="flex w-full items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium text-slate-400 transition hover:bg-red-500/10 hover:text-red-300"
                        >
                            <x-icon name="logout" class="h-5 w-5" />
                            Keluar
                        </button>
                    </form>
                </div>
            </aside>

            <div class="flex min-w-0 flex-1 flex-col">
                <header class="sticky top-0 z-20 border-b border-slate-200 bg-white/85 backdrop-blur">
                    <div class="flex h-16 items-center gap-4 px-4 sm:px-6 lg:px-8">
                        <button
                            type="button"
                            class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-200 text-slate-600 transition hover:bg-slate-100 lg:hidden"
                            data-open-sidebar
                            aria-label="Buka menu"
                        >
                            <x-icon name="menu" class="h-5 w-5" />
                        </button>

                        <div class="min-w-0 flex-1">
                            <h1 class="truncate text-sm font-semibold text-slate-900 sm:text-base">@yield('judul', 'Dashboard')</h1>
                        </div>

                        <div class="hidden items-center gap-3 sm:flex">
                            <span class="text-right text-xs leading-tight text-slate-500">
                                Masuk sebagai<br>
                                <span class="font-semibold text-slate-700">{{ auth()->user()->name }}</span>
                            </span>
                            <span class="flex h-9 w-9 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-700">
                                {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                            </span>
                        </div>
                    </div>
                </header>

                <main class="flex-1 p-4 sm:p-6 lg:p-8">
                    <div class="mx-auto max-w-7xl">
                        @include('partials.pesan')
                        @yield('content')
                    </div>
                </main>

                <footer class="border-t border-slate-200 px-6 py-4 text-center text-xs text-slate-400">
                    {{ config('app.name') }} &copy; {{ now()->year }}. Dibuat untuk pencatatan kunjungan yang lebih rapi.
                </footer>
            </div>
        </div>
    </body>
</html>
