<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservasi;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::with(['user', 'detailReservasi', 'pembayaran'])
            ->latest()
            ->get();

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

        return view('admin.reservasi.show', compact('reservasi'));
    }
}