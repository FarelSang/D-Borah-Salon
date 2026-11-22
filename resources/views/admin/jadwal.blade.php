@extends('layouts.admin')
@section('admin_title', 'Kelola Jadwal')
@section('admin_description', 'Atur jadwal reservasi dan ketersediaan')
@section('title', "Kelola Jadwal - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">


                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

                    <div class="flex items-center justify-between mb-6 gap-2">
                        <a href="{{ route('admin.jadwal.index', [
                            'month' => $currentMonth->copy()->subMonth()->format('Y-m'),
                            'date' => $currentMonth->copy()->subMonth()->startOfMonth()->format('Y-m-d'),
                        ]) }}"
                            class="text-xs font-semibold text-slate-600 hover:text-navy-900 flex items-center gap-1">
                            <i class="w-3.5 h-3.5" data-lucide="chevron-left"></i>
                            <span>Bulan Sebelumnya</span>
                        </a>

                        <h2 class="text-base font-bold text-navy-900 font-serif whitespace-nowrap">
                            {{ $currentMonth->translatedFormat('F Y') }}
                        </h2>

                        <a href="{{ route('admin.jadwal.index', [
                            'month' => $currentMonth->copy()->addMonth()->format('Y-m'),
                            'date' => $currentMonth->copy()->addMonth()->startOfMonth()->format('Y-m-d'),
                        ]) }}"
                            class="text-xs font-semibold text-slate-600 hover:text-navy-900 flex items-center gap-1">
                            <span>Bulan Berikutnya</span>
                            <i class="w-3.5 h-3.5" data-lucide="chevron-right"></i>
                        </a>
                    </div>

                    <div class="grid grid-cols-7 text-center text-xs font-bold text-slate-400 mb-3 uppercase">
                        <div>Sen</div>
                        <div>Sel</div>
                        <div>Rab</div>
                        <div>Kam</div>
                        <div>Jum</div>
                        <div>Sab</div>
                        <div>Min</div>
                    </div>

                    <div class="grid grid-cols-7 gap-2 text-center text-xs">
                        @foreach ($calendarDays as $day)
                            <a href="{{ route('admin.jadwal.index', [
                                'month' => $currentMonth->format('Y-m'),
                                'date' => $day['date']->format('Y-m-d'),
                            ]) }}"
                                class="p-2.5 rounded-xl transition
                                    {{ !$day['isCurrentMonth'] ? 'text-slate-300' : 'text-slate-700 hover:bg-slate-100' }}
                                    {{ $day['isBooked'] ? 'bg-green-100 text-green-700 font-bold hover:bg-green-200' : '' }}
                                    {{ $day['isSelected'] && !$day['isBooked'] ? 'bg-blue-600 text-white font-bold shadow-sm hover:bg-blue-700' : '' }}
                                    {{ $day['isSelected'] && $day['isBooked'] ? 'ring-2 ring-green-600 font-bold' : '' }}
                                    {{ $day['isToday'] && !$day['isSelected'] && !$day['isBooked'] ? 'border border-blue-500 text-blue-600 font-bold' : '' }}
                                    {{ $day['isBlocked'] && !$day['isBooked'] && !$day['isSelected'] && !$day['isToday'] ? 'bg-red-100 text-red-600 font-bold' : '' }}">
                                {{ $day['date']->format('j') }}
                            </a>
                        @endforeach
                    </div>

                </div>


                <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                    <div>
                        <h3 class="text-base font-bold text-navy-900">Detail Jadwal</h3>
                        <p class="text-xs text-slate-500 mt-0.5">
                            {{ $selectedDate->translatedFormat('d F Y') }}
                        </p>
                    </div>


                    <div class="space-y-3">
                        @if ($reservasiTanggal->isNotEmpty())
                            <div class="mb-4">
                                <p class="text-xs font-bold text-green-700 mb-3">
                                    Reservasi Pelanggan ({{ $reservasiTanggal->count() }})
                                </p>

                                @foreach ($reservasiTanggal as $reservasi)
                                    <div class="p-4 mb-3 rounded-xl border border-green-200 bg-green-50">
                                        <div class="flex justify-between items-start gap-2">
                                            <div>
                                                <p class="text-sm font-bold text-slate-800">
                                                    {{ $reservasi->user->name ?? 'Pelanggan' }}
                                                </p>
                                                <p class="text-xs text-slate-500 mt-1">
                                                    {{ $reservasi->kode_reservasi }}
                                                </p>
                                            </div>

                                            <span
                                                class="px-2 py-1 rounded-full bg-green-100 text-green-700 text-[10px] font-bold">
                                                {{ ucfirst($reservasi->status) }}
                                            </span>
                                        </div>

                                        <div class="mt-3 text-xs text-slate-600 space-y-1.5">
                                            <p>
                                                <span class="font-semibold">Jam:</span>
                                                {{ $reservasi->waktu_acara ?? '-' }}
                                            </p>

                                            <p>
                                                <span class="font-semibold">Layanan:</span>
                                                {{ $reservasi->detailReservasi->map(fn($detail) => $detail->layanan?->nama_layanan)->filter()->unique()->implode(', ') ?: 'Penyewaan Busana' }}
                                            </p>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                        @if ($blokirJadwal->isNotEmpty())
                            <div class="mb-2">
                                <p class="text-xs font-bold text-red-600 mb-2">Jadwal Diblokir</p>
                            </div>

                            @foreach ($blokirJadwal as $blokir)
                                <div class="p-3.5 rounded-xl border border-red-100 bg-red-50/60">
                                    <div class="flex items-start gap-2.5">
                                        <span class="w-2.5 h-2.5 rounded-full bg-red-500 mt-1"></span>

                                        <div class="flex-1 min-w-0">
                                            <p class="text-xs font-bold text-slate-800">
                                                {{ $blokir->layanan?->nama_layanan ?? 'Semua Layanan' }}
                                            </p>

                                            <p class="text-xs text-slate-600 mt-1">
                                                {{ \Carbon\Carbon::parse($blokir->tanggal_mulai)->translatedFormat('d F Y') }}
                                                @if ($blokir->tanggal_mulai != $blokir->tanggal_selesai)
                                                    -
                                                    {{ \Carbon\Carbon::parse($blokir->tanggal_selesai)->translatedFormat('d F Y') }}
                                                @endif
                                            </p>

                                            @if ($blokir->alasan)
                                                <p class="text-xs text-slate-500 mt-1">{{ $blokir->alasan }}</p>
                                            @endif
                                        </div>

                                        <form action="{{ route('admin.jadwal.blokir.destroy', $blokir->id_blokir) }}"
                                            method="POST"
                                            onsubmit="return confirm('Yakin ingin menghapus blokir jadwal ini?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                class="p-1.5 rounded-lg text-red-500 hover:bg-red-100 transition"
                                                title="Hapus blokir">
                                                <i class="w-4 h-4" data-lucide="trash-2"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if ($ketersediaan->isNotEmpty())
                            <div class="mb-2">
                                <p class="text-xs font-bold text-slate-700">Ketersediaan Layanan</p>
                            </div>

                            @foreach ($ketersediaan as $jadwal)
                                <div
                                    class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/60 flex items-center justify-between gap-3">
                                    <div class="flex items-center gap-2.5 min-w-0">
                                        <span class="w-2.5 h-2.5 rounded-full bg-blue-600 shrink-0"></span>

                                        <div class="min-w-0">
                                            <p class="text-xs font-semibold text-slate-800">
                                                {{ $jadwal->jam_mulai }} - {{ $jadwal->jam_selesai }}
                                            </p>

                                            <p class="text-[11px] text-slate-500 mt-1">
                                                {{ $jadwal->layanan?->nama_layanan ?? 'Layanan' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        @endif

                        @if ($blokirJadwal->isEmpty() && $ketersediaan->isEmpty())
                            <div class="p-6 rounded-xl border border-dashed border-slate-200 text-center">
                                <i class="w-8 h-8 text-slate-400 mx-auto mb-2" data-lucide="calendar-x"></i>
                                <p class="text-xs font-semibold text-slate-500">
                                    Belum ada jadwal atau ketersediaan pada tanggal ini.
                                </p>
                            </div>
                        @endif

                    </div>

                    <div class="pt-2">
                        <details class="group">
                            <summary
                                class="list-none cursor-pointer w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                                <i class="w-4 h-4" data-lucide="clock"></i>
                                Atur Ketersediaan Layanan
                            </summary>

                            <form action="{{ route('admin.jadwal.ketersediaan.store') }}" method="POST"
                                class="mt-4 p-4 rounded-2xl border border-slate-200 space-y-4">
                                @csrf

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-2">Layanan</label>
                                    <select name="id_layanan" required
                                        class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">Pilih Layanan</option>
                                        @foreach ($daftarLayanan as $layanan)
                                            <option value="{{ $layanan->id_layanan }}">
                                                {{ $layanan->nama_layanan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-2">Hari</label>

                                    <div class="grid grid-cols-2 gap-2">
                                        @foreach ([
            'senin' => 'Senin',
            'selasa' => 'Selasa',
            'rabu' => 'Rabu',
            'kamis' => 'Kamis',
            'jumat' => 'Jumat',
            'sabtu' => 'Sabtu',
            'minggu' => 'Minggu',
        ] as $value => $label)
                                            <label
                                                class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 cursor-pointer hover:bg-blue-50 transition">
                                                <input type="checkbox" name="hari[]" value="{{ $value }}"
                                                    class="rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                                                <span class="text-xs font-medium text-slate-700">{{ $label }}</span>
                                            </label>
                                        @endforeach
                                    </div>
                                </div>

                                <div class="grid grid-cols-2 gap-3">
                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-2">Jam Mulai</label>
                                        <input type="time" name="jam_mulai" value="07:00" required
                                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="block text-xs font-semibold text-slate-700 mb-2">Jam Selesai</label>
                                        <input type="time" name="jam_selesai" value="16:00" required
                                            class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                    </div>
                                </div>

                                <button type="submit"
                                    class="w-full py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                    Simpan Ketersediaan
                                </button>
                            </form>
                        </details>
                    </div>


                    <div class="mt-4 space-y-3">
                        <div class="flex items-center justify-between">
                            <h4 class="text-xs font-bold text-slate-700">Daftar Ketersediaan Mingguan</h4>
                            <span class="text-[10px] text-slate-400">
                                {{ $semuaKetersediaan->count() }} jadwal
                            </span>
                        </div>

                        @if ($semuaKetersediaan->isNotEmpty())
                            @php
                                $urutanHari = ['senin', 'selasa', 'rabu', 'kamis', 'jumat', 'sabtu', 'minggu'];

                                $namaHari = [
                                    'senin' => 'Senin',
                                    'selasa' => 'Selasa',
                                    'rabu' => 'Rabu',
                                    'kamis' => 'Kamis',
                                    'jumat' => 'Jumat',
                                    'sabtu' => 'Sabtu',
                                    'minggu' => 'Minggu',
                                ];
                            @endphp

                            @foreach ($urutanHari as $hari)
                                @php
                                    $jadwalHari = $semuaKetersediaan->where('hari', $hari);
                                @endphp

                                @if ($jadwalHari->isNotEmpty())
                                    <div class="rounded-xl border border-slate-200 overflow-hidden">
                                        <div class="px-3 py-2 bg-slate-50 border-b border-slate-200">
                                            <p class="text-xs font-bold text-slate-700">
                                                {{ $namaHari[$hari] }}
                                            </p>
                                        </div>

                                        <div class="divide-y divide-slate-100">


                                            @foreach ($jadwalHari as $jadwal)
                                                <div class="p-3 flex items-center justify-between gap-3">
                                                    <div class="min-w-0">
                                                        <p class="text-xs font-semibold text-slate-800">
                                                            {{ $jadwal->layanan?->nama_layanan ?? 'Layanan' }}
                                                        </p>
                                                        <p class="text-[11px] text-slate-500 mt-1">
                                                            {{ substr($jadwal->jam_mulai, 0, 5) }}
                                                            -
                                                            {{ substr($jadwal->jam_selesai, 0, 5) }}
                                                        </p>
                                                    </div>

                                                    <div class="flex items-center gap-1 shrink-0">
                                                        <details class="w-full">
                                                            <summary
                                                                class="list-none cursor-pointer p-1.5 rounded-lg text-blue-600 hover:bg-blue-100 transition"
                                                                title="Edit ketersediaan">
                                                                <i class="w-4 h-4" data-lucide="pencil"></i>
                                                            </summary>

                                                            <div
                                                                class="mt-3 w-full p-4 bg-blue-50 rounded-xl border border-blue-200">
                                                                <form
                                                                    action="{{ route('admin.jadwal.ketersediaan.update', $jadwal->id_ketersediaan) }}"
                                                                    method="POST" class="space-y-3">
                                                                    @csrf
                                                                    @method('PUT')

                                                                    <div>
                                                                        <label
                                                                            class="block text-xs font-semibold text-slate-700 mb-1">
                                                                            Jam Mulai
                                                                        </label>
                                                                        <input type="time" name="jam_mulai"
                                                                            value="{{ substr($jadwal->jam_mulai, 0, 5) }}"
                                                                            required
                                                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                                    </div>

                                                                    <div>
                                                                        <label
                                                                            class="block text-xs font-semibold text-slate-700 mb-1">
                                                                            Jam Selesai
                                                                        </label>
                                                                        <input type="time" name="jam_selesai"
                                                                            value="{{ substr($jadwal->jam_selesai, 0, 5) }}"
                                                                            required
                                                                            class="w-full px-3 py-2 rounded-lg border border-slate-200 text-xs focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                                    </div>

                                                                    <button type="submit"
                                                                        class="w-full py-2 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold transition">
                                                                        Simpan Perubahan
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </details>

                                                        <form
                                                            action="{{ route('admin.jadwal.ketersediaan.destroy', $jadwal->id_ketersediaan) }}"
                                                            method="POST"
                                                            onsubmit="return confirm('Yakin ingin menghapus ketersediaan layanan ini?')">
                                                            @csrf
                                                            @method('DELETE')

                                                            <button type="submit"
                                                                class="p-1.5 rounded-lg text-red-500 hover:bg-red-100 transition"
                                                                title="Hapus ketersediaan">
                                                                <i class="w-4 h-4" data-lucide="trash-2"></i>
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @endforeach


                                        </div>
                                    </div>
                                @endif
                            @endforeach
                        @else
                            <div class="p-5 rounded-xl border border-dashed border-slate-200 text-center">
                                <i class="w-7 h-7 text-slate-400 mx-auto mb-2" data-lucide="clock"></i>
                                <p class="text-xs font-semibold text-slate-500">
                                    Belum ada ketersediaan layanan yang diatur.
                                </p>
                            </div>
                        @endif
                    </div>


                    <div class="pt-2">
                        <details class="group">
                            <summary
                                class="list-none cursor-pointer w-full py-3 px-4 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                                <i class="w-4 h-4" data-lucide="plus"></i>
                                Tambah Blokir Jadwal
                            </summary>

                            <form action="{{ route('admin.jadwal.blokir.store') }}" method="POST"
                                class="mt-4 p-4 rounded-2xl border border-slate-200 space-y-4">
                                @csrf

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-2">
                                        Layanan
                                    </label>

                                    <select name="id_layanan"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                        <option value="">Semua Layanan</option>

                                        @foreach ($daftarLayanan as $layanan)
                                            <option value="{{ $layanan->id_layanan }}">
                                                {{ $layanan->nama_layanan }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-2">
                                        Tanggal Mulai
                                    </label>

                                    <input type="date" name="tanggal_mulai"
                                        value="{{ $selectedDate->format('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-2">
                                        Tanggal Selesai
                                    </label>

                                    <input type="date" name="tanggal_selesai"
                                        value="{{ $selectedDate->format('Y-m-d') }}" required
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs focus:ring-2 focus:ring-blue-500 focus:outline-none">
                                </div>

                                <div>
                                    <label class="block text-xs font-semibold text-slate-700 mb-2">
                                        Alasan Blokir
                                    </label>

                                    <textarea name="alasan" rows="3" maxlength="255"
                                        placeholder="Contoh: Libur, maintenance, atau acara internal"
                                        class="w-full rounded-xl border border-slate-200 px-3 py-2.5 text-xs resize-none focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                                </div>

                                <button type="submit"
                                    class="w-full py-3 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs transition">
                                    Simpan Blokir
                                </button>
                            </form>
                        </details>
                    </div>

                </div>
            </div>
        </main>
    </div>
@endsection
