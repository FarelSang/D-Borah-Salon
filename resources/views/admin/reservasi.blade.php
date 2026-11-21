@extends('layouts.admin')
@section('admin_title', 'Data Reservasi')
@section('admin_description', 'Kelola data reservasi pelanggan')
@section('title', "Data Reservasi - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">

            <div
                class="bg-white p-4 rounded-2xl border border-slate-200/80 shadow-sm flex flex-col sm:flex-row items-center justify-between gap-4">
                <div class="flex flex-1 flex-wrap items-center gap-3 w-full">

                    <div class="relative flex-1 min-w-[200px]">
                        <i class="w-4 h-4 text-slate-400 absolute left-3.5 top-2.5" data-lucide="search"></i>
                        <input
                            class="w-full pl-9 pr-4 py-2 text-xs rounded-xl border border-slate-200 focus:outline-none focus:ring-2 focus:ring-blue-500/20 focus:border-blue-600"
                            placeholder="Cari nama pelanggan..." type="text" />
                    </div>

                    <select
                        class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">
                        <option>Semua Status</option>
                        <option>Menunggu</option>
                        <option>Dikonfirmasi</option>
                        <option>Selesai</option>
                        <option>Dibatalkan</option>
                    </select>
                    <select
                        class="px-3 py-2 text-xs rounded-xl border border-slate-200 bg-white text-slate-700 focus:outline-none">
                        <option>Semua Layanan</option>
                        <option>Make Up</option>
                        <option>Hair Do</option>
                        <option>Paket Wedding</option>
                    </select>
                </div>

                <button
                    class="px-4 py-2 bg-navy-900 hover:bg-navy-800 text-white text-xs font-semibold rounded-xl flex items-center gap-2 shadow-sm transition shrink-0">
                    <i class="w-3.5 h-3.5" data-lucide="download"></i> Export
                </button>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead
                            class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/60">
                            <tr>
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Nama Pelanggan</th>
                                <th class="py-3.5 px-4">Layanan</th>
                                <th class="py-3.5 px-4">Tanggal &amp; Jam</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">

                            
                        </tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-slate-100 flex items-center justify-end gap-2">
                    <button
                        class="w-7 h-7 rounded-lg bg-navy-900 text-white font-bold text-xs flex items-center justify-center">1</button>
                    <button
                        class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs flex items-center justify-center">2</button>
                    <button
                        class="w-7 h-7 rounded-lg border border-slate-200 text-slate-600 hover:bg-slate-50 font-bold text-xs flex items-center justify-center">
                        <i class="w-3.5 h-3.5" data-lucide="chevron-right"></i>
                    </button>
                </div>
            </div>
        </main>
    </div>
@endsection
