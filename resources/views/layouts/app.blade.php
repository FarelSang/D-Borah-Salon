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
            <a href="{{ route('home') }}" class="flex items-center gap-3 group">
                <div
                    class="w-10 h-10 rounded-full border border-navy-800 flex items-center justify-center text-navy-900 group-hover:bg-navy-50 transition">
                    <i data-lucide="sparkles" class="w-5 h-5 text-navy-800"></i>
                </div>
                <div>
                    <h1 class="text-xl font-bold tracking-tight text-navy-900 font-serif leading-none">D'Borah</h1>
                    <span class="text-xs text-slate-500 tracking-wider">Salon & Wedding</span>
                </div>
            </a>
            <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-slate-600">
                <a href="{{ route('home') }}"
                    class="{{ request()->routeIs('home') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Beranda</a>
                <a href="{{ route('layanan.index') }}"
                    class="{{ request()->routeIs('layanan.index') || request()->routeIs('user.detail-*') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Layanan</a>
                <a href="{{ route('cek-jadwal') }}"
                    class="{{ request()->routeIs('cek-jadwal.index') ? 'text-navy-800 font-bold border-b-2 border-navy-800' : 'hover:text-navy-800' }} pb-1 transition">Cek
                    Jadwal</a>
            </nav>
            <div class="flex items-center gap-4">
                <a href="{{ route('layanan.index') }}" class="text-slate-500 hover:text-navy-800 transition p-2"
                    aria-label="Cari layanan">
                    <i data-lucide="search" class="w-5 h-5"></i>
                </a>

                @guest
                    <a href="{{ route('login') }}"
                        class="inline-flex items-center justify-center px-6 py-2.5 rounded-xl bg-navy-900 text-white text-sm font-semibold hover:bg-navy-800 transition shadow-sm">
                        Masuk
                    </a>
                @endguest

                @auth
                    <div class="relative" id="userDropdown">
                        <button type="button" id="userDropdownButton"
                            class="flex items-center gap-2 px-4 py-2 rounded-xl border border-slate-200 bg-white hover:bg-slate-50 transition">
                            <div class="w-8 h-8 rounded-full bg-blue-100 text-navy-900 flex items-center justify-center">
                                <i data-lucide="user" class="w-4 h-4"></i>
                            </div>

                            <span class="text-sm font-semibold text-slate-700 max-w-[120px] truncate">
                                {{ Auth::user()->nama ?? Auth::user()->name }}
                            </span>

                            <i data-lucide="chevron-down" class="w-4 h-4 text-slate-500"></i>
                        </button>

                        <div id="userDropdownMenu"
                            class="hidden absolute right-0 mt-2 w-52 bg-white rounded-xl border border-slate-200 shadow-xl overflow-hidden z-50">

                            <div class="px-4 py-3 border-b border-slate-100">
                                <p class="text-sm font-semibold text-slate-800">
                                    {{ Auth::user()->nama ?? Auth::user()->name }}
                                </p>
                                <p class="text-xs text-slate-500 truncate">
                                    {{ Auth::user()->email }}
                                </p>
                            </div>

                            <a href="{{ route('user.profil-saya') }}"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 transition">
                                <i data-lucide="user-round" class="w-4 h-4"></i>
                                Profil Saya
                            </a>

                            <a href="{{ route('history-reservasi') }}"
                                class="flex items-center gap-3 px-4 py-3 text-sm text-slate-700 hover:bg-slate-50 transition">
                                <i data-lucide="history" class="w-4 h-4"></i>
                                History Reservasi
                            </a>

                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit"
                                    class="w-full flex items-center gap-3 px-4 py-3 text-sm text-red-600 hover:bg-red-50 transition">
                                    <i data-lucide="log-out" class="w-4 h-4"></i>
                                    Keluar
                                </button>
                            </form>
                        </div>
                    </div>
                @endauth
            </div>
        </div>
    </header>
    @yield('content')

    <script>
        lucide.createIcons();

        const dropdownButton = document.getElementById('userDropdownButton');
        const dropdownMenu = document.getElementById('userDropdownMenu');

        if (dropdownButton && dropdownMenu) {
            dropdownButton.addEventListener('click', function(e) {
                e.stopPropagation();
                dropdownMenu.classList.toggle('hidden');
            });

            document.addEventListener('click', function(e) {
                if (!dropdownButton.contains(e.target) && !dropdownMenu.contains(e.target)) {
                    dropdownMenu.classList.add('hidden');
                }
            });
        }
    </script>
    <script>
        lucide.createIcons();
    </script>
</body>

</html>
