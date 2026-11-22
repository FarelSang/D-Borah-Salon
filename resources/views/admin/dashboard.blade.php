@extends('layouts.admin')
@section('admin_title', 'Dashboard')
@section('admin_description', 'Dashboard Admin D’Borah Salon & Wedding')
@section('title', "Dashboard Admin - D'Borah Salon & Wedding")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">

            <div
                class="bg-linear-to-r from-blue-50 via-white to-blue-50/30 rounded-3xl border border-slate-200/80 p-6 sm:p-8 flex items-center justify-between relative overflow-hidden shadow-sm">
                <div class="space-y-2 z-10 max-w-xl">
                    <h2 class="text-2xl font-bold font-serif text-navy-900">D'Borah Salon &amp; Wedding</h2>
                    <p class="text-sm font-semibold text-slate-600">Cantik di setiap momen spesial Anda</p>
                </div>
                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-2xl overflow-hidden border-2 border-white shadow-md shrink-0">
                    <img alt="Bride Avatar" class="w-full h-full object-cover"
                        src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=400&amp;q=80" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-medium text-slate-400 block mb-1">Total Reservasi</span>
                        <span class="text-2xl font-extrabold text-navy-900">{{ $totalReservasi }}</span>
                        <div class="mt-2 flex items-center gap-1 text-[11px] text-emerald-600 font-semibold">
                            <i class="w-3 h-3" data-lucide="trending-up"></i> +12%
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center">
                        <i class="w-6 h-6" data-lucide="calendar"></i>
                    </div>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-medium text-slate-400 block mb-1">Total Pendapatan</span>
                        <span class="text-2xl font-extrabold text-navy-900">Rp
                            {{ number_format($totalPendapatan, 0, ',', '.') }}</span>
                        <div class="mt-2 flex items-center gap-1 text-[11px] text-emerald-600 font-semibold">
                            <i class="w-3 h-3" data-lucide="trending-up"></i> +15%
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                        <i class="w-6 h-6" data-lucide="wallet"></i>
                    </div>
                </div>

                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-medium text-slate-400 block mb-1">Total Pelanggan</span>
                        <span class="text-2xl font-extrabold text-navy-900">{{ $totalPelanggan }}</span>
                        <div class="mt-2 flex items-center gap-1 text-[11px] text-emerald-600 font-semibold">
                            <i class="w-3 h-3" data-lucide="trending-up"></i> +10%
                        </div>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
                        <i class="w-6 h-6" data-lucide="users"></i>
                    </div>
                </div>


                <div
                    class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
                    <div>
                        <span class="text-xs font-medium text-slate-400 block mb-1">Layanan Terpopuler</span>
                        <span class="text-lg font-extrabold text-navy-900">
                            {{ $layananTerpopuler->layanan->nama_layanan ?? 'Belum ada data' }}
                        </span>
                        <span class="text-[11px] text-slate-400 block mt-1">
                            ({{ $layananTerpopuler->total_dipesan ?? 0 }} Pesanan)
                        </span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="w-6 h-6" data-lucide="star"></i>
                    </div>
                </div>

            </div>




            <div class="bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-sm font-bold text-slate-800">Reservasi Terbaru</h3>
                    <a class="text-xs font-semibold text-navy-800 hover:underline"
                        href="{{ route('admin.reservasi.index') }}">Lihat Semua →</a>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead class="text-slate-400 border-b border-slate-100 font-semibold">
                            <tr>
                                <th class="pb-3">No</th>
                                <th class="pb-3">Nama Pelanggan</th>
                                <th class="pb-3">Layanan</th>
                                <th class="pb-3">Tanggal</th>
                                <th class="pb-3 text-right">Status</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse ($reservasiTerbaru as $index => $item)
                                @php
                                    $daftarLayanan = $item->detailReservasi
                                        ->pluck('layanan.nama_layanan')
                                        ->filter()
                                        ->unique()
                                        ->implode(', ');

                                    if ($daftarLayanan === '') {
                                        $daftarLayanan = $item->detailReservasi
                                            ->whereNotNull('id_detail_busana')
                                            ->isNotEmpty()
                                            ? 'Penyewaan Busana'
                                            : '-';
                                    }

                                    $statusClass = match ($item->status) {
                                        'menunggu' => 'bg-amber-100 text-amber-700',
                                        'dikonfirmasi' => 'bg-blue-100 text-blue-700',
                                        'selesai' => 'bg-emerald-100 text-emerald-700',
                                        'ditolak', 'dibatalkan' => 'bg-rose-100 text-rose-700',
                                        default => 'bg-slate-100 text-slate-600',
                                    };
                                @endphp

                                <tr>
                                    <td class="py-3">{{ $index + 1 }}</td>

                                    <td class="py-3 font-semibold text-slate-900">
                                        {{ $item->user->name ?? '-' }}
                                    </td>

                                    <td class="py-3">
                                        {{ $daftarLayanan }}
                                    </td>

                                    <td class="py-3 text-slate-400">
                                        {{ $item->tanggal_reservasi ? \Carbon\Carbon::parse($item->tanggal_reservasi)->format('d/m/Y') : '-' }}
                                    </td>

                                    <td class="py-3 text-right">
                                        <span class="px-2 py-0.5 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                            {{ ucfirst($item->status ?? 'Tidak diketahui') }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-8 text-center text-slate-400">
                                        Belum ada data reservasi.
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
