@extends('layouts.app')

@section('title', "Cek Jadwal - D'Borah Salon & Wedding")

@section('content')
    <main class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-navy-900 font-serif">Cek Jadwal</h1>
                <p class="text-slate-500 text-sm mt-1">Lihat ketersediaan jadwal reservasi</p>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

                    <div class="md:col-span-7 bg-slate-50/50 p-6 rounded-2xl border border-slate-100">

                        <div class="flex items-center justify-between mb-6">
                            <button
                                class="w-8 h-8 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-600 hover:bg-slate-50 transition">
                                <i class="w-4 h-4" data-lucide="chevron-left"></i>
                            </button>
                            <h2 class="text-base font-bold text-navy-900 font-serif">Oktober 2026</h2>
                            <button
                                class="w-8 h-8 rounded-lg border border-slate-200 bg-white flex items-center justify-center text-slate-600 hover:bg-slate-50 transition">
                                <i class="w-4 h-4" data-lucide="chevron-right"></i>
                            </button>
                        </div>

                        <div class="grid grid-cols-7 text-center text-xs font-semibold text-slate-500 mb-3">
                            <div>Sen</div>
                            <div>Sel</div>
                            <div>Rab</div>
                            <div>Kam</div>
                            <div>Jum</div>
                            <div>Sab</div>
                            <div>Min</div>
                        </div>

                        <div class="grid grid-cols-7 gap-1 text-center text-xs sm:text-sm">

                            <div class="p-2 text-slate-300">28</div>
                            <div class="p-2 text-slate-300">29</div>
                            <div class="p-2 text-slate-300">30</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">1</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">2</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">3</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">4</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">5</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">6</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">7</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">8</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">9</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">10</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">11</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">12</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">13</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">14</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">15</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">16</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">17</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">18</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">19</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">20</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">21</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">22</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">23</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">24</div>

                            <div class="p-2 bg-navy-900 text-white font-bold rounded-xl shadow-sm">25</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">26</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">27</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">28</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">29</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">30</div>
                            <div class="p-2 text-slate-700 hover:bg-slate-100 rounded-lg cursor-pointer">31</div>
                            <div class="p-2 text-slate-300">1</div>
                        </div>
                    </div>

                    <div class="md:col-span-5 space-y-4">
                        <h2 class="text-base font-bold text-navy-900">Jam Tersedia</h2>
                        <div class="space-y-3">
                            <button
                                class="w-full py-3 px-4 rounded-xl border border-slate-200 text-sm font-medium text-slate-700 hover:border-navy-500/40 hover:bg-slate-50 text-left transition"
                                type="button">
                                08.00 - 10.00
                            </button>

                            <button
                                class="w-full py-3 px-4 rounded-xl border-2 border-navy-900 bg-blue-50/50 text-sm font-bold text-navy-900 text-left flex items-center justify-between shadow-sm"
                                type="button">
                                <span>10.00 - 12.00</span>
                                <i class="w-4 h-4 text-navy-900" data-lucide="check"></i>
                            </button>
                            <button
                                class="w-full py-3 px-4 rounded-xl border border-slate-200 text-sm font-medium text-slate-700 hover:border-navy-500/40 hover:bg-slate-50 text-left transition"
                                type="button">
                                13.00 - 15.00
                            </button>
                            <button
                                class="w-full py-3 px-4 rounded-xl border border-slate-200 text-sm font-medium text-slate-700 hover:border-navy-500/40 hover:bg-slate-50 text-left transition"
                                type="button">
                                15.00 - 17.00
                            </button>
                        </div>
                        <div class="pt-4">
                            <a class="w-full py-3.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition"
                                href="{{ route('reservasi') }}">
                                Pilih Jadwal <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <x-footer />
@endsection
