@extends('layouts.app')

@section('title', "Pembayaran - D'Borah Salon & Wedding")

@section('content')
    <main class="py-12">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-10">
                <h1 class="text-3xl font-extrabold text-navy-900 font-serif">Pembayaran</h1>
                <p class="text-slate-500 text-sm mt-1">Periksa pesanan Anda sebelum melanjutkan</p>
            </div>

            @if (session('error'))
                <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 text-sm">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 p-4 rounded-xl bg-red-50 text-red-700 text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                    {{-- RINGKASAN PESANAN --}}
                    <div class="lg:col-span-5 space-y-6">

                        <h2 class="text-base font-bold text-navy-900">Ringkasan Pesanan</h2>

                        <div class="space-y-4">

                            {{-- LAYANAN --}}
                            @foreach ($data['layanan'] as $l)
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex gap-4 items-center">
                                    <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 border border-slate-200">
                                        <img src="{{ !empty($l['foto']) ? asset('storage/' . $l['foto']) : 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=300&q=80' }}"
                                            alt="{{ $l['nama_layanan'] }}" class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1">
                                        <h3 class="text-sm font-bold text-navy-900">
                                            {{ $l['nama_layanan'] }}
                                        </h3>

                                        <p class="text-sm font-extrabold text-navy-900 mt-2">
                                            Rp {{ number_format($l['harga'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach

                            {{-- BUSANA --}}
                            @foreach ($data['busana'] as $b)
                                <div class="bg-slate-50 p-4 rounded-2xl border border-slate-100 flex gap-4 items-center">
                                    <div class="w-20 h-20 rounded-xl overflow-hidden shrink-0 border border-slate-200">
                                        <img src="{{ !empty($b['foto']) ? asset('storage/' . $b['foto']) : 'https://images.unsplash.com/photo-1594552182212-6f5f4b7f5a9a?auto=format&fit=crop&w=300&q=80' }}"
                                            alt="{{ $b['nama_busana'] }}" class="w-full h-full object-cover">
                                    </div>

                                    <div class="flex-1">
                                        <h3 class="text-sm font-bold text-navy-900">
                                            {{ $b['nama_busana'] }}
                                        </h3>

                                        <p class="text-xs text-slate-500 mt-1">
                                            Ukuran {{ $b['ukuran'] }} · {{ $b['jumlah'] }} pcs
                                        </p>

                                        <p class="text-sm font-extrabold text-navy-900 mt-2">
                                            Rp {{ number_format($b['harga'], 0, ',', '.') }}
                                        </p>
                                    </div>
                                </div>
                            @endforeach

                        </div>

                        {{-- DETAIL ACARA --}}
                        <div class="bg-slate-50 rounded-2xl p-5 space-y-3 border border-slate-100">
                            <h3 class="text-sm font-bold text-navy-900">Detail Acara</h3>

                            <div class="flex justify-between gap-4 text-sm">
                                <span class="text-slate-500">Tanggal Acara</span>
                                <span class="text-slate-800 font-medium text-right">
                                    {{ \Carbon\Carbon::parse($data['tanggal_acara'])->locale('id')->translatedFormat('d F Y') }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4 text-sm">
                                <span class="text-slate-500">Jam Acara</span>
                                <span class="text-slate-800 font-medium">
                                    {{ substr($data['waktu_acara'], 0, 5) }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4 text-sm">
                                <span class="text-slate-500">Lokasi</span>
                                <span class="text-slate-800 font-medium text-right">
                                    {{ $data['lokasi_acara'] }}
                                </span>
                            </div>

                            @if (!empty($data['catatan']))
                                <div class="pt-2 border-t border-slate-200">
                                    <p class="text-xs text-slate-500 mb-1">Catatan</p>
                                    <p class="text-sm text-slate-800">{{ $data['catatan'] }}</p>
                                </div>
                            @endif
                        </div>

                        {{-- TOTAL --}}
                        <div class="pt-6 border-t border-slate-100 flex items-center justify-between">
                            <span class="text-sm font-semibold text-slate-600">Total Pembayaran</span>

                            <span class="text-xl font-extrabold text-navy-900">
                                Rp {{ number_format($data['total'], 0, ',', '.') }}
                            </span>
                        </div>

                    </div>

                    {{-- METODE PEMBAYARAN --}}
                    <div class="lg:col-span-7 bg-slate-50/60 p-6 sm:p-8 rounded-2xl border border-slate-100 space-y-6">

                        <form action="{{ route('reservasi.konfirmasi') }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <h2 class="text-base font-bold text-navy-900">Metode Pembayaran</h2>

                            <div class="space-y-4 mt-5">

                                {{-- TUNAI / COD --}}
                                <label class="flex items-center gap-3 p-4 rounded-2xl border border-slate-200 bg-white cursor-pointer hover:border-slate-400 transition">
                                    <input type="radio" name="metode_pembayaran" value="tunai"
                                        class="w-4 h-4 text-navy-900"
                                        onchange="pilihPembayaran('cod')" required>

                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Tunai / COD</p>
                                        <p class="text-xs text-slate-500 mt-1">Pembayaran langsung kepada pihak D'Borah</p>
                                    </div>
                                </label>

                                {{-- TRANSFER --}}
                                <label class="flex items-center gap-3 p-4 rounded-2xl border border-slate-200 bg-white cursor-pointer hover:border-slate-400 transition">
                                    <input type="radio" name="metode_pembayaran" value="transfer"
                                        class="w-4 h-4 text-navy-900"
                                        onchange="pilihPembayaran('transfer')" required>

                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">Transfer Bank</p>
                                        <p class="text-xs text-slate-500 mt-1">Transfer melalui rekening bank</p>
                                    </div>
                                </label>

                                {{-- DETAIL TRANSFER --}}
                                <div id="info-transfer"
                                    class="hidden bg-white rounded-2xl border border-slate-200 p-5 space-y-4">

                                    <h3 class="text-sm font-bold text-navy-900">Informasi Rekening</h3>

                                    <div class="p-4 bg-slate-50 rounded-xl">
                                        <p class="text-xs text-slate-500">Bank BCA</p>
                                        <p class="text-lg font-bold text-navy-900">1234567890</p>
                                        <p class="text-sm text-slate-600">a.n. D'Borah Salon & Wedding</p>
                                    </div>

                                    <p class="text-xs text-slate-500">
                                        Silakan transfer sesuai total pembayaran dan unggah bukti transfer.
                                    </p>
                                </div>

                                {{-- QRIS --}}
                                <label class="flex items-center gap-3 p-4 rounded-2xl border border-slate-200 bg-white cursor-pointer hover:border-slate-400 transition">
                                    <input type="radio" name="metode_pembayaran" value="qris"
                                        class="w-4 h-4 text-navy-900"
                                        onchange="pilihPembayaran('qris')" required>

                                    <div>
                                        <p class="text-sm font-semibold text-slate-800">QRIS</p>
                                        <p class="text-xs text-slate-500 mt-1">Pembayaran menggunakan scan QR</p>
                                    </div>
                                </label>

                                {{-- DETAIL QRIS --}}
                                <div id="info-qris"
                                    class="hidden bg-white rounded-2xl border border-slate-200 p-5 text-center space-y-4">

                                    <h3 class="text-sm font-bold text-navy-900">Scan QRIS</h3>

                                    <div class="flex justify-center">
                                        <img src="{{ asset('images/qris-dborah.png') }}"
                                            alt="QRIS D'Borah Salon & Wedding"
                                            class="w-56 h-56 object-contain rounded-xl border border-slate-200 p-2">
                                    </div>

                                    <p class="text-sm font-semibold text-navy-900">
                                        D'Borah Salon & Wedding
                                    </p>

                                    <p class="text-xs text-slate-500">
                                        Scan QR menggunakan aplikasi pembayaran yang mendukung QRIS.
                                    </p>
                                </div>

                                {{-- UPLOAD BUKTI PEMBAYARAN --}}
                                <div id="upload-bukti"
                                    class="hidden bg-white rounded-2xl border border-slate-200 p-5 space-y-3">

                                    <label for="bukti_pembayaran" class="block text-sm font-bold text-navy-900">
                                        Upload Bukti Pembayaran
                                    </label>

                                    <p id="keterangan-bukti" class="text-xs text-slate-500">
                                        Unggah bukti pembayaran setelah melakukan transaksi.
                                    </p>

                                    <input type="file"
                                        id="bukti_pembayaran"
                                        name="bukti_pembayaran"
                                        accept=".jpg,.jpeg,.png,.webp"
                                        class="block w-full text-sm text-slate-600
                                        file:mr-4 file:py-2 file:px-4
                                        file:rounded-lg file:border-0
                                        file:bg-slate-100 file:text-navy-900
                                        file:font-semibold file:cursor-pointer
                                        hover:file:bg-slate-200">

                                    <p class="text-xs text-slate-400">
                                        Format JPG, JPEG, PNG, WEBP. Maksimal 2 MB.
                                    </p>

                                    <p id="nama-file" class="text-xs text-green-700 hidden"></p>
                                </div>

                            </div>

                            {{-- TOMBOL --}}
                            <div class="pt-6">
                                <button type="submit" id="tombol-konfirmasi"
                                    class="w-full py-3.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md transition">
                                    Konfirmasi Reservasi
                                    <i class="w-4 h-4" data-lucide="arrow-right"></i>
                                </button>

                                <p id="pesan-konfirmasi" class="text-xs text-slate-400 text-center mt-2">
                                    Silakan pilih metode pembayaran yang tersedia.
                                </p>
                            </div>

                            <div class="flex items-center justify-center gap-2 text-xs text-slate-400 pt-3">
                                <i class="w-3.5 h-3.5" data-lucide="lock"></i>
                                <span>Pembayaran Anda aman</span>
                            </div>

                        </form>
                    </div>

                </div>
            </div>
        </div>
    </main>

    <x-footer />

    <script>
        const uploadBukti = document.getElementById('upload-bukti');
        const inputBukti = document.getElementById('bukti_pembayaran');
        const namaFile = document.getElementById('nama-file');
        const infoTransfer = document.getElementById('info-transfer');
        const infoQris = document.getElementById('info-qris');
        const pesanKonfirmasi = document.getElementById('pesan-konfirmasi');

        function pilihPembayaran(metode) {
            infoTransfer.classList.add('hidden');
            infoQris.classList.add('hidden');
            uploadBukti.classList.add('hidden');

            inputBukti.required = false;
            inputBukti.value = '';
            namaFile.classList.add('hidden');

            if (metode === 'cod') {
                pesanKonfirmasi.textContent = 'Anda dapat melakukan pembayaran secara langsung.';
            }

            if (metode === 'transfer') {
                infoTransfer.classList.remove('hidden');
                uploadBukti.classList.remove('hidden');
                inputBukti.required = true;

                pesanKonfirmasi.textContent = 'Upload bukti transfer terlebih dahulu sebelum konfirmasi.';
            }

            if (metode === 'qris') {
                infoQris.classList.remove('hidden');
                uploadBukti.classList.remove('hidden');
                inputBukti.required = true;

                pesanKonfirmasi.textContent = 'Upload bukti pembayaran QRIS terlebih dahulu sebelum konfirmasi.';
            }
        }

        inputBukti.addEventListener('change', function() {
            const file = this.files[0];

            if (!file) {
                namaFile.classList.add('hidden');
                return;
            }

            const allowedTypes = [
                'image/jpeg',
                'image/png',
                'image/webp'
            ];

            if (!allowedTypes.includes(file.type)) {
                alert('Format file harus JPG, JPEG, PNG, atau WEBP.');

                this.value = '';
                namaFile.classList.add('hidden');
                return;
            }

            if (file.size > 2 * 1024 * 1024) {
                alert('Ukuran file maksimal 2 MB.');

                this.value = '';
                namaFile.classList.add('hidden');
                return;
            }

            namaFile.textContent = 'File dipilih: ' + file.name;
            namaFile.classList.remove('hidden');
        });
    </script>
@endsection