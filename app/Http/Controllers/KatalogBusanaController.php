<?php

namespace App\Http\Controllers;

use App\Models\Busana;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogBusanaController extends Controller
{
    public function index(Request $request)
    {
        $query = Busana::with(['kategori', 'detailBusana'])
            ->where('status', 'tersedia');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('nama_busana', 'like', '%' . $request->search . '%');
        }

        $busana = $query->latest()->paginate(12);

        $kategori = Kategori::where('jenis', 'busana')->get();

        return view('busana.index', compact('busana', 'kategori'));
    }

    public function show($id)
    {
        $busana = Busana::with(['kategori', 'detailBusana'])
            ->findOrFail($id);

        return view('busana.show', compact('busana'));
    }
}