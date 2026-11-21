@extends('layouts.admin')
@section('admin_title', 'Kelola Busana')
@section('admin_description', 'Atur koleksi busana pengantin')
@section('title', "Kelola Busana - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">

            <div class="flex items-center justify-between">
                <div></div>
                <button
                    class="px-4 py-2.5 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-xl flex items-center gap-2 shadow-sm transition">
                    <i class="w-4 h-4" data-lucide="plus"></i> Tambah Busana
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead
                            class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/60">
                            <tr>
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Gambar</th>
                                <th class="py-3.5 px-4">Nama Busana</th>
                                <th class="py-3.5 px-4">Ukuran</th>
                                <th class="py-3.5 px-4">Harga Sewa</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">

                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4">1</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200">
                                        <img alt="Gaun Pengantin Premium" class="w-full h-full object-cover"
                                            src="https://images.unsplash.com/photo-1594552072238-b8a33785b261?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Gaun Pengantin Premium</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">S, M, L</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Rp 3.500.000</td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            class="px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition">Edit</button>
                                        <button
                                            class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4">2</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200">
                                        <img alt="Gaun Modern" class="w-full h-full object-cover"
                                            src="https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Gaun Modern</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">S, M, L</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Rp 3.000.000</td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            class="px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition">Edit</button>
                                        <button
                                            class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4">3</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200">
                                        <img alt="Gaun Muslimah" class="w-full h-full object-cover"
                                            src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Gaun Muslimah</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">S, M, L</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Rp 2.800.000</td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            class="px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition">Edit</button>
                                        <button
                                            class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4">4</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200">
                                        <img alt="Gaun Bridesmaid" class="w-full h-full object-cover"
                                            src="https://images.unsplash.com/photo-1511285560929-80b456fea0bc?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Gaun Bridesmaid</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">S, M, L</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Rp 1.500.000</td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            class="px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition">Edit</button>
                                        <button
                                            class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>

                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-3.5 px-4">5</td>
                                <td class="py-3.5 px-4">
                                    <div class="w-12 h-12 rounded-xl overflow-hidden border border-slate-200">
                                        <img alt="Gaun Evening Dress" class="w-full h-full object-cover"
                                            src="https://images.unsplash.com/photo-1566174053879-31528523f8ae?auto=format&amp;fit=crop&amp;w=200&amp;q=80" />
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Gaun Evening Dress</td>
                                <td class="py-3.5 px-4 text-slate-600 font-semibold">S, M, L</td>
                                <td class="py-3.5 px-4 font-bold text-slate-900">Rp 2.500.000</td>
                                <td class="py-3.5 px-4">
                                    <span
                                        class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">Tersedia</span>
                                </td>
                                <td class="py-3.5 px-4">
                                    <div class="flex items-center justify-center gap-1.5">
                                        <button
                                            class="px-2.5 py-1 bg-blue-50 text-blue-700 hover:bg-blue-100 rounded-lg text-xs font-semibold transition">Edit</button>
                                        <button
                                            class="px-2.5 py-1 bg-rose-50 text-rose-700 hover:bg-rose-100 rounded-lg text-xs font-semibold transition">Hapus</button>
                                    </div>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>
@endsection
