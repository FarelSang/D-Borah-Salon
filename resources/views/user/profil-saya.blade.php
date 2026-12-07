@extends('layouts.app')

@section('title', "Profil Saya - D'Borah Salon & Wedding")

@section('content')
    <main class="py-10 sm:py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="mb-8">
                <span class="text-xs font-semibold uppercase tracking-[0.2em] text-slate-400">
                    Account Center
                </span>
                <h1 class="text-2xl sm:text-3xl font-bold text-navy-900 mt-2">
                    Profil Saya
                </h1>
                <p class="text-sm text-slate-500 mt-2">
                    Kelola informasi akun dan reservasi Anda.
                </p>
            </div>

            {{-- Notifikasi --}}
            @if (session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-2xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
                    <i data-lucide="check-circle" class="w-5 h-5 shrink-0"></i>
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-2xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <div class="flex items-center gap-2 font-semibold mb-2">
                        <i data-lucide="alert-circle" class="w-4 h-4"></i>
                        Periksa kembali data yang dimasukkan.
                    </div>

                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                {{-- Sidebar --}}
                <div class="lg:col-span-3">
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 shadow-sm">

                        <div class="text-center py-4">
                            <div class="w-20 h-20 mx-auto rounded-2xl bg-navy-900/[0.06] border border-slate-200 flex items-center justify-center text-navy-900 mb-4">
                                <i data-lucide="user-round" class="w-9 h-9"></i>
                            </div>

                            <h2 class="text-base font-bold text-slate-900">
                                {{ $user->name }}
                            </h2>

                            <p class="text-xs text-slate-500 mt-1">
                                Pelanggan D'Borah
                            </p>

                            <div class="inline-flex items-center gap-1.5 mt-3 px-3 py-1.5 rounded-full bg-green-50 text-green-700 border border-green-100">
                                <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span>
                                <span class="text-[10px] font-semibold">Akun Aktif</span>
                            </div>
                        </div>

                        <div class="border-t border-slate-100 pt-4 mt-2">
                            <nav class="space-y-1.5">

                                <a href="{{ route('user.profil-saya') }}"
                                    class="flex items-center gap-3 px-4 py-3 rounded-xl bg-navy-900 text-white text-sm font-semibold">
                                    <i data-lucide="user-round" class="w-4 h-4"></i>
                                    Profil Saya
                                </a>

                                <a href="{{ route('history-reservasi') }}"
                                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-slate-600 hover:bg-slate-50 transition text-sm font-medium">
                                    <i data-lucide="calendar-days" class="w-4 h-4"></i>
                                    Riwayat Reservasi
                                </a>
                            </nav>
                        </div>

                        <div class="mt-5 rounded-2xl bg-slate-50 border border-slate-100 p-4">
                            <div class="flex items-center gap-2 mb-2">
                                <i data-lucide="help-circle" class="w-4 h-4 text-slate-500"></i>
                                <span class="text-xs font-bold text-slate-700">Butuh Bantuan?</span>
                            </div>

                            <p class="text-[11px] text-slate-500 leading-relaxed">
                                Hubungi pihak D'Borah apabila terdapat kendala pada akun atau reservasi Anda.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- Edit Profil dan Password --}}
                <div class="lg:col-span-5 space-y-6">

                    {{-- Edit Profil --}}
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-7 shadow-sm"
                        id="edit-profil">

                        <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                            <div>
                                <h2 class="text-base font-bold text-navy-900">
                                    Informasi Akun
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Perbarui data pribadi Anda.
                                </p>
                            </div>

                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-500">
                                <i data-lucide="user-cog" class="w-5 h-5"></i>
                            </div>
                        </div>

                        <form action="{{ route('user.profil-saya.update') }}" method="POST" class="mt-6 space-y-5">
                            @csrf
                            @method('PUT')

                            {{-- Nama --}}
                            <div>
                                <label for="name" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Nama Lengkap
                                </label>

                                <input type="text" id="name" name="name"
                                    value="{{ old('name', $user->name) }}"
                                    class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition"
                                    required maxlength="255">

                                @error('name')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            {{-- Email --}}
                            <div>
                                <label class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Email
                                </label>

                                <div class="flex items-center gap-3 px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-100">
                                    <i data-lucide="mail" class="w-4 h-4 text-slate-400"></i>
                                    <span class="text-sm text-slate-500 break-all">{{ $user->email }}</span>
                                </div>

                                <p class="text-[11px] text-slate-400 mt-1.5">
                                    Email tidak dapat diubah melalui halaman ini.
                                </p>
                            </div>

                            {{-- WhatsApp --}}
                            <div>
                                <label for="no_hp" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Nomor WhatsApp
                                </label>

                                <input type="tel" id="no_hp" name="no_hp"
                                    value="{{ old('no_hp', $user->no_hp) }}"
                                    placeholder="08xxxxxxxxxx"
                                    maxlength="20"
                                    class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 focus:bg-white transition">

                                @error('no_hp')
                                    <p class="text-xs text-red-500 mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3 px-5 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm shadow-sm transition">
                                <i data-lucide="save" class="w-4 h-4"></i>
                                Simpan Perubahan
                            </button>
                        </form>
                    </div>

                    {{-- Ubah Password --}}
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-7 shadow-sm"
                        id="ubah-password">

                        <div class="flex items-center gap-3 pb-5 border-b border-slate-100">
                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-500">
                                <i data-lucide="lock-keyhole" class="w-5 h-5"></i>
                            </div>

                            <div>
                                <h2 class="text-base font-bold text-navy-900">
                                    Ubah Password
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Gunakan password baru untuk akun Anda.
                                </p>
                            </div>
                        </div>

                        <form action="{{ route('user.profil-saya.password') }}" method="POST" class="mt-6 space-y-4">
                            @csrf
                            @method('PUT')

                            <div>
                                <label for="current_password" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Password Saat Ini
                                </label>

                                <input type="password" id="current_password" name="current_password"
                                    autocomplete="current-password"
                                    class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 transition"
                                    required>
                            </div>

                            <div>
                                <label for="password" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Password Baru
                                </label>

                                <input type="password" id="password" name="password"
                                    autocomplete="new-password"
                                    class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 transition"
                                    required>
                            </div>

                            <div>
                                <label for="password_confirmation" class="block text-xs font-semibold text-slate-600 mb-1.5">
                                    Konfirmasi Password Baru
                                </label>

                                <input type="password" id="password_confirmation" name="password_confirmation"
                                    autocomplete="new-password"
                                    class="w-full px-3.5 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm focus:outline-none focus:ring-2 focus:ring-navy-900/10 focus:border-navy-800 transition"
                                    required>
                            </div>

                            <button type="submit"
                                class="w-full flex items-center justify-center gap-2 py-3 px-5 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-semibold text-sm transition">
                                <i data-lucide="key-round" class="w-4 h-4"></i>
                                Perbarui Password
                            </button>
                        </form>
                    </div>

                </div>

                {{-- Reservasi Terakhir --}}
                <div class="lg:col-span-4">
                    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">

                        <div class="flex items-center justify-between pb-5 border-b border-slate-100">
                            <div>
                                <h2 class="text-base font-bold text-navy-900">
                                    Reservasi Terakhir
                                </h2>
                                <p class="text-xs text-slate-500 mt-1">
                                    Aktivitas pemesanan Anda.
                                </p>
                            </div>

                            <div class="w-10 h-10 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-500">
                                <i data-lucide="calendar-check" class="w-5 h-5"></i>
                            </div>
                        </div>

                        @if ($reservasiTerakhir)

                            @php
                                $status = strtolower($reservasiTerakhir->status ?? '');
                                $statusClass = match ($status) {
                                    'menunggu' => 'bg-amber-50 text-amber-700 border-amber-200',
                                    'dikonfirmasi' => 'bg-green-50 text-green-700 border-green-200',
                                    'ditolak', 'dibatalkan' => 'bg-red-50 text-red-700 border-red-200',
                                    'selesai' => 'bg-blue-50 text-blue-700 border-blue-200',
                                    default => 'bg-slate-50 text-slate-600 border-slate-200',
                                };
                            @endphp

                            <div class="mt-5 rounded-2xl border border-slate-200 overflow-hidden">

                                <div class="bg-navy-900 p-5 text-white">
                                    <div class="flex items-center justify-between">
                                        <i data-lucide="calendar-heart" class="w-6 h-6 text-white/80"></i>
                                        <span class="text-[10px] uppercase tracking-wider text-white/60">
                                            Reservasi
                                        </span>
                                    </div>

                                    <p class="text-lg font-bold mt-4">
                                        {{ $reservasiTerakhir->kode_reservasi ?? 'Reservasi Anda' }}
                                    </p>

                                    <p class="text-xs text-white/60 mt-1">
                                        D'Borah Salon & Wedding
                                    </p>
                                </div>

                                <div class="p-4">

                                    <div class="flex items-center justify-between gap-2 mb-4">
                                        <h3 class="text-sm font-bold text-slate-800">
                                            Detail Acara
                                        </h3>

                                        <span class="px-2.5 py-1 rounded-lg border text-[10px] font-bold {{ $statusClass }}">
                                            {{ ucfirst($reservasiTerakhir->status ?? 'Tidak diketahui') }}
                                        </span>
                                    </div>

                                    <div class="space-y-3">

                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center shrink-0">
                                                <i data-lucide="calendar" class="w-4 h-4 text-slate-500"></i>
                                            </div>

                                            <div>
                                                <p class="text-[10px] text-slate-400">Tanggal Acara</p>
                                                <p class="text-xs font-semibold text-slate-700 mt-0.5">
                                                    {{ $reservasiTerakhir->tanggal_acara ? \Carbon\Carbon::parse($reservasiTerakhir->tanggal_acara)->translatedFormat('d F Y') : '-' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center shrink-0">
                                                <i data-lucide="clock" class="w-4 h-4 text-slate-500"></i>
                                            </div>

                                            <div>
                                                <p class="text-[10px] text-slate-400">Jam Acara</p>
                                                <p class="text-xs font-semibold text-slate-700 mt-0.5">
                                                    {{ $reservasiTerakhir->waktu_acara ? \Carbon\Carbon::parse($reservasiTerakhir->waktu_acara)->format('H:i') . ' WIB' : '-' }}
                                                </p>
                                            </div>
                                        </div>

                                        <div class="flex items-start gap-3">
                                            <div class="w-8 h-8 rounded-lg bg-slate-50 flex items-center justify-center shrink-0">
                                                <i data-lucide="map-pin" class="w-4 h-4 text-slate-500"></i>
                                            </div>

                                            <div>
                                                <p class="text-[10px] text-slate-400">Lokasi</p>
                                                <p class="text-xs font-semibold text-slate-700 mt-0.5 break-words">
                                                    {{ $reservasiTerakhir->lokasi_acara ?? '-' }}
                                                </p>
                                            </div>
                                        </div>

                                    </div>

                                    <a href="{{ route('reservasi.show', $reservasiTerakhir->id_reservasi) }}"
                                        class="flex items-center justify-center gap-2 w-full mt-5 py-3 rounded-xl bg-navy-900 text-white hover:bg-navy-800 text-xs font-semibold transition">
                                        Lihat Detail Reservasi
                                        <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                    </a>

                                </div>
                            </div>

                        @else

                            <div class="mt-5 rounded-2xl border border-dashed border-slate-200 p-8 text-center">
                                <div class="w-12 h-12 mx-auto rounded-2xl bg-slate-50 flex items-center justify-center text-slate-400 mb-3">
                                    <i data-lucide="calendar-x" class="w-6 h-6"></i>
                                </div>

                                <h3 class="text-sm font-bold text-slate-700">
                                    Belum Ada Reservasi
                                </h3>

                                <p class="text-xs text-slate-500 mt-2 leading-relaxed">
                                    Anda belum memiliki reservasi. Yuk, pilih layanan yang Anda butuhkan.
                                </p>

                                <a href="{{ route('layanan.index') }}"
                                    class="inline-flex items-center justify-center gap-2 mt-4 px-4 py-2.5 rounded-xl bg-navy-900 text-white text-xs font-semibold hover:bg-navy-800 transition">
                                    Jelajahi Layanan
                                    <i data-lucide="arrow-right" class="w-4 h-4"></i>
                                </a>
                            </div>

                        @endif

                        <a href="{{ route('history-reservasi') }}"
                            class="flex items-center justify-center gap-2 w-full mt-4 py-3 rounded-xl border border-slate-200 text-sm font-semibold text-slate-600 hover:bg-slate-50 hover:text-navy-900 transition">
                            Lihat Semua Riwayat
                            <i data-lucide="arrow-right" class="w-4 h-4"></i>
                        </a>

                    </div>
                </div>

            </div>
        </div>
    </main>

    <x-footer />
@endsection