<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use Illuminate\Support\Facades\Auth;

class HistoryReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with([
            'detailReservasi.layanan',
            'detailReservasi.detailBusana',
            'pembayaran'
        ])
            ->where('id_user', Auth::id())
            ->orderByDesc('tanggal_reservasi')
            ->get();

        return view('user.history-reservasi', compact('reservasi'));
    }
}