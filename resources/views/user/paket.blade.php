@extends('layouts.app')

@section('title', "Paket Layanan - D'Borah Salon & Wedding")

@section('content')
<section class="py-12 text-center bg-white border-b border-slate-200/60">
<div class="max-w-4xl mx-auto px-4">
<h1 class="text-3xl sm:text-4xl font-extrabold text-navy-900 font-serif">Paket Layanan</h1>
<p class="mt-2 text-sm sm:text-base text-slate-500">Kombinasi layanan salon, rias, dan busana terbaik untuk hari spesial Anda</p>
</div>
</section>
<main class="py-12">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8 items-stretch">

<div class="bg-white rounded-3xl border-2 border-navy-900 overflow-hidden shadow-lg flex flex-col justify-between relative group">
<div class="absolute top-4 right-4 z-10">
<span class="px-3 py-1 rounded-full text-[11px] font-bold bg-navy-900 text-white shadow-sm">
                            Paling Populer
                        </span>
</div>
<div class="relative h-56 bg-slate-100 overflow-hidden">
<img alt="Paket Wedding Premium" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&amp;fit=crop&amp;w=800&amp;q=80"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute bottom-4 left-5 right-5 text-white">
<span class="text-xs font-semibold text-blue-200">Kombinasi Lengkap</span>
<h3 class="text-xl font-bold font-serif leading-tight">Paket Wedding Premium</h3>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-6">
<div>
<div class="mb-4">
<span class="text-xs text-slate-400 block font-medium">Harga Paket</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 5.000.000</span>
</div>
<div class="border-t border-slate-100 pt-4">
<h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Isi Kombinasi Layanan:</h4>
<ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Make Up Wedding</strong> (Rias Pengantin Profesional)</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Hair Do Modern / Hijab Styling</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Gaun Pengantin Premium</strong> (Sewa Busana S, M, L)</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Touch up &amp; pendampingan selama acara</span>
</li>
</ul>
</div>
</div>
<div class="pt-2">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md transition" href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
</div>
</div>
</div>

<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col justify-between group">
<div class="relative h-56 bg-slate-100 overflow-hidden">
<img alt="Paket Make Up &amp; Hair Do" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&amp;fit=crop&amp;w=800&amp;q=80"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute bottom-4 left-5 right-5 text-white">
<span class="text-xs font-semibold text-blue-200">Kombinasi Rias</span>
<h3 class="text-xl font-bold font-serif leading-tight">Paket Make Up</h3>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-6">
<div>
<div class="mb-4">
<span class="text-xs text-slate-400 block font-medium">Harga Paket</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 1.500.000</span>
</div>
<div class="border-t border-slate-100 pt-4">
<h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Isi Kombinasi Layanan:</h4>
<ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Make Up Profesional</strong> (Natural &amp; Tahan Lama)</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Hair Do Styling / Hijab Do</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Aksesoris rambut / hijab pilihan</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Konsultasi gaya sebelum acara</span>
</li>
</ul>
</div>
</div>
<div class="pt-2">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md transition" href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
</div>
</div>
</div>

<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col justify-between group">
<div class="relative h-56 bg-slate-100 overflow-hidden">
<img alt="Paket Prewedding" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&amp;fit=crop&amp;w=800&amp;q=80"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute bottom-4 left-5 right-5 text-white">
<span class="text-xs font-semibold text-blue-200">Kombinasi Studio</span>
<h3 class="text-xl font-bold font-serif leading-tight">Paket Prewedding</h3>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-6">
<div>
<div class="mb-4">
<span class="text-xs text-slate-400 block font-medium">Harga Paket</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 3.000.000</span>
</div>
<div class="border-t border-slate-100 pt-4">
<h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Isi Kombinasi Layanan:</h4>
<ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Make Up &amp; Hair Do</strong> Pasangan (Pria &amp; Wanita)</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Sesi Foto Studio / Outdoor</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Sewa 2 Pasang Kostum / Busana Adat / Gaun</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Seluruh File Foto HD + 10 Foto Edit Cetak</span>
</li>
</ul>
</div>
</div>
<div class="pt-2">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md transition" href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
</div>
</div>
</div>

