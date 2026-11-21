@extends('layouts.app')

@section('title', "D'Borah Salon & Wedding - Beranda")

@section('content')
    <section
        class="relative bg-gradient-to-r from-blue-50/80 via-white to-blue-50/40 py-12 md:py-20 border-b border-slate-200/60 overflow-hidden">

        <div
            class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#1e3a8a_1px,transparent_1px)] [background-size:16px_16px]">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                <div class="lg:col-span-7 space-y-6">
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-navy-900 tracking-tight font-serif leading-tight">
                        D'Borah <br />
                        <span class="text-navy-800">Salon &amp; Wedding</span>
                    </h2>
                    <p class="text-lg font-semibold text-slate-700">Cantik di setiap momen spesial Anda</p>
                    <p class="text-slate-600 text-sm sm:text-base max-w-xl leading-relaxed">
                        Make up profesional, busana elegan, dan pelayanan terbaik untuk hari istimewa Anda.
                    </p>
                    <div class="pt-2">
                        <a class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition shadow-md shadow-navy-900/10"
                            href="{{ route('katalog') }}">
                            Lihat Katalog <i class="w-4 h-4" data-lucide="arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div
                        class="relative w-full max-w-md aspect-[4/5] rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img alt="Bride D'Borah Wedding" class="w-full h-full object-cover"
                            src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=800&amp;q=80" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="sparkles"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Make Up Profesional</h4>
                    </div>
                </div>
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="shirt"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Busana Elegan</h4>
                    </div>
                </div>
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="package"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Paket Lengkap</h4>
                    </div>
                </div>
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="calendar-check"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Reservasi Mudah</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-xl sm:text-2xl font-bold text-navy-900 text-center mb-8">Layanan Unggulan</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-6">

                <a class="group block relative rounded-2xl overflow-hidden aspect-[3/4] bg-slate-100 shadow-md"
                    href="{{ route('user.detail-layanan') }}">
                    <img alt="Make Up" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        src="https://images.unsplash.com/photo-1487412720507-e7ab37603c6f?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-4">
                        <span class="text-white font-bold text-base group-hover:text-blue-200 transition">Make Up</span>
                    </div>
                </a>

                <a class="group block relative rounded-2xl overflow-hidden aspect-[3/4] bg-slate-100 shadow-md"
                    href="{{ route('user.detail-layanan') }}">
                    <img alt="Hair Do" class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-4">
                        <span class="text-white font-bold text-base group-hover:text-blue-200 transition">Hair Do</span>
                    </div>
                </a>

                <a class="group block relative rounded-2xl overflow-hidden aspect-[3/4] bg-slate-100 shadow-md"
                    href="{{ route('user.detail-layanan') }}">
                    <img alt="Paket Wedding"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-4">
                        <span class="text-white font-bold text-base group-hover:text-blue-200 transition">Paket
                            Wedding</span>
                    </div>
                </a>

                <a class="group block relative rounded-2xl overflow-hidden aspect-[3/4] bg-slate-100 shadow-md"
                    href="{{ route('user.detail-layanan') }}">
                    <img alt="Busana Pengantin"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500"
                        src="https://images.unsplash.com/photo-1594552072238-b8a33785b261?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    <div
                        class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex items-end p-4">
                        <span class="text-white font-bold text-base group-hover:text-blue-200 transition">Busana
                            Pengantin</span>
                    </div>
                </a>
            </div>
        </div>
    </section>
    <x-footer />
@endsection
