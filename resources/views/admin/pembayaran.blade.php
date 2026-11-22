@extends('layouts.admin')
@section('admin_title', 'Rekap Pembayaran')
@section('admin_description', 'Pantau transaksi pelanggan')
@section('title', "Rekap Pembayaran - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">

            <div
                class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex flex-1 flex-wrap items-center gap-3 w-full">
                    <div class="relative flex-1 min-w-[200px]">
                        <i class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" data-lucide="search"></i>
                        <form id="form-pencarian" action="{{ route('admin.pembayaran.index') }}" method="GET"
                            class="relative flex-1 min-w-[200px]">
                            <i class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" data-lucide="search"></i>

                            <input name="search" value="{{ request('search') }}"
                                class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600"
                                placeholder="Cari nama pelanggan..." type="text" />
                        </form>
                    </div>
                    <select name="status" onchange="this.form.submit()" form="form-pencarian"
                        class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">

                        <option value="">Semua Status</option>
                        <option value="berhasil" {{ request('status') == 'berhasil' ? 'selected' : '' }}>Berhasil</option>
                        <option value="menunggu" {{ request('status') == 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="ditolak" {{ request('status') == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <a href="{{ route('admin.pembayaran.export') }}"
                    class="px-4 py-2 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-xl flex items-center gap-2 shadow-sm transition shrink-0">
                    <i class="w-3.5 h-3.5" data-lucide="download"></i> Export
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead
                            class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/60">
                            <tr>
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Nama Pelanggan</th>
                                <th class="py-3.5 px-4">Tanggal</th>
                                <th class="py-3.5 px-4">Metode</th>
                                <th class="py-3.5 px-4">Jumlah</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse ($pembayaran as $item)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">{{ $loop->iteration }}</td>

                                    <td class="py-3.5 px-4 font-semibold text-slate-900">
                                        {{ $item->reservasi->user->name ?? '-' }}
                                    </td>

                                    <td class="py-3.5 px-4 text-slate-500">
                                        {{ $item->tanggal_pembayaran ? \Carbon\Carbon::parse($item->tanggal_pembayaran)->format('d/m/Y') : '-' }}
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <span class="px-2 py-0.5 rounded bg-blue-50 text-blue-700 font-bold text-[10px]">
                                            {{ strtoupper($item->metode_pembayaran) }}
                                        </span>
                                    </td>

                                    <td class="py-3.5 px-4 font-bold text-slate-900">
                                        Rp {{ number_format($item->jumlah_bayar, 0, ',', '.') }}
                                    </td>

                                    <td class="py-3.5 px-4">
                                        @if ($item->status === 'berhasil')
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                                Berhasil
                                            </span>
                                        @elseif ($item->status === 'menunggu')
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">
                                                Menunggu
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-4 text-center">
                                        <a href="{{ route('admin.reservasi.show', $item->reservasi->id_reservasi) }}"
                                            class="px-2.5 py-1 bg-navy-900 hover:bg-navy-800 text-white rounded-lg text-xs font-medium transition">
                                            Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-slate-400">
                                        Belum ada data pembayaran.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
@endsection
