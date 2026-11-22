@extends('layouts.app')

@section('title', "Detail Reservasi - D'Borah Salon & Wedding")

@section('content')
    <main class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-10">
                <div class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-blue-50 text-navy-900 mb-4">
                    <i data-lucide="clipboard-check" class="w-8 h-8"></i>
                </div>

                <h1 class="text-3xl font-extrabold text-navy-900 font-serif">
                    Detail Reservasi
                </h1>

                <p class="text-slate-500 text-sm mt-2">
                    Reservasi Anda berhasil dibuat. Silakan periksa detail pesanan berikut.
                </p>
            </div>

            <div class="bg-white rounded-3xl border border-slate-200 shadow-sm p-6 sm:p-10 space-y-8">

                {{-- INFORMASI RESERVASI --}}
                <div
                    class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 pb-6 border-b border-slate-100">
                    <div>
                        <p class="text-xs text-slate-500 uppercase tracking-wider font-semibold">
                            Kode Reservasi
                        </p>

                        <h2 class="text-xl font-extrabold text-navy-900 mt-1">
                            {{ $reservasi->kode_reservasi }}
                        </h2>
                    </div>

                    <div>
                        @php
                            $statusClass = match ($reservasi->status) {
                                'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
                                'dikonfirmasi' => 'bg-green-50 text-green-700 border-green-200',
                                'ditolak' => 'bg-red-50 text-red-700 border-red-200',
                                'selesai' => 'bg-blue-50 text-blue-700 border-blue-200',
                                'dibatalkan' => 'bg-slate-100 text-slate-600 border-slate-200',
                                default => 'bg-slate-100 text-slate-600 border-slate-200',
                            };
                        @endphp

                        <span class="inline-flex px-4 py-2 rounded-full border text-xs font-bold {{ $statusClass }}">
                            {{ ucfirst($reservasi->status) }}
                        </span>
                    </div>
                </div>

                {{-- DETAIL ACARA --}}
                <div>
                    <h3 class="text-base font-bold text-navy-900 mb-4">
                        Informasi Acara
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div class="bg-slate-50 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 mb-1">Tanggal Reservasi</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->locale('id')->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 mb-1">Tanggal Acara</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ \Carbon\Carbon::parse($reservasi->tanggal_acara)->locale('id')->translatedFormat('d F Y') }}
                            </p>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 mb-1">Jam Acara</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ substr($reservasi->waktu_acara, 0, 5) }}
                            </p>
                        </div>

                        <div class="bg-slate-50 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 mb-1">Lokasi Acara</p>
                            <p class="text-sm font-semibold text-slate-800">
                                {{ $reservasi->lokasi_acara }}
                            </p>
                        </div>
                    </div>

                    @if ($reservasi->catatan)
                        <div class="mt-4 bg-slate-50 rounded-2xl p-4">
                            <p class="text-xs text-slate-500 mb-1">Catatan</p>
                            <p class="text-sm text-slate-800">{{ $reservasi->catatan }}</p>
                        </div>
                    @endif
                </div>

                {{-- DETAIL PESANAN --}}
                <div>
                    <h3 class="text-base font-bold text-navy-900 mb-4">
                        Pesanan Anda
                    </h3>

                    <div class="space-y-3">
                        @foreach ($reservasi->detailReservasi as $detail)
                            <div
                                class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 p-4 rounded-2xl border border-slate-100 bg-white">

                                <div>
                                    @if ($detail->id_layanan)
                                        <p class="text-sm font-bold text-navy-900">
                                            {{ $detail->layanan->nama_layanan ?? 'Layanan' }}
                                        </p>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Layanan
                                        </p>
                                    @elseif ($detail->id_detail_busana)
                                        <p class="text-sm font-bold text-navy-900">
                                            {{ $detail->detailBusana->busana->nama_busana ?? 'Busana' }}
                                        </p>

                                        <p class="text-xs text-slate-500 mt-1">
                                            Busana · Ukuran
                                            {{ $detail->detailBusana->ukuran ?? '-' }}
                                            · {{ $detail->jumlah }} item
                                        </p>
                                    @endif
                                </div>

                                <div class="text-left sm:text-right">
                                    <p class="text-xs text-slate-500">
                                        Rp {{ number_format($detail->harga, 0, ',', '.') }}
                                        × {{ $detail->jumlah }}
                                    </p>

                                    <p class="text-sm font-bold text-navy-900 mt-1">
                                        Rp {{ number_format($detail->subtotal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>


                {{-- PEMBAYARAN --}}
                <div>
                    <h3 class="text-base font-bold text-navy-900 mb-4">
                        Informasi Pembayaran
                    </h3>

                    @foreach ($reservasi->pembayaran as $pembayaran)
                        <div class="bg-slate-50 rounded-2xl p-5 space-y-4">

                            <div class="flex justify-between gap-4 text-sm">
                                <span class="text-slate-500">Metode Pembayaran</span>
                                <span class="font-semibold text-slate-800">
                                    {{ strtoupper($pembayaran->metode_pembayaran) }}
                                </span>
                            </div>

                            <div class="flex justify-between gap-4 text-sm">
                                <span class="text-slate-500">Status Pembayaran</span>
                                <span class="font-semibold text-amber-700">
                                    {{ ucfirst($pembayaran->status) }}
                                </span>
                            </div>

                            <div class="pt-3 border-t border-slate-200 flex justify-between items-center gap-4">
                                <span class="text-sm font-semibold text-slate-600">Total Pembayaran</span>

                                <span class="text-xl font-extrabold text-navy-900">
                                    Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                </span>
                            </div>

                            {{-- BUKTI PEMBAYARAN --}}
                            @if ($pembayaran->bukti_pembayaran)
                                <div class="pt-4 border-t border-slate-200">
                                    <h4 class="text-sm font-bold text-navy-900 mb-3">
                                        Bukti Pembayaran
                                    </h4>

                                    <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                                        class="inline-block">

                                        <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                            alt="Bukti Pembayaran"
                                            class="max-w-full w-72 rounded-xl border border-slate-200 shadow-sm object-contain bg-white">
                                    </a>

                                    <p class="text-xs text-slate-500 mt-2">
                                        Klik gambar untuk melihat bukti pembayaran lebih besar.
                                    </p>
                                </div>
                            @else
                                <div class="pt-3 border-t border-slate-200">
                                    <div class="flex items-center gap-2 text-sm text-slate-500">
                                        <i data-lucide="info" class="w-4 h-4"></i>
                                        <span>
                                            Belum ada bukti pembayaran yang diunggah.
                                        </span>
                                    </div>
                                </div>
                            @endif

                        </div>
                    @endforeach
                </div>

                {{-- TOMBOL --}}
                <div class="flex flex-col sm:flex-row gap-3 pt-4">
                    <a href="{{ route('reservasi.index') }}"
                        class="flex-1 py-3 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 transition">
                        <i data-lucide="clipboard-list" class="w-4 h-4"></i>
                        Reservasi Saya
                    </a>

                    <a href="{{ route('home') }}"
                        class="flex-1 py-3 px-6 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm flex items-center justify-center gap-2 transition">
                        <i data-lucide="home" class="w-4 h-4"></i>
                        Kembali ke Beranda
                    </a>
                </div>

            </div>
        </div>
    </main>

    <x-footer />
@endsection
