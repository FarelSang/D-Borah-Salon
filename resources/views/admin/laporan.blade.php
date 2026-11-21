@extends('layouts.admin')

@section('title', "Laporan - Admin D'Borah")

@section('admin_content')
<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

<header class="bg-white border-b border-slate-200/80 h-16 px-6 flex items-center justify-between sticky top-0 z-40">
<div>
<h1 class="text-base font-bold text-slate-800">Laporan</h1>
<p class="text-xs text-slate-400">Lihat laporan dan analisis bisnis</p>
</div>
<div class="flex items-center gap-4">
<button class="relative p-2 text-slate-500 hover:text-navy-900 transition">
<i class="w-5 h-5" data-lucide="bell"></i>
<span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full"></span>
</button>
<a class="flex items-center gap-2.5 pl-3 border-l border-slate-200" href="{{ route('admin.profil') }}">
<div class="w-8 h-8 rounded-full bg-navy-900 text-white flex items-center justify-center font-bold text-xs">
                        A
                    </div>
<span class="text-xs font-semibold text-slate-800">Admin</span>
<i class="w-3.5 h-3.5 text-slate-400" data-lucide="chevron-down"></i>
</a>
</div>
</header>

<main class="p-6 sm:p-8 space-y-6">

<div class="flex flex-col sm:flex-row items-center justify-between gap-4">

<div class="flex items-center gap-2 bg-slate-200/70 p-1 rounded-2xl self-start">
<button class="px-4 py-2 rounded-xl bg-white text-navy-900 font-bold text-xs shadow-sm">
                        Pendapatan
                    </button>
<button class="px-4 py-2 rounded-xl text-slate-600 hover:text-navy-900 font-medium text-xs">
                        Reservasi
                    </button>
<button class="px-4 py-2 rounded-xl text-slate-600 hover:text-navy-900 font-medium text-xs">
                        Pelanggan
                    </button>
</div>

<div class="flex items-center gap-3">
<div class="relative">
<i class="w-3.5 h-3.5 text-slate-400 absolute left-3 top-2.5" data-lucide="calendar"></i>
<input class="pl-8 pr-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none" type="text" value="01/10/2026 - 31/10/2026"/>
</div>
<button class="px-4 py-2 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-xl flex items-center gap-2 shadow-sm transition">
<i class="w-3.5 h-3.5" data-lucide="printer"></i> Cetak Laporan
                    </button>
</div>
</div>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
<div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
<div>
<span class="text-xs font-medium text-slate-400 block mb-1">Total Pendapatan</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 18.400.000</span>
<div class="mt-2 flex items-center gap-1 text-[11px] text-emerald-600 font-semibold">
<i class="w-3 h-3" data-lucide="trending-up"></i> +15%
                        </div>
</div>
<div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
<i class="w-6 h-6" data-lucide="dollar-sign"></i>
</div>
</div>
<div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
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
<div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
<div>
<span class="text-xs font-medium text-slate-400 block mb-1">Booking Selesai</span>
<span class="text-2xl font-extrabold text-slate-900">120</span>
<div class="mt-2 text-[11px] text-slate-400">Tuntas terlaksana</div>
</div>
<div class="w-12 h-12 rounded-2xl bg-purple-50 text-purple-600 flex items-center justify-center">
<i class="w-6 h-6" data-lucide="check-circle"></i>
</div>
</div>
<div class="bg-white p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center justify-between">
<div>
<span class="text-xs font-medium text-slate-400 block mb-1">Booking Pending</span>
<span class="text-2xl font-extrabold text-amber-600">5</span>
<div class="mt-2 text-[11px] text-amber-600 font-medium">Perlu ditindaklanjuti</div>
</div>
<div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center">
<i class="w-6 h-6" data-lucide="clock"></i>
</div>
</div>
</div>

<div class="bg-white p-6 sm:p-8 rounded-2xl border border-slate-200/80 shadow-sm">
<div class="flex items-center justify-between mb-6">
<div>
<h3 class="text-base font-bold text-slate-900">Grafik Pendapatan</h3>
<p class="text-xs text-slate-400 mt-0.5">Tren omset penjualan paket &amp; sewa busana</p>
</div>
<span class="text-xs text-blue-600 font-bold hover:underline cursor-pointer">Lihat Semua →</span>
</div>
<div class="h-64 relative w-full pt-4">
<svg class="w-full h-48 overflow-visible" viewbox="0 0 600 160">
<line stroke="#f1f5f9" stroke-width="1" x1="0" x2="600" y1="0" y2="0"></line>
<line stroke="#f1f5f9" stroke-width="1" x1="0" x2="600" y1="40" y2="40"></line>
<line stroke="#f1f5f9" stroke-width="1" x1="0" x2="600" y1="80" y2="80"></line>
<line stroke="#f1f5f9" stroke-width="1" x1="0" x2="600" y1="120" y2="120"></line>
<line stroke="#f1f5f9" stroke-width="1" x1="0" x2="600" y1="160" y2="160"></line>
<path d="M 20,140 Q 120,110 220,80 T 420,50 T 580,20 L 580,160 L 20,160 Z" fill="url(#gradient-laporan)" opacity="0.15"></path>
<defs>
<lineargradient id="gradient-laporan" x1="0%" x2="0%" y1="0%" y2="100%">
<stop offset="0%" stop-color="#2563eb"></stop>
<stop offset="100%" stop-color="#ffffff"></stop>
</lineargradient>
</defs>
<path d="M 20,140 Q 120,110 220,80 T 420,50 T 580,20" fill="none" stroke="#2563eb" stroke-linecap="round" stroke-width="3"></path>
<circle cx="20" cy="140" fill="#2563eb" r="4.5" stroke="#ffffff" stroke-width="2.5"></circle>
<circle cx="120" cy="115" fill="#2563eb" r="4.5" stroke="#ffffff" stroke-width="2.5"></circle>
<circle cx="220" cy="80" fill="#2563eb" r="4.5" stroke="#ffffff" stroke-width="2.5"></circle>
<circle cx="340" cy="65" fill="#2563eb" r="4.5" stroke="#ffffff" stroke-width="2.5"></circle>
<circle cx="460" cy="40" fill="#2563eb" r="4.5" stroke="#ffffff" stroke-width="2.5"></circle>
<circle cx="580" cy="20" fill="#2563eb" r="4.5" stroke="#ffffff" stroke-width="2.5"></circle>
</svg>
<div class="flex justify-between text-xs text-slate-400 mt-4 px-2">
<span>Sep</span>
<span>Okt</span>
<span>Nov</span>
<span>Des</span>
</div>
</div>
</div>
</main>
</div>
@endsection
