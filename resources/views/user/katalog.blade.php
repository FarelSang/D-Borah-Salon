@extends('layouts.app')

@section('title', "Katalog Layanan - D'Borah Salon &amp; Wedding")

@section('content')
    <section class="py-12 text-center bg-white border-b border-slate-200/60">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-navy-900 font-serif">Katalog Layanan</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-500">Pilih layanan terbaik untuk hari spesial Anda</p>
            <div class="flex flex-wrap items-center justify-center gap-2 mt-8">
                <button
                    class="px-5 py-2 text-xs sm:text-sm font-semibold rounded-full bg-navy-900 text-white shadow-sm transition">
                    Semua
                </button>
                <button
                    class="px-5 py-2 text-xs sm:text-sm font-medium rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Make Up
                </button>
                <button
                    class="px-5 py-2 text-xs sm:text-sm font-medium rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Hair Do
                </button>
                <button
                    class="px-5 py-2 text-xs sm:text-sm font-medium rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Pas Foto
                </button>
                <button
                    class="px-5 py-2 text-xs sm:text-sm font-medium rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Baju Adat
                </button>
                <button
                    class="px-5 py-2 text-xs sm:text-sm font-medium rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                    Gaun
                </button>
            </div>
        </div>
    </section>
    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                <div
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a class="block aspect-[4/3] bg-slate-100 overflow-hidden" href="{{ route('user.detail-layanan') }}">
                        <img alt="Make Up Wedding"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-navy-900"><a class="hover:text-navy-700 transition"
                                    href="{{ route('user.detail-layanan') }}">Make Up Wedding</a></h3>
                            <p class="text-base font-bold text-navy-900 mt-1">Rp 750.000</p>
                        </div>
                        <div class="mt-6">
                            <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a class="block aspect-[4/3] bg-slate-100 overflow-hidden" href="{{ route('user.detail-layanan') }}">
                        <img alt="Hair Do Premium"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            src="https://images.unsplash.com/photo-1560066984-138dadb4c035?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-navy-900"><a class="hover:text-navy-700 transition"
                                    href="{{ route('user.detail-layanan') }}">Hair Do Premium</a></h3>
                            <p class="text-base font-bold text-navy-900 mt-1">Rp 500.000</p>
                        </div>
                        <div class="mt-6">
                            <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a class="block aspect-[4/3] bg-slate-100 overflow-hidden" href="{{ route('user.detail-layanan') }}">
                        <img alt="Facial Treatment"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            src="https://images.unsplash.com/photo-1512290900672-1f49615555d4?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-navy-900"><a class="hover:text-navy-700 transition"
                                    href="{{ route('user.detail-layanan') }}">Facial Treatment</a></h3>
                            <p class="text-base font-bold text-navy-900 mt-1">Rp 350.000</p>
                        </div>
                        <div class="mt-6">
                            <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a class="block aspect-[4/3] bg-slate-100 overflow-hidden" href="{{ route('user.detail-layanan') }}">
                        <img alt="Make Up Professional"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-navy-900"><a class="hover:text-navy-700 transition"
                                    href="{{ route('user.detail-layanan') }}">Make Up Professional</a></h3>
                            <p class="text-base font-bold text-navy-900 mt-1">Rp 300.000</p>
                        </div>
                        <div class="mt-6">
                            <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a class="block aspect-[4/3] bg-slate-100 overflow-hidden" href="{{ route('user.detail-layanan') }}">
                        <img alt="Pas Foto" class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            src="https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-navy-900"><a class="hover:text-navy-700 transition"
                                    href="{{ route('user.detail-layanan') }}">Pas Foto</a></h3>
                            <p class="text-base font-bold text-navy-900 mt-1">Rp 50.000</p>
                        </div>
                        <div class="mt-6">
                            <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
                <div
                    class="bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group">
                    <a class="block aspect-[4/3] bg-slate-100 overflow-hidden" href="{{ route('user.detail-layanan') }}">
                        <img alt="Baju Adat"
                            class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                            src="https://images.unsplash.com/photo-1583391733956-3750e0ff4e8b?auto=format&amp;fit=crop&amp;w=600&amp;q=80" />
                    </a>
                    <div class="p-6 flex-1 flex flex-col justify-between">
                        <div>
                            <h3 class="font-bold text-lg text-navy-900"><a class="hover:text-navy-700 transition"
                                    href="{{ route('user.detail-layanan') }}">Baju Adat</a></h3>
                            <p class="text-base font-bold text-navy-900 mt-1">Rp 500.000</p>
                        </div>
                        <div class="mt-6">
                            <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                href="{{ route('reservasi') }}">
                                Pesan Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <x-footer></x-footer>
@endsection
