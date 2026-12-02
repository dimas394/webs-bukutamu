<?php

namespace App\Http\Controllers;

use App\Models\Tamu;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Show the admin dashboard.
     */
    public function index(): View
    {
        $hariIni = today();

        return view('admin.dashboard', [
            'totalTamu' => Tamu::query()->count(),
            'tamuHariIni' => Tamu::query()->whereDate('tanggal_kunjungan', $hariIni)->count(),
            'masihDiTempat' => Tamu::query()->whereNull('check_out_at')->count(),
            'tamuBulanIni' => Tamu::query()
                ->whereMonth('tanggal_kunjungan', $hariIni->month)
                ->whereYear('tanggal_kunjungan', $hariIni->year)
                ->count(),
            'tamuTerbaru' => Tamu::query()->latest()->take(6)->get(),
            'tanggalHariIni' => $hariIni,
        ]);
    }
}
