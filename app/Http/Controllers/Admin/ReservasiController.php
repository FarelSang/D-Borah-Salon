<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;
use App\Exports\ReservasiExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Pembayaran;

class ReservasiController extends Controller
{
    public function index()
    {
        $query = Reservasi::with(['user', 'detailReservasi', 'pembayaran']);

        if (request('search')) {
            $search = request('search');

            $query->where(function ($q) use ($search) {
                $q->where('kode_reservasi', 'like', "%{$search}%")
                    ->orWhereHas('user', function ($user) use ($search) {
                        $user->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        if (request('kategori_pesanan') === 'layanan') {
            $query->whereHas('detailReservasi', function ($detail) {
                $detail->whereNotNull('id_layanan');
            });
        }

        if (request('kategori_pesanan') === 'busana') {
            $query->whereHas('detailReservasi', function ($detail) {
                $detail->whereNotNull('id_detail_busana');
            });
        }

        $reservasi = $query->latest()->paginate(10)->withQueryString();

        return view('admin.reservasi', compact('reservasi'));
    }

    public function show($id)
    {
        $reservasi = Reservasi::with([
            'user',
            'detailReservasi.layanan',
            'detailReservasi.detailBusana',
            'pembayaran'
        ])->findOrFail($id);

        return view('admin.reservasi-detail', compact('reservasi'));
    }

    public function export()
    {
        return Excel::download(
            new ReservasiExport,
            'data-reservasi-' . date('Y-m-d') . '.xlsx'
        );
    }

    public function konfirmasiPembayaran($id)
    {
        $reservasi = Reservasi::with('pembayaran')->findOrFail($id);

        foreach ($reservasi->pembayaran as $pembayaran) {
            if ($pembayaran->status === 'menunggu') {
                $pembayaran->update([
                    'status' => 'berhasil',
                ]);

                $reservasi->update([
                    'status' => 'dikonfirmasi',
                ]);
            }
        }

        return redirect()->route('admin.reservasi.show', $id)
            ->with('success', 'Pembayaran berhasil dikonfirmasi.');
    }

    public function tolakPembayaran($id)
    {
        $reservasi = Reservasi::with('pembayaran')->findOrFail($id);

        foreach ($reservasi->pembayaran as $pembayaran) {
            if ($pembayaran->status === 'menunggu') {
                $pembayaran->update([
                    'status' => 'ditolak',
                ]);

                $reservasi->update([
                    'status' => 'ditolak',
                ]);
            }
        }

        return redirect()->route('admin.reservasi.show', $id)
            ->with('success', 'Pembayaran berhasil ditolak.');
    }
}
