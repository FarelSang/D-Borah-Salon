<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananKetersediaan;
use App\Models\BlokirJadwal;
use App\Models\Layanan;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Carbon\Carbon;

class JadwalController extends Controller
{
    public function index()
    {
        $monthParam = request('month');

        if ($monthParam && preg_match('/^\d{4}-\d{2}$/', $monthParam)) {
            $currentMonth = Carbon::createFromFormat('!Y-m', $monthParam);
        } else {
            $currentMonth = Carbon::now()->startOfMonth();
        }

        $selectedDateParam = request('date');

        if ($selectedDateParam && preg_match('/^\d{4}-\d{2}-\d{2}$/', $selectedDateParam)) {
            try {
                $selectedDate = Carbon::createFromFormat('!Y-m-d', $selectedDateParam);
            } catch (\Exception $e) {
                $selectedDate = $currentMonth->copy();
            }
        } else {
            $selectedDate = Carbon::now();
        }

        if (!$selectedDate->isSameMonth($currentMonth)) {
            $selectedDate = $currentMonth->copy();
        }

        $startDate = $currentMonth->copy()->startOfMonth();
        $endDate = $currentMonth->copy()->endOfMonth();

        $calendarStart = $startDate->copy()->startOfWeek(Carbon::MONDAY);
        $calendarEnd = $endDate->copy()->endOfWeek(Carbon::SUNDAY);

        $blokirKalender = BlokirJadwal::whereDate('tanggal_mulai', '<=', $calendarEnd->toDateString())
            ->whereDate('tanggal_selesai', '>=', $calendarStart->toDateString())
            ->get();

        $reservasiKalender = \App\Models\Reservasi::whereMonth('tanggal_acara', $currentMonth->month)
            ->whereYear('tanggal_acara', $currentMonth->year)
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->get();

        $calendarDays = [];

        $calendarDays = [];

        while ($calendarStart->lte($calendarEnd)) {
            $calendarDays[] = [
                'date' => $calendarStart->copy(),
                'isCurrentMonth' => $calendarStart->month === $currentMonth->month,
                'isToday' => $calendarStart->isToday(),
                'isSelected' => $calendarStart->isSameDay($selectedDate),
                'isBlocked' => $blokirKalender->contains(function ($blokir) use ($calendarStart) {
                    return $calendarStart->between(
                        Carbon::parse($blokir->tanggal_mulai)->startOfDay(),
                        Carbon::parse($blokir->tanggal_selesai)->endOfDay()
                    );
                }),
                'isBooked' => $reservasiKalender->contains(function ($reservasi) use ($calendarStart) {
                    return Carbon::parse($reservasi->tanggal_acara)->isSameDay($calendarStart);
                }),
            ];

            $calendarStart->addDay();
        }


        $hariIndonesia = [
            1 => 'senin',
            2 => 'selasa',
            3 => 'rabu',
            4 => 'kamis',
            5 => 'jumat',
            6 => 'sabtu',
            7 => 'minggu',
        ];

        $hariTerpilih = $hariIndonesia[$selectedDate->dayOfWeekIso];

        $ketersediaan = LayananKetersediaan::with('layanan')
            ->where('hari', $hariTerpilih)
            ->where('status', true)
            ->get();

        $blokirJadwal = BlokirJadwal::with('layanan')
            ->whereDate('tanggal_mulai', '<=', $selectedDate->toDateString())
            ->whereDate('tanggal_selesai', '>=', $selectedDate->toDateString())
            ->latest()
            ->get();

        $daftarLayanan = Layanan::orderBy('nama_layanan')->get();

        $reservasiTanggal = Reservasi::with([
            'user',
            'detailReservasi.layanan',
            'detailReservasi.detailBusana'
        ])
            ->whereDate('tanggal_acara', $selectedDate)
            ->whereNotIn('status', ['ditolak', 'dibatalkan'])
            ->orderBy('waktu_acara')
            ->get();

        $semuaKetersediaan = LayananKetersediaan::with('layanan')
            ->where('status', true)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('admin.jadwal', compact(
            'ketersediaan',
            'semuaKetersediaan',
            'blokirJadwal',
            'daftarLayanan',
            'reservasiTanggal',
            'currentMonth',
            'calendarDays',
            'selectedDate',
            'startDate',
            'endDate'
        ));
    }

