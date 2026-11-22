@extends('layouts.admin')

@section('title', "Kelola Busana - D'Borah Salon & Wedding")
@section('admin_title', 'Kelola Busana')
@section('admin_description', 'Kelola koleksi busana, ukuran, stok, dan harga sewa')

@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <main class="p-6 sm:p-8 space-y-6">

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-2xl font-bold text-gray-800">Daftar Busana</h2>
                    <p class="text-gray-500 mt-1">Kelola koleksi busana yang tersedia untuk disewakan</p>
                </div>

                <a href="{{ route('admin.busana.create') }}"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 font-semibold">
                    <i data-lucide="plus" class="w-5 h-5"></i>
                    Tambah Busana
                </a>
            </div>

            @if (session('success'))
                <div class="bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Total Busana</p>
                    <h3 class="text-2xl font-bold text-gray-800 mt-2">{{ $busana->count() }}</h3>
                </div>

                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Busana Aktif</p>
                    <h3 class="text-2xl font-bold text-green-600 mt-2">
                        {{ $busana->where('status', 'aktif')->count() }}
                    </h3>
                </div>

                <div class="bg-white border border-gray-200 rounded-2xl p-5 shadow-sm">
                    <p class="text-sm text-gray-500">Busana Nonaktif</p>
                    <h3 class="text-2xl font-bold text-red-500 mt-2">
                        {{ $busana->where('status', 'nonaktif')->count() }}
                    </h3>
                </div>
            </div>

            <div class="bg-white border border-gray-200 rounded-2xl shadow-sm overflow-hidden">
                <div class="p-5 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800">Data Koleksi Busana</h3>
                    <p class="text-sm text-gray-500 mt-1">Daftar seluruh busana yang tersimpan</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left">
                        <thead class="bg-gray-50 text-gray-600">
                            <tr>
                                <th class="px-5 py-4">No</th>
                                <th class="px-5 py-4">Foto</th>
                                <th class="px-5 py-4">Nama Busana</th>
                                <th class="px-5 py-4">Kategori</th>
                                <th class="px-5 py-4">Harga Sewa</th>
                                <th class="px-5 py-4">Ukuran & Stok</th>
                                <th class="px-5 py-4">Status</th>
                                <th class="px-5 py-4 text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($busana as $item)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-4">{{ $loop->iteration }}</td>

                                    <td class="px-5 py-4">
                                        @if ($item->foto)
                                            <img src="{{ asset('storage/' . $item->foto) }}"
                                                class="w-16 h-16 object-cover rounded-xl border border-gray-200 shadow-sm"
                                                alt="{{ $item->nama_busana }}">
                                        @else
                                            <div
                                                class="w-16 h-16 rounded-xl bg-gray-100 flex items-center justify-center text-gray-400">
                                                <i data-lucide="image" class="w-6 h-6"></i>
                                            </div>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <p class="font-semibold text-gray-800">{{ $item->nama_busana }}</p>
                                        <p class="text-xs text-gray-400 mt-1">
                                            {{ Str::limit($item->deskripsi, 50) }}
                                        </p>
                                    </td>

                                    <td class="px-5 py-4">
                                        {{ $item->kategori->nama_kategori ?? '-' }}
                                    </td>

                                    <td class="px-5 py-4 font-medium text-gray-700">
                                        Rp{{ number_format($item->harga_sewa, 0, ',', '.') }}
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="space-y-1">
                                            @forelse ($item->detailBusana as $detail)
                                                <div class="flex items-center gap-2">
                                                    <span class="px-2 py-1 bg-gray-100 rounded-md text-xs font-semibold">
                                                        {{ $detail->ukuran }}
                                                    </span>
                                                    <span class="text-gray-600 text-xs">
                                                        Stok: {{ $detail->stok }}
                                                    </span>
                                                </div>
                                            @empty
                                                <span class="text-gray-400">Belum ada ukuran</span>
                                            @endforelse
                                        </div>
                                    </td>

                                    <td class="px-5 py-4">
                                        @if ($item->status == 'aktif')
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold bg-green-100 text-green-700">
                                                Aktif
                                            </span>
                                        @else
                                            <span
                                                class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Nonaktif
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-center gap-2">
                                            <a href="{{ route('admin.busana.edit', $item->id_busana) }}"
                                                class="p-2 rounded-lg bg-amber-50 text-amber-600 hover:bg-amber-100"
                                                title="Edit">
                                                <i data-lucide="pencil" class="w-4 h-4"></i>
                                            </a>

                                            <button type="button"
                                                onclick="bukaModalHapus({{ $item->id_busana }}, '{{ addslashes($item->nama_busana) }}')"
                                                class="p-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100"
                                                title="Hapus">
                                                <i data-lucide="trash-2" class="w-4 h-4"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-5 py-12 text-center">
                                        <div class="flex flex-col items-center gap-3 text-gray-400">
                                            <i data-lucide="shirt" class="w-12 h-12"></i>
                                            <p class="font-medium">Belum ada data busana</p>
                                            <p class="text-sm">Silakan tambahkan koleksi busana terlebih dahulu.</p>
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

        </main>
    </div>

    <div id="modal-hapus" class="fixed inset-0 bg-black/50 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl w-full max-w-md p-6 shadow-xl">
            <div class="flex items-center gap-3 mb-4">
                <div class="w-12 h-12 bg-red-100 rounded-full flex items-center justify-center text-red-600">
                    <i data-lucide="trash-2" class="w-6 h-6"></i>
                </div>
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Hapus Busana</h3>
                    <p class="text-sm text-gray-500">Konfirmasi penghapusan data</p>
                </div>
            </div>

            <p class="text-gray-600 mb-6">
                Apakah kamu yakin ingin menghapus busana
                <span id="nama-busana-hapus" class="font-semibold text-gray-800"></span>?
            </p>

            <div class="flex justify-end gap-3">
                <button type="button" onclick="tutupModalHapus()"
                    class="px-4 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Batal
                </button>

                <form id="form-hapus" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        class="px-4 py-2 rounded-xl bg-red-600 text-white hover:bg-red-700 font-semibold">
                        Hapus
                    </button>
                </form>
            </div>
        </div>
    </div>

    <script>
        function bukaModalHapus(id, nama) {
            document.getElementById('form-hapus').action = `/admin/busana/${id}`;
            document.getElementById('nama-busana-hapus').textContent = nama;

            const modal = document.getElementById('modal-hapus');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalHapus() {
            const modal = document.getElementById('modal-hapus');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }

        document.getElementById('modal-hapus').addEventListener('click', function(e) {
            if (e.target === this) {
                tutupModalHapus();
            }
        });

        lucide.createIcons();
    </script>
@endsection
