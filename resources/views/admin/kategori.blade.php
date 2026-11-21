@extends('layouts.admin')
@section('title', 'Kategori - Admin D’Borah Salon & Wedding')
@section('admin_title', 'Kategori')
@section('admin_description', 'Kelola kategori layanan dan busana.')

@section('admin_content')

    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <main class="p-6 sm:p-8 space-y-6">

            @if (session('success'))
                <div
                    class="flex items-center gap-3 bg-green-50 border border-green-200 text-green-700 px-5 py-4 rounded-2xl">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                    <span class="text-sm font-medium">{{ session('success') }}</span>
                </div>
            @endif

            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-2">
                <div>
                    <h2 class="text-xl font-bold text-slate-800">Daftar Kategori</h2>
                    <p class="text-sm text-slate-500 mt-1">Kelola kategori layanan dan busana.</p>
                </div>

                <button onclick="bukaModalTambah()"
                    class="inline-flex items-center justify-center gap-2 px-5 py-3 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold shadow-sm transition">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Kategori
                </button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-blue-50 text-blue-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="layers" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Total Kategori</p>
                            <h3 class="text-2xl font-bold text-slate-800">{{ $kategori->count() }}</h3>
                        </div>
                    </div>
                </div>

                <div class="bg-white border border-slate-200 rounded-2xl p-5 shadow-sm">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 bg-purple-50 text-purple-600 rounded-xl flex items-center justify-center">
                            <i data-lucide="folder-open" class="w-6 h-6"></i>
                        </div>
                        <div>
                            <p class="text-sm text-slate-500">Kategori Busana</p>
                            <h3 class="text-2xl font-bold text-slate-800">
                                {{ $kategori->where('jenis', 'busana')->count() }}
                            </h3>
                        </div>
                    </div>
                </div>

            </div>

            <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">

                <div class="px-6 py-5 border-b border-slate-100">
                    <h3 class="font-bold text-slate-800">Data Kategori</h3>
                    <p class="text-xs text-slate-500 mt-1">Daftar kategori yang tersedia di sistem.</p>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left min-w-700px">
                        <thead class="bg-slate-50 text-slate-500 text-xs uppercase tracking-wider">
                            <tr>
                                <th class="px-6 py-4 font-semibold">No</th>
                                <th class="px-6 py-4 font-semibold">Nama Kategori</th>
                                <th class="px-6 py-4 font-semibold">Jenis</th>
                                <th class="px-6 py-4 font-semibold text-center">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($kategori as $item)
                                <tr class="hover:bg-slate-50 transition-colors">

                                    <td class="px-6 py-4 text-slate-400">
                                        {{ $loop->iteration }}
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="font-semibold text-slate-800">
                                            {{ $item->nama_kategori }}
                                        </div>
                                        <div class="text-xs text-slate-400 mt-1">
                                            Kategori #{{ $item->id_kategori }}
                                        </div>
                                    </td>

                                    <td class="px-6 py-4">
                                        @if ($item->jenis == 'layanan')
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-blue-50 text-blue-700 text-xs font-semibold">
                                                <i data-lucide="briefcase-business" class="w-3.5 h-3.5"></i>
                                                Layanan
                                            </span>
                                        @else
                                            <span
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-purple-50 text-purple-700 text-xs font-semibold">
                                                <i data-lucide="shirt" class="w-3.5 h-3.5"></i>
                                                Busana
                                            </span>
                                        @endif
                                    </td>

                                    <td class="px-6 py-4">
                                        <div class="flex items-center justify-center gap-2">

                                            <button type="button"
                                                onclick="bukaModalEdit('{{ $item->id_kategori }}', '{{ addslashes($item->nama_kategori) }}', '{{ $item->jenis }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-blue-50 text-blue-600 hover:bg-blue-100 text-xs font-semibold transition">
                                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                                                Edit
                                            </button>

                                            <button type="button"
                                                onclick="bukaModalHapus('{{ $item->id_kategori }}', '{{ addslashes($item->nama_kategori) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-2 rounded-lg bg-red-50 text-red-600 hover:bg-red-100 text-xs font-semibold transition">
                                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                                                Hapus
                                            </button>

                                        </div>
                                    </td>
                                </tr>

                            @empty
                                <tr>
                                    <td colspan="4" class="px-6 py-16 text-center">
                                        <div class="flex flex-col items-center">
                                            <div
                                                class="w-14 h-14 bg-slate-100 rounded-2xl flex items-center justify-center mb-3">
                                                <i data-lucide="folder-open" class="w-7 h-7 text-slate-400"></i>
                                            </div>
                                            <p class="font-semibold text-slate-600">Belum ada kategori</p>
                                            <p class="text-xs text-slate-400 mt-1">Silakan tambahkan kategori baru.</p>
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

    <div id="modalKategori" class="hidden fixed inset-0 z-50 bg-black/50 items-center justify-center p-4">
        <div class="bg-white w-full max-w-md rounded-2xl p-6 shadow-xl">
            <h3 id="judulModal" class="text-xl font-bold text-slate-800 mb-5">Tambah Kategori</h3>

            <form id="formKategori" action="{{ route('admin.kategori.store') }}" method="POST">
                @csrf

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Nama Kategori</label>
                        <input type="text" name="nama_kategori" id="nama_kategori" required maxlength="255"
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-700 mb-2">Jenis</label>
                        <select name="jenis" id="jenis" required
                            class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm bg-white">
                            <option value="">Pilih Jenis</option>
                            <option value="layanan">Layanan</option>
                            <option value="busana">Busana</option>
                        </select>
                    </div>
                </div>

                <div class="flex justify-end gap-3 mt-6">
                    <button type="button" onclick="tutupModalKategori()"
                        class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium text-slate-600 hover:bg-slate-50">
                        Batal
                    </button>

                    <button type="submit"
                        class="px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-xl text-sm font-semibold">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div id="modalHapusKategori" class="hidden fixed inset-0 z-50 bg-black/50 items-center justify-center p-4">
        <div class="bg-white w-full max-w-sm rounded-2xl p-6 shadow-xl text-center">
            <div class="w-14 h-14 rounded-full bg-red-100 text-red-600 flex items-center justify-center mx-auto mb-4">
                <i data-lucide="trash-2" class="w-6 h-6"></i>
            </div>

            <h3 class="text-lg font-bold text-slate-800">Hapus Kategori?</h3>
            <p class="text-sm text-slate-500 mt-2">
                Kategori <span id="namaKategoriHapus" class="font-semibold"></span> akan dihapus.
            </p>

            <form id="formHapusKategori" method="POST" class="mt-6 flex justify-center gap-3">
                @csrf
                @method('DELETE')

                <button type="button" onclick="tutupModalHapus()"
                    class="px-4 py-2.5 border border-slate-300 rounded-xl text-sm font-medium">
                    Batal
                </button>

                <button type="submit"
                    class="px-4 py-2.5 bg-red-600 hover:bg-red-700 text-white rounded-xl text-sm font-semibold">
                    Ya, Hapus
                </button>
            </form>
        </div>
    </div>

    <script>
        const modalKategori = document.getElementById('modalKategori');
        const formKategori = document.getElementById('formKategori');

        function bukaModalTambah() {
            formKategori.action = "{{ route('admin.kategori.store') }}";
            formKategori.querySelector('input[name="_method"]')?.remove();
            document.getElementById('judulModal').textContent = 'Tambah Kategori';
            document.getElementById('nama_kategori').value = '';
            document.getElementById('jenis').value = '';
            modalKategori.classList.remove('hidden');
            modalKategori.classList.add('flex');
        }

        function bukaModalEdit(id, nama, jenis) {
            formKategori.action = `/admin/kategori/${id}`;

            let methodInput = formKategori.querySelector('input[name="_method"]');

            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                formKategori.appendChild(methodInput);
            }

            methodInput.value = 'PUT';

            document.getElementById('judulModal').textContent = 'Edit Kategori';
            document.getElementById('nama_kategori').value = nama;
            document.getElementById('jenis').value = jenis;

            modalKategori.classList.remove('hidden');
            modalKategori.classList.add('flex');
        }

        function tutupModalKategori() {
            modalKategori.classList.add('hidden');
            modalKategori.classList.remove('flex');
        }

        function bukaModalHapus(id, nama) {
            document.getElementById('formHapusKategori').action = `/admin/kategori/${id}`;
            document.getElementById('namaKategoriHapus').textContent = nama;

            const modal = document.getElementById('modalHapusKategori');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function tutupModalHapus() {
            const modal = document.getElementById('modalHapusKategori');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
@endsection
