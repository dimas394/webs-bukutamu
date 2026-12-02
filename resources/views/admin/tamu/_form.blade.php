@php
    $kelasDasar = 'w-full rounded-xl border bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm transition placeholder:text-slate-400 focus:outline-none focus:ring-2';
    $kelasNormal = 'border-slate-300 focus:border-indigo-500 focus:ring-indigo-500/20';
    $kelasError = 'border-red-400 focus:border-red-500 focus:ring-red-500/20';
@endphp

<div class="grid gap-5 md:grid-cols-2">
    <div>
        <label for="nama" class="block text-sm font-semibold text-slate-700">
            Nama Tamu <span class="text-red-500">*</span>
        </label>
        <input
            id="nama"
            type="text"
            name="nama"
            value="{{ old('nama', $tamu->nama) }}"
            required
            maxlength="100"
            placeholder="Contoh: Ahmad Fauzi"
            class="{{ $kelasDasar }} mt-1.5 {{ $errors->has('nama') ? $kelasError : $kelasNormal }}"
        >
        @error('nama')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="email" class="block text-sm font-semibold text-slate-700">Email</label>
        <input
            id="email"
            type="email"
            name="email"
            value="{{ old('email', $tamu->email) }}"
            maxlength="100"
            placeholder="nama@instansi.com (opsional)"
            class="{{ $kelasDasar }} mt-1.5 {{ $errors->has('email') ? $kelasError : $kelasNormal }}"
        >
        @error('email')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="telepon" class="block text-sm font-semibold text-slate-700">
            Nomor Telepon <span class="text-red-500">*</span>
        </label>
        <input
            id="telepon"
            type="text"
            name="telepon"
            value="{{ old('telepon', $tamu->telepon) }}"
            required
            maxlength="25"
            placeholder="Contoh: 081234567890"
            class="{{ $kelasDasar }} mt-1.5 {{ $errors->has('telepon') ? $kelasError : $kelasNormal }}"
        >
        @error('telepon')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="instansi" class="block text-sm font-semibold text-slate-700">
            Instansi / Asal <span class="text-red-500">*</span>
        </label>
        <input
            id="instansi"
            type="text"
            name="instansi"
            value="{{ old('instansi', $tamu->instansi) }}"
            required
            maxlength="150"
            placeholder="Contoh: Universitas Nusantara"
            class="{{ $kelasDasar }} mt-1.5 {{ $errors->has('instansi') ? $kelasError : $kelasNormal }}"
        >
        @error('instansi')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="bertemu_dengan" class="block text-sm font-semibold text-slate-700">
            Ingin Bertemu Dengan <span class="text-red-500">*</span>
        </label>
        <input
            id="bertemu_dengan"
            type="text"
            name="bertemu_dengan"
            value="{{ old('bertemu_dengan', $tamu->bertemu_dengan) }}"
            required
            maxlength="100"
            placeholder="Contoh: Kepala Bagian Umum"
            class="{{ $kelasDasar }} mt-1.5 {{ $errors->has('bertemu_dengan') ? $kelasError : $kelasNormal }}"
        >
        @error('bertemu_dengan')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="tanggal_kunjungan" class="block text-sm font-semibold text-slate-700">
            Tanggal Kunjungan <span class="text-red-500">*</span>
        </label>
        <input
            id="tanggal_kunjungan"
            type="date"
            name="tanggal_kunjungan"
            value="{{ old('tanggal_kunjungan', $tamu->tanggal_kunjungan?->format('Y-m-d')) }}"
            required
            class="{{ $kelasDasar }} mt-1.5 {{ $errors->has('tanggal_kunjungan') ? $kelasError : $kelasNormal }}"
        >
        @error('tanggal_kunjungan')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="keperluan" class="block text-sm font-semibold text-slate-700">
            Keperluan <span class="text-red-500">*</span>
        </label>
        <textarea
            id="keperluan"
            name="keperluan"
            rows="3"
            required
            maxlength="1000"
            placeholder="Jelaskan tujuan kunjungan tamu..."
            class="{{ $kelasDasar }} mt-1.5 resize-y {{ $errors->has('keperluan') ? $kelasError : $kelasNormal }}"
        >{{ old('keperluan', $tamu->keperluan) }}</textarea>
        @error('keperluan')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="md:col-span-2">
        <label for="catatan" class="block text-sm font-semibold text-slate-700">Catatan Tambahan</label>
        <textarea
            id="catatan"
            name="catatan"
            rows="3"
            maxlength="1000"
            placeholder="Informasi tambahan bila diperlukan (opsional)"
            class="{{ $kelasDasar }} mt-1.5 resize-y {{ $errors->has('catatan') ? $kelasError : $kelasNormal }}"
        >{{ old('catatan', $tamu->catatan) }}</textarea>
        @error('catatan')
            <p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>
        @enderror
    </div>
</div>
