<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LayananKetersediaan;
use App\Models\BlokirJadwal;

class JadwalController extends Controller
{
    public function index()
    {
        $ketersediaan = LayananKetersediaan::with('layanan')->get();

        $blokirJadwal = BlokirJadwal::with('layanan')->latest()->get();

        return view('admin.jadwal', compact(
            'ketersediaan',
            'blokirJadwal'
        ));
    }
}