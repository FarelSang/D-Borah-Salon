@extends('layouts.app')

@section('title', "Formulir Reservasi - D'Borah Salon & Wedding")

@section('content')
    <main class="py-8 sm:py-12 bg-slate-50/50 min-h-screen">
        @if ($errors->any())
            <div class="bg-red-100 border border-red-300 text-red-700 p-4 rounded-xl mb-5">
                <p class="font-bold mb-2">Terjadi kesalahan:</p>

                <ul class="list-disc pl-5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <div class="max-w-screen-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-4 sm:p-6 lg:p-8">
                <form action="{{ route('reservasi.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 xl:gap-8 items-start">

                        <div class="lg:col-span-5">
                            <div class="grid grid-cols-2 gap-3 sm:gap-4">

                                <div class="min-w-0">
                                    <div class="mb-3">
                                        <div class="flex items-center gap-2 mb-1">
                                            <div
                                                class="w-8 h-8 rounded-lg bg-slate-100 flex items-center justify-center text-slate-700">
                                                <i data-lucide="sparkles" class="w-4 h-4"></i>
                                            </div>
                                            <h2 class="text-sm font-bold text-slate-800">Layanan</h2>
                                        </div>
                                        <p class="text-[11px] text-slate-500">
                                            Pilih layanan yang dibutuhkan
                                        </p>
                                    </div>

                                    <div
                                        class="h-[480px] overflow-y-auto overscroll-contain reservasi-scroll space-y-3 border border-slate-200 rounded-2xl p-3 bg-slate-50/70">

                                        @forelse ($layanan as $l)
                                            <label class="layanan-item relative block cursor-pointer">
                                                <input type="checkbox" name="id_layanan[]" value="{{ $l->id_layanan }}"
                                                    class="peer sr-only" @checked($jenisTerpilih == 'layanan' && $idTerpilih == $l->id_layanan)>

                                                <div
                                                    class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 bg-white transition-all duration-200 hover:border-slate-400 hover:shadow-sm peer-checked:border-navy-900 peer-checked:bg-slate-50 peer-checked:shadow-sm">

                                                    <div class="flex-1 min-w-0">
                                                        <p
                                                            class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug">
                                                            {{ $l->nama_layanan }}
                                                        </p>

                                                        <p class="text-xs text-slate-500 mt-1">
                                                            Rp {{ number_format($l->harga, 0, ',', '.') }}
                                                        </p>
                                                    </div>

                                                    <div
                                                        class="w-8 h-8 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center shrink-0">
                                                        <i data-lucide="sparkles" class="w-4 h-4"></i>
                                                    </div>
                                                </div>
                                            </label>
                                        @empty
                                            <div class="text-center py-10 text-sm text-slate-400">
                                                Belum ada layanan tersedia.
                                            </div>
                                        @endforelse

                                    </div>
                                </div>

                                <div class="min-w-0">
                                    <div class="mb-3">
                                        <div class="flex items-center gap-2 mb-1">
                                            <div
                                                class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center">
                                                <i data-lucide="shirt" class="w-4 h-4"></i>
                                            </div>
                                            <h2 class="text-sm font-bold text-slate-800">Busana</h2>
                                        </div>
                                        <p class="text-[11px] text-slate-500">
                                            Pilih busana dan ukuran
                                        </p>
                                    </div>

                                    <div
                                        class="h-[480px] overflow-y-auto overscroll-contain reservasi-scroll space-y-3 border border-slate-200 rounded-2xl p-3 bg-slate-50/70">
                                        @forelse ($busana as $b)
                                            <div class="busana-item border-b border-slate-200 pb-3 last:border-0 last:pb-0">

                                                <label class="relative block cursor-pointer group">
                                                    <input type="checkbox" name="id_busana[]" value="{{ $b->id_busana }}"
                                                        class="checkbox-busana peer sr-only"
                                                        data-target="detail-busana-{{ $b->id_busana }}"
                                                        @checked($jenisTerpilih == 'busana' && $idTerpilih == $b->id_busana)>

                                                    <div
                                                        class="flex items-center gap-2 p-3 rounded-xl border border-slate-200 bg-white transition-all duration-200 hover:border-slate-400 hover:shadow-sm peer-checked:border-navy-900 peer-checked:bg-slate-50 peer-checked:shadow-sm">

                                                        <div class="flex-1 min-w-0">
                                                            <p
                                                                class="text-xs sm:text-sm font-semibold text-slate-800 leading-snug">
                                                                {{ $b->nama_busana }}
                                                            </p>

                                                            <p class="text-xs text-slate-500 mt-1">
                                                                Rp {{ number_format($b->harga_sewa, 0, ',', '.') }}
                                                            </p>
                                                        </div>

                                                        <div
                                                            class="w-8 h-8 rounded-lg bg-purple-50 text-purple-600 flex items-center justify-center shrink-0">
                                                            <i data-lucide="shirt" class="w-4 h-4"></i>
                                                        </div>
                                                    </div>
                                                </label>

                                                <div id="detail-busana-{{ $b->id_busana }}"
                                                    class="detail-busana hidden mt-3 space-y-2">

                                                    <div class="rounded-xl bg-purple-50/70 border border-purple-100 p-3">
                                                        <p class="text-[11px] font-semibold text-purple-800 mb-2">
                                                            Pilih ukuran & jumlah
                                                        </p>


                                                        <div class="space-y-2">
                                                            @foreach ($b->detailBusana as $detail)
                                                                @if ($detail->stok > 0)
                                                                    <div
                                                                        class="rounded-lg border border-slate-200 bg-white p-2.5 space-y-2">

                                                                        <label
                                                                            class="flex items-start gap-2 cursor-pointer">
                                                                            <input type="checkbox"
                                                                                name="ukuran_busana[{{ $b->id_busana }}][]"
                                                                                value="{{ $detail->id_detail_busana }}"
                                                                                class="pilihan-ukuran rounded border-slate-300 text-navy-900 focus:ring-navy-900 mt-0.5">

                                                                            <div class="flex-1 min-w-0">
                                                                                <p
                                                                                    class="text-xs font-semibold text-slate-700">
                                                                                    Ukuran {{ $detail->ukuran }}
                                                                                </p>

                                                                                <p
                                                                                    class="text-[10px] text-slate-500 mt-0.5">
                                                                                    Stok {{ $detail->stok }}
                                                                                </p>
                                                                            </div>
                                                                        </label>

                                                                        <div class="flex items-center gap-2">
                                                                            <span
                                                                                class="text-[10px] text-slate-500 whitespace-nowrap">
                                                                                Jumlah
                                                                            </span>

                                                                            <input type="number"
                                                                                name="jumlah_busana[{{ $b->id_busana }}][{{ $detail->id_detail_busana }}]"
                                                                                class="input-jumlah w-full px-3 py-2 rounded-lg border border-slate-200 text-xs text-slate-700 bg-slate-50 focus:outline-none focus:ring-2 focus:ring-purple-200 focus:border-purple-400 transition"
                                                                                value="1" min="1"
                                                                                max="{{ $detail->stok }}"
                                                                                data-stok="{{ $detail->stok }}" disabled>
                                                                        </div>

                                                                    </div>
                                                                @endif
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        @empty
                                            <div class="text-center py-10 text-sm text-slate-400">
                                                Belum ada busana tersedia.
                                            </div>
                                        @endforelse

                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-7 min-w-0">
                            <div class="rounded-3xl border border-slate-200 bg-white p-4 sm:p-6 shadow-sm">

                                {{-- Header --}}
                                <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                                    <div class="flex items-center gap-3">
                                        <div
                                            class="w-11 h-11 rounded-2xl bg-navy-900/[0.06] flex items-center justify-center text-navy-900 shrink-0">
                                            <i data-lucide="calendar-check" class="w-5 h-5"></i>
                                        </div>

                                        <div>
                                            <h2 class="text-base font-bold text-slate-900">
                                                Formulir Reservasi
                                            </h2>
                                            <p class="text-xs text-slate-500 mt-1">
                                                Lengkapi detail acara Anda.
                                            </p>
                                        </div>
                                    </div>

                                    <div
                                        class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-slate-50 border border-slate-100">
                                        <i data-lucide="clipboard-list" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <span class="text-[10px] font-medium text-slate-500">Form Booking</span>
                                    </div>
                                </div>

                                {{-- Jadwal Acara --}}
                                <div class="mt-6">

                                    <div class="flex items-center gap-3 mb-5">
                                        <div
                                            class="flex items-center justify-center w-7 h-7 rounded-lg bg-navy-900 text-white text-[10px] font-bold">
                                            01
                                        </div>

                                        <div>
                                            <h3 class="text-sm font-bold text-slate-800">
                                                Jadwal Acara
                                            </h3>
                                            <p class="text-[11px] text-slate-400 mt-0.5">
                                                Tentukan tanggal dan waktu pelaksanaan.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="space-y-4">

                                        {{-- Kalender --}}
                                        <div class="space-y-2.5">

                                            <label class="block text-xs font-semibold text-slate-600">
                                                Tanggal Acara
                                            </label>

                                            <input type="hidden" name="tanggal_reservasi" id="tanggal_reservasi"
                                                value="{{ old('tanggal_reservasi') }}">

                                            <div class="rounded-2xl border border-slate-200 bg-white p-3.5 shadow-sm">

                                                {{-- Navigasi Kalender --}}
                                                <div class="flex items-center justify-between mb-4">
                                                    <button type="button" id="prevMonth"
                                                        class="w-8 h-8 rounded-xl border border-slate-200 bg-white flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-navy-900 transition">
                                                        <i data-lucide="chevron-left" class="w-4 h-4"></i>
                                                    </button>

                                                    <h2 id="calendarMonth" class="text-sm font-bold text-slate-800"></h2>

                                                    <button type="button" id="nextMonth"
                                                        class="w-8 h-8 rounded-xl border border-slate-200 bg-white flex items-center justify-center text-slate-500 hover:bg-slate-50 hover:text-navy-900 transition">
                                                        <i data-lucide="chevron-right" class="w-4 h-4"></i>
                                                    </button>
                                                </div>

                                                {{-- Hari --}}
                                                <div
                                                    class="grid grid-cols-7 text-center text-[10px] font-semibold text-slate-400 mb-2">
                                                    <div>Sen</div>
                                                    <div>Sel</div>
                                                    <div>Rab</div>
                                                    <div>Kam</div>
                                                    <div>Jum</div>
                                                    <div>Sab</div>
                                                    <div>Min</div>
                                                </div>

                                                {{-- Tanggal --}}
                                                <div id="calendarDays" class="grid grid-cols-7 gap-1 text-center text-xs">
                                                </div>

                                                {{-- Legenda --}}
                                                <div
                                                    class="grid grid-cols-2 sm:grid-cols-3 gap-x-3 gap-y-2.5 mt-4 pt-3 border-t border-slate-100">

                                                    <div class="flex items-center gap-1.5">
                                                        <span class="w-2.5 h-2.5 rounded bg-navy-900 shrink-0"></span>
                                                        <span class="text-[10px] text-slate-500">Dipilih</span>
                                                    </div>

                                                    <div class="flex items-center gap-1.5">
                                                        <span
                                                            class="w-2.5 h-2.5 rounded bg-white border border-slate-300 shrink-0"></span>
                                                        <span class="text-[10px] text-slate-500">Tersedia</span>
                                                    </div>

                                                    <div class="flex items-center gap-1.5">
                                                        <span
                                                            class="w-2.5 h-2.5 rounded bg-green-100 border border-green-300 shrink-0"></span>
                                                        <span class="text-[10px] text-slate-500">Ada reservasi</span>
                                                    </div>

                                                    <div class="flex items-center gap-1.5">
                                                        <span
                                                            class="w-2.5 h-2.5 rounded bg-red-200 border border-red-300 shrink-0"></span>
                                                        <span class="text-[10px] text-slate-500">Diblokir</span>
                                                    </div>

                                                    <div class="flex items-center gap-1.5">
                                                        <span class="w-2.5 h-2.5 rounded bg-slate-200 shrink-0"></span>
                                                        <span class="text-[10px] text-slate-500">Lewat</span>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>

                                        {{-- Jam Acara --}}
                                        <div class="rounded-2xl border border-slate-200 bg-white p-4 shadow-sm">

                                            <div class="flex items-center gap-3 mb-3">
                                                <div
                                                    class="w-9 h-9 rounded-xl bg-navy-900/[0.06] flex items-center justify-center text-navy-900">
                                                    <i data-lucide="clock" class="w-4 h-4"></i>
                                                </div>

                                                <div>
                                                    <h3 class="text-sm font-bold text-slate-800">
                                                        Jam Acara
                                                    </h3>
                                                    <p class="text-[11px] text-slate-400">
                                                        Tentukan waktu pelaksanaan acara.
                                                    </p>
                                                </div>
                                            </div>

                                            <select name="jam_reservasi" id="jam_reservasi"
                                                class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-700 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition"
                                                required>

                                                <option value="">Pilih waktu acara</option>

                                                @foreach (['08:00', '09:00', '10:00', '11:00', '12:00', '13:00', '14:00', '15:00', '16:00', '17:00'] as $jam)
                                                    <option value="{{ $jam }}">{{ $jam }}</option>
                                                @endforeach

                                            </select>

                                        </div>

                                        {{-- Tanggal Terpilih --}}
                                        <div id="selectedDateInfo"
                                            class="flex items-start gap-2.5 rounded-xl bg-blue-50/80 border border-blue-100 px-3.5 py-3 text-xs text-blue-700">
                                            <i data-lucide="calendar-days" class="w-4 h-4 shrink-0 mt-0.5"></i>
                                            <span>Pilih tanggal acara pada kalender.</span>
                                        </div>

                                    </div>
                                </div>

                                {{-- Data Pemesan --}}
                                <div class="mt-7 pt-6 border-t border-slate-100">

                                    <div class="flex items-center gap-3 mb-5">
                                        <div
                                            class="flex items-center justify-center w-7 h-7 rounded-lg bg-navy-900 text-white text-[10px] font-bold">
                                            02
                                        </div>

                                        <div>
                                            <h3 class="text-sm font-bold text-slate-800">
                                                Data Pemesan
                                            </h3>
                                            <p class="text-[11px] text-slate-400 mt-0.5">
                                                Informasi untuk keperluan konfirmasi reservasi.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="space-y-4">

                                        {{-- Nama --}}
                                        <div>
                                            <label for="nama"
                                                class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                Nama Lengkap
                                            </label>

                                            <input type="text" id="nama" name="nama"
                                                value="{{ Auth::user()->name }}" placeholder="Masukkan nama lengkap"
                                                class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition"
                                                required>
                                        </div>

                                        {{-- WhatsApp --}}
                                        <div>
                                            <label for="no_whatsapp"
                                                class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                Nomor WhatsApp
                                            </label>

                                            <input type="tel" id="no_whatsapp" name="no_whatsapp"
                                                value="{{ Auth::user()->no_hp }}" placeholder="08xxxxxxxxxx"
                                                pattern="[0-9]{10,15}" minlength="10" maxlength="15"
                                                class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition"
                                                required>
                                        </div>

                                        {{-- Lokasi --}}
                                        <div>
                                            <label for="lokasi_acara"
                                                class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                Lokasi Acara
                                            </label>

                                            <input type="text" id="lokasi_acara" name="lokasi_acara"
                                                value="{{ old('lokasi_acara') }}"
                                                placeholder="Masukkan alamat atau lokasi acara"
                                                class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition"
                                                required>
                                        </div>

                                        {{-- Catatan --}}
                                        <div>
                                            <label for="catatan"
                                                class="block text-xs font-semibold text-slate-600 mb-1.5">
                                                Catatan Tambahan
                                                <span class="font-normal text-slate-400">(Opsional)</span>
                                            </label>

                                            <textarea id="catatan" name="catatan" rows="3" placeholder="Tuliskan permintaan khusus jika ada..."
                                                class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition resize-none">{{ old('catatan') }}</textarea>
                                        </div>

                                    </div>
                                </div>

                                {{-- Tombol --}}
                                <div class="mt-7 pt-5 border-t border-slate-100">

                                    <button type="submit"
                                        class="w-full py-3.5 px-5 rounded-xl bg-navy-900 hover:bg-navy-800 active:scale-[0.99] text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-lg shadow-navy-900/10 transition-all duration-200">
                                        Lanjut ke Pembayaran
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </button>

                                    <div class="flex items-center justify-center gap-1.5 mt-3">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5 text-slate-400"></i>
                                        <p class="text-[11px] text-slate-400">
                                            Pastikan data reservasi Anda sudah benar.
                                        </p>
                                    </div>

                                </div>

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('.checkbox-busana').forEach(function(checkbox) {
                const target = document.getElementById(checkbox.dataset.target);

                if (!target) return;

                const pilihanUkuran = target.querySelectorAll('.pilihan-ukuran');

                checkbox.addEventListener('change', function() {
                    target.classList.toggle('hidden', !this.checked);

                    if (!this.checked) {
                        pilihanUkuran.forEach(function(ukuran) {
                            ukuran.checked = false;
                        });

                        target.querySelectorAll('.input-jumlah').forEach(function(jumlah) {
                            jumlah.disabled = true;
                            jumlah.value = 1;
                        });
                    }
                });

                if (checkbox.checked) {
                    target.classList.remove('hidden');
                }

                pilihanUkuran.forEach(function(ukuran) {
                    const container = ukuran.closest('.rounded-lg');
                    const jumlah = container.querySelector('.input-jumlah');

                    jumlah.addEventListener('input', function() {
                        const stok = parseInt(this.dataset.stok);

                        if (this.value === '') return;

                        let nilai = parseInt(this.value);

                        if (nilai > stok) {
                            this.value = stok;
                        }

                        if (nilai < 1) {
                            this.value = 1;
                        }
                    });

                    ukuran.addEventListener('change', function() {
                        jumlah.disabled = !this.checked;

                        if (this.checked) {
                            jumlah.max = jumlah.dataset.stok;
                            jumlah.value = 1;
                        } else {
                            jumlah.disabled = true;
                            jumlah.value = 1;
                        }
                    });
                });
            });
        });

        document.addEventListener('DOMContentLoaded', function() {
            const calendarDays = document.getElementById('calendarDays');
            const calendarMonth = document.getElementById('calendarMonth');
            const prevMonth = document.getElementById('prevMonth');
            const nextMonth = document.getElementById('nextMonth');
            const tanggalInput = document.getElementById('tanggal_reservasi');
            const selectedDateInfo = document.getElementById('selectedDateInfo');

            if (!calendarDays || !tanggalInput) return;

            const tanggalBlokir = @json($tanggalBlokir ?? []);
            const tanggalTerisi = @json($tanggalTerisi ?? []);

            const today = new Date();
            today.setHours(0, 0, 0, 0);

            const bulanIndonesia = [
                'Januari', 'Februari', 'Maret', 'April',
                'Mei', 'Juni', 'Juli', 'Agustus',
                'September', 'Oktober', 'November', 'Desember'
            ];

            let currentMonth = new Date(
                today.getFullYear(),
                today.getMonth(),
                1
            );

            let selectedDate = tanggalInput.value || null;

            if (selectedDate) {
                const tanggalAwal = new Date(selectedDate + 'T00:00:00');

                if (!isNaN(tanggalAwal.getTime())) {
                    currentMonth = new Date(
                        tanggalAwal.getFullYear(),
                        tanggalAwal.getMonth(),
                        1
                    );
                }
            }

            function formatTanggal(date) {
                const tahun = date.getFullYear();
                const bulan = String(date.getMonth() + 1).padStart(2, '0');
                const hari = String(date.getDate()).padStart(2, '0');

                return `${tahun}-${bulan}-${hari}`;
            }

            function renderCalendar() {
                const tahun = currentMonth.getFullYear();
                const bulan = currentMonth.getMonth();

                calendarMonth.textContent =
                    `${bulanIndonesia[bulan]} ${tahun}`;

                calendarDays.innerHTML = '';

                const awalBulan = new Date(tahun, bulan, 1);

                const tanggalGrid = new Date(awalBulan);
                const offset = (awalBulan.getDay() + 6) % 7;

                tanggalGrid.setDate(awalBulan.getDate() - offset);

                for (let i = 0; i < 42; i++) {
                    const tanggal = new Date(tanggalGrid);
                    tanggal.setDate(tanggalGrid.getDate() + i);

                    const format = formatTanggal(tanggal);
                    const satuBulan = tanggal.getMonth() === bulan;
                    const lewat = tanggal < today;
                    const diblokir = tanggalBlokir.includes(format);
                    const terisi = tanggalTerisi.includes(format);
                    const dipilih = selectedDate === format;

                    const button = document.createElement('button');

                    button.type = 'button';
                    button.textContent = tanggal.getDate();

                    if (!satuBulan) {
                        button.className =
                            'p-2.5 rounded-xl text-slate-300 cursor-default';
                        button.disabled = true;
                    } else if (diblokir) {
                        button.className =
                            'p-2.5 rounded-xl bg-red-100 text-red-700 border border-red-300 font-bold cursor-not-allowed';
                        button.title = 'Tanggal diblokir';
                        button.disabled = true;
                    } else if (lewat) {
                        button.className =
                            'p-2.5 rounded-xl bg-slate-100 text-slate-400 cursor-not-allowed';
                        button.disabled = true;
                    } else if (dipilih) {
                        button.className =
                            'p-2.5 rounded-xl bg-navy-900 text-white border border-navy-900 shadow-md ring-2 ring-navy-200 font-semibold';
                    } else if (terisi) {
                        button.className =
                            'p-2.5 rounded-xl bg-green-100 text-green-700 border border-green-300 hover:bg-green-200 transition font-semibold cursor-pointer';

                        button.title = 'Sudah ada reservasi, jadwal lain mungkin masih tersedia';
                    } else {
                        button.className =
                            'p-2.5 rounded-xl bg-white text-slate-700 border border-slate-200 hover:bg-slate-100 transition font-semibold cursor-pointer';
                    }

                    if (satuBulan && !lewat && !diblokir) {
                        button.addEventListener('click', function() {
                            selectedDate = format;
                            tanggalInput.value = format;

                            selectedDateInfo.innerHTML = `
                        <span class="block text-xs text-blue-600 mb-1">
                            Tanggal acara dipilih
                        </span>
                        <span class="font-bold">
                            ${tanggal.toLocaleDateString('id-ID', {
                                weekday: 'long',
                                day: 'numeric',
                                month: 'long',
                                year: 'numeric'
                            })}
                        </span>
                    `;

                            renderCalendar();
                        });
                    }

                    calendarDays.appendChild(button);
                }

                // Tidak bisa mundur ke bulan sebelum bulan sekarang
                const bulanSekarang = new Date(
                    today.getFullYear(),
                    today.getMonth(),
                    1
                );

                prevMonth.disabled = currentMonth <= bulanSekarang;

                prevMonth.classList.toggle(
                    'opacity-40',
                    prevMonth.disabled
                );

                prevMonth.classList.toggle(
                    'cursor-not-allowed',
                    prevMonth.disabled
                );
            }

            prevMonth.addEventListener('click', function() {
                if (prevMonth.disabled) return;

                currentMonth.setMonth(currentMonth.getMonth() - 1);
                renderCalendar();
            });

            nextMonth.addEventListener('click', function() {
                currentMonth.setMonth(currentMonth.getMonth() + 1);
                renderCalendar();
            });

            // Menampilkan tanggal lama jika valid
            if (selectedDate) {
                const tanggal = new Date(selectedDate + 'T00:00:00');

                if (
                    tanggal < today ||
                    tanggalBlokir.includes(selectedDate)
                ) {
                    selectedDate = null;
                    tanggalInput.value = '';
                } else {
                    selectedDateInfo.innerHTML = `
                <span class="block text-xs text-blue-600 mb-1">
                    Tanggal acara dipilih
                </span>
                <span class="font-bold">
                    ${tanggal.toLocaleDateString('id-ID', {
                        weekday: 'long',
                        day: 'numeric',
                        month: 'long',
                        year: 'numeric'
                    })}
                </span>
            `;
                }
            }

            renderCalendar();
        });
    </script>

    <x-footer />
@endsection
