@extends('layouts.app')

@section('title', "Formulir Reservasi - D'Borah Salon & Wedding")

@section('content')
    <main class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-navy-900 font-serif">Formulir Reservasi</h1>
                <p class="text-slate-500 text-sm mt-1">Isi data reservasi Anda dengan lengkap</p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10">
                <form action="{{ route('user.pembayaran') }}" class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start"
                    method="GET">

                    <div class="space-y-5">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Pilih Layanan
                            </label>

                            <div class="relative">
                                <select name="id_layanan"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition appearance-none">

                                    <option value="">-- Pilih Layanan --</option>

                                    @foreach ($layanan as $l)
                                        <option value="{{ $l->id_layanan }}"
                                            {{ $jenisTerpilih === 'layanan' && $idTerpilih == $l->id_layanan ? 'selected' : '' }}>
                                            {{ $l->nama_layanan }} - Rp {{ number_format($l->harga, 0, ',', '.') }}
                                        </option>
                                    @endforeach

                                </select>

                                <i class="w-4 h-4 text-slate-400 absolute right-4 top-4 pointer-events-none"
                                    data-lucide="chevron-down"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Pilih Busana
                            </label>

                            <div class="relative">
                                <select name="id_busana"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition appearance-none">

                                    <option value="">-- Tanpa Busana --</option>

                                    @foreach ($busana as $b)
                                        <option value="{{ $b->id_busana }}"
                                            {{ $jenisTerpilih === 'busana' && $idTerpilih == $b->id_busana ? 'selected' : '' }}>
                                            {{ $b->nama_busana }} - Rp {{ number_format($b->harga_sewa, 0, ',', '.') }}
                                        </option>
                                    @endforeach

                                </select>

                                <i class="w-4 h-4 text-slate-400 absolute right-4 top-4 pointer-events-none"
                                    data-lucide="chevron-down"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Tanggal
                                Acara</label>
                            <div class="relative">
                                <input type="date" name="tanggal_reservasi" id="tanggal_reservasi"
                                    min="{{ date('Y-m-d') }}"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                    required>
                                <i class="w-4 h-4 text-slate-400 absolute right-4 top-4" data-lucide="calendar"></i>
                            </div>
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Jam
                                Acara</label>
                            <div class="relative">
                                <select name="jam_reservasi" id="jam_reservasi"
                                    class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                    required>
                                    <option value="">-- Pilih Jam --</option>
                                    @foreach (['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'] as $jam)
                                        <option value="{{ $jam }}">{{ $jam }}</option>
                                    @endforeach
                                </select>
                                <i class="w-4 h-4 text-slate-400 absolute right-4 top-4 pointer-events-none"
                                    data-lucide="clock"></i>
                            </div>
                        </div>

                        <div class="pt-4">
                            <div class="w-24 h-24 rounded-2xl overflow-hidden border border-slate-100 shadow-sm">
                                <img alt="Wedding Ring" class="w-full h-full object-cover"
                                    src="https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&amp;fit=crop&amp;w=300&amp;q=80" />
                            </div>
                        </div>
                    </div>

                    <div class="space-y-5 bg-slate-50/60 p-6 rounded-2xl border border-slate-100">
                        <h2 class="text-base font-bold text-navy-900 border-b border-slate-200/80 pb-3">Data Diri</h2>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama
                                Lengkap</label>
                            <input
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                placeholder="Masukkan nama lengkap" type="text" value="Siti Aisyah" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nomor
                                WhatsApp</label>
                            <input
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                placeholder="08xxxxxxxxxx" type="tel" value="08123456789" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Catatan
                                (Opsional)</label>
                            <textarea
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition resize-none"
                                placeholder="Tambahkan catatan khusus..." rows="4"></textarea>
                        </div>
                        <div class="pt-4">
                            <button
                                class="w-full py-3.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition"
                                type="submit">
                                Lanjut ke Pembayaran <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <x-footer />
@endsection
