@extends('layouts.admin')

@section('admin_title', 'Profile Admin')
@section('admin_description', 'Atur informasi akun admin')
@section('title', "Kelola Profil Admin - D'Borah")

@section('admin_content')
    <div class="flex-1 min-w-0 overflow-y-auto bg-slate-50">
        <main class="p-5 sm:p-8 lg:p-10">

            <div class="max-w-6xl mx-auto">

                {{-- Header Halaman --}}
                <div class="mb-8">
                    <div class="flex items-center gap-2 text-xs font-semibold text-slate-400 mb-2">
                        <i data-lucide="settings" class="w-4 h-4"></i>
                        PENGATURAN AKUN
                    </div>

                    <h1 class="text-2xl sm:text-3xl font-bold text-slate-900 tracking-tight">
                        Profil Admin
                    </h1>

                    <p class="text-sm text-slate-500 mt-2">
                        Kelola informasi pribadi dan keamanan akun administrator Anda.
                    </p>
                </div>

                {{-- Notifikasi --}}
                @if (session('success'))
                    <div
                        class="mb-6 flex items-center gap-3 p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-700">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 flex items-center justify-center shrink-0">
                            <i data-lucide="check-circle" class="w-5 h-5"></i>
                        </div>
                        <p class="text-sm font-medium">{{ session('success') }}</p>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700">
                        <div class="flex items-center gap-2 font-semibold text-sm mb-2">
                            <i data-lucide="alert-circle" class="w-4 h-4"></i>
                            Periksa kembali data Anda
                        </div>

                        <ul class="text-xs space-y-1">
                            @foreach ($errors->all() as $error)
                                <li>• {{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">

                    {{-- Kartu Identitas --}}
                    <div class="lg:col-span-4">
                        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

                            <div class="h-28 bg-gradient-to-r from-slate-900 via-blue-950 to-slate-800 relative">
                                <div class="absolute inset-0 opacity-10"
                                    style="background-image: radial-gradient(circle, white 1px, transparent 1px); background-size: 18px 18px;">
                                </div>
                            </div>

                            <div class="px-6 pb-6">
                                <div class="flex justify-center -mt-10 relative z-10">
                                    <div class="w-24 h-24 rounded-3xl bg-white p-2 shadow-lg border border-slate-100">
                                        <div
                                            class="w-full h-full rounded-2xl bg-slate-100 flex items-center justify-center text-navy-900">
                                            <i data-lucide="user-round" class="w-10 h-10"></i>
                                        </div>
                                    </div>
                                </div>

                                <div class="text-center mt-4">
                                    <h2 class="text-xl font-bold text-slate-900">
                                        {{ $admin->name }}
                                    </h2>

                                    <p class="text-sm text-slate-500 mt-1">
                                        {{ $admin->email }}
                                    </p>

                                    <div class="flex justify-center mt-3">
                                        <span
                                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-blue-50 text-blue-700 border border-blue-100 text-xs font-semibold">
                                            <span class="w-1.5 h-1.5 rounded-full bg-blue-500"></span>
                                            Administrator
                                        </span>
                                    </div>
                                </div>

                                <div class="border-t border-slate-100 mt-6 pt-5 space-y-4">

                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                                            <i data-lucide="shield-check" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-slate-700">
                                                Hak Akses
                                            </p>
                                            <p class="text-xs text-slate-400 mt-1">
                                                Mengelola sistem dan data administrasi.
                                            </p>
                                        </div>
                                    </div>

                                    <div class="flex items-start gap-3">
                                        <div
                                            class="w-9 h-9 rounded-xl bg-slate-50 border border-slate-100 flex items-center justify-center text-slate-500 shrink-0">
                                            <i data-lucide="lock-keyhole" class="w-4 h-4"></i>
                                        </div>
                                        <div>
                                            <p class="text-xs font-semibold text-slate-700">
                                                Keamanan Akun
                                            </p>
                                            <p class="text-xs text-slate-400 mt-1">
                                                Pastikan informasi akun dan password tetap terjaga.
                                            </p>
                                        </div>
                                    </div>

                                </div>

                                <div class="mt-6 p-4 rounded-2xl bg-blue-50 border border-blue-100">
                                    <div class="flex gap-2.5">
                                        <i data-lucide="info" class="w-4 h-4 text-blue-600 shrink-0 mt-0.5"></i>
                                        <p class="text-xs leading-relaxed text-blue-700">
                                            Perubahan informasi profil akan langsung diperbarui pada akun admin Anda.
                                        </p>
                                    </div>
                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Form Pengaturan --}}
                    <div class="lg:col-span-8">
                        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">

                            <div class="p-6 sm:p-8 border-b border-slate-100">
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-11 h-11 rounded-2xl bg-slate-100 text-slate-700 flex items-center justify-center">
                                        <i data-lucide="user-cog" class="w-5 h-5"></i>
                                    </div>

                                    <div>
                                        <h2 class="text-base font-bold text-slate-900">
                                            Pengaturan Informasi
                                        </h2>
                                        <p class="text-xs text-slate-500 mt-1">
                                            Perbarui identitas dan akses akun administrator.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <form action="{{ route('admin.profil.update') }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="p-6 sm:p-8 space-y-7">

                                    {{-- Informasi Pribadi --}}
                                    <div>
                                        <div class="flex items-center gap-2 mb-5">
                                            <span class="w-1 h-5 rounded-full bg-navy-900"></span>
                                            <h3 class="text-sm font-bold text-slate-800">
                                                Informasi Pribadi
                                            </h3>
                                        </div>

                                        <div class="space-y-5">
                                            <div>
                                                <label for="name"
                                                    class="block text-xs font-semibold text-slate-600 mb-2">
                                                    Nama Lengkap
                                                </label>

                                                <div class="relative">
                                                    <i data-lucide="user"
                                                        class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                                                    <input type="text" id="name" name="name"
                                                        value="{{ old('name', $admin->name) }}"
                                                        placeholder="Masukkan nama lengkap"
                                                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition"
                                                        required>
                                                </div>
                                            </div>

                                            <div>
                                                <label for="email"
                                                    class="block text-xs font-semibold text-slate-600 mb-2">
                                                    Email
                                                </label>

                                                <div class="relative">
                                                    <i data-lucide="mail"
                                                        class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                                                    <input type="email" id="email" name="email"
                                                        value="{{ old('email', $admin->email) }}"
                                                        placeholder="Masukkan email"
                                                        class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition"
                                                        required>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Keamanan --}}
                                    <div class="pt-6 border-t border-slate-100">
                                        <div class="flex items-center gap-2 mb-5">
                                            <span class="w-1 h-5 rounded-full bg-amber-500"></span>
                                            <h3 class="text-sm font-bold text-slate-800">
                                                Keamanan Akun
                                            </h3>
                                        </div>

                                        <div>
                                            <label for="password" class="block text-xs font-semibold text-slate-600 mb-2">
                                                Password Baru
                                            </label>

                                            <div class="relative">
                                                <i data-lucide="lock"
                                                    class="w-4 h-4 absolute left-4 top-1/2 -translate-y-1/2 text-slate-400"></i>

                                                <input type="password" id="password" name="password"
                                                    placeholder="Masukkan password baru jika ingin mengganti"
                                                    class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-slate-50 text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white transition">
                                            </div>

                                            <p class="text-[11px] text-slate-400 mt-2">
                                                Kosongkan bagian ini jika Anda tidak ingin mengganti password.
                                            </p>
                                        </div>
                                    </div>

                                </div>

                                {{-- Footer Form --}}
                                <div
                                    class="px-6 sm:px-8 py-5 bg-slate-50 border-t border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                                    <p class="text-xs text-slate-400">
                                        <i data-lucide="shield-check" class="w-3.5 h-3.5 inline mr-1"></i>
                                        Informasi akun Anda bersifat pribadi.
                                    </p>

                                    <button type="submit"
                                        class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-xl bg-navy-900 hover:bg-navy-800 active:scale-[0.98] text-white text-sm font-semibold shadow-md shadow-navy-900/10 transition-all">
                                        <i data-lucide="save" class="w-4 h-4"></i>
                                        Simpan Perubahan
                                    </button>
                                </div>

                            </form>

                        </div>
                    </div>

                </div>

            </div>
        </main>
    </div>
@endsection
