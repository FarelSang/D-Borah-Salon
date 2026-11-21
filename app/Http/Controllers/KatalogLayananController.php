<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Kategori;
use Illuminate\Http\Request;

class KatalogLayananController extends Controller
{
    public function index(Request $request)
    {
        $query = Layanan::with('kategori')
            ->where('status', 'aktif');

        if ($request->filled('kategori')) {
            $query->where('id_kategori', $request->kategori);
        }

        if ($request->filled('search')) {
            $query->where('nama_layanan', 'like', '%' . $request->search . '%');
        }

        $layanan = $query->latest()->paginate(12);

        $kategori = Kategori::where('jenis', 'layanan')->get();

        return view('layanan.index', compact('layanan', 'kategori'));
    }

    public function show($id)
    {
        $layanan = Layanan::with('kategori')->findOrFail($id);

        return view('layanan.show', compact('layanan'));
    }
}