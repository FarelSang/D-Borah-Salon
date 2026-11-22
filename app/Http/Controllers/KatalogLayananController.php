<?php

namespace App\Http\Controllers;

use App\Models\Layanan;
use App\Models\Kategori;
use App\Models\Busana;
use Illuminate\Http\Request;

class KatalogLayananController extends Controller
{
    public function index(Request $request)
    {
        $layanan = Layanan::with('kategori')
            ->where('status', 'aktif')
            ->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id_layanan,
                    'nama' => $item->nama_layanan,
                    'harga' => $item->harga,
                    'foto' => $item->foto,
                    'kategori' => $item->kategori->nama_kategori ?? 'Layanan',
                    'jenis' => 'layanan',
                ];
            });

        $busana = Busana::with('kategori')->get()
            ->map(function ($item) {
                return (object) [
                    'id' => $item->id_busana,
                    'nama' => $item->nama_busana,
                    'harga' => $item->harga_sewa,
                    'foto' => $item->foto,
                    'kategori' => $item->kategori->nama_kategori ?? 'Busana',
                    'jenis' => 'busana',
                ];
            });

        $katalog = $layanan->concat($busana);

        $kategori = Kategori::get();

        return view('user.katalog', compact('katalog', 'kategori'));
    }

    public function detail($jenis, $id)
    {
        if ($jenis === 'layanan') {
            $data = Layanan::with('kategori')->findOrFail($id);

            $item = (object) [
                'id' => $data->id_layanan,
                'nama' => $data->nama_layanan,
                'kategori' => $data->kategori->nama_kategori ?? 'Layanan',
                'deskripsi' => $data->deskripsi,
                'harga' => $data->harga,
                'foto' => $data->foto,
                'jenis' => 'layanan',
            ];
        } elseif ($jenis === 'busana') {
            $data = Busana::with('kategori')->findOrFail($id);

            $item = (object) [
                'id' => $data->id_busana,
                'nama' => $data->nama_busana,
                'kategori' => $data->kategori->nama_kategori ?? 'Busana',
                'deskripsi' => $data->deskripsi,
                'harga' => $data->harga_sewa,
                'foto' => $data->foto,
                'jenis' => 'busana',
            ];
        } else {
            abort(404);
        }

        return view('user.detail-katalog', compact('item'));
    }

    public function show($id)
    {
        $layanan = Layanan::with('kategori')->findOrFail($id);

        return view('user.detail-katalog', compact('layanan'));
    }
}
