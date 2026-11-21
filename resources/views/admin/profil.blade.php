@extends('layouts.admin')

@section('title', "Kelola Profil Admin - D'Borah")

@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <header class="bg-white border-b border-slate-200/80 h-16 px-6 flex items-center justify-between sticky top-0 z-40">
            <div>
                <h1 class="text-base font-bold text-slate-800">Kelola Profil Admin</h1>
                <p class="text-xs text-slate-400">Kelola informasi akun admin</p>
            </div>
            <div class="flex items-center gap-4">
                <button class="relative p-2 text-slate-500 hover:text-navy-900 transition">
                    <i class="w-5 h-5" data-lucide="bell"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full"></span>
                </button>
                <div class="flex items-center gap-2.5 pl-3 border-l border-slate-200">
                    <div
                        class="w-8 h-8 rounded-full bg-navy-900 text-white flex items-center justify-center font-bold text-xs">
                        A
                    </div>
                    <span class="text-xs font-semibold text-slate-800">Admin</span>
                </div>
            </div>
        </header>

        <main class="p-6 sm:p-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10 max-w-4xl">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">

                    <div
                        class="md:col-span-5 text-center border-b md:border-b-0 md:border-r border-slate-100 pb-8 md:pb-0 md:pr-8">
                        <div
                            class="relative w-28 h-28 mx-auto rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-4">
                            <i class="w-16 h-16" data-lucide="user"></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900">Admin</h2>
                        <p class="text-xs text-slate-400 mt-0.5">admin@dborah.id</p>
                        <div class="mt-4">
                            <button
                                class="px-4 py-2 rounded-xl bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold flex items-center gap-2 mx-auto shadow-sm transition"
                                type="button">
                                <i class="w-3.5 h-3.5" data-lucide="camera"></i> Ubah Foto
                            </button>
                        </div>
                    </div>

                    <div class="md:col-span-7 space-y-4">
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama
                                Lengkap</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                type="text" value="Admin" />
                        </div>
                        <div>
                            <label
                                class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Email</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                type="email" value="admin@dborah.id" />
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Password
                                Baru</label>
                            <input
                                class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                type="password" value="secretpassword" />
                        </div>
                        <div class="pt-4">
                            <button
                                class="w-full py-2.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm transition shadow-sm"
                                type="submit">
                                Simpan Perubahan
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>
@endsection
