<?php

namespace App\Http\Controllers\Admin;

use App\Exports\PembayaranExport;
use Maatwebsite\Excel\Facades\Excel;
use App\Http\Controllers\Controller;
use App\Models\Pembayaran;

class PembayaranController extends Controller
{
    public function index()
    {
        $query = Pembayaran::with('reservasi.user')
            ->latest();

        if (request('search')) {
            $search = request('search');

            $query->whereHas('reservasi.user', function ($user) use ($search) {
                $user->where('name', 'like', "%{$search}%");
            });
        }

        if (request('status')) {
            $query->where('status', request('status'));
        }

        $pembayaran = $query->get();

        return view('admin.pembayaran', compact('pembayaran'));
    }

    public function export()
    {
        return Excel::download(
            new PembayaranExport,
            'rekap-pembayaran-' . date('Y-m-d') . '.xlsx'
        );
    }
}
