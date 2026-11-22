<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Models\Pembayaran;
use App\Models\User;
use App\Models\DetailReservasi;
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReservasi = Reservasi::count();

        $totalPendapatan = Pembayaran::where('status', 'berhasil')
            ->sum('jumlah_bayar');

        $totalPelanggan = User::where('role', 'user')
            ->count();

        $layananTerpopuler = DetailReservasi::with('layanan')
            ->whereNotNull('id_layanan')
            ->selectRaw('id_layanan, SUM(jumlah) as total_dipesan')
            ->groupBy('id_layanan')
            ->orderByDesc('total_dipesan')
            ->first();

        $reservasiTerbaru = Reservasi::with([
            'user',
            'detailReservasi.layanan',
            'detailReservasi.detailBusana'
        ])
            ->latest()
            ->take(5)
            ->get();

        $filterGrafik = request('grafik', '6_bulan');

        if ($filterGrafik === 'tahun_ini') {
            $awal = Carbon::now()->startOfYear();
            $jumlahBulan = 12;
        } elseif ($filterGrafik === '12_bulan') {
            $awal = Carbon::now()->startOfMonth()->subMonths(11);
            $jumlahBulan = 12;
        } else {
            $filterGrafik = '6_bulan';
            $awal = Carbon::now()->startOfMonth()->subMonths(5);
            $jumlahBulan = 6;
        }

        $grafikPendapatan = collect();
        $labelGrafik = collect();

        for ($i = 0; $i < $jumlahBulan; $i++) {
            $bulan = $awal->copy()->addMonths($i);

            $labelGrafik->push($bulan->format('M'));

            $grafikPendapatan->push(
                Pembayaran::where('status', 'berhasil')
                    ->whereBetween('tanggal_pembayaran', [
                        $bulan->copy()->startOfMonth(),
                        $bulan->copy()->endOfMonth()
                    ])
                    ->sum('jumlah_bayar')
            );
        }

        return view('admin.dashboard', compact(
            'totalReservasi',
            'totalPendapatan',
            'totalPelanggan',
            'layananTerpopuler',
            'reservasiTerbaru',
            'grafikPendapatan',
            'labelGrafik',
            'filterGrafik'
        ));
    }
}
