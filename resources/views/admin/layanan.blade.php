@extends('layouts.admin')
@section('admin_title', 'Kelola Layanan')
@section('admin_description', 'Tambah, edit, dan hapus layanan salon')
@section('title', "Kelola Layanan - Admin D'Borah")
@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8 space-y-6">

            <div class="flex items-center justify-between">
                <div></div>
                <a href="{{ route('admin.layanan.create') }}"
                    class="inline-flex items-center gap-2 px-5 py-3 bg-navy-900 text-white rounded-xl font-semibold text-sm hover:bg-navy-800 transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Layanan
                </a>
            </div>

            <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs">
                        <thead
                            class="bg-slate-50/80 text-slate-500 font-bold uppercase tracking-wider border-b border-slate-200/60">
                            <tr>
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Gambar</th>
                                <th class="py-3.5 px-4">Nama Layanan</th>
                                <th class="py-3.5 px-4">Deskripsi Singkat</th>
                                <th class="py-3.5 px-4">Harga</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-100 font-medium text-slate-700">
                            @forelse ($layanan as $index => $item)
                                <tr class="hover:bg-slate-50/60 transition">
                                    <td class="py-3.5 px-4">{{ $index + 1 }}</td>

                                    <td class="px-6 py-4">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama_layanan }}"
                                                class="w-16 h-16 object-cover rounded-xl border border-gray-200 shadow-sm">
                                        @else
                                            <div
                                                class="w-16 h-16 bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                                                <i data-lucide="image" class="w-6 h-6"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-4 font-bold text-slate-900">
                                        {{ $item->nama_layanan }}
                                    </td>

                                    <td class="py-3.5 px-4 text-slate-500">
                                        {{ Str::limit($item->deskripsi, 40) }}
                                    </td>

                                    <td class="py-3.5 px-4 font-bold text-slate-900">
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                    </td>

                                    <td class="py-3.5 px-4">
                                        @if ($item->status == 'aktif')
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-100 text-emerald-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-slate-100 text-slate-600">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center justify-center gap-1.5">
                                            <a href="{{ route('admin.layanan.edit', $item->id_layanan) }}"
                                                class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-sm font-medium text-blue-600 bg-blue-50 hover:bg-blue-100">
                                                Edit
                                            </a>

                                            <form action="{{ route('admin.layanan.destroy', $item->id_layanan) }}"
                                                method="POST" class="form-hapus-layanan">
                                                @csrf
                                                @method('DELETE')

                                                <button type="button" onclick="bukaModalHapus(this)"
                                                    class="inline-flex items-center justify-center px-3 py-2 rounded-lg text-sm font-medium text-red-600 bg-red-50 hover:bg-red-100"">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-10 text-center text-slate-400">
                                        Belum ada data layanan.
                                    </td>
                                </tr>
                            @endforelse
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

    <div id="modalHapus" class="fixed inset-0 z-50 hidden items-center justify-center bg-black/40 backdrop-blur-sm">
        <div class="bg-white rounded-2xl shadow-2xl w-full max-w-md mx-4 p-6">
            <div class="flex items-center justify-center w-14 h-14 bg-red-100 rounded-full mx-auto mb-4">
                <i data-lucide="trash-2" class="w-6 h-6 text-red-600"></i>
            </div>

            <h3 class="text-lg font-semibold text-gray-900 text-center">
                Hapus Layanan?
            </h3>

            <p class="text-sm text-gray-500 text-center mt-2">
                Layanan yang dihapus tidak dapat dikembalikan.
            </p>

            <div class="flex justify-center gap-3 mt-6">
                <button type="button" id="batalHapus"
                    class="px-5 py-2.5 rounded-xl border border-gray-200 text-gray-700 hover:bg-gray-100 transition">
                    Batal
                </button>

                <button type="button" id="konfirmasiHapus"
                    class="px-5 py-2.5 rounded-xl bg-red-600 text-white hover:bg-red-700 transition">
                    Ya, Hapus
                </button>
            </div>
        </div>
    </div>

    <script>
        let formHapusLayanan = null;

        function bukaModalHapus(button) {
            formHapusLayanan = button.closest('form');

            const modal = document.getElementById('modalHapus');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        document.getElementById('batalHapus').addEventListener('click', function() {
            const modal = document.getElementById('modalHapus');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            formHapusLayanan = null;
        });

        document.getElementById('konfirmasiHapus').addEventListener('click', function() {
            if (formHapusLayanan) {
                formHapusLayanan.submit();
            }
        });
    </script>
@endsection