<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col justify-between group">
<div class="relative h-56 bg-slate-100 overflow-hidden">
<img alt="Paket Bridesmaid" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&amp;fit=crop&amp;w=800&amp;q=80"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute bottom-4 left-5 right-5 text-white">
<span class="text-xs font-semibold text-blue-200">Kombinasi Pengiring</span>
<h3 class="text-xl font-bold font-serif leading-tight">Paket Bridesmaid</h3>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-6">
<div>
<div class="mb-4">
<span class="text-xs text-slate-400 block font-medium">Harga Paket</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 2.500.000</span>
</div>
<div class="border-t border-slate-100 pt-4">
<h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Isi Kombinasi Layanan:</h4>
<ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Make Up Cantik &amp; Flawless</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Hair Do / Hijab Styling</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Sewa Gaun Bridesmaid</strong> (Pilihan Model Seragam)</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Fitting &amp; penyesuaian ukuran</span>
</li>
</ul>
</div>
</div>
<div class="pt-2">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md transition" href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
</div>
</div>
</div>

<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col justify-between group">
<div class="relative h-56 bg-slate-100 overflow-hidden">
<img alt="Paket Akad Nikah Intimate" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=800&amp;q=80"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute bottom-4 left-5 right-5 text-white">
<span class="text-xs font-semibold text-blue-200">Kombinasi Sakral</span>
<h3 class="text-xl font-bold font-serif leading-tight">Paket Akad Nikah Intimate</h3>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-6">
<div>
<div class="mb-4">
<span class="text-xs text-slate-400 block font-medium">Harga Paket</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 3.500.000</span>
</div>
<div class="border-t border-slate-100 pt-4">
<h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Isi Kombinasi Layanan:</h4>
<ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Make Up Akad Natural Elegan</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Hijab / Hair Do + Ronce Melati Asli</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Sewa Kebaya / Gaun Putih Akad</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Setelan Beskap / Jas Pengantin Pria</span>
</li>
</ul>
</div>
</div>
<div class="pt-2">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md transition" href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
</div>
</div>
</div>

<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col justify-between group">
<div class="relative h-56 bg-slate-100 overflow-hidden">
<img alt="Paket Wisuda &amp; Foto" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&amp;fit=crop&amp;w=800&amp;q=80"/>
<div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent"></div>
<div class="absolute bottom-4 left-5 right-5 text-white">
<span class="text-xs font-semibold text-blue-200">Kombinasi Wisuda</span>
<h3 class="text-xl font-bold font-serif leading-tight">Paket Wisuda &amp; Foto</h3>
</div>
</div>
<div class="p-6 flex-1 flex flex-col justify-between space-y-6">
<div>
<div class="mb-4">
<span class="text-xs text-slate-400 block font-medium">Harga Paket</span>
<span class="text-2xl font-extrabold text-navy-900">Rp 850.000</span>
</div>
<div class="border-t border-slate-100 pt-4">
<h4 class="text-xs font-bold text-slate-900 uppercase tracking-wider mb-3">Isi Kombinasi Layanan:</h4>
<ul class="space-y-2.5 text-xs sm:text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Make Up Wisuda Fresh &amp; Glowing</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Hair Do / Hijab Wisuda Rapih</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span><strong>Sesi Pas Foto Studio + Cetak</strong></span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600 shrink-0" data-lucide="check-circle-2"></i>
<span>Pemasangan Toga &amp; Soft file foto</span>
</li>
</ul>
</div>
</div>
<div class="pt-2">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm flex items-center justify-center gap-2 shadow-md transition" href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
</div>
</div>
</div>
</div>
</div>
</main>
<x-footer />
@endsection
