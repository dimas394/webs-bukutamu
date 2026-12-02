<?php

namespace App\Http\Controllers;

use App\Http\Requests\TamuRequest;
use App\Models\Tamu;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TamuController extends Controller
{
    /**
     * Display a listing of the guests.
     */
    public function index(Request $request): View
    {
        $filters = $request->only(['q', 'dari', 'sampai', 'status']);

        return view('admin.tamu.index', [
            'daftarTamu' => Tamu::query()
                ->filter($filters)
                ->orderByDesc('tanggal_kunjungan')
                ->orderByDesc('id')
                ->paginate(10)
                ->withQueryString(),
            'filters' => $filters,
        ]);
    }

    /**
     * Show the form for creating a new guest.
     */
    public function create(): View
    {
        return view('admin.tamu.create', [
            'tamu' => new Tamu([
                'tanggal_kunjungan' => today(),
            ]),
        ]);
    }

    /**
     * Store a newly created guest in storage.
     */
    public function store(TamuRequest $request): RedirectResponse
    {
        Tamu::query()->create($request->validated());

        return redirect()
            ->route('admin.tamu.index')
            ->with('sukses', 'Data tamu berhasil ditambahkan.');
    }

    /**
     * Display the specified guest.
     */
    public function show(Tamu $tamu): View
    {
        return view('admin.tamu.show', [
            'tamu' => $tamu,
        ]);
    }

    /**
     * Show the form for editing the specified guest.
     */
    public function edit(Tamu $tamu): View
    {
        return view('admin.tamu.edit', [
            'tamu' => $tamu,
        ]);
    }

    /**
     * Update the specified guest in storage.
     */
    public function update(TamuRequest $request, Tamu $tamu): RedirectResponse
    {
        $tamu->update($request->validated());

        return redirect()
            ->route('admin.tamu.show', $tamu)
            ->with('sukses', 'Data tamu berhasil diperbarui.');
    }

    /**
     * Mark the guest as checked out.
     */
    public function checkout(Tamu $tamu): RedirectResponse
    {
        if ($tamu->check_out_at !== null) {
            return redirect()
                ->back()
                ->with('info', 'Tamu ini sudah tercatat pulang.');
        }

        $tamu->update(['check_out_at' => now()]);

        return redirect()
            ->back()
            ->with('sukses', 'Kepulangan '.$tamu->nama.' berhasil dicatat.');
    }

    /**
     * Export filtered guest data as a CSV file.
     */
    public function export(Request $request): StreamedResponse
    {
        $filters = $request->only(['q', 'dari', 'sampai', 'status']);

        $daftarTamu = Tamu::query()
            ->filter($filters)
            ->orderByDesc('tanggal_kunjungan')
            ->orderByDesc('id')
            ->get();

        $namaFile = 'data-tamu-'.now()->format('Y-m-d').'.csv';

        return response()->streamDownload(function () use ($daftarTamu): void {
            $handle = fopen('php://output', 'w');

            if ($handle === false) {
                return;
            }

            fwrite($handle, "\xEF\xBB\xBF");

            fputcsv($handle, [
                'No',
                'Nama',
                'Email',
                'Telepon',
                'Instansi',
                'Keperluan',
                'Bertemu Dengan',
                'Tanggal Kunjungan',
                'Status',
                'Waktu Pulang',
                'Catatan',
            ], ';');

            foreach ($daftarTamu as $index => $tamu) {
                fputcsv($handle, [
                    $index + 1,
                    $tamu->nama,
                    $tamu->email,
                    $tamu->telepon,
                    $tamu->instansi,
                    $tamu->keperluan,
                    $tamu->bertemu_dengan,
                    $tamu->tanggal_kunjungan->format('d/m/Y'),
                    $tamu->status_label,
                    $tamu->check_out_at?->format('d/m/Y H:i') ?? '-',
                    $tamu->catatan,
                ], ';');
            }

            fclose($handle);
        }, $namaFile, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Remove the specified guest from storage.
     */
    public function destroy(Tamu $tamu): RedirectResponse
    {
        $namaTamu = $tamu->nama;
        $tamu->delete();

        return redirect()
            ->route('admin.tamu.index')
            ->with('sukses', 'Data tamu '.$namaTamu.' berhasil dihapus.');
    }
}
