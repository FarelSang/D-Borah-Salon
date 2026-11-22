<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Pembayaran;
use App\Models\Layanan;
use App\Models\Busana;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $totalReservasi = Reservasi::where('id_user', Auth::id())->count();

        $reservasiTerbaru = Reservasi::where('id_user', Auth::id())
            ->latest()
            ->take(5)
            ->get();

        $totalPembayaran = Pembayaran::whereHas('reservasi', function ($query) {
            $query->where('id_user', Auth::id());
        })->where('status', 'berhasil')->sum('jumlah_bayar');

        $layanan = Layanan::where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $busana = Busana::latest()
            ->take(6)
            ->get();

        $katalogLayanan = $layanan->map(function ($item) {
            return (object) [
                'id' => $item->id_layanan,
                'nama' => $item->nama_layanan,
                'harga' => $item->harga,
                'foto' => $item->foto,
                'jenis' => 'layanan',
            ];
        });

        $katalogBusana = $busana->map(function ($item) {
            return (object) [
                'id' => $item->id_busana,
                'nama' => $item->nama_busana,
                'harga' => $item->harga_sewa,
                'foto' => $item->foto,
                'jenis' => 'busana',
            ];
        });

        $katalog = $katalogLayanan->concat($katalogBusana)->take(8);

        return view('user.beranda', compact(
            'totalReservasi',
            'reservasiTerbaru',
            'totalPembayaran',
            'katalog'
        ));
    }
}
