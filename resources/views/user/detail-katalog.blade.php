@extends('layouts.app')

@section('title', $item->nama . " - D'Borah Salon & Wedding")

@section('content')
    <main class="py-8 md:py-12 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <nav class="flex items-center gap-2 text-xs sm:text-sm text-slate-500 mb-8">
                <a href="{{ route('home') }}" class="hover:text-navy-900 transition flex items-center gap-1">
                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Beranda
                </a>

                <span>&gt;</span>

                <a href="{{ route('katalog.index') }}" class="hover:text-navy-900 transition">
                    Katalog
                </a>

                <span>&gt;</span>

                <span class="text-navy-900 font-semibold">
                    Detail {{ ucfirst($item->jenis) }}
                </span>
            </nav>

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

                <div class="lg:col-span-6">
                    <div
                        class="relative w-full aspect-square rounded-3xl overflow-hidden bg-slate-100 border border-slate-200 shadow-md">

                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex flex-col items-center justify-center text-slate-400">
                                <i data-lucide="image" class="w-16 h-16"></i>
                                <p class="text-sm mt-3">Foto belum tersedia</p>
                            </div>
                        @endif

                    </div>
                </div>

                <div class="lg:col-span-6 bg-white p-6 sm:p-8 rounded-3xl border border-slate-200/80 shadow-sm space-y-6">

                    <div>

                        <h1 class="text-2xl sm:text-3xl font-extrabold text-navy-900 font-serif">
                            {{ $item->nama }}
                        </h1>

                        <p class="text-2xl font-bold text-navy-900 mt-2">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <div class="flex items-center gap-1.5 mt-3 text-sm">

                            <div class="flex text-amber-400">
                                @for ($i = 0; $i < 5; $i++)
                                    <i data-lucide="star" class="w-4 h-4 fill-amber-400"></i>
                                @endfor
                            </div>

                            <span class="font-bold text-slate-800">5.0</span>

                            <span class="text-slate-400">
                                (Pilihan pelanggan)
                            </span>

                        </div>

                        <div class="flex flex-wrap items-center gap-2 mt-4">

                            <span class="px-3 py-1 rounded-full bg-blue-50 text-navy-800 text-xs font-semibold">
                                {{ $item->kategori }}
                            </span>

                            <span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 text-xs font-semibold">
                                {{ ucfirst($item->jenis) }}
                            </span>

                        </div>

                    </div>

                    <div class="border-t border-slate-100 pt-4">

                        <p class="text-slate-600 text-sm sm:text-base leading-relaxed">
                            {{ $item->deskripsi ?: 'Belum ada deskripsi untuk item ini.' }}
                        </p>

                    </div>

                    <div class="border-t border-slate-100 pt-4">

                        <h3 class="text-sm font-bold text-slate-900 uppercase tracking-wider mb-3">
                            Fasilitas:
                        </h3>

                        <ul class="space-y-2.5 text-sm text-slate-700">

                            @if ($item->jenis === 'layanan')
                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Layanan profesional</span>
                                </li>

                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Konsultasi layanan</span>
                                </li>

                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Pelayanan sesuai kebutuhan pelanggan</span>
                                </li>
                            @else
                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Busana berkualitas</span>
                                </li>

                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Detail ukuran dan model dapat dikonsultasikan</span>
                                </li>

                                <li class="flex items-center gap-2.5">
                                    <i data-lucide="check" class="w-4 h-4 text-emerald-600"></i>
                                    <span>Layanan penyewaan busana</span>
                                </li>
                            @endif

                        </ul>

                    </div>

                    <div class="pt-4 space-y-3">

                        <a href="{{ route('reservasi.create', ['jenis' => $item->jenis, 'id' => $item->id,]) }}"
                            class="w-full py-3.5 px-6 rounded-2xl bg-navy-900 hover:bg-navy-800 text-white font-semibold text-sm flex items-center justify-center gap-2 shadow-md shadow-navy-900/10 transition">

                            Pesan Sekarang

                            <i data-lucide="arrow-right" class="w-4 h-4"></i>

                        </a>

                        <button type="button" id="wishlist-button"
                            class="w-full py-3 px-6 rounded-2xl border border-slate-300 hover:bg-slate-50 text-slate-700 font-semibold text-sm flex items-center justify-center gap-2 transition">

                            Tambah ke Wishlist

                            <i data-lucide="heart" id="wishlist-icon" class="w-4 h-4 text-slate-400"></i>

                        </button>

                    </div>

                </div>

            </div>

            <div class="mt-10">

                <a href="{{ route('katalog.index') }}"
                    class="inline-flex items-center gap-2 text-sm font-semibold text-slate-600 hover:text-navy-900 transition">

                    <i data-lucide="arrow-left" class="w-4 h-4"></i>
                    Kembali ke Katalog

                </a>

            </div>

        </div>
    </main>

    <x-footer />

    <script>
        document.addEventListener('DOMContentLoaded', function() {

            const thumbnails = document.querySelectorAll('.thumbnail');
            const mainImage = document.getElementById('main-image');
            const prevButton = document.getElementById('thumbnail-prev');
            const nextButton = document.getElementById('thumbnail-next');
            const thumbnailContainer = document.getElementById('thumbnail-container');

            let currentIndex = 0;

            function updateThumbnail(index) {
                if (!thumbnails.length) return;

                currentIndex = (index + thumbnails.length) % thumbnails.length;

                thumbnails.forEach((thumbnail, i) => {
                    thumbnail.classList.remove('border-navy-900', 'border-slate-200');
                    thumbnail.classList.add(i === currentIndex ? 'border-navy-900' : 'border-slate-200');
                });

                if (thumbnails[currentIndex]) {
                    thumbnails[currentIndex].scrollIntoView({
                        behavior: 'smooth',
                        block: 'nearest',
                        inline: 'center'
                    });
                }
            }

            thumbnails.forEach((thumbnail, index) => {
                thumbnail.addEventListener('click', function() {
                    updateThumbnail(index);
                });
            });

            if (prevButton) {
                prevButton.addEventListener('click', function() {
                    updateThumbnail(currentIndex - 1);
                });
            }

            if (nextButton) {
                nextButton.addEventListener('click', function() {
                    updateThumbnail(currentIndex + 1);
                });
            }

            const wishlistButton = document.getElementById('wishlist-button');
            const wishlistIcon = document.getElementById('wishlist-icon');

            if (wishlistButton && wishlistIcon) {
                wishlistButton.addEventListener('click', function() {
                    const active = wishlistButton.classList.toggle('wishlist-active');

                    if (active) {
                        wishlistButton.classList.add('text-rose-600', 'border-rose-200', 'bg-rose-50');
                        wishlistIcon.classList.remove('text-slate-400');
                        wishlistIcon.classList.add('text-rose-500', 'fill-rose-500');
                        wishlistButton.childNodes[0].textContent = 'Ditambahkan ke Wishlist ';
                    } else {
                        wishlistButton.classList.remove('text-rose-600', 'border-rose-200', 'bg-rose-50');
                        wishlistIcon.classList.remove('text-rose-500', 'fill-rose-500');
                        wishlistIcon.classList.add('text-slate-400');
                        wishlistButton.childNodes[0].textContent = 'Tambah ke Wishlist ';
                    }
                });
            }

        });
    </script>
@endsection
