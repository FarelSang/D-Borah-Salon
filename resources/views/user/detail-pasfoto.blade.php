@extends('layouts.app')

@section('title', "Pas Foto - D'Borah Salon & Wedding")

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
                <span class="text-navy-900 font-semibold">Pas Foto</span>
            </nav>
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">

                <div class="lg:col-span-6 space-y-4">
                    <div
                        class="relative w-full aspect-[4/3] rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-md">
                        <img alt="Pas Foto" class="w-full h-full object-cover"
                            src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&amp;fit=crop&amp;w=1000&amp;q=80" />
                    </div>
                    <div class="flex items-center justify-center gap-3 pt-2">
                        <div class="w-16 h-16 rounded-xl overflow-hidden border-2 border-navy-900 cursor-pointer shadow-sm">
                            <img alt="Thumb 1" class="w-full h-full object-cover"
                                src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                        </div>
                        <div class="w-16 h-16 rounded-xl overflow-hidden border border-slate-200 cursor-pointer shadow-sm">
                            <img alt="Thumb 2" class="w-full h-full object-cover"
                                src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                        </div>
                        <div class="w-16 h-16 rounded-xl overflow-hidden border border-slate-200 cursor-pointer shadow-sm">
                            <img alt="Thumb 3" class="w-full h-full object-cover"
                                src="https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">
                    <div>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 font-serif">Pas Foto</h1>
                        <p class="text-2xl font-bold text-navy-900 mt-2">Mulai Rp 50.000</p>
                        <div class="flex items-center gap-1.5 mt-3 text-sm">
                            <div class="flex text-amber-400">
                                <i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
                                <i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
                                <i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
                                <i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
                                <i class="w-4 h-4 fill-amber-400" data-lucide="star"></i>
                            </div>
                            <span class="font-bold text-slate-800">4.8</span>
                            <span class="text-slate-400">(85 ulasan)</span>
                        </div>
                    </div>
                    <div class="border-t border-slate-100 pt-4">
                        <p class="text-slate-600 text-sm leading-relaxed">
                            Foto pas profesional dengan hasil jernih dan rapi.
                        </p>
                    </div>
                    <div class="border-t border-slate-100 pt-4">
                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">Keunggulan:</h3>
                        <ul class="space-y-2.5 text-sm text-slate-700">
                            <li class="flex items-center gap-2.5">
                                <i class="w-4 h-4 text-emerald-600" data-lucide="check"></i>
                                <span>Background sesuai kebutuhan</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="w-4 h-4 text-emerald-600" data-lucide="check"></i>
                                <span>Hasil cepat</span>
                            </li>
                            <li class="flex items-center gap-2.5">
                                <i class="w-4 h-4 text-emerald-600" data-lucide="check"></i>
                                <span>Kualitas HD</span>
                            </li>
                        </ul>
                    </div>
                    <div class="pt-4">
                        <a class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md transition"
                            href="{{ route('reservasi') }}">
                            <i class="w-4 h-4" data-lucide="send"></i> Kirim Reservasi
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <x-footer />
@endsection
