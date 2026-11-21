<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Pembayaran;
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

        return view('dashboard', compact(
            'totalReservasi',
            'reservasiTerbaru',
            'totalPembayaran'
        ));
    }
}