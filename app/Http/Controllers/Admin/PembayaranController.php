<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function index()
    {
        $pembayaran = Pembayaran::with('reservasi.user')
            ->latest()
            ->get();

        return view('admin.pembayaran', compact('pembayaran'));
    }
}