<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "D'Borah Salon & Wedding")</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>
<body class="bg-[#f8fafc] text-slate-800 font-sans antialiased">
    <header class="bg-white border-b border-slate-200/80 sticky top-0 z-50 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-20 flex items-center justify-between">
            <a href="{{ route('beranda') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 rounded-full border border-navy-800 flex items-center justify-center text-navy-900 group-hover:bg-navy-50 transition">
                    <i data-lucide="sparkles" class="w-5 h-5 text-navy-800"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-navy-900 font-serif leading-none">D'Borah</h1>
                    <span class="text-xs text-slate-500 tracking-wider">Salon & Wedding</span>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="{{ route('beranda') }}" class="{{ request()->routeIs('beranda') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Beranda</a>
                <a href="{{ route('katalog') }}" class="{{ request()->routeIs('katalog') || request()->routeIs('user.detail-*') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Katalog</a>
                <a href="{{ route('user.paket') }}" class="{{ request()->routeIs('user.paket') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Paket</a>
                <a href="{{ route('user.cek-jadwal') }}" class="{{ request()->routeIs('user.cek-jadwal') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Cek Jadwal</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="{{ route('katalog') }}" class="text-slate-500 hover:text-navy-800 transition p-2" aria-label="Cari layanan">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </a>
                <a href="{{ route('auth.masuk') }}" class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition shadow-sm">Masuk</a>
            </div>
        </div>
    </header>
    @yield('content')
    <script>lucide.createIcons();</script>
</body>
</html>
