@extends('layouts.admin')

@section('title', 'Edit Tamu')
@section('judul', 'Edit Tamu')

@section('content')
    <div class="mb-6">
        <a href="{{ route('admin.tamu.show', $tamu) }}" class="inline-flex items-center gap-2 text-sm font-semibold text-slate-500 transition hover:text-indigo-600">
            <x-icon name="arrow-left" class="h-4 w-4" />
            Kembali ke detail tamu
        </a>
        <h2 class="mt-3 text-2xl font-bold tracking-tight text-slate-900">Edit Data Tamu</h2>
        <p class="mt-1 text-sm text-slate-500">Perbarui informasi kunjungan {{ $tamu->nama }}. Kolom bertanda <span class="text-red-500">*</span> wajib diisi.</p>
    </div>

    <form method="POST" action="{{ route('admin.tamu.update', $tamu) }}">
        @csrf
        @method('PUT')

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="flex items-center gap-3 border-b border-slate-100 px-5 py-4 sm:px-6">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                    <x-icon name="pencil" class="h-5 w-5" />
                </span>
                <div>
                    <h3 class="text-sm font-bold text-slate-900">Informasi Tamu</h3>
                    <p class="mt-0.5 text-xs text-slate-500">Terakhir diperbarui {{ $tamu->updated_at->locale('id')->diffForHumans() }}.</p>
                </div>
            </div>

            <div class="p-5 sm:p-6">
                @include('admin.tamu._form', ['tamu' => $tamu])
            </div>

            <div class="flex flex-col-reverse gap-3 border-t border-slate-100 bg-slate-50/60 px-5 py-4 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-xs text-slate-400">Perubahan akan langsung tersimpan setelah tombol ditekan.</p>
                <div class="flex flex-col-reverse gap-3 sm:flex-row">
                    <a
                        href="{{ route('admin.tamu.show', $tamu) }}"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 bg-white px-4 py-2.5 text-sm font-semibold text-slate-700 transition hover:bg-slate-50"
                    >
                        Batal
                    </a>
                    <button
                        type="submit"
                        class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/20 transition hover:bg-indigo-700"
                    >
                        <x-icon name="check" class="h-4 w-4" />
                        Simpan Perubahan
                    </button>
                </div>
            </div>
        </div>
    </form>
@endsection
