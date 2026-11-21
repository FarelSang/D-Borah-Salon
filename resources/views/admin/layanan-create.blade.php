@extends('layouts.admin')
@section('admin_title', 'Tambah Layanan')
@section('admin_description', 'Tambahkan layanan baru ke katalog')
@section('title', "Tambah Layanan - Admin D'Borah")

@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">

        <main class="p-6 sm:p-8">
            <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

                <form action="{{ route('admin.layanan.store') }}" method="POST" enctype="multipart/form-data">
                    @csrf

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">Nama Layanan</label>
                            <input type="text" name="nama_layanan"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                placeholder="Masukkan nama layanan" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Kategori</label>
                            <select name="id_kategori" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                required>
                                <option value="">Pilih kategori</option>

                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id_kategori }}">
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                placeholder="Masukkan deskripsi layanan"></textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Harga</label>
                            <input type="number" name="harga"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                placeholder="Masukkan harga" min="0" required>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-slate-700 mb-2">
                                Foto Layanan
                            </label>

                            <div
                                class="border-2 border-dashed border-slate-300 rounded-2xl p-4 hover:border-blue-400 transition">
                                <div id="preview-container" class="hidden mb-4 overflow-hidden rounded-xl bg-slate-100">
                                    <img id="preview-foto" class="w-full h-64 object-cover" alt="Preview foto layanan">
                                </div>

                                <div class="flex flex-col items-center gap-2 py-4">
                                    <i data-lucide="image-plus" class="w-8 h-8 text-slate-400"></i>

                                    <p class="text-sm text-slate-500">
                                        Pilih foto untuk layanan
                                    </p>

                                    <label for="foto"
                                        class="px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 cursor-pointer transition">
                                        Pilih Foto
                                    </label>

                                    <p id="nama-file" class="text-xs text-slate-400">
                                        JPG, JPEG, PNG, WEBP (maks. 2 MB)
                                    </p>
                                </div>

                                <input type="file" id="foto" name="foto" accept="image/*" class="hidden">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Status</label>
                            <select name="status" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                required>
                                <option value="aktif">Aktif</option>
                                <option value="nonaktif">Nonaktif</option>
                            </select>
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('admin.layanan.index') }}"
                            class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">
                            Batal
                        </a>

                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-navy-900 text-white text-sm font-semibold">
                            Simpan Layanan
                        </button>
                    </div>
                </form>

            </div>
        </main>
    </div>

    <script>
        document.getElementById('foto').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewContainer = document.getElementById('preview-container');
            const previewFoto = document.getElementById('preview-foto');
            const namaFile = document.getElementById('nama-file');

            if (file) {
                previewFoto.src = URL.createObjectURL(file);
                previewContainer.classList.remove('hidden');
                namaFile.textContent = file.name;
            }
        });
    </script>
@endsection
