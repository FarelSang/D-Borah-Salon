<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Busana;

class HomeController extends Controller
{
    public function index()
    {
        $layanan = Layanan::where('status', 'aktif')
            ->latest()
            ->take(6)
            ->get();

        $busana = Busana::where('status', 'tersedia')
            ->latest()
            ->take(6)
            ->get();

        return view('user.beranda', compact('layanan', 'busana'));
    }
}