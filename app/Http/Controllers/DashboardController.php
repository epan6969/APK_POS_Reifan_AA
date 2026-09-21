<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\LaporanPenjualanService;
use App\Services\MonitoringStokService;

class DashboardController extends Controller
{
    public function __construct(
        protected LaporanPenjualanService $laporanService,
        protected MonitoringStokService $stokService
    ) {}

   public function index()
{
    $ringkasan = $this->laporanService->ringkasanHarian();

   return view('dashboard', [
    'ringkasan'        => $ringkasan,
    'tanggalHariIni'   => \Carbon\Carbon::today(),
    'produkStokRendah' => $this->stokService->produkStokRendah(),
    'produkStokHabis'  => $this->stokService->produkStokHabis(),
    'produkTerlaris'   => $this->laporanService->produkTerlaris(), // ← tambahkan ini
    'transaksiKalender' => $this->laporanService->transaksiKalender(),
]);
}
}