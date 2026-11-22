
@extends('layouts.admin')

@section('title', "Edit Busana - D'Borah Salon & Wedding")
@section('admin_title', 'Edit Busana')
@section('admin_description', 'Perbarui informasi koleksi busana')

@section('admin_content')
<div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
    <main class="p-6 sm:p-8 space-y-6">

        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Edit Busana</h2>
                <p class="text-gray-500 mt-1">Perbarui informasi busana yang dipilih</p>
            </div>

            <a href="{{ route('admin.busana.index') }}"
                class="px-4 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100">
                Kembali
            </a>
        </div>

        @if ($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-5 py-4 rounded-xl">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.busana.update', $busana->id_busana) }}" method="POST"
            enctype="multipart/form-data"
            class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 space-y-6">
            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label class="block text-sm font-semibold mb-2">Nama Busana</label>
                    <input type="text" name="nama_busana"
                        value="{{ old('nama_busana', $busana->nama_busana) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none focus:ring-2 focus:ring-blue-500"
                        required>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Kategori</label>
                    <select name="id_kategori"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none" required>
                        @foreach ($kategori as $item)
                            <option value="{{ $item->id_kategori }}"
                                {{ old('id_kategori', $busana->id_kategori) == $item->id_kategori ? 'selected' : '' }}>
                                {{ $item->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Harga Sewa</label>
                    <input type="number" name="harga_sewa"
                        value="{{ old('harga_sewa', $busana->harga_sewa) }}"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none"
                        min="0" required>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Status</label>
                    <select name="status"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none" required>
                        <option value="aktif" {{ old('status', $busana->status) == 'aktif' ? 'selected' : '' }}>
                            Aktif
                        </option>
                        <option value="nonaktif" {{ old('status', $busana->status) == 'nonaktif' ? 'selected' : '' }}>
                            Nonaktif
                        </option>
                    </select>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                    <textarea name="deskripsi" rows="4"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3 outline-none">{{ old('deskripsi', $busana->deskripsi) }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm font-semibold mb-2">Foto Busana</label>

                    @if ($busana->foto)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $busana->foto) }}"
                                class="w-40 h-40 object-cover rounded-xl border border-gray-200"
                                id="preview-foto" alt="{{ $busana->nama_busana }}">
                        </div>
                    @else
                        <div class="mb-3 hidden" id="preview-container">
                            <img id="preview-foto"
                                class="w-40 h-40 object-cover rounded-xl border border-gray-200">
                        </div>
                    @endif

                    <input type="file" name="foto" accept="image/*"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3">

                    <p class="text-xs text-gray-500 mt-2">Kosongkan jika tidak ingin mengganti foto.</p>
                </div>
            </div>

            <div class="border-t pt-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Ukuran dan Stok</h3>
                    <button type="button" id="tambah-ukuran"
                        class="px-4 py-2 bg-blue-600 text-white rounded-xl hover:bg-blue-700">
                        + Tambah Ukuran
                    </button>
                </div>

                <div id="ukuran-container" class="space-y-3">
                    @foreach ($busana->detailBusana as $detail)
                        <div class="grid grid-cols-12 gap-3 items-center ukuran-row">
                            <div class="col-span-5">
                                <input type="text" name="ukuran[]" value="{{ $detail->ukuran }}"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3"
                                    placeholder="Ukuran" required>
                            </div>

                            <div class="col-span-5">
                                <input type="number" name="stok[]" value="{{ $detail->stok }}"
                                    class="w-full border border-gray-300 rounded-xl px-4 py-3"
                                    placeholder="Stok" min="0" required>
                            </div>

                            <div class="col-span-2 flex justify-center">
                                <button type="button" class="hapus-ukuran text-red-500 hover:text-red-700">
                                    <i data-lucide="trash-2"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="flex justify-end gap-3 pt-4 border-t">
                <a href="{{ route('admin.busana.index') }}"
                    class="px-5 py-3 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-100">
                    Batal
                </a>

                <button type="submit"
                    class="px-5 py-3 rounded-xl bg-blue-600 text-white hover:bg-blue-700 font-semibold">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </main>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const container = document.getElementById('ukuran-container');
        const tambahButton = document.getElementById('tambah-ukuran');
        const fotoInput = document.querySelector('input[name="foto"]');
        const previewFoto = document.getElementById('preview-foto');
        const previewContainer = document.getElementById('preview-container');

        tambahButton.addEventListener('click', function () {
            const row = document.createElement('div');
            row.className = 'grid grid-cols-12 gap-3 items-center ukuran-row';
            row.innerHTML = `
                <div class="col-span-5">
                    <input type="text" name="ukuran[]" placeholder="Ukuran"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3" required>
                </div>
                <div class="col-span-5">
                    <input type="number" name="stok[]" placeholder="Stok"
                        class="w-full border border-gray-300 rounded-xl px-4 py-3"
                        min="0" required>
                </div>
                <div class="col-span-2 flex justify-center">
                    <button type="button" class="hapus-ukuran text-red-500 hover:text-red-700">
                        <i data-lucide="trash-2"></i>
                    </button>
                </div>
            `;

            container.appendChild(row);
            lucide.createIcons();
        });

        container.addEventListener('click', function (e) {
            const button = e.target.closest('.hapus-ukuran');

            if (button && container.querySelectorAll('.ukuran-row').length > 1) {
                button.closest('.ukuran-row').remove();
            }
        });

        fotoInput.addEventListener('change', function () {
            if (this.files && this.files[0]) {
                if (!previewFoto) return;

                previewFoto.src = URL.createObjectURL(this.files[0]);

                if (previewContainer) {
                    previewContainer.classList.remove('hidden');
                }
            }
        });

        lucide.createIcons();
    });
</script>
@endsection
