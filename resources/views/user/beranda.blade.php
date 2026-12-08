@extends('layouts.app')

@section('title', "D'Borah Salon & Wedding - Beranda")

@section('content')
    <section
        class="relative bg-gradient-to-r from-blue-50/80 via-white to-blue-50/40 py-12 md:py-20 border-b border-slate-200/60 overflow-hidden">

        <div
            class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#1e3a8a_1px,transparent_1px)] [background-size:16px_16px]">
        </div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">

                <div class="lg:col-span-7 space-y-6">
                    <h2
                        class="text-3xl sm:text-4xl md:text-5xl font-extrabold text-navy-900 tracking-tight font-serif leading-tight">
                        D'Borah <br />
                        <span class="text-navy-800">Salon &amp; Wedding</span>
                    </h2>
                    <p class="text-lg font-semibold text-slate-700">Cantik di setiap momen spesial Anda</p>
                    <p class="text-slate-600 text-sm sm:text-base max-w-xl leading-relaxed">
                        Make up profesional, busana elegan, dan pelayanan terbaik untuk hari istimewa Anda.
                    </p>
                    <div class="pt-2">
                        <a class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition shadow-md shadow-navy-900/10"
                            href="{{ route('katalog.index') }}">
                            Lihat Layanan <i class="w-4 h-4" data-lucide="arrow-right"></i>
                        </a>
                    </div>
                </div>

                <div class="lg:col-span-5 flex justify-center lg:justify-end">
                    <div
                        class="relative w-full max-w-md aspect-[4/5] rounded-3xl overflow-hidden shadow-2xl border-4 border-white">
                        <img alt="Bride D'Borah Wedding" class="w-full h-full object-cover"
                            src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&amp;fit=crop&amp;w=800&amp;q=80" />
                        <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent"></div>
                    </div>
                </div>
            </div>

            <div class="mt-16 grid grid-cols-2 md:grid-cols-4 gap-4">
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="sparkles"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Make Up Profesional</h4>
                    </div>
                </div>
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="shirt"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Busana Elegan</h4>
                    </div>
                </div>
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="package"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Paket Lengkap</h4>
                    </div>
                </div>
                <div
                    class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-200/80 shadow-sm flex items-center gap-3 hover:border-navy-500/50 hover:shadow-md transition">
                    <div class="w-12 h-12 rounded-xl bg-blue-50 text-navy-800 flex items-center justify-center shrink-0">
                        <i class="w-6 h-6" data-lucide="calendar-check"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-navy-900 leading-snug">Reservasi Mudah</h4>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 md:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">

                <div class="space-y-5">
                    <span class="text-xs font-bold uppercase tracking-[0.2em] text-navy-700">
                        Tentang Kami
                    </span>

                    <h3 class="text-3xl md:text-4xl font-bold font-serif text-navy-900 leading-tight">
                        Wujudkan Penampilan Terbaik di Setiap Momen Istimewa
                    </h3>

                    <p class="text-slate-600 text-sm md:text-base leading-relaxed">
                        D'Borah Salon & Wedding hadir untuk membantu Anda tampil percaya diri
                        dan memukau dalam setiap momen berharga. Dengan layanan tata rias,
                        pilihan busana, dan pelayanan yang profesional, kami berkomitmen
                        memberikan pengalaman terbaik sesuai kebutuhan dan keinginan Anda.
                    </p>

                    <a href="{{ route('katalog.index') }}"
                        class="inline-flex items-center gap-2 px-6 py-3 rounded-xl bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition shadow-md">
                        Jelajahi Layanan Kami
                        <i class="w-4 h-4" data-lucide="arrow-right"></i>
                    </a>
                </div>

                <div class="relative">
                    <img src="https://images.unsplash.com/photo-1522337360788-8b13dee7a37e?auto=format&fit=crop&w=900&q=80"
                        alt="Pelayanan kecantikan D'Borah"
                        class="w-full h-[380px] md:h-[480px] object-cover rounded-3xl shadow-lg">

                    <div class="absolute -bottom-5 -left-5 bg-white rounded-2xl shadow-lg p-5 hidden sm:block">
                        <p class="text-sm font-bold text-navy-900">
                            Your Special Moment
                        </p>
                        <p class="text-xs text-slate-500 mt-1">
                            Beauty, elegance, and memories.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>


    <section class="py-16 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h3 class="text-xl sm:text-2xl font-bold text-navy-900 text-center mb-8">
                Layanan Unggulan
            </h3>

            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                @forelse ($katalog as $item)
                    <a href="{{ $item->jenis === 'busana' ? route('busana.show', $item->id) : route('layanan.show', $item->id) }}"
                        class="group block relative rounded-2xl overflow-hidden aspect-[3/4] bg-slate-100 shadow-md">

                        @if ($item->foto)
                            <img src="{{ asset('storage/' . $item->foto) }}" alt="{{ $item->nama }}"
                                class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        @else
                            <div class="w-full h-full flex items-center justify-center bg-slate-200">
                                <i class="w-10 h-10 text-slate-400" data-lucide="image"></i>
                            </div>
                        @endif

                        <div
                            class="absolute inset-0 bg-gradient-to-t from-black/80 via-black/20 to-transparent flex flex-col justify-end p-4">
                            <span class="text-white font-bold text-base group-hover:text-blue-200 transition">
                                {{ $item->nama }}
                            </span>

                            <span class="text-white/80 text-xs mt-1">
                                Rp {{ number_format($item->harga, 0, ',', '.') }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="col-span-full text-center py-12 bg-slate-50 rounded-2xl border border-slate-200">
                        <p class="text-slate-500 text-sm">
                            Belum ada layanan atau busana yang tersedia.
                        </p>
                    </div>
                @endforelse
            </div>
        </div>
    </section>


    <section class="py-16 md:py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="text-center mb-12">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-navy-700">
                    Alur Pemesanan
                </span>
                <h3 class="text-3xl md:text-4xl font-bold font-serif text-navy-900 mt-3">
                    Reservasi Mudah dalam 4 Langkah
                </h3>
                <p class="text-sm md:text-base text-slate-600 mt-4 max-w-2xl mx-auto">
                    Nikmati kemudahan memesan layanan D'Borah Salon & Wedding
                    tanpa harus datang langsung untuk melakukan reservasi.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-navy-800 flex items-center justify-center mb-5">
                        <i class="w-7 h-7" data-lucide="search"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-700">01</span>
                    <h4 class="text-lg font-bold text-navy-900 mt-2">Pilih Layanan</h4>
                    <p class="text-sm text-slate-600 leading-relaxed mt-2">
                        Temukan layanan tata rias, busana, atau paket wedding sesuai kebutuhan Anda.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-navy-800 flex items-center justify-center mb-5">
                        <i class="w-7 h-7" data-lucide="clipboard-list"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-700">02</span>
                    <h4 class="text-lg font-bold text-navy-900 mt-2">Isi Formulir</h4>
                    <p class="text-sm text-slate-600 leading-relaxed mt-2">
                        Lengkapi data reservasi, tanggal acara, waktu, dan lokasi acara.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-navy-800 flex items-center justify-center mb-5">
                        <i class="w-7 h-7" data-lucide="calendar-check"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-700">03</span>
                    <h4 class="text-lg font-bold text-navy-900 mt-2">Konfirmasi Reservasi</h4>
                    <p class="text-sm text-slate-600 leading-relaxed mt-2">
                        Admin akan memeriksa dan mengonfirmasi permintaan reservasi Anda.
                    </p>
                </div>

                <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-sm">
                    <div class="w-14 h-14 rounded-2xl bg-blue-50 text-navy-800 flex items-center justify-center mb-5">
                        <i class="w-7 h-7" data-lucide="heart"></i>
                    </div>
                    <span class="text-xs font-bold text-blue-700">04</span>
                    <h4 class="text-lg font-bold text-navy-900 mt-2">Nikmati Layanan</h4>
                    <p class="text-sm text-slate-600 leading-relaxed mt-2">
                        Siapkan diri Anda untuk tampil memukau di momen istimewa.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <section class="py-16 md:py-20 bg-navy-900 relative overflow-hidden">
        <div
            class="absolute inset-0 opacity-10 pointer-events-none bg-[radial-gradient(#ffffff_1px,transparent_1px)] [background-size:16px_16px]">
        </div>

        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 text-center">
            <div class="max-w-3xl mx-auto space-y-5">
                <span class="text-xs font-bold uppercase tracking-[0.2em] text-blue-200">
                    Momen Istimewa Anda Dimulai di Sini
                </span>

                <h3 class="text-3xl md:text-5xl font-bold font-serif text-white leading-tight">
                    Siap Menjadi Pusat Perhatian di Hari Spesial Anda?
                </h3>

                <p class="text-sm md:text-base text-blue-100/80 leading-relaxed">
                    Percayakan penampilan dan momen istimewa Anda kepada D'Borah Salon & Wedding.
                    Kami siap membantu mewujudkan tampilan terbaik sesuai impian Anda.
                </p>

                <div class="flex flex-col sm:flex-row justify-center gap-4 pt-3">
                    <a href="{{ route('reservasi.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl bg-white text-navy-900 text-sm font-bold hover:bg-blue-50 transition shadow-lg">
                        Mulai Reservasi
                        <i class="w-4 h-4" data-lucide="arrow-right"></i>
                    </a>

                    <a href="{{ route('katalog.index') }}"
                        class="inline-flex items-center justify-center gap-2 px-7 py-3.5 rounded-xl border border-white/30 text-white text-sm font-semibold hover:bg-white/10 transition">
                        Lihat Semua Layanan
                    </a>
                </div>
            </div>
        </div>
    </section>

    <x-footer />
@endsection
