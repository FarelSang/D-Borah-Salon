@extends('layouts.app')

@section('title', "Pembayaran - D'Borah Salon & Wedding")

@section('content')
    <main class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-navy-900 font-serif">Pembayaran</h1>
                <p class="text-slate-500 text-sm mt-1">Silakan selesaikan pembayaran untuk reservasi Anda</p>
            </div>
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    <div class="lg:col-span-5 space-y-6">
                        <h2 class="text-base font-bold text-navy-900">Ringkasan Pesanan</h2>

                        <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex gap-4 items-center">
                            <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 border border-slate-200">
                                <img alt="Item Preview" class="w-full h-full object-cover"
                                    src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=300&amp;q=80" />
                            </div>
                            <div>
                                <h3 class="text-sm font-bold text-navy-900 leading-snug">Make Up Wedding</h3>
                                <p class="text-xs text-slate-500 mt-0.5">+ Gaun Pengantin Premium</p>
                                <p class="text-xs text-slate-400 mt-1">25 Oktober 2026 • 09.00 - 12.00</p>
                                <p class="text-sm font-extrabold text-navy-900 mt-2">Rp 3.500.000</p>
                            </div>
                        </div>

                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-600">Total Pembayaran</span>
                            <span class="text-xl font-extrabold text-navy-900">Rp 3.500.000</span>
                        </div>
                    </div>

                    <div class="lg:col-span-7 bg-slate-50/60 p-6 sm:p-8 rounded-2xl border border-slate-100 space-y-6">
                        <h2 class="text-base font-bold text-navy-900">Metode Pembayaran</h2>
                        <div class="space-y-4">

                            <label
                                class="flex items-center justify-between p-4 rounded-2xl border-2 border-navy-900 bg-white cursor-pointer shadow-sm transition">
                                <div class="flex items-center gap-3">
                                    <input checked="" class="w-4 h-4 text-navy-900 focus:ring-navy-800"
                                        name="payment_method" type="radio" value="bank" />
                                    <span class="text-sm font-semibold text-slate-800">Transfer Bank</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2 py-1 text-[11px] font-bold rounded bg-blue-100 text-blue-700">BCA</span>
                                    <span
                                        class="px-2 py-1 text-[11px] font-bold rounded bg-orange-100 text-orange-700">BNI</span>
                                    <span
                                        class="px-2 py-1 text-[11px] font-bold rounded bg-blue-50 text-blue-900">Mandiri</span>
                                </div>
                            </label>

                            <label
                                class="flex items-center justify-between p-4 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input class="w-4 h-4 text-navy-900 focus:ring-navy-800" name="payment_method"
                                        type="radio" value="ewallet" />
                                    <span class="text-sm font-semibold text-slate-800">E-Wallet</span>
                                </div>
                                <div class="flex items-center gap-2">
                                    <span
                                        class="px-2 py-1 text-[11px] font-bold rounded bg-sky-100 text-sky-700">DANA</span>
                                    <span
                                        class="px-2 py-1 text-[11px] font-bold rounded bg-purple-100 text-purple-700">OVO</span>
                                    <span
                                        class="px-2 py-1 text-[11px] font-bold rounded bg-emerald-100 text-emerald-700">Gopay</span>
                                </div>
                            </label>

                            <label
                                class="flex items-center justify-between p-4 rounded-2xl border border-slate-200 bg-white hover:border-slate-300 cursor-pointer transition">
                                <div class="flex items-center gap-3">
                                    <input class="w-4 h-4 text-navy-900 focus:ring-navy-800" name="payment_method"
                                        type="radio" value="qris" />
                                    <span class="text-sm font-semibold text-slate-800">QRIS</span>
                                </div>
                                <span class="px-2 py-1 text-[11px] font-bold rounded bg-rose-100 text-rose-700">QRIS</span>
                            </label>
                        </div>

                        <div class="pt-2">
                            <a class="w-full py-3.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition"
                                href="{{ route('user.profil-saya') }}">
                                Bayar Sekarang <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </a>
                        </div>

                        <div class="flex items-center justify-center gap-2 text-xs text-slate-400 pt-1">
                            <i class="w-3.5 h-3.5" data-lucide="lock"></i>
                            <span>Pembayaran Anda aman dan terenkripsi</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    <x-footer />
@endsection
