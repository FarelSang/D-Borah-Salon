@extends('layouts.admin')
@section('admin_title', 'Detail Reservasi')
@section('admin_description', 'Kelola data reservasi pelanggan')
@section('title', "Detail Reservasi - Admin D'Borah")

@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <main class="p-6 sm:p-8 space-y-6">
            <div class="flex items-center gap-3">
                <a class="text-xs font-semibold text-slate-600 hover:text-navy-900 flex items-center gap-1.5 transition"
                    href="{{ route('admin.reservasi.index') }}">
                    <i class="w-4 h-4" data-lucide="arrow-left"></i> Kembali
                </a>
            </div>
            @if (session('success'))
                <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-700 text-xs font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-medium">
                    {{ session('error') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <div class="lg:col-span-7 bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">

                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h2 class="text-base font-bold text-navy-900">Detail Reservasi</h2>

                        @php
                            $statusClass = match ($reservasi->status) {
                                'menunggu' => 'bg-amber-100 text-amber-800',
                                'dikonfirmasi' => 'bg-blue-100 text-blue-800',
                                'selesai' => 'bg-emerald-100 text-emerald-800',
                                'ditolak', 'dibatalkan' => 'bg-rose-100 text-rose-800',
                                default => 'bg-slate-100 text-slate-700',
                            };
                        @endphp

                        <span class="px-3 py-1 rounded-full text-xs font-bold {{ $statusClass }}">
                            {{ ucfirst($reservasi->status) }}
                        </span>
                    </div>

                    <div class="grid grid-cols-3 gap-y-4 text-xs">

                        <span class="text-slate-400 font-medium">Kode Booking</span>
                        <span class="col-span-2 font-bold text-slate-900">
                            : {{ $reservasi->kode_reservasi }}
                        </span>

                        <span class="text-slate-400 font-medium">Nama</span>
                        <span class="col-span-2 font-bold text-slate-900">
                            : {{ $reservasi->user->name ?? '-' }}
                        </span>

                        <span class="text-slate-400 font-medium">No. WhatsApp</span>
                        <span class="col-span-2 font-semibold text-slate-900">
                            : {{ $reservasi->no_whatsapp ?? ($reservasi->nomor_whatsapp ?? ($reservasi->whatsapp ?? '-')) }}
                        </span>

                        <span class="text-slate-400 font-medium">Tanggal Reservasi</span>
                        <span class="col-span-2 font-semibold text-slate-900">
                            :
                            {{ $reservasi->tanggal_reservasi ? \Carbon\Carbon::parse($reservasi->tanggal_reservasi)->format('d F Y') : '-' }}
                        </span>

                        <span class="text-slate-400 font-medium">Tanggal Acara</span>
                        <span class="col-span-2 font-semibold text-slate-900">
                            :
                            {{ $reservasi->tanggal_acara ? \Carbon\Carbon::parse($reservasi->tanggal_acara)->format('d F Y') : '-' }}
                        </span>

                        <span class="text-slate-400 font-medium">Waktu Acara</span>
                        <span class="col-span-2 font-semibold text-slate-900">
                            : {{ $reservasi->waktu_acara ?? '-' }}
                        </span>

                        <span class="text-slate-400 font-medium">Lokasi Acara</span>
                        <span class="col-span-2 font-semibold text-slate-900">
                            : {{ $reservasi->lokasi_acara ?? '-' }}
                        </span>

                        <span class="text-slate-400 font-medium">Pesanan</span>
                        <span class="col-span-2 font-semibold text-slate-900">
                            :
                            <div class="mt-1 space-y-1">
                                @forelse ($reservasi->detailReservasi as $detail)
                                    <div>
                                        {{ $detail->layanan->nama_layanan ?? ($detail->detailBusana->busana->nama_busana ?? 'Pesanan') }}
                                    </div>
                                @empty
                                    <span class="text-slate-400">Belum ada detail pesanan</span>
                                @endforelse
                            </div>
                        </span>

                        <span class="text-slate-400 font-medium">Catatan</span>
                        <span class="col-span-2 text-slate-700">
                            : {{ $reservasi->catatan ?: '-' }}
                        </span>
                    </div>

                    <div class="pt-6 border-t border-slate-100 space-y-4">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider">
                            Rincian Pesanan
                        </h3>

                        @foreach ($reservasi->detailReservasi as $detail)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100">
                                <div class="flex justify-between gap-3">
                                    <div>
                                        <h4 class="text-xs font-bold text-slate-900">
                                            {{ $detail->layanan->nama_layanan ?? ($detail->detailBusana->busana->nama_busana ?? 'Pesanan') }}
                                        </h4>

                                        @if ($detail->detailBusana)
                                            <p class="text-[11px] text-slate-500 mt-1">
                                                Ukuran:
                                                {{ $detail->detailBusana->ukuran ?? '-' }}
                                            </p>
                                        @endif

                                        <p class="text-[11px] text-slate-500 mt-1">
                                            Jumlah: {{ $detail->jumlah ?? 1 }}
                                        </p>
                                    </div>

                                    <div class="text-right text-xs font-bold text-slate-900">
                                        Rp {{ number_format($detail->subtotal ?? 0, 0, ',', '.') }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="pt-5 border-t border-slate-100">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-3">
                            Pembayaran
                        </h3>

                        @forelse ($reservasi->pembayaran as $pembayaran)
                            <div class="p-4 rounded-2xl bg-slate-50 border border-slate-100 space-y-3">

                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-slate-500">Metode Pembayaran</span>
                                    <span class="text-xs font-bold text-slate-900">
                                        {{ ucfirst($pembayaran->metode_pembayaran) }}
                                    </span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-slate-500">Jumlah</span>
                                    <span class="text-sm font-bold text-navy-900">
                                        Rp {{ number_format($pembayaran->jumlah_bayar, 0, ',', '.') }}
                                    </span>
                                </div>

                                <div class="flex justify-between items-center">
                                    <span class="text-xs text-slate-500">Status Pembayaran</span>

                                    @php
                                        $statusPembayaranClass = match ($pembayaran->status) {
                                            'berhasil' => 'bg-emerald-100 text-emerald-700',
                                            'menunggu' => 'bg-amber-100 text-amber-700',
                                            'ditolak' => 'bg-rose-100 text-rose-700',
                                            default => 'bg-slate-100 text-slate-600',
                                        };
                                    @endphp

                                    <span
                                        class="px-2.5 py-1 rounded-full text-[10px] font-bold {{ $statusPembayaranClass }}">
                                        {{ ucfirst($pembayaran->status) }}
                                    </span>
                                </div>

                                <div class="border-t border-slate-200 pt-3">
                                    <h4 class="text-xs font-bold text-slate-700 mb-3">
                                        Bukti Pembayaran
                                    </h4>

                                    @if ($pembayaran->bukti_pembayaran)
                                        <a href="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}" target="_blank"
                                            class="block">
                                            <img src="{{ asset('storage/' . $pembayaran->bukti_pembayaran) }}"
                                                alt="Bukti Pembayaran"
                                                class="w-full max-h-96 object-contain rounded-xl border border-slate-200 bg-white">

                                            <p class="text-[11px] text-blue-600 mt-2 text-center">
                                                Klik gambar untuk melihat ukuran penuh
                                            </p>
                                        </a>
                                    @else
                                        <div class="p-4 rounded-xl bg-white border border-slate-200 text-center">
                                            <i data-lucide="image-off" class="w-8 h-8 mx-auto text-slate-300"></i>
                                            <p class="text-xs text-slate-400 mt-2">
                                                Pelanggan belum mengunggah bukti pembayaran.
                                            </p>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @empty
                            <div
                                class="p-4 rounded-xl bg-slate-50 border border-slate-100 text-xs text-slate-400 text-center">
                                Data pembayaran belum tersedia.
                            </div>
                        @endforelse
                    </div>

                </div>

                <div class="lg:col-span-5 space-y-6">

                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">
                            Informasi Pelanggan
                        </h3>

                        <div class="flex items-center gap-4">
                            <div
                                class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center text-slate-400">
                                <i class="w-6 h-6" data-lucide="user"></i>
                            </div>

                            <div>
                                <h4 class="font-bold text-slate-900 text-sm">
                                    {{ $reservasi->user->name ?? 'Pelanggan' }}
                                </h4>

                                <p class="text-xs text-slate-500 mt-0.5">
                                    {{ $reservasi->no_whatsapp ?? ($reservasi->nomor_whatsapp ?? ($reservasi->whatsapp ?? '-')) }}
                                </p>

                                <p class="text-[11px] text-slate-400 mt-1">
                                    {{ $reservasi->user->email ?? '-' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    @if ($reservasi->pembayaran->contains('status', 'menunggu'))
                        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                            <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">
                                Verifikasi Pembayaran
                            </h3>

                            <p class="text-xs text-slate-500 mb-4">
                                Periksa bukti pembayaran pelanggan sebelum mengambil tindakan.
                            </p>

                            <div class="space-y-3">
                                <form
                                    action="{{ route('admin.reservasi.konfirmasi-pembayaran', $reservasi->id_reservasi) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">
                                        Konfirmasi Pembayaran
                                    </button>
                                </form>

                                <form action="{{ route('admin.reservasi.tolak-pembayaran', $reservasi->id_reservasi) }}"
                                    method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="w-full py-3 rounded-xl bg-rose-50 hover:bg-rose-100 border border-rose-200 text-rose-700 text-xs font-bold transition">
                                        Tolak Pembayaran
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6">
                        <h3 class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-4">
                            Riwayat Reservasi
                        </h3>

                        <div
                            class="p-4 rounded-2xl border border-slate-100 bg-slate-50/50 flex items-center justify-between">
                            <div>
                                <h5 class="text-xs font-bold text-slate-900">
                                    {{ $reservasi->kode_reservasi }}
                                </h5>

                                <p class="text-[11px] text-slate-500 mt-0.5">
                                    {{ $reservasi->tanggal_acara ? \Carbon\Carbon::parse($reservasi->tanggal_acara)->format('d M Y') : '-' }}
                                </p>
                            </div>

                            <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold {{ $statusClass }}">
                                {{ ucfirst($reservasi->status) }}
                            </span>
                        </div>
                    </div>

                </div>
            </div>
        </main>
    </div>
@endsection
