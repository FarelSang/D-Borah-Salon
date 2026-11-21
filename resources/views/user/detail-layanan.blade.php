@extends('layouts.app')

@section('title', "Detail Layanan - Make Up Wedding | D'Borah Salon & Wedding")

@section('content')
<main class="py-8 md:py-12">
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

<nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 mb-8">
<a class="hover:text-navy-900 transition flex items-center gap-1" href="{{ route('beranda') }}">
<i class="w-4 h-4" data-lucide="arrow-left"></i> Beranda
                </a>
<span>&gt;</span>
<a class="hover:text-navy-900 transition" href="{{ route('katalog') }}">Katalog</a>
<span>&gt;</span>
<span class="text-navy-900 font-semibold">Detail Layanan</span>
</nav>
<div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

<div class="lg:col-span-6 space-y-4">

<div class="relative w-full aspect-[4/4] sm:aspect-[4/3] rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-md">
<img alt="Make Up Wedding" class="w-full h-full object-cover" id="main-image" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=1000&amp;q=80"/>
</div>

<div class="relative flex items-center justify-center gap-3 pt-2">
<button class="w-8 h-8 rounded-full border border-slate-200 bg-white shadow-sm flex items-center justify-center text-slate-600 hover:bg-slate-50">
<i class="w-4 h-4" data-lucide="chevron-left"></i>
</button>
<div class="flex gap-3 overflow-x-auto py-1">
<div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden border-2 border-navy-900 cursor-pointer shadow-sm shrink-0">
<img alt="Thumbnail 1" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=200&amp;q=80"/>
</div>
<div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden border border-slate-200 hover:border-navy-500 cursor-pointer shadow-sm shrink-0">
<img alt="Thumbnail 2" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&amp;fit=crop&amp;w=200&amp;q=80"/>
</div>
<div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden border border-slate-200 hover:border-navy-500 cursor-pointer shadow-sm shrink-0">
<img alt="Thumbnail 3" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&amp;fit=crop&amp;w=200&amp;q=80"/>
</div>
<div class="w-16 h-16 sm:w-20 sm:h-20 rounded-xl overflow-hidden border border-slate-200 hover:border-navy-500 cursor-pointer shadow-sm shrink-0">
<img alt="Thumbnail 4" class="w-full h-full object-cover" src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&amp;fit=crop&amp;w=200&amp;q=80"/>
</div>
</div>
<button class="w-8 h-8 rounded-full border border-slate-200 bg-white shadow-sm flex items-center justify-center text-slate-600 hover:bg-slate-50">
<i class="w-4 h-4" data-lucide="chevron-right"></i>
</button>
</div>
</div>

<div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
<div>
<h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 font-serif">Make Up Wedding</h1>
<p class="text-2xl font-bold text-navy-900 mt-2">Rp 750.000</p>

<div class="flex items-center gap-1.5 mt-3 text-sm">
<div class="flex text-amber-400">
<i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
<i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
<i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
<i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
<i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
</div>
<span class="font-bold text-slate-800">4.9</span>
<span class="text-slate-400">(124 ulasan)</span>
</div>
</div>
<div class="border-t border-slate-100 pt-4">
<p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            Make up pengantin profesional dengan hasil natural dan tahan lama seharian.
                        </p>
</div>

<div class="border-t border-slate-100 pt-4">
<h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Fasilitas:</h3>
<ul class="space-y-2.5 text-sm text-slate-700">
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600" data-lucide="check"></i>
<span>Make up premium</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600" data-lucide="check"></i>
<span>Konsultasi sebelum acara</span>
</li>
<li class="flex items-center gap-2.5">
<i class="w-4 h-4 text-emerald-600" data-lucide="check"></i>
<span>Touch up selama acara</span>
</li>
</ul>
</div>

<div class="pt-4 space-y-3">
<a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition" href="{{ route('reservasi') }}">
                            Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
</a>
<button class="w-full py-3 px-6 rounded-2xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-sm flex items-center justify-center gap-2 transition" type="button">
                            Tambah ke Wishlist <i class="w-4 h-4 text-slate-400" data-lucide="heart"></i>
</button>
</div>
</div>
</div>
</div>
</main>
<x-footer />
@endsection
