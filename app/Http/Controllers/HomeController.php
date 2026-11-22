<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Busana;


class HomeController extends Controller
{
    public function index()
    {
        $layanan = \App\Models\Layanan::where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $busana = \App\Models\Busana::latest()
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

        return view('user.beranda', compact('katalog'));
    }
}
