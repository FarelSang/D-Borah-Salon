@extends('layouts.app')

@section('title', "Katalog Layanan - D'Borah Salon &amp; Wedding")

@section('content')
    <section class="py-12 text-center bg-white border-b border-slate-200/60">
        <div class="max-w-4xl mx-auto px-4">
            <h1 class="text-3xl sm:text-4xl font-extrabold text-navy-900 font-serif">
                Katalog Layanan
            </h1>
            <p class="mt-2 text-sm sm:text-base text-slate-500">
                Pilih layanan terbaik untuk hari spesial Anda
            </p>

            <div class="flex flex-wrap items-center justify-center gap-2 mt-8">
                <button onclick="filterKatalog('semua', this)"
                    class="filter-btn px-5 py-2 text-xs sm:text-sm font-semibold rounded-full bg-navy-900 text-white shadow-sm transition">
                    Semua
                </button>

                @foreach ($kategori as $item)
                    <button onclick="filterKatalog('{{ strtolower($item->nama_kategori) }}', this)"
                        class="filter-btn px-5 py-2 text-xs sm:text-sm font-medium rounded-full bg-slate-100 text-slate-600 hover:bg-slate-200 transition">
                        {{ $item->nama_kategori }}
                    </button>
                @endforeach
            </div>
        </div>
    </section>

    <main class="py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div id="katalog-container" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse ($katalog as $item)
                    <div class="katalog-card bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-sm hover:shadow-lg transition flex flex-col group"
                        data-kategori="{{ strtolower($item->kategori) }}">

                        <a class="block aspect-[4/3] bg-slate-100 overflow-hidden"
                            href="{{ route('katalog.show', ['jenis' => $item->jenis, 'id' => $item->id]) }}">

                            @if ($item->foto)
                                <img alt="{{ $item->nama }}"
                                    class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                    src="{{ asset('storage/' . $item->foto) }}">
                            @else
                                <div class="w-full h-full flex items-center justify-center bg-slate-200">
                                    <i class="w-10 h-10 text-slate-400" data-lucide="image"></i>
                                </div>
                            @endif
                        </a>

                        <div class="p-6 flex-1 flex flex-col justify-between">
                            <div>
                                <h3 class="font-bold text-lg text-navy-900">
                                    <a class="hover:text-navy-700 transition"
                                        href="{{ route('katalog.show', ['jenis' => $item->jenis, 'id' => $item->id]) }}">
                                        {{ $item->nama }}
                                    </a>
                                </h3>

                                <p class="text-sm text-slate-500 mt-1">
                                    {{ $item->kategori }}
                                </p>

                                <p class="text-base font-bold text-navy-900 mt-2">
                                    Rp {{ number_format($item->harga, 0, ',', '.') }}
                                </p>
                            </div>

                            <div class="mt-6">
                                <a class="w-full py-2.5 px-4 rounded-xl bg-navy-900 text-white text-xs sm:text-sm font-semibold flex items-center justify-center gap-2 hover:bg-navy-800 transition"
                                    href="{{ route('katalog.show', ['jenis' => $item->jenis, 'id' => $item->id]) }}">
                                    Lihat Detail
                                    <i class="w-4 h-4" data-lucide="arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-12 bg-slate-50 rounded-2xl border border-slate-200">
                        <p class="text-slate-500 text-sm">
                            Belum ada layanan atau busana yang tersedia.
                        </p>
                    </div>
                @endforelse

            </div>
        </div>
    </main>

    <script>
        function filterKatalog(kategori, tombol) {
            const cards = document.querySelectorAll('.katalog-card');
            const buttons = document.querySelectorAll('.filter-btn');

            buttons.forEach(button => {
                button.classList.remove('bg-navy-900', 'text-white', 'shadow-sm');
                button.classList.add('bg-slate-100', 'text-slate-600');
            });

            tombol.classList.remove('bg-slate-100', 'text-slate-600');
            tombol.classList.add('bg-navy-900', 'text-white', 'shadow-sm');

            cards.forEach(card => {
                if (kategori === 'semua' || card.dataset.kategori === kategori) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        }
    </script>

    <x-footer></x-footer>
@endsection
