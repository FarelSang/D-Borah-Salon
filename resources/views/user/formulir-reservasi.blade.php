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
                <form action="{{ route('reservasi.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Pilih Layanan
                            </label>

                            <div class="space-y-3 border border-slate-200 rounded-xl p-4 bg-white">
                                @foreach ($layanan as $l)
                                    <label class="flex items-start gap-3 cursor-pointer">
                                        <input type="checkbox" name="id_layanan[]" value="{{ $l->id_layanan }}"
                                            class="mt-1 rounded border-slate-300 text-navy-900 focus:ring-navy-900">

                                        <div>
                                            <p class="text-sm font-medium text-slate-800">
                                                {{ $l->nama_layanan }}
                                            </p>
                                            <p class="text-xs text-slate-500">
                                                Rp {{ number_format($l->harga, 0, ',', '.') }}
                                            </p>
                                        </div>
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Pilih Busana
                            </label>

                            <div class="space-y-3 border border-slate-200 rounded-xl p-4 bg-white">
                                @foreach ($busana as $b)
                                    <div class="busana-item border-b border-slate-100 pb-3 last:border-0 last:pb-0">

                                        <label class="flex items-start gap-3 cursor-pointer">
                                            <input type="checkbox" name="id_busana[]" value="{{ $b->id_busana }}"
                                                class="checkbox-busana mt-1 rounded border-slate-300 text-navy-900 focus:ring-navy-900"
                                                data-target="detail-busana-{{ $b->id_busana }}">

                                            <div>
                                                <p class="text-sm font-medium text-slate-800">
                                                    {{ $b->nama_busana }}
                                                </p>

                                                <p class="text-xs text-slate-500">
                                                    Rp {{ number_format($b->harga_sewa, 0, ',', '.') }}
                                                </p>
                                            </div>
                                        </label>

                                        <div id="detail-busana-{{ $b->id_busana }}"
                                            class="detail-busana hidden mt-3 ml-7 space-y-3">

                                            <div>
                                                <label class="block text-xs font-medium text-slate-600 mb-1">
                                                    Pilih Ukuran
                                                </label>

                                                <select name="ukuran_busana[{{ $b->id_busana }}]"
                                                    class="select-ukuran w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800">

                                                    <option value="">-- Pilih Ukuran --</option>

                                                    @foreach ($b->detailBusana as $detail)
                                                        @if ($detail->stok > 0)
                                                            <option value="{{ $detail->id_detail_busana }}"
                                                                data-stok="{{ $detail->stok }}">
                                                                {{ $detail->ukuran }} (Stok: {{ $detail->stok }})
                                                            </option>
                                                        @endif
                                                    @endforeach
                                                </select>
                                            </div>

                                            <div>
                                                <label class="block text-xs font-medium text-slate-600 mb-1">
                                                    Jumlah
                                                </label>

                                                <input type="number" name="jumlah_busana[{{ $b->id_busana }}]"
                                                    class="input-jumlah w-full px-3 py-2 rounded-lg border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800"
                                                    value="1" min="1" max="1">
                                            </div>

                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                document.querySelectorAll('.checkbox-busana').forEach(function(checkbox) {
                                    const target = document.getElementById(checkbox.dataset.target);
                                    const select = target.querySelector('.select-ukuran');
                                    const jumlah = target.querySelector('.input-jumlah');

                                    checkbox.addEventListener('change', function() {
                                        target.classList.toggle('hidden', !this.checked);

                                        select.required = this.checked;

                                        if (!this.checked) {
                                            select.value = '';
                                            jumlah.value = 1;
                                            jumlah.max = 1;
                                        }
                                    });

                                    select.addEventListener('change', function() {
                                        const option = this.options[this.selectedIndex];
                                        const stok = option.dataset.stok || 1;

                                        jumlah.max = stok;
                                        jumlah.value = 1;
                                    });
                                });
                            });
                        </script>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Tanggal Acara
                            </label>

                            <input type="date" name="tanggal_reservasi" id="tanggal_reservasi" min="{{ date('Y-m-d') }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Jam Acara
                            </label>

                            <select name="jam_reservasi" id="jam_reservasi"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition appearance-none"
                                required>

                                <option value="">-- Pilih Jam --</option>

                                @foreach (['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'] as $jam)
                                    <option value="{{ $jam }}">{{ $jam }}</option>
                                @endforeach
                            </select>
                        </div>

                    </div>

                    <div class="space-y-5 bg-slate-50/60 p-6 rounded-2xl border border-slate-100 mt-8">
                        <h2 class="text-base font-bold text-navy-900 border-b border-slate-200/80 pb-3">
                            Data Diri
                        </h2>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Nama Lengkap
                            </label>

                            <input type="text" name="nama" value="{{ Auth::user()->name }}"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Nomor WhatsApp
                            </label>

                            <input type="tel" name="no_whatsapp" value="{{ Auth::user()->no_hp }}"
                                placeholder="08xxxxxxxxxx" pattern="[0-9]{10,15}" minlength="10" maxlength="15"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Lokasi Acara
                            </label>

                            <input type="text" name="lokasi_acara" placeholder="Masukkan lokasi acara"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                required>
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">
                                Catatan (Opsional)
                            </label>

                            <textarea name="catatan"
                                class="w-full px-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition resize-none"
                                placeholder="Tambahkan catatan khusus..." rows="4"></textarea>
                        </div>

                        <div class="pt-4">
                            <button
                                class="w-full py-3.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition"
                                type="submit">
                                Lanjut ke Pembayaran
                                <i class="w-4 h-4" data-lucide="arrow-right"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <x-footer />
@endsection
