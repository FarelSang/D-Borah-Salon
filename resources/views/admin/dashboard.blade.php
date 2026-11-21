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
                        <span class="text-2xl font-extrabold text-navy-900">128</span>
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
                        <span class="text-2xl font-extrabold text-navy-900">Rp 18,4 jt</span>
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
                        <span class="text-2xl font-extrabold text-navy-900">243</span>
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
                        <span class="text-lg font-extrabold text-navy-900">Make Up</span>
                        <span class="text-[11px] text-slate-400 block mt-1">(45 Reservasi)</span>
                    </div>
                    <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
                        <i class="w-6 h-6" data-lucide="star"></i>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
                    <div class="flex items-center justify-between mb-6">
                        <h3 class="text-sm font-bold text-slate-800">Grafik Pendapatan</h3>
                        <select
                            class="text-xs text-slate-600 border border-slate-200 rounded-lg px-2.5 py-1 focus:outline-none">
                            <option>6 Bulan Terakhir</option>
                            <option>Tahun Ini</option>
                        </select>
                    </div>

                    <div class="h-60 relative w-full pt-4">
                        <svg class="w-full h-44 overflow-visible" viewbox="0 0 500 150">

                            <line stroke="#f1f5f9" stroke-width="1" x1="0" x2="500" y1="0"
                                y2="0"></line>
                            <line stroke="#f1f5f9" stroke-width="1" x1="0" x2="500" y1="50"
                                y2="50"></line>
                            <line stroke="#f1f5f9" stroke-width="1" x1="0" x2="500" y1="100"
                                y2="100"></line>
                            <line stroke="#f1f5f9" stroke-width="1" x1="0" x2="500" y1="150"
                                y2="150"></line>

                            <path d="M 10,130 Q 100,110 180,85 T 320,50 T 480,20 L 480,150 L 10,150 Z"
                                fill="url(#blue-gradient)" opacity="0.2"></path>

                            <defs>
                                <lineargradient id="blue-gradient" x1="0%" x2="0%" y1="0%"
                                    y2="100%">
                                    <stop offset="0%" stop-color="#2563eb"></stop>
                                    <stop offset="100%" stop-color="#ffffff"></stop>
                                </lineargradient>
                            </defs>

                            <path d="M 10,130 Q 100,110 180,85 T 320,50 T 480,20" fill="none" stroke="#2563eb"
                                stroke-linecap="round" stroke-width="3"></path>

                            <circle cx="10" cy="130" fill="#2563eb" r="4" stroke="#ffffff"
                                stroke-width="2"></circle>
                            <circle cx="100" cy="115" fill="#2563eb" r="4" stroke="#ffffff"
                                stroke-width="2"></circle>
                            <circle cx="180" cy="85" fill="#2563eb" r="4" stroke="#ffffff"
                                stroke-width="2"></circle>
                            <circle cx="280" cy="65" fill="#2563eb" r="4" stroke="#ffffff"
                                stroke-width="2"></circle>
                            <circle cx="380" cy="38" fill="#2563eb" r="4" stroke="#ffffff"
                                stroke-width="2"></circle>
                            <circle cx="480" cy="20" fill="#2563eb" r="4" stroke="#ffffff"
                                stroke-width="2"></circle>
                        </svg>

                        <div class="flex justify-between text-[11px] text-slate-400 mt-4 px-2">
                            <span>Jan</span>
                            <span>Feb</span>
                            <span>Mar</span>
                            <span>Apr</span>
                            <span>Mei</span>
                            <span>Jun</span>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 bg-white p-6 rounded-2xl border border-slate-200/80 shadow-sm">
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
                                <tr>
                                    <td class="py-3">1</td>
                                    <td class="py-3 font-semibold text-slate-900">Siti Aisyah</td>
                                    <td class="py-3">Make Up + Hair Do</td>
                                    <td class="py-3 text-slate-400">25/10/2026</td>
                                    <td class="py-3 text-right">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-amber-100 text-amber-700">Menunggu</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3">2</td>
                                    <td class="py-3 font-semibold text-slate-900">Dinda Putri</td>
                                    <td class="py-3">Paket Wedding</td>
                                    <td class="py-3 text-slate-400">24/10/2026</td>
                                    <td class="py-3 text-right">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">Dikonfirmasi</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3">3</td>
                                    <td class="py-3 font-semibold text-slate-900">Rina Maulida</td>
                                    <td class="py-3">Hair Do</td>
                                    <td class="py-3 text-slate-400">23/10/2026</td>
                                    <td class="py-3 text-right">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Selesai</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3">4</td>
                                    <td class="py-3 font-semibold text-slate-900">Nadya Khoirunnisa</td>
                                    <td class="py-3">Make Up</td>
                                    <td class="py-3 text-slate-400">22/10/2026</td>
                                    <td class="py-3 text-right">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-rose-100 text-rose-700">Dibatalkan</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td class="py-3">5</td>
                                    <td class="py-3 font-semibold text-slate-900">Fitria Rahma</td>
                                    <td class="py-3">Paket Make Up</td>
                                    <td class="py-3 text-slate-400">21/10/2026</td>
                                    <td class="py-3 text-right">
                                        <span
                                            class="px-2 py-0.5 rounded-full text-[10px] font-bold bg-blue-100 text-blue-700">Dikonfirmasi</span>
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
