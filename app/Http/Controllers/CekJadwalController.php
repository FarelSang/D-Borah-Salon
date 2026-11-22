<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LayananKetersediaan;
use App\Models\BlokirJadwal;
use App\Models\Reservasi;
use Carbon\Carbon;

class CekJadwalController extends Controller
{
    public function index(Request $request)
    {
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }

        $tanggalAwal = Carbon::createFromDate($tahun, $bulan, 1);
        $tanggalAkhir = $tanggalAwal->copy()->endOfMonth();

        $ketersediaan = LayananKetersediaan::with('layanan')
            ->where('status', true)
            ->get();

        $blokir = BlokirJadwal::whereDate('tanggal_mulai', '<=', $tanggalAkhir)
            ->whereDate('tanggal_selesai', '>=', $tanggalAwal)
            ->get();

        $tanggalBlokirGlobal = [];

        foreach ($blokir->whereNull('id_layanan') as $item) {
            $mulai = Carbon::parse($item->tanggal_mulai);
            $selesai = Carbon::parse($item->tanggal_selesai);

            while ($mulai->lte($selesai)) {
                $tanggalBlokirGlobal[] = $mulai->format('Y-m-d');
                $mulai->addDay();
            }
        }

        $jamTersedia = collect();

        $reservasiTerisi = Reservasi::with('detailReservasi')
            ->whereMonth('tanggal_acara', $bulan)
            ->whereYear('tanggal_acara', $tahun)
            ->whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->get();

        $reservasiTanggal = collect();

        if ($request->filled('tanggal')) {
            $reservasiTanggal = Reservasi::with([
                'user',
                'detailReservasi.layanan',
                'detailReservasi.detailBusana'
            ])
                ->whereDate('tanggal_acara', $request->tanggal)
                ->whereIn('status', ['menunggu', 'dikonfirmasi'])
                ->orderBy('waktu_acara')
                ->get();
        }

        if ($request->filled('tanggal')) {
            $tanggal = Carbon::parse($request->tanggal);
            $hari = strtolower($tanggal->translatedFormat('l'));

            $hariIndonesia = [
                'monday' => 'senin',
                'tuesday' => 'selasa',
                'wednesday' => 'rabu',
                'thursday' => 'kamis',
                'friday' => 'jumat',
                'saturday' => 'sabtu',
                'sunday' => 'minggu',
            ];

            $hari = $hariIndonesia[$hari] ?? $hari;

            $tanggalDiblokirGlobal = $blokir->contains(function ($item) use ($tanggal) {
                return is_null($item->id_layanan)
                    && $tanggal->between(
                        Carbon::parse($item->tanggal_mulai)->startOfDay(),
                        Carbon::parse($item->tanggal_selesai)->endOfDay()
                    );
            });

            if (!$tanggalDiblokirGlobal) {
                $idLayananTerisi = $reservasiTerisi
                    ->flatMap(fn($reservasi) => $reservasi->detailReservasi)
                    ->pluck('id_layanan')
                    ->filter()
                    ->unique()
                    ->values()
                    ->toArray();
                $blokirLayanan = $blokir->filter(function ($item) use ($tanggal) {
                    return !is_null($item->id_layanan)
                        && $tanggal->between(
                            Carbon::parse($item->tanggal_mulai)->startOfDay(),
                            Carbon::parse($item->tanggal_selesai)->endOfDay()
                        );
                })->pluck('id_layanan')->toArray();

                $layananTidakTersedia = array_unique(array_merge(
                    $blokirLayanan,
                    $idLayananTerisi
                ));

                $jamTersedia = LayananKetersediaan::with('layanan')
                    ->where('hari', $hari)
                    ->where('status', true)
                    ->whereNotIn('id_layanan', $layananTidakTersedia)
                    ->get();
            }
        }

        return view('user.cek-jadwal', compact(
            'tanggalAwal',
            'tanggalAkhir',
            'ketersediaan',
            'tanggalBlokirGlobal',
            'jamTersedia',
            'reservasiTerisi',
            'reservasiTanggal',
            'bulan',
            'tahun'
        ));
    }
}
