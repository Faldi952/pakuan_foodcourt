
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Lelang')</title>

    <link rel="icon" href="{{ asset('images/Logo FC.png') }}">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Alpine.js untuk kontrol Menu HP --}}
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; background-color: #f8fafc; color: #334155; }
        .glass-nav { background: rgba(255, 255, 255, 0.9); backdrop-filter: blur(12px); border-bottom: 1px solid #e2e8f0; }
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 min-h-screen flex flex-col" x-data="{ mobileMenuOpen: false }">

    {{-- NAVBAR --}}
    <nav class="glass-nav sticky top-0 z-[100]">
        <div class="max-w-7xl mx-auto px-6 h-20 flex items-center justify-between">

            {{-- LOGO --}}
            <a href="{{ route('public.lelang.index') }}" class="flex items-center gap-3 group">
                <div class="w-10 h-10 transition-transform group-hover:scale-110">
                    <img src="{{ asset('images/Logo FC.png') }}" alt="Logo" class="w-full h-full object-contain">
                </div>
                <div>
                    <h1 class="text-lg font-bold text-slate-900 tracking-tight leading-none">Asset<span class="text-indigo-600 italic">Lelang</span></h1>
                    <p class="text-[9px] uppercase font-black text-slate-400 tracking-[0.2em] mt-1">Pakuan Food Court</p>
                </div>
            </a>

            {{-- MENU DESKTOP (PC / LCD) --}}
            <div class="hidden md:flex items-center gap-8">
                <a href="{{ route('public.lelang.index') }}" class="text-[10px] font-black {{ Request::is('lelang') ? 'text-indigo-600' : 'text-slate-500' }} uppercase tracking-widest transition-colors">Katalog</a>

                <a href="{{ route('public.lelang.activity') }}" class="text-[10px] font-black {{ Request::is('lelang/activity') ? 'text-indigo-600' : 'text-slate-500' }} uppercase tracking-widest transition-colors">
                    Aktivitas Penawaran
                </a>

                <span class="text-[10px] font-black text-emerald-500 bg-emerald-50 px-3 py-1.5 rounded-full uppercase tracking-widest border border-emerald-100 flex items-center gap-2">
                    <span class="w-2 h-2 bg-emerald-500 rounded-full animate-pulse"></span>
                    Live
                </span>
            </div>

            {{-- TOMBOL HAMBURGER (Hanya Muncul di HP) --}}
            <div class="md:hidden">
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="p-2 text-slate-600 focus:outline-none">
                    <svg x-show="!mobileMenuOpen" class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg x-show="mobileMenuOpen" x-cloak class="w-7 h-7" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>

        {{-- MENU MOBILE (Overlay saat Hamburger diklik) --}}
        <div x-show="mobileMenuOpen"
             x-cloak
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0 -translate-y-4"
             x-transition:enter-end="opacity-100 translate-y-0"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100 translate-y-0"
             x-transition:leave-end="opacity-0 -translate-y-4"
             class="absolute top-20 left-0 w-full bg-white border-b border-slate-200 shadow-xl md:hidden z-[90]">

            <div class="flex flex-col p-6 gap-4">
                <a href="{{ route('public.lelang.index') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center justify-between p-4 rounded-2xl {{ Request::is('lelang') ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-50 text-slate-600' }}">
                    <span class="text-xs font-black uppercase tracking-widest">Katalog Aset</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>

                <a href="{{ route('public.lelang.activity') }}"
                   @click="mobileMenuOpen = false"
                   class="flex items-center justify-between p-4 rounded-2xl {{ Request::is('lelang/activity') ? 'bg-indigo-50 text-indigo-600' : 'bg-slate-50 text-slate-600' }}">
                    <span class="text-xs font-black uppercase tracking-widest">Aktivitas Penawaran</span>
                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-width="2.5" d="M9 5l7 7-7 7"/></svg>
                </a>

                <div class="pt-4 border-t border-slate-100 flex items-center justify-center">
                    <span class="text-[9px] font-black text-emerald-500 uppercase tracking-[0.2em] flex items-center gap-2">
                        <span class="w-2 h-2 bg-emerald-500 rounded-full"></span>
                        Sistem Lelang Sedang Berjalan
                    </span>
                </div>
            </div>
        </div>
    </nav>

    {{-- KONTEN UTAMA --}}
    <main class="flex-1">
        @yield('content')
    </main>

    {{-- FOOTER --}}
    <footer class="bg-white border-t border-slate-100 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <img src="{{ asset('images/Logo FC.png') }}" alt="Logo" class="w-10 h-10 mx-auto mb-4 opacity-50 grayscale">
            <p class="text-[10px] font-bold text-slate-400 uppercase tracking-[0.4em] mb-2">&copy; {{ date('Y') }} Pakuan Food Court</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
