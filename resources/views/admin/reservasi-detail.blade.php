@extends('layouts.admin')

@section('title', "Detail Reservasi - Admin D'Borah")

@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <header class="bg-white border-b border-slate-200/80 h-16 px-6 flex items-center justify-between sticky top-0 z-40">
            <div class="flex items-center gap-3">
                <a class="text-xs font-semibold text-slate-600 hover:text-navy-900 flex items-center gap-1.5 transition"
                    href="{{ route('admin.reservasi.index') }}">
                    <i class="w-4 h-4" data-lucide="arrow-left"></i> Kembali
                </a>
            </div>
            <div class="flex items-center gap-4">
                <button class="relative p-2 text-slate-500 hover:text-navy-900 transition">
                    <i class="w-5 h-5" data-lucide="bell"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full"></span>
                </button>
                <a class="flex items-center gap-2.5 pl-3 border-l border-slate-200" href="{{ route('admin.profil') }}">
                    <div
                        class="w-8 h-8 rounded-full bg-navy-900 text-white flex items-center justify-center font-bold text-xs">
                        A
                    </div>
                    <span class="text-xs font-semibold text-slate-800">Admin</span>
                    <i class="w-3.5 h-3.5 text-slate-400" data-lucide="chevron-down"></i>
                </a>
            </div>
        </header>

        <main class="p-6 sm:p-8 space-y-6">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-base font-bold text-navy-900">Detail Reservasi</h2>
                        <span class="px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                            Menunggu
                        </span>
                    </div>
                    <div class="grid grid-cols-3 gap-y-4 text-xs">
                        <span class="text-slate-400 font-medium">Kode Booking</span>
                        <span class="col-span-2 font-bold text-slate-900">: RVS-1023</span>
                        <span class="text-slate-400 font-medium">Nama</span>
                        <span class="col-span-2 font-bold text-slate-900">: Siti Aisyah</span>
                        <span class="text-slate-400 font-medium">No. WhatsApp</span>
                        <span class="col-span-2 font-semibold text-slate-900">: 08123456789</span>
                        <span class="text-slate-400 font-medium">Tanggal Acara</span>
                        <span class="col-span-2 font-semibold text-slate-900">: 25 November 2026</span>
                        <span class="text-slate-400 font-medium">Layanan</span>
                        <span class="col-span-2 font-semibold text-slate-900">: Paket Make Up</span>
                        <span class="text-slate-400 font-medium">Catatan</span>
                        <span class="col-span-2 text-slate-700">: Make up natural</span>
                    </div>

                    <div class="flex items-center gap-3 pt-6 border-t border-slate-100">
                        <button
                            class="flex-1 py-2.5 px-4 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-semibold text-xs flex items-center justify-center gap-1.5 shadow-sm transition">
                            <i class="w-4 h-4" data-lucide="check"></i> Konfirmasi
                        </button>
                        <button
                            class="flex-1 py-2.5 px-4 rounded-xl bg-rose-600 hover:bg-rose-700 text-white font-semibold text-xs flex items-center justify-center gap-1.5 shadow-sm transition">
                            <i class="w-4 h-4" data-lucide="x"></i> Tolak
                        </button>
                    </div>
                </div>

                <div class="lg:col-span-5 space-y-6">

                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Informasi Pelanggan</h3>
                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                <i class="w-6 h-6" data-lucide="user"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">Siti Aisyah</h4>
                                <p class="text-xs text-slate-500 mt-0.5">08123456789</p>
                            </div>
                        </div>
                    </div>

                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">Riwayat Reservasi</h3>
                        <div
                            class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 flex items-center justify-between">
                            <div>
                                <h5 class="text-xs font-bold text-slate-900">Paket Make Up</h5>
                                <p class="text-[11px] text-slate-500 mt-0.5">25 Nov 2026</p>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                Selesai
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
