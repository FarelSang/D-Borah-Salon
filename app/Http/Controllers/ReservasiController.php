<?php

namespace App\Http\Controllers;

use App\Models\Reservasi;
use App\Models\Layanan;
use App\Models\Busana;
use App\Models\DetailBusana;
use App\Models\BlokirJadwal;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\DetailReservasi;
use App\Models\Pembayaran;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $layanan = Layanan::where('status', 'aktif')->get();

        $busana = Busana::with('detailBusana')
            ->where('status', 'aktif')
            ->get();

        $jenisTerpilih = $request->query('jenis');
        $idTerpilih = $request->query('id');

        $tanggalBlokir = BlokirJadwal::whereNull('id_layanan')
            ->get()
            ->flatMap(function ($item) {
                $mulai = Carbon::parse($item->tanggal_mulai);
                $selesai = Carbon::parse($item->tanggal_selesai);
                $tanggal = [];

                while ($mulai->lte($selesai)) {
                    $tanggal[] = $mulai->format('Y-m-d');
                    $mulai->addDay();
                }

                return $tanggal;
            })
            ->unique()
            ->values()
            ->toArray();
        $tanggalTerisi = Reservasi::whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->whereDate('tanggal_acara', '>=', today())
            ->pluck('tanggal_acara')
            ->map(function ($tanggal) {
                return Carbon::parse($tanggal)->format('Y-m-d');
            })
            ->unique()
            ->values()
            ->toArray();

        return view('user.formulir-reservasi', compact(
            'layanan',
            'busana',
            'jenisTerpilih',
            'idTerpilih',
            'tanggalBlokir',
            'tanggalTerisi'
        ));
    }

    public function create()
    {
        $layanan = Layanan::where('status', 'aktif')->get();

        $busana = Busana::with('detailBusana')
            ->where('status', 'aktif')
            ->get();

        $jenisTerpilih = request('jenis');
        $idTerpilih = request('id');

        $tanggalBlokir = BlokirJadwal::whereNull('id_layanan')
            ->get()
            ->flatMap(function ($item) {
                $mulai = Carbon::parse($item->tanggal_mulai);
                $selesai = Carbon::parse($item->tanggal_selesai);
                $tanggal = [];

                while ($mulai->lte($selesai)) {
                    $tanggal[] = $mulai->format('Y-m-d');
                    $mulai->addDay();
                }

                return $tanggal;
            })
            ->unique()
            ->values()
            ->toArray();

        $tanggalTerisi = Reservasi::whereIn('status', ['menunggu', 'dikonfirmasi'])
            ->whereDate('tanggal_acara', '>=', today())
            ->pluck('tanggal_acara')
            ->map(function ($tanggal) {
                return Carbon::parse($tanggal)->format('Y-m-d');
            })
            ->unique()
            ->values()
            ->toArray();
        return view('user.formulir-reservasi', compact(
            'layanan',
            'busana',
            'jenisTerpilih',
            'idTerpilih',
            'tanggalBlokir',
            'tanggalTerisi'
        ));
    }

    public function store(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'id_layanan' => 'required|array|min:1',
            'id_layanan.*' => 'required|distinct|exists:layanan,id_layanan',

            'id_busana' => 'nullable|array',
            'id_busana.*' => 'distinct|exists:busana,id_busana',

            'ukuran_busana' => 'nullable|array',
            'ukuran_busana.*' => 'nullable|array',
            'ukuran_busana.*.*' => 'required|integer|exists:detail_busana,id_detail_busana',

            'jumlah_busana' => 'nullable|array',
            'jumlah_busana.*' => 'nullable|array',
            'jumlah_busana.*.*' => 'required|integer|min:1',

            'tanggal_reservasi' => 'required|date|after_or_equal:today',
            'jam_reservasi' => 'required',
            'no_whatsapp' => 'required|digits_between:10,15',
            'lokasi_acara' => 'required|string|max:255',
            'catatan' => 'nullable|string',
        ]);

        $layanan = Layanan::whereIn('id_layanan', $request->id_layanan)
            ->where('status', 'aktif')
            ->get();

        if ($layanan->count() !== count($request->id_layanan)) {
            return back()
                ->withInput()
                ->withErrors(['id_layanan' => 'Layanan yang dipilih tidak tersedia.']);
        }


        $dataBusana = [];

        foreach ($request->id_busana ?? [] as $idBusana) {
            $ukuranTerpilih = $request->ukuran_busana[$idBusana] ?? [];

            if (empty($ukuranTerpilih)) {
                return back()
                    ->withInput()
                    ->withErrors([
                        'ukuran_busana' => 'Silakan pilih minimal satu ukuran untuk setiap busana.'
                    ]);
            }

            foreach ($ukuranTerpilih as $idDetail) {
                $jumlah = (int) ($request->jumlah_busana[$idBusana][$idDetail] ?? 1);

                $detail = DetailBusana::with('busana')
                    ->where('id_detail_busana', $idDetail)
                    ->where('id_busana', $idBusana)
                    ->first();

                if (!$detail) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'ukuran_busana' => 'Ukuran busana tidak valid.'
                        ]);
                }

                if ($jumlah < 1 || $jumlah > $detail->stok) {
                    return back()
                        ->withInput()
                        ->withErrors([
                            'jumlah_busana' => "Jumlah ukuran {$detail->ukuran} untuk busana {$detail->busana->nama_busana} melebihi stok yang tersedia."
                        ]);
                }

                $dataBusana[] = [
                    'id_busana' => $detail->id_busana,
                    'id_detail_busana' => $detail->id_detail_busana,
                    'nama_busana' => $detail->busana->nama_busana,
                    'ukuran' => $detail->ukuran,
                    'jumlah' => $jumlah,
                    'stok' => $detail->stok,
                    'harga' => $detail->busana->harga_sewa,
                    'subtotal' => $detail->busana->harga_sewa * $jumlah,
                    'foto' => $detail->busana->foto,
                ];
            }
        }


        $dataLayanan = $layanan->map(function ($l) {
            return [
                'id_layanan' => $l->id_layanan,
                'nama_layanan' => $l->nama_layanan,
                'harga' => $l->harga,
                'subtotal' => $l->harga,
                'foto' => $l->foto,
            ];
        })->toArray();

        $totalLayanan = collect($dataLayanan)->sum('subtotal');
        $totalBusana = collect($dataBusana)->sum('subtotal');
        $total = $totalLayanan + $totalBusana;

        session([
            'data_reservasi' => [
                'id_user' => Auth::id(),
                'nama' => Auth::user()->name,
                'no_whatsapp' => $request->no_whatsapp,
                'tanggal_reservasi' => now()->toDateString(),
                'tanggal_acara' => $request->tanggal_reservasi,
                'waktu_acara' => $request->jam_reservasi,
                'lokasi_acara' => $request->lokasi_acara,
                'catatan' => $request->catatan,
                'layanan' => $dataLayanan,
                'busana' => $dataBusana,
                'total_layanan' => $totalLayanan,
                'total_busana' => $totalBusana,
                'total' => $total,
            ]
        ]);

        return redirect()->route('pembayaran');
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['detailReservasi', 'pembayaran'])
            ->where('id_user', Auth::id())
            ->findOrFail($id);

        return view('user.detail-reservasi', compact('reservasi'));
    }

    public function pembayaran()
    {
        $data = session('data_reservasi');

        if (!$data) {
            return redirect()->route('reservasi.create')
                ->with('error', 'Silakan isi formulir reservasi terlebih dahulu.');
        }

        return view('user.pembayaran', compact('data'));
    }


    public function konfirmasi(Request $request)
    {
        $request->validate([
            'metode_pembayaran' => 'required|in:tunai,transfer,qris',
            'bukti_pembayaran' => 'required_if:metode_pembayaran,transfer,qris|nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'bukti_pembayaran.required_if' => 'Silakan upload bukti pembayaran terlebih dahulu.',
            'bukti_pembayaran.image' => 'Bukti pembayaran harus berupa gambar.',
            'bukti_pembayaran.mimes' => 'Format bukti pembayaran harus JPG, JPEG, PNG, atau WEBP.',
            'bukti_pembayaran.max' => 'Ukuran bukti pembayaran maksimal 2 MB.',
        ]);

        $data = session('data_reservasi');

        if (!$data) {
            return redirect()->route('reservasi.create')
                ->with('error', 'Data reservasi tidak ditemukan.');
        }

        $pathBukti = null;

        try {
            if (in_array($request->metode_pembayaran, ['transfer', 'qris'])) {
                $pathBukti = $request->file('bukti_pembayaran')
                    ->store('bukti-pembayaran', 'public');
            }

            $reservasi = DB::transaction(function () use ($data, $request, $pathBukti) {

                $totalLayanan = 0;
                $totalBusana = 0;

                $layanan = [];

                foreach ($data['layanan'] as $item) {
                    $l = Layanan::where('id_layanan', $item['id_layanan'])
                        ->where('status', 'aktif')
                        ->firstOrFail();

                    $layanan[] = [
                        'id_layanan' => $l->id_layanan,
                        'harga' => $l->harga,
                        'subtotal' => $l->harga,
                    ];

                    $totalLayanan += $l->harga;
                }

                $busana = [];

                foreach ($data['busana'] as $item) {
                    $detail = DetailBusana::with('busana')
                        ->where('id_detail_busana', $item['id_detail_busana'])
                        ->lockForUpdate()
                        ->firstOrFail();

                    if ($detail->stok < $item['jumlah']) {
                        throw new \Exception(
                            "Stok busana {$detail->busana->nama_busana} tidak mencukupi."
                        );
                    }

                    $harga = $detail->busana->harga_sewa;
                    $subtotal = $harga * $item['jumlah'];

                    $busana[] = [
                        'id_detail_busana' => $detail->id_detail_busana,
                        'jumlah' => $item['jumlah'],
                        'harga' => $harga,
                        'subtotal' => $subtotal,
                    ];

                    $totalBusana += $subtotal;
                }

                $total = $totalLayanan + $totalBusana;

                $reservasi = Reservasi::create([
                    'id_user' => Auth::id(),
                    'kode_reservasi' => 'DBR-' . strtoupper(Str::random(8)),
                    'tanggal_reservasi' => now()->toDateString(),
                    'tanggal_acara' => $data['tanggal_acara'],
                    'waktu_acara' => $data['waktu_acara'],
                    'lokasi_acara' => $data['lokasi_acara'],
                    'catatan' => $data['catatan'],
                    'status' => 'menunggu',
                ]);

                foreach ($layanan as $item) {
                    DetailReservasi::create([
                        'id_reservasi' => $reservasi->id_reservasi,
                        'id_layanan' => $item['id_layanan'],
                        'id_detail_busana' => null,
                        'jumlah' => 1,
                        'harga' => $item['harga'],
                        'subtotal' => $item['subtotal'],
                    ]);
                }

                foreach ($busana as $item) {
                    DetailReservasi::create([
                        'id_reservasi' => $reservasi->id_reservasi,
                        'id_layanan' => null,
                        'id_detail_busana' => $item['id_detail_busana'],
                        'jumlah' => $item['jumlah'],
                        'harga' => $item['harga'],
                        'subtotal' => $item['subtotal'],
                    ]);

                    DetailBusana::where('id_detail_busana', $item['id_detail_busana'])
                        ->decrement('stok', $item['jumlah']);
                }

                Pembayaran::create([
                    'id_reservasi' => $reservasi->id_reservasi,
                    'metode_pembayaran' => $request->metode_pembayaran,
                    'jumlah_bayar' => $total,
                    'tanggal_pembayaran' => null,
                    'status' => 'menunggu',
                    'bukti_pembayaran' => $pathBukti,
                ]);

                return $reservasi;
            });

            session()->forget('data_reservasi');

            return redirect()->route('reservasi.show', $reservasi->id_reservasi)
                ->with('success', 'Reservasi berhasil dibuat.');
        } catch (\Exception $e) {
            if ($pathBukti && \Illuminate\Support\Facades\Storage::disk('public')->exists($pathBukti)) {
                \Illuminate\Support\Facades\Storage::disk('public')->delete($pathBukti);
            }

            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
}