    public function storeBlokir(Request $request)
    {
        $validated = $request->validate([
            'id_layanan' => 'nullable|exists:layanan,id_layanan',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'required|date|after_or_equal:tanggal_mulai',
            'alasan' => 'nullable|string|max:255',
        ], [
            'id_layanan.exists' => 'Layanan yang dipilih tidak ditemukan.',
            'tanggal_mulai.required' => 'Tanggal mulai wajib diisi.',
            'tanggal_selesai.required' => 'Tanggal selesai wajib diisi.',
            'tanggal_selesai.after_or_equal' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
        ]);

        BlokirJadwal::create($validated);

        return redirect()
            ->route('admin.jadwal.index', [
                'month' => Carbon::parse($validated['tanggal_mulai'])->format('Y-m'),
                'date' => $validated['tanggal_mulai'],
            ])
            ->with('success', 'Jadwal berhasil diblokir.');
    }

    public function destroyBlokir($id)
    {
        $blokir = BlokirJadwal::findOrFail($id);

        $tanggal = $blokir->tanggal_mulai;

        $blokir->delete();

        return redirect()
            ->route('admin.jadwal.index', [
                'month' => Carbon::parse($tanggal)->format('Y-m'),
                'date' => $tanggal,
            ])
            ->with('success', 'Blokir jadwal berhasil dihapus.');
    }

    public function storeKetersediaan(Request $request)
    {
        $validated = $request->validate([
            'id_layanan' => 'required|exists:layanan,id_layanan',
            'hari' => 'required|array|min:1',
            'hari.*' => 'required|in:senin,selasa,rabu,kamis,jumat,sabtu,minggu',
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ], [
            'id_layanan.required' => 'Layanan wajib dipilih.',
            'id_layanan.exists' => 'Layanan tidak ditemukan.',
            'hari.required' => 'Hari wajib dipilih.',
            'hari.array' => 'Hari harus berupa pilihan yang valid.',
            'hari.min' => 'Pilih minimal satu hari.',
            'hari.*.in' => 'Hari yang dipilih tidak valid.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus lebih dari jam mulai.',
        ]);

        foreach ($validated['hari'] as $hari) {
            LayananKetersediaan::updateOrCreate(
                [
                    'id_layanan' => $validated['id_layanan'],
                    'hari' => $hari,
                ],
                [
                    'jam_mulai' => $validated['jam_mulai'],
                    'jam_selesai' => $validated['jam_selesai'],
                    'status' => true,
                ]
            );
        }

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Ketersediaan layanan berhasil disimpan.');
    }

    public function destroyKetersediaan($id)
    {
        $jadwal = LayananKetersediaan::findOrFail($id);

        $jadwal->delete();

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Ketersediaan layanan berhasil dihapus.');
    }

    public function updateKetersediaan(Request $request, $id)
    {
        $jadwal = LayananKetersediaan::findOrFail($id);

        $validated = $request->validate([
            'jam_mulai' => 'required|date_format:H:i',
            'jam_selesai' => 'required|date_format:H:i|after:jam_mulai',
        ], [
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_mulai.date_format' => 'Format jam mulai tidak valid.',
            'jam_selesai.required' => 'Jam selesai wajib diisi.',
            'jam_selesai.date_format' => 'Format jam selesai tidak valid.',
            'jam_selesai.after' => 'Jam selesai harus lebih dari jam mulai.',
        ]);

        $jadwal->update([
            'jam_mulai' => $validated['jam_mulai'],
            'jam_selesai' => $validated['jam_selesai'],
        ]);

        return redirect()
            ->route('admin.jadwal.index')
            ->with('success', 'Jam ketersediaan berhasil diperbarui.');
    }
}
