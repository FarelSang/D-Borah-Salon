<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Layanan;
use App\Models\Busana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReservasiController extends Controller
{
    public function index()
    {
        $reservasi = Reservasi::where('id_user', Auth::id())
            ->latest()
            ->get();

        return view('reservasi.index', compact('reservasi'));
    }

    public function create(Request $request)
    {
        $layanan = Layanan::where('status', 'aktif')->get();
        $busana = Busana::all();

        $jenisTerpilih = $request->query('jenis');
        $idTerpilih = $request->query('id');

        return view('reservasi.create', compact(
            'layanan',
            'busana',
            'jenisTerpilih',
            'idTerpilih'
        ));
    }

    public function store(Request $request)
    {
        //
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['detailReservasi', 'pembayaran'])
            ->where('id_user', Auth::id())
            ->findOrFail($id);

        return view('reservasi.show', compact('reservasi'));
    }
}