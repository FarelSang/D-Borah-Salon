<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Busana;

class BusanaController extends Controller
{
    public function index()
    {
        $busana = Busana::with(['kategori', 'detailBusana'])
            ->latest()
            ->get();

        return view('admin.busana', compact('busana'));
    }
}