@extends('layouts.auth')

@section('title', "Daftar Akun - D'Borah Salon & Wedding")

@section('content')
    <div
        class="max-w-4xl w-full mx-auto bg-white rounded-3xl border border-slate-200/80 shadow-xl overflow-hidden grid grid-cols-1 md:grid-cols-2">

        <div class="relative hidden md:block bg-slate-900 min-h-[520px]">
            <img alt="Wedding Gown" class="w-full h-full object-cover opacity-60"
                src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&amp;fit=crop&amp;w=800&amp;q=80" />
            <div class="absolute inset-0 bg-gradient-to-t from-navy-950 via-navy-900/60 to-transparent"></div>
            <div class="absolute inset-0 p-8 flex flex-col justify-between">
                <a class="flex items-center gap-2 text-white" href="{{ route('home') }}">
                    <span class="w-8 h-8 rounded-full border border-white/60 flex items-center justify-center">
                        <i class="w-4 h-4 text-white" data-lucide="sparkles"></i>
                    </span>
                    <span class="font-serif font-bold text-lg">D'Borah</span>
                </a>

                <div class="text-white space-y-2">
                    <h2 class="text-3xl font-extrabold font-serif leading-tight">
                        Bergabung Bersama<br />D'Borah
                    </h2>
                    <p class="text-slate-200 text-sm">Daftar sekarang untuk kemudahan reservasi</p>
                </div>
            </div>
        </div>

        <div class="p-8 sm:p-12 flex flex-col justify-center">
            <div class="mb-8">
                <h2 class="text-2xl font-extrabold text-navy-900 font-serif">Daftar Akun</h2>
            </div>

            <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
                @csrf

                <div>
                    <div class="relative">
                        <i class="w-4 h-4 text-slate-400 absolute left-4 top-3.5" data-lucide="user"></i>
                        <input
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                            placeholder="Nama Lengkap" type="text" name="name" value="{{ old('name') }}" required />
                    </div>
                    @error('name')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative">
                        <i class="w-4 h-4 text-slate-400 absolute left-4 top-3.5" data-lucide="mail"></i>
                        <input
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                            placeholder="Email" type="email" name="email" value="{{ old('email') }}" required />
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative">
                        <i class="w-4 h-4 text-slate-400 absolute left-4 top-3.5" data-lucide="phone"></i>
                        <input
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                            placeholder="Nomor WhatsApp" type="tel" name="no_hp" value="{{ old('no_hp') }}" pattern="[0-9]{10,15}" minlength="10" maxlength="15"
                            required />
                    </div>
                    @error('no_hp')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative">
                        <i class="w-4 h-4 text-slate-400 absolute left-4 top-3.5" data-lucide="lock"></i>
                        <input
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                            placeholder="Password" type="password" name="password" required />
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <div class="relative">
                        <i class="w-4 h-4 text-slate-400 absolute left-4 top-3.5" data-lucide="lock"></i>
                        <input
                            class="w-full pl-11 pr-4 py-3 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                            placeholder="Konfirmasi Password" type="password" name="password_confirmation" required />
                    </div>
                </div>

                <div class="pt-2">
                    <button
                        class="w-full py-3 px-4 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm transition shadow-sm"
                        type="submit">
                        Daftar
                    </button>
                </div>

                <div class="text-center pt-4">
                    <p class="text-xs text-slate-500">
                        Sudah punya akun?
                        <a class="font-semibold text-navy-800 hover:underline" href="{{ route('login') }}">Masuk di sini</a>
                    </p>
                </div>
            </form>
        </div>
    </div>
@endsection
