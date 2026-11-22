@extends('layouts.admin')
@section('admin_title', 'Data Reservasi')
@section('admin_description', 'Kelola data reservasi pelanggan')
@section('title', "Data Reservasi - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">

            <div
                class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">

                <form action="{{ route('admin.reservasi.index') }}" method="GET"
                    class="flex flex-1 flex-wrap items-center gap-3 w-full">

                    <div class="relative flex-1 min-w-[200px]">
                        <i class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" data-lucide="search"></i>

                        <input name="search" value="{{ request('search') }}"
                            class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600"
                            placeholder="Cari nama pelanggan atau kode reservasi..." type="text" />
                    </div>

                    <select name="status" onchange="this.form.submit()"
                        class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">

                        <option value="">Semua Status</option>
                        <option value="menunggu" {{ request('status') === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
                        <option value="dikonfirmasi" {{ request('status') === 'dikonfirmasi' ? 'selected' : '' }}>
                            Dikonfirmasi</option>
                        <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                        <option value="selesai" {{ request('status') === 'selesai' ? 'selected' : '' }}>Selesai</option>
                        <option value="dibatalkan" {{ request('status') === 'dibatalkan' ? 'selected' : '' }}>Dibatalkan
                        </option>
                    </select>

                    <select name="kategori_pesanan" onchange="this.form.submit()"
                        class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">

                        <option value="">Semua Pesanan</option>
                        <option value="layanan" {{ request('kategori_pesanan') === 'layanan' ? 'selected' : '' }}>
                            Layanan
                        </option>
                        <option value="busana" {{ request('kategori_pesanan') === 'busana' ? 'selected' : '' }}>
                            Sewa Busana
                        </option>
                    </select>

                </form>

                <a href="{{ route('admin.reservasi.export', request()->query()) }}"
                    class="px-4 py-2 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-xl flex items-center gap-2 shadow-sm transition shrink-0">
                    <i class="w-3.5 h-3.5" data-lucide="download"></i>
                    Export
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
                                <th class="py-3.5 px-4">Layanan</th>
                                <th class="py-3.5 px-4">Tanggal &amp; Jam</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse ($reservasi as $index => $item)
                                <tr class="hover:bg-slate-50 transition">
                                    <td class="py-4 px-4">
                                        {{ $index + 1 }}
                                    </td>

                                    <td class="py-4 px-4">
                                        <div class="font-semibold text-slate-800">
                                            {{ $item->user->name ?? 'Pelanggan' }}
                                        </div>
                                        <div class="text-[10px] text-slate-400">
                                            {{ $item->kode_reservasi }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-4">
                                        @forelse ($item->detailReservasi as $detail)
                                            <div class="mb-1">
                                                {{ $detail->layanan->nama_layanan ?? ($detail->detailBusana->busana->nama_busana ?? 'Busana') }}
                                            </div>
                                        @empty
                                            <span class="text-slate-400">Belum ada detail</span>
                                        @endforelse
                                    </td>

                                    <td class="py-4 px-4 whitespace-nowrap">
                                        <div>
                                            {{ \Carbon\Carbon::parse($item->tanggal_acara)->format('d M Y') }}
                                        </div>
                                        <div class="text-slate-400 text-[11px]">
                                            {{ $item->waktu_acara }}
                                        </div>
                                    </td>

                                    <td class="py-4 px-4">
                                        @php
                                            $statusClass = match ($item->status) {
                                                'menunggu' => 'bg-amber-100 text-amber-700',
                                                'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                                                'selesai' => 'bg-emerald-100 text-emerald-700',
                                                'dibatalkan' => 'bg-red-100 text-red-700',
                                                default => 'bg-slate-100 text-slate-600',
                                            };
                                        @endphp

                                        <span class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                            {{ ucfirst($item->status) }}
                                        </span>
                                    </td>

                                    <td class="py-4 px-4 text-center">
                                        <a href="{{ route('admin.reservasi.show', $item->id_reservasi) }}"
                                            class="inline-flex items-center justify-center w-8 h-8 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-100 transition">
                                            <i data-lucide="eye" class="w-4 h-4"></i>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="py-12 text-center text-slate-400">
                                        Belum ada data reservasi.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    @if ($reservasi->hasPages())
                        @if ($reservasi->onFirstPage())
                            <button disabled
                                class="w-7 h-7 rounded-lg border border-slate-200 text-slate-300 font-bold text-xs flex items-center justify-center cursor-not-allowed">
                                <i class="w-3.5 h-3.5" data-lucide="chevron-left"></i>
                            </button>
                        @else
                            <a href="{{ $reservasi->previousPageUrl() }}"
                                class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs flex items-center justify-center">
                                <i class="w-3.5 h-3.5" data-lucide="chevron-left"></i>
                            </a>
                        @endif

                        @foreach ($reservasi->getUrlRange(1, $reservasi->lastPage()) as $page => $url)
                            <a href="{{ $url }}"
                                class="w-7 h-7 rounded-lg {{ $reservasi->currentPage() == $page ? 'bg-navy-900 text-white' : 'border border-slate-200 text-slate-600 hover:bg-slate-50' }} font-bold text-xs flex items-center justify-center">
                                {{ $page }}
                            </a>
                        @endforeach

                        @if ($reservasi->hasMorePages())
                            <a href="{{ $reservasi->nextPageUrl() }}"
                                class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs flex items-center justify-center">
                                <i class="w-3.5 h-3.5" data-lucide="chevron-right"></i>
                            </a>
                        @else
                            <button disabled
                                class="w-7 h-7 rounded-lg border border-slate-200 text-slate-300 font-bold text-xs flex items-center justify-center cursor-not-allowed">
                                <i class="w-3.5 h-3.5" data-lucide="chevron-right"></i>
                            </button>
                        @endif
                    @endif
                </div>
            </div>
        </main>
    </div>
@endsection
