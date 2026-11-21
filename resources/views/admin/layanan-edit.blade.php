@extends('layouts.admin')

@section('admin_title', 'Edit Layanan')
@section('admin_description', 'Ubah informasi layanan yang tersedia')
@section('title', "Edit Layanan - Admin D'Borah")

@section('admin_content')
    <div class="flex-1 flex flex-col min-w-0 overflow-y-auto">
        <main class="p-6 sm:p-8">
            <div class="max-w-3xl mx-auto bg-white rounded-2xl border border-slate-200 shadow-sm p-6">

                <form action="{{ route('admin.layanan.update', $layanan->id_layanan) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-semibold mb-2">Nama Layanan</label>
                            <input type="text" name="nama_layanan"
                                value="{{ old('nama_layanan', $layanan->nama_layanan) }}"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Kategori</label>
                            <select name="id_kategori" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                required>
                                @foreach ($kategori as $item)
                                    <option value="{{ $item->id_kategori }}"
                                        {{ old('id_kategori', $layanan->id_kategori) == $item->id_kategori ? 'selected' : '' }}>
                                        {{ $item->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Deskripsi</label>
                            <textarea name="deskripsi" rows="4" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm">{{ old('deskripsi', $layanan->deskripsi) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Harga</label>
                            <input type="number" name="harga" value="{{ old('harga', $layanan->harga) }}"
                                class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm" min="0" required>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Foto Layanan</label>

                            <div class="border-2 border-dashed border-slate-300 rounded-2xl p-4">
                                <div class="mb-3 overflow-hidden rounded-xl bg-slate-100">
                                    <img id="preview-foto"
                                        src="{{ $layanan->foto ? asset('storage/' . $layanan->foto) : '' }}"
                                        class="{{ $layanan->foto ? '' : 'hidden' }} w-full h-64 object-cover"
                                        alt="Foto layanan">
                                </div>

                                <label for="foto"
                                    class="inline-flex px-4 py-2 rounded-xl bg-blue-600 text-white text-sm font-medium hover:bg-blue-700 cursor-pointer transition">
                                    Pilih Foto Baru
                                </label>

                                <input type="file" id="foto" name="foto" accept="image/*" class="hidden">

                                <p id="nama-file" class="text-xs text-slate-500 mt-2">
                                    Kosongkan jika tidak ingin mengganti foto.
                                </p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold mb-2">Status</label>
                            <select name="status" class="w-full border border-slate-300 rounded-xl px-4 py-3 text-sm"
                                required>
                                <option value="aktif" {{ old('status', $layanan->status) == 'aktif' ? 'selected' : '' }}>
                                    Aktif
                                </option>
                                <option value="nonaktif"
                                    {{ old('status', $layanan->status) == 'nonaktif' ? 'selected' : '' }}>
                                    Nonaktif
                                </option>
                            </select>
                        </div>

                    </div>

                    <div class="flex justify-end gap-3 mt-8">
                        <a href="{{ route('admin.layanan.index') }}"
                            class="px-5 py-2.5 rounded-xl border border-slate-300 text-sm font-semibold">
                            Batal
                        </a>

                        <button type="submit" class="px-5 py-2.5 rounded-xl bg-navy-900 text-white text-sm font-semibold">
                            Simpan Perubahan
                        </button>
                    </div>

                </form>

            </div>
        </main>
    </div>

    <script>
        document.getElementById('foto').addEventListener('change', function(event) {
            const file = event.target.files[0];
            const previewFoto = document.getElementById('preview-foto');
            const namaFile = document.getElementById('nama-file');

            if (file) {
                previewFoto.src = URL.createObjectURL(file);
                previewFoto.classList.remove('hidden');
                namaFile.textContent = file.name;
            }
        });
    </script>
@endsection
