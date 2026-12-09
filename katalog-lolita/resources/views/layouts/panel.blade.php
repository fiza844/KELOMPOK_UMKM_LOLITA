<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Admin — Butik Lolita Ende')</title>
    <!-- Tailwind CSS / Alpine.js CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-stone-100 text-stone-800 antialiased" x-data="{ sidebarOpen: false }">

@php
    $user = auth()->user();
    $isOwner = $user && ($user->role === 'owner' || (method_exists($user, 'isOwner') && $user->isOwner()));
@endphp

<div class="min-h-screen flex">
    <!-- Backdrop Mobile -->
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
         class="fixed inset-0 z-30 bg-black/50 transition-opacity lg:hidden"></div>

    <!-- SIDEBAR -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full'"
           class="fixed inset-y-0 left-0 z-40 w-64 bg-[#5e1920] text-white flex flex-col justify-between transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-auto">
           
        <!-- Header Sidebar -->
        <div class="p-6 border-b border-rose-900/60">
            <span class="text-[10px] font-bold tracking-widest uppercase text-amber-300/80 block">Sistem Manajemen</span>
            <h1 class="font-serif text-xl font-bold tracking-wide text-white mt-0.5">Butik Lolita Ende</h1>
        </div>

        <!-- Menu Navigasi Sidebar -->
        <nav class="flex-1 px-4 py-6 space-y-6 overflow-y-auto text-xs">
            
            <!-- Utama -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-white/40 block mb-2">Utama</span>
                <a href="{{ route('panel.dashboard') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.dashboard') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>📊</span> Dashboard Ringkasan
                </a>
            </div>

            <!-- Manajemen Busana -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-white/40 block mb-2">Manajemen Busana</span>
                <a href="{{ route('panel.products.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.products.*') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>👗</span> Katalog Busana
                </a>
                <a href="{{ route('panel.products.availability') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.products.availability') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>🟢</span> Status Ketersediaan
                </a>
                <a href="{{ route('panel.categories.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.categories.*') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>🏷️</span> Kategori Busana
                </a>
            </div>

            <!-- Manajemen Penyewaan -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-white/40 block mb-2">Manajemen Penyewaan</span>
                <a href="{{ route('panel.rentals.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.rentals.index') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>📝</span> Penyewaan
                </a>
                <a href="{{ route('panel.rentals.history') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.rentals.history') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>📜</span> Riwayat Penyewaan
                </a>
                <a href="{{ route('panel.rentals.returns') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.rentals.returns') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>🔄</span> Status Pengembalian
                </a>
            </div>

            @if($isOwner)
            <!-- Laporan Khusus Owner -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-white/40 block mb-2">Keuangan & Analisis</span>
                <a href="{{ route('panel.reports.index') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.reports.*') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>📈</span> Laporan Butik
                </a>
            </div>
            @endif

            <!-- Pengaturan & Publik -->
            <div class="space-y-1">
                <span class="px-3 text-[10px] font-bold uppercase tracking-widest text-white/40 block mb-2">Pengaturan & Publik</span>
                <a href="{{ route('panel.settings.profile') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.settings.profile') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>👤</span> Profil Pengguna
                </a>
                <a href="{{ route('panel.settings.account') }}" 
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('panel.settings.account') ? 'bg-white/15 font-bold text-white' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                    <span>⚙️</span> Pengaturan Akun
                </a>
                
                <!-- TOMBOL MENU UTAMA PELANGGAN (DI LUAR PANEL) -->
                <a href="{{ url('/') }}" target="_blank"
                   class="flex items-center gap-3 px-3 py-2.5 rounded-xl text-amber-200 hover:bg-white/10 transition">
                    <span>🌐</span> Lihat Katalog Publik ↗
                </a>
            </div>

        </nav>

        <!-- Footer Logout -->
        <div class="p-4 bg-[#471015] border-t border-rose-900/60">
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-red-950/70 hover:bg-red-900 text-white font-bold transition text-xs shadow-sm cursor-pointer">
                    <span>🚪</span> Keluar / Logout
                </button>
            </form>
        </div>
    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0">
        
        <!-- Topbar -->
        <header class="bg-white border-b border-stone-200 px-6 py-4 flex items-center justify-between shadow-xs">
            <div class="flex items-center gap-4">
                <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden text-stone-600 hover:text-stone-900 focus:outline-none">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <div>
                    <h2 class="font-serif text-lg font-bold text-[#5e1920]">@yield('page_title', 'Dashboard')</h2>
                    <p class="text-[11px] text-stone-500">Sistem Informasi Manajemen & Katalog Busana Butik Lolita Ende</p>
                </div>
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <span class="block text-xs font-bold text-stone-800">{{ $user->name ?? 'Staff Butik Lolita' }}</span>
                    <span class="inline-block px-2 py-0.5 bg-amber-100 text-amber-800 text-[9px] font-bold rounded-full uppercase">Staff Operasional</span>
                </div>
                <div class="w-10 h-10 rounded-full bg-[#5e1920] text-white flex items-center justify-center font-bold text-sm shadow-sm">
                    {{ strtoupper(substr($user->name ?? 'S', 0, 1)) }}
                </div>
            </div>
        </header>

        <!-- Konten Utama Halaman -->
        <main class="flex-1 p-6 sm:p-8 bg-stone-100/50">
            @yield('content')
        </main>
    </div>
</div>

</body>
</html>