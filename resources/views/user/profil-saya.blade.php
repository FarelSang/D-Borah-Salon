@extends('layouts.app')

@section('title', "Profil Saya - D'Borah Salon & Wedding")

@section('content')
    <main class="py-10 flex-1">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-start">

                <div class="md:col-span-3 bg-white rounded-3xl border border-slate-200/80 p-6 shadow-sm">

                    <div class="text-center pb-6 border-b border-slate-100">
                        <div
                            class="w-20 h-20 mx-auto rounded-full bg-slate-100 border-2 border-slate-200 flex items-center justify-center text-slate-400 mb-3">
                            <i class="w-10 h-10" data-lucide="user"></i>
                        </div>
                        <h2 class="font-bold text-slate-900 text-base">Siti Aisyah</h2>
                        <span class="text-xs text-slate-500">pelanggan</span>
                    </div>

                    <nav class="space-y-1.5 pt-6">
                        <a class="flex items-center gap-3 px-4 py-2.5 rounded-xl bg-navy-900 text-white font-semibold text-xs transition"
                            href="{{ route('user.profil-saya') }}">
                            <i class="w-4 h-4" data-lucide="user"></i> Profil Saya
                        </a>
                        <a class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition"
                            href="#riwayat">
                            <i class="w-4 h-4" data-lucide="calendar"></i> Riwayat Reservasi
                        </a>
                        <a class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-slate-600 hover:bg-slate-50 font-medium text-xs transition"
                            href="#password">
                            <i class="w-4 h-4" data-lucide="lock"></i> Ubah Password
                        </a>
                        <a class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-rose-600 hover:bg-rose-50 font-medium text-xs transition"
                            href="{{ route('auth.masuk') }}">
                            <i class="w-4 h-4" data-lucide="log-out"></i> Keluar
                        </a>
                    </nav>
                </div>

                <div class="md:col-span-5 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm">
                    <div class="border-b border-slate-100 pb-4 mb-6">
                        <h1 class="text-lg font-bold text-navy-900">Profil Saya</h1>
                        <p class="text-xs text-slate-500 mt-0.5">Kelola informasi akun Anda</p>
                    </div>
                    <form class="space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama
                                Lengkap</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                type="text" value="Siti Aisyah" />
                        </div>
                        <div>
                            <label
                                class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Email</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                type="email" value="siti@gmail.com" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nomor
                                WhatsApp</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                type="tel" value="08123456789" />
                        </div>
                        <div class="pt-4">
                            <button
                                class="w-full py-2.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm transition shadow-sm"
                                type="submit">
                                Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>

                <div class="md:col-span-4 bg-white rounded-3xl border border-slate-200/80 p-6 sm:p-8 shadow-sm"
                    id="riwayat">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4 mb-6">
                        <h2 class="text-base font-bold text-navy-900">Riwayat Reservasi</h2>
                        <a class="text-xs font-semibold text-navy-800 hover:underline" href="#">Lihat Semua →</a>
                    </div>
                    <div class="space-y-4">

                        <div
                            class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 flex items-center justify-between gap-3">
                            <div class="flex items-center gap-3">
                                <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200 shrink-0">
                                    <img alt="Item" class="w-full h-full object-cover"
                                        src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                                </div>
                                <div>
                                    <h3 class="text-xs font-bold text-slate-900">Make Up Wedding</h3>
                                    <p class="text-[11px] text-slate-500 mt-0.5">25 Okt 2026</p>
                                    <p class="text-[11px] text-slate-400">09.00 - 12.00</p>
                                </div>
                            </div>
                            <div>
                                <span
                                    class="px-2.5 py-1 text-[11px] font-bold rounded-lg bg-amber-100 text-amber-800 border border-amber-200">
                                    Menunggu
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <x-footer />
@endsection
