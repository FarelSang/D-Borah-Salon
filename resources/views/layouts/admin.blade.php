<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Admin D'Borah Salon & Wedding")</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script src="https://unpkg.com/lucide@latest"></script>
</head>

<body class="bg-[#f0f4f9] text-slate-800 font-sans antialiased h-screen overflow-hidden flex">
    <aside class="w-64 bg-navy-900 text-white flex flex-col shrink-0 h-screen sticky top-0">
        <div class="p-6 border-b border-navy-800/80 flex items-center gap-3">
            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white">
                <i class="w-5 h-5" data-lucide="user-cog"></i>
            </div>
            <div>
                <h2 class="font-serif font-bold text-base leading-tight">D'Borah</h2>
                <span class="text-xs text-blue-200">Admin</span>
            </div>
        </div>

        <nav class="flex-1 px-4 py-6 space-y-1.5 text-xs font-semibold">
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.dashboard') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.dashboard') }}">
                <i class="w-4 h-4" data-lucide="layout-dashboard"></i> Dashboard
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.reservasi.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.reservasi.index') }}">
                <i class="w-4 h-4" data-lucide="calendar"></i> Reservasi
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.kategori.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.kategori.index') }}">
                <i class="w-4 h-4" data-lucide="tag"></i> Kategori
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.layanan.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.layanan.index') }}">
                <i class="w-4 h-4" data-lucide="sparkles"></i> Layanan
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.busana.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.busana.index') }}">
                <i class="w-4 h-4" data-lucide="shirt"></i> Busana
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.jadwal.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.jadwal.index') }}">
                <i class="w-4 h-4" data-lucide="calendar-days"></i> Jadwal
            </a>
            <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.pembayaran.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.pembayaran.index') }}">
                <i class="w-4 h-4" data-lucide="credit-card"></i> Pembayaran
            </a>
            {{-- <a class="flex items-center gap-3 px-4 py-3 rounded-xl transition {{ request()->routeIs('admin.laporan.index') ? 'bg-blue-600 text-white shadow-sm' : 'text-blue-100/80 hover:bg-white/10 hover:text-white' }}"
                href="{{ route('admin.laporan.index') }}">
                <i class="w-4 h-4" data-lucide="bar-chart-3"></i> Laporan
            </a> --}}
        </nav>

        <div class="p-4 border-t border-navy-800">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit"
                    class="flex items-center gap-3 px-4 py-3 rounded-xl text-rose-300 hover:bg-white/10 transition text-xs font-semibold">
                    <i class="w-4 h-4" data-lucide="log-out"></i> Keluar
                </button>
            </form>
        </div>
    </aside>

    <div class="flex-1 min-w-0 h-screen overflow-y-auto">
        <header
            class="bg-white border-b border-slate-200/80 h-16 px-6 flex items-center justify-between sticky top-0 z-40">
            <div>
                <h1 class="text-base font-bold text-slate-800">
                    @yield('admin_title', 'Dashboard')
                </h1>
                <p class="text-xs text-slate-400">
                    @yield('admin_description', 'Panel Admin D’Borah Salon & Wedding')
                </p>
            </div>

            <div class="flex items-center gap-4">
                <button class="relative p-2 text-slate-500 hover:text-navy-900 transition">
                    <i class="w-5 h-5" data-lucide="bell"></i>
                    <span class="absolute top-1.5 right-1.5 w-2 h-2 bg-rose-500 rounded-full"></span>
                </button>

                <a class="flex items-center gap-2.5 pl-3 border-l border-slate-200" href="{{ route('admin.profil') }}">
                    <div
                        class="w-8 h-8 rounded-full bg-navy-900 text-white flex items-center justify-center font-bold text-xs">
                        A
                    </div>
                    <span class="text-xs font-semibold text-slate-800">Admin</span>
                    <i class="w-3.5 h-3.5 text-slate-400" data-lucide="chevron-down"></i>
                </a>
            </div>
        </header>

        @yield('admin_content')
    </div>

    <script>
        lucide.createIcons();
    </script>
</body>

</html>
