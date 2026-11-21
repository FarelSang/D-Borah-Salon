@extends('layouts.admin')
@section('admin_title', 'Kelola Jadwal')
@section('admin_description', 'Atur jadwal reservasi dan ketersediaan')
@section('title', "Kelola Jadwal - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8">

                    <div class="flex items-center justify-between mb-6">
                        <button class="text-xs font-semibold text-slate-600 hover:text-navy-900 flex items-center gap-1">
                            <i class="w-3.5 h-3.5" data-lucide="chevron-left"></i> Bulan Sebelumnya
                        </button>
                        <h2 class="text-base font-bold text-navy-900 font-serif">Oktober 2026</h2>
                        <button class="text-xs font-semibold text-slate-600 hover:text-navy-900 flex items-center gap-1">
                            Bulan Berikutnya <i class="w-3.5 h-3.5" data-lucide="chevron-right"></i>
                        </button>
                    </div>

                    <div class="grid grid-cols-7 text-center text-xs font-bold text-slate-400 mb-3 uppercase">
                        <div>Sen</div>
                        <div>Sel</div>
                        <div>Rab</div>
                        <div>Kam</div>
                        <div>Jum</div>
                        <div>Sab</div>
                        <div>Min</div>
                    </div>

                    <div class="grid grid-cols-7 gap-2 text-center text-xs">
                        <div class="p-2.5 text-slate-300">28</div>
                        <div class="p-2.5 text-slate-300">29</div>
                        <div class="p-2.5 text-slate-300">30</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">1</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">2</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">3</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">4</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">5</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">6</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">7</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">8</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">9</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">10</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">11</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">12</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">13</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">14</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">15</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">16</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">17</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">18</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">19</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">20</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">21</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">22</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">23</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">24</div>

                        <div class="p-2.5 rounded-xl bg-blue-600 text-white font-bold shadow-sm">25</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">26</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">27</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">28</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">29</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">30</div>
                        <div class="p-2.5 rounded-xl hover:bg-slate-100 cursor-pointer">31</div>
                        <div class="p-2.5 text-slate-300">1</div>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                    <div>
                        <h3 class="text-base font-bold text-navy-900">Detail Hari Ini</h3>
                        <p class="text-xs text-slate-500 mt-0.5">25 Oktober 2026</p>
                    </div>

                    <div class="space-y-3">
                        <div
                            class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/60 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <span class="text-xs font-semibold text-slate-800">08.00 - 10.00</span>
                            </div>
                            <span class="text-xs font-bold text-navy-900">Siti Aisyah</span>
                        </div>
                        <div
                            class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/60 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <span class="text-xs font-semibold text-slate-800">10.00 - 12.00</span>
                            </div>
                            <span class="text-xs font-bold text-navy-900">Dinda Putri</span>
                        </div>
                        <div
                            class="p-3.5 rounded-xl border border-slate-100 bg-slate-50/60 flex items-center justify-between">
                            <div class="flex items-center gap-2.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-blue-600"></span>
                                <span class="text-xs font-semibold text-slate-800">13.00 - 15.00</span>
                            </div>
                            <span class="text-xs font-bold text-navy-900">Rina Maulida</span>
                        </div>
                    </div>
                    <div class="pt-2">
                        <button
                            class="w-full py-3 px-4 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs flex items-center justify-center gap-2 shadow-sm transition">
                            <i class="w-4 h-4" data-lucide="plus"></i> Tambah Jadwal
                        </button>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
