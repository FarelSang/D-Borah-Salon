<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Busana;
use App\Models\Kategori;
use App\Models\DetailBusana;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class BusanaController extends Controller
{
    public function index()
    {
        $busana = Busana::with(['kategori', 'detailBusana'])->latest()->get();

        return view('admin.busana', compact('busana'));
    }

    public function create()
    {
        $kategori = Kategori::where('jenis', 'busana')->get();

        return view('admin.busana-create', compact('kategori'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_busana' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'ukuran' => 'required|array|min:1',
            'ukuran.*' => 'required|string|max:20',
            'stok' => 'required|array',
            'stok.*' => 'required|integer|min:0',
        ]);

        DB::transaction(function () use ($request, $validated) {
            if ($request->hasFile('foto')) {
                $validated['foto'] = $request->file('foto')->store('busana', 'public');
            }

            $busana = Busana::create([
                'nama_busana' => $validated['nama_busana'],
                'id_kategori' => $validated['id_kategori'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'harga_sewa' => $validated['harga_sewa'],
                'foto' => $validated['foto'] ?? null,
                'status' => $request->status ?? 'aktif',
            ]);

            foreach ($validated['ukuran'] as $index => $ukuran) {
                DetailBusana::create([
                    'id_busana' => $busana->id_busana,
                    'ukuran' => $ukuran,
                    'stok' => $validated['stok'][$index],
                ]);
            }
        });

        return redirect()->route('admin.busana.index')
            ->with('success', 'Busana berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $busana = Busana::with('detailBusana')->findOrFail($id);
        $kategori = Kategori::where('jenis', 'busana')->get();

        return view('admin.busana-edit', compact('busana', 'kategori'));
    }

    public function update(Request $request, $id)
    {
        $busana = Busana::findOrFail($id);

        $validated = $request->validate([
            'nama_busana' => 'required|string|max:255',
            'id_kategori' => 'required|exists:kategori,id_kategori',
            'deskripsi' => 'nullable|string',
            'harga_sewa' => 'required|numeric|min:0',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ukuran' => 'required|array|min:1',
            'ukuran.*' => 'required|string|max:20',
            'stok' => 'required|array',
            'stok.*' => 'required|integer|min:0',
            'status' => 'required|in:aktif,nonaktif',
        ]);

        DB::transaction(function () use ($request, $busana, $validated) {
            if ($request->hasFile('foto')) {
                if ($busana->foto) {
                    Storage::disk('public')->delete($busana->foto);
                }

                $validated['foto'] = $request->file('foto')->store('busana', 'public');
            }

            $busana->update([
                'nama_busana' => $validated['nama_busana'],
                'id_kategori' => $validated['id_kategori'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'harga_sewa' => $validated['harga_sewa'],
                'foto' => $validated['foto'] ?? $busana->foto,
                'status' => $validated['status'],
            ]);

            $busana->detailBusana()->delete();

            foreach ($validated['ukuran'] as $index => $ukuran) {
                DetailBusana::create([
                    'id_busana' => $busana->id_busana,
                    'ukuran' => $ukuran,
                    'stok' => $validated['stok'][$index],
                ]);
            }
        });

        return redirect()->route('admin.busana.index')
            ->with('success', 'Busana berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $busana = Busana::findOrFail($id);

        if ($busana->foto) {
            Storage::disk('public')->delete($busana->foto);
        }

        $busana->detailBusana()->delete();
        $busana->delete();

        return redirect()->route('admin.busana.index')
            ->with('success', 'Busana berhasil dihapus.');
    }
}