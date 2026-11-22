
@extends('layouts.app')

@section('title', "Cek Jadwal - D'Borah Salon & Wedding")

@section('content')
    @php
        $namaBulan = [
            1 => 'Januari',
            2 => 'Februari',
            3 => 'Maret',
            4 => 'April',
            5 => 'Mei',
            6 => 'Juni',
            7 => 'Juli',
            8 => 'Agustus',
            9 => 'September',
            10 => 'Oktober',
            11 => 'November',
            12 => 'Desember',
        ];

        $awalBulan = $tanggalAwal->copy()->startOfMonth();
        $tanggalGrid = $awalBulan->copy()->subDays($awalBulan->dayOfWeekIso - 1);
        $tanggalDipilih = request('tanggal');
        $hariIni = now()->startOfDay();
    @endphp

    <main class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-navy-900 font-serif">Cek Jadwal</h1>
                <p class="text-slate-500 text-sm mt-1">Lihat ketersediaan jadwal reservasi</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

                    <div class="md:col-span-7 bg-slate-50 p-6 rounded-2xl border border-slate-200">

                        <div class="flex items-center justify-between mb-6">
                            <a href="{{ route('cek-jadwal', [
                                'bulan' => $tanggalAwal->copy()->subMonth()->month,
                                'tahun' => $tanggalAwal->copy()->subMonth()->year,
                            ]) }}"
                                class="w-9 h-9 rounded-xl border border-slate-200 bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100 transition">
                                <i class="w-4 h-4" data-lucide="chevron-left"></i>
                            </a>

                            <h2 class="text-base font-bold text-navy-900 font-serif">
                                {{ $namaBulan[$bulan] }} {{ $tahun }}
                            </h2>

                            <a href="{{ route('cek-jadwal', [
                                'bulan' => $tanggalAwal->copy()->addMonth()->month,
                                'tahun' => $tanggalAwal->copy()->addMonth()->year,
                            ]) }}"
                                class="w-9 h-9 rounded-xl border border-slate-200 bg-white flex items-center justify-center text-slate-600 hover:bg-slate-100 transition">
                                <i class="w-4 h-4" data-lucide="chevron-right"></i>
                            </a>
                        </div>

                        <div class="grid grid-cols-7 text-center text-xs font-bold text-slate-500 mb-3">
                            <div>Sen</div>
                            <div>Sel</div>
                            <div>Rab</div>
                            <div>Kam</div>
                            <div>Jum</div>
                            <div>Sab</div>
                            <div>Min</div>
                        </div>

                        <div class="grid grid-cols-7 gap-2 text-center text-xs sm:text-sm">

                            @for ($i = 0; $i < 42; $i++)
                                @php
                                    $tanggal = $tanggalGrid->copy()->addDays($i);
                                    $formatTanggal = $tanggal->format('Y-m-d');
                                    $tanggalSamaBulan = $tanggal->month == $bulan;
                                    $tanggalLewat = $tanggal->lt($hariIni);
                                    $tanggalDiblokir = in_array($formatTanggal, $tanggalBlokirGlobal);
                                    $tidakBisaDipilih = !$tanggalSamaBulan || $tanggalLewat || $tanggalDiblokir;
                                    $terpilih = $tanggalDipilih == $formatTanggal;

                                    $adaReservasi = $reservasiTerisi->contains(function ($item) use ($formatTanggal) {
                                        return \Carbon\Carbon::parse($item->tanggal_acara)->format('Y-m-d') == $formatTanggal;
                                    });
                                @endphp

                                @if (!$tanggalSamaBulan)
                                    <div class="p-2.5 rounded-xl text-slate-300">
                                        {{ $tanggal->day }}
                                    </div>
                                @elseif ($tanggalDiblokir)
                                    <div class="p-2.5 rounded-xl bg-red-100 text-red-700 border border-red-300 font-bold line-through"
                                        title="Tanggal diblokir">
                                        {{ $tanggal->day }}
                                    </div>
                                @elseif ($tanggalLewat)
                                    <div class="p-2.5 rounded-xl bg-slate-100 text-slate-400">
                                        {{ $tanggal->day }}
                                    </div>
                                @else
                                    <a href="{{ route('cek-jadwal', [
                                        'bulan' => $bulan,
                                        'tahun' => $tahun,
                                        'tanggal' => $formatTanggal,
                                    ]) }}"
                                        title="{{ $adaReservasi ? 'Sudah ada reservasi' : 'Jadwal tersedia' }}"
                                        class="p-2.5 rounded-xl transition font-semibold border
                                        {{ $terpilih
                                            ? 'bg-navy-900 text-white border-navy-900 shadow-md ring-2 ring-navy-200'
                                            : ($adaReservasi
                                                ? 'bg-green-100 text-green-800 border-green-300 hover:bg-green-200'
                                                : 'bg-white text-slate-700 border-slate-200 hover:bg-slate-100') }}">
                                        {{ $tanggal->day }}
                                    </a>
                                @endif
                            @endfor
                        </div>

                        <div class="flex flex-wrap gap-3 text-xs mt-6">
                            <div class="flex items-center gap-2">
                                <span class="w-3.5 h-3.5 rounded bg-navy-900"></span>
                                <span class="text-slate-600">Dipilih</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="w-3.5 h-3.5 rounded bg-green-200 border border-green-400"></span>
                                <span class="text-slate-600">Ada reservasi</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="w-3.5 h-3.5 rounded bg-slate-200"></span>
                                <span class="text-slate-600">Tidak tersedia</span>
                            </div>

                            <div class="flex items-center gap-2">
                                <span class="w-3.5 h-3.5 rounded bg-red-200 border border-red-400"></span>
                                <span class="text-slate-600">Diblokir</span>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-5 space-y-5">

                        <h2 class="text-base font-bold text-navy-900">Jadwal pada Tanggal Ini</h2>

                        @if ($tanggalDipilih)
                            <div class="p-4 bg-blue-50 border border-blue-200 rounded-xl text-sm text-blue-900">
                                <p class="text-xs text-blue-600 mb-1">Tanggal dipilih</p>
                                <span class="font-bold">
                                    {{ \Carbon\Carbon::parse($tanggalDipilih)->translatedFormat('d F Y') }}
                                </span>
                            </div>
                        @else
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-sm text-slate-500">
                                Pilih tanggal pada kalender untuk melihat jadwal.
                            </div>
                        @endif

                        @if ($tanggalDipilih)
                            <div>
                                <h3 class="text-sm font-bold text-slate-800 mb-3">
                                    Jam Layanan Tersedia
                                </h3>

                                <div class="space-y-2">
                                    @forelse ($jamTersedia as $item)
                                        <div class="py-3 px-4 rounded-xl border border-blue-200 bg-blue-50 flex items-center justify-between gap-3">
                                            <span class="text-sm font-medium text-slate-700">
                                                {{ ucfirst($item->layanan->nama_layanan) }}
                                            </span>

                                            <span class="text-sm text-blue-800 font-bold whitespace-nowrap">
                                                {{ \Carbon\Carbon::parse($item->jam_mulai)->format('H:i') }}
                                                -
                                                {{ \Carbon\Carbon::parse($item->jam_selesai)->format('H:i') }}
                                            </span>
                                        </div>
                                    @empty
                                        <div class="p-4 rounded-xl bg-slate-50 border border-slate-200 text-sm text-slate-500 text-center">
                                            Tidak ada jadwal layanan tersedia pada tanggal ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>

                            <div>
                                <h3 class="text-sm font-bold text-slate-800 mb-3">
                                    Reservasi Pelanggan Lain
                                </h3>

                                <div class="space-y-3">
                                    @forelse ($reservasiTanggal as $reservasi)
                                        <div class="p-4 rounded-xl border border-green-200 bg-green-50 space-y-3">

                                            <div class="flex items-center justify-between gap-2">
                                                <span class="text-xs font-bold text-slate-500">
                                                    {{ $reservasi->kode_reservasi }}
                                                </span>

                                                <span class="px-2.5 py-1 rounded-full text-xs font-bold
                                                    {{ $reservasi->status == 'dikonfirmasi'
                                                        ? 'bg-green-200 text-green-800'
                                                        : 'bg-amber-200 text-amber-800' }}">
                                                    {{ ucfirst($reservasi->status) }}
                                                </span>
                                            </div>

                                            <div>
                                                <p class="text-sm font-bold text-slate-800">
                                                    {{ $reservasi->user->name ?? 'Pelanggan' }}
                                                </p>

                                                <p class="text-xs text-slate-500 mt-1">
                                                    Jam acara
                                                </p>

                                                <p class="text-sm font-bold text-green-800">
                                                    {{ \Carbon\Carbon::parse($reservasi->waktu_acara)->format('H:i') }} WIB
                                                </p>
                                            </div>

                                            <div class="pt-2 border-t border-green-200">
                                                <p class="text-xs font-semibold text-slate-500 mb-1">
                                                    Layanan
                                                </p>

                                                <p class="text-sm text-slate-700">
                                                    @forelse ($reservasi->detailReservasi as $detail)
                                                        {{ $detail->layanan->nama_layanan ?? 'Layanan' }}{{ !$loop->last ? ', ' : '' }}
                                                    @empty
                                                        Belum ada detail layanan
                                                    @endforelse
                                                </p>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="p-4 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-500 text-center">
                                            Belum ada reservasi pelanggan lain pada tanggal ini.
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        @endif

                        <div class="pt-2">
                            <a class="w-full py-3.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition
                                {{ !$tanggalDipilih ? 'opacity-50 pointer-events-none' : '' }}"
                                href="{{ $tanggalDipilih ? route('reservasi.index', ['tanggal' => $tanggalDipilih]) : '#' }}">
                                Pilih Jadwal
                                <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-footer />
@endsection
