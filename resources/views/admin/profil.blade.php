@extends('layouts.admin')
@section('admin_title', 'Profile Admin')
@section('admin_description', 'Atur informasi akun admin')
@section('title', "Kelola Profil Admin - D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <main class="p-6 sm:p-8 space-y-6">
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-10 max-w-4xl">
                <div class="grid grid-cols-1 md:grid-cols-12 gap-8 items-center">

                    <div
                        class="md:col-span-5 text-center border-b md:border-b-0 md:border-r border-slate-100 pb-8 md:pb-0 md:pr-8">
                        <div
                            class="relative w-28 h-28 mx-auto rounded-full bg-blue-100 text-blue-600 flex items-center justify-center mb-4">
                            <i class="w-16 h-16" data-lucide="user"></i>
                        </div>
                        <h2 class="text-lg font-bold text-slate-900">{{ $admin->name }}</h2>
                        <p class="text-xs text-slate-400 mt-0.5">{{ $admin->email }}</p>
                    </div>

                    <form action="{{ route('admin.profil.update') }}" method="POST" class="md:col-span-7 space-y-4">
                        @csrf
                        @method('PUT')
                        <div class="md:col-span-7 space-y-4">
                            <div>
                                <label class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Nama
                                    Lengkap</label>
                                <input
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                    type="text" name="name" value="{{ old('name', $admin->name) }}" required />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Email</label>
                                <input
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                    type="email" name="email" value="{{ old('email', $admin->email) }}" required />
                            </div>
                            <div>
                                <label
                                    class="block text-xs font-semibold text-slate-700 uppercase tracking-wider mb-2">Password
                                    Baru</label>
                                <input
                                    class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-navy-500/20 focus:border-navy-800 transition"
                                    type="password" name="password"
                                    placeholder="Kosongkan jika tidak ingin mengubah password" />
                            </div>
                            <div class="pt-4">
                                <button
                                    class="w-full py-2.5 px-6 rounded-xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-xs sm:text-sm transition shadow-sm"
                                    type="submit">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
@endsection
