<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Panel Manajemen') — Butik Lolita Ende</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#FBF8F3] text-[#231F20] antialiased">

    @php
        $currentUser = auth()->user();
        $role = strtolower(trim((string) ($currentUser->role ?? '')));
        $isAuthenticated = auth()->check();
        $isOwner = $isAuthenticated && ($role === 'owner' || (method_exists($currentUser, 'isOwner') && $currentUser->isOwner()));
        $isStaff = $isAuthenticated && ($role === 'staff' || (method_exists($currentUser, 'isStaff') && $currentUser->isStaff()));

        $staffUrl = \Illuminate\Support\Facades\Route::has('panel.staff.index')
            ? route('panel.staff.index')
            : url('/panel/staff');
        $isStaffActive = request()->routeIs('panel.staff.*') || request()->is('panel/staff*');
    @endphp

    <div class="min-h-screen flex flex-col lg:flex-row">

        <!-- Overlay Mobile -->
        <div id="sidebarOverlay"
             onclick="toggleSidebar(false)"
             class="fixed inset-0 bg-stone-950/50 z-30 hidden lg:hidden"></div>

        <!-- =================================================================== -->
        <!-- SIDEBAR KIRI (TEMA MARUN BUTIK LOLITA ENDE)                        -->
        <!-- =================================================================== -->
        <aside id="panelSidebar"
               class="fixed lg:static inset-y-0 left-0 z-40 w-64 bg-[#6B1D24] text-[#FBF8F3] flex flex-col shrink-0 shadow-xl transform -translate-x-full lg:translate-x-0 transition-transform duration-200 ease-out">

            <!-- Brand Header -->
            <div class="px-6 py-6 border-b border-white/10 flex items-center justify-between gap-2">
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-[#F3D5A5]/80">
                        Sistem Manajemen
                    </span>
                    <span class="font-serif text-2xl font-bold tracking-wide text-white mt-0.5 block">
                        Butik Lolita Ende
                    </span>
                </div>
                <button type="button"
                        onclick="toggleSidebar(false)"
                        aria-label="Tutup menu navigasi"
                        class="lg:hidden w-8 h-8 rounded-lg bg-white/10 hover:bg-white/20 text-white flex items-center justify-center text-lg font-bold cursor-pointer">
                    &times;
                </button>
            </div>

            <!-- Navigasi Menu -->
            <nav class="flex-1 px-4 py-6 space-y-6 text-xs overflow-y-auto">

                <!-- UTAMA -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#F3D5A5]/60">
                        Utama
                    </div>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.dashboard') ? route('panel.dashboard') : url('/panel/dashboard') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.dashboard') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>📊</span>
                        <span>Dashboard Ringkasan</span>
                    </a>
                </div>

                <!-- MANAJEMEN PRODUK -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#F3D5A5]/60">
                        Manajemen Produk
                    </div>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.products.index') ? route('panel.products.index') : url('/panel/products') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.products.index', 'panel.products.create', 'panel.products.edit', 'panel.products.show') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>🛍️</span>
                        <span>Katalog Produk</span>
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.products.availability') ? route('panel.products.availability') : url('/panel/products/availability') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.products.availability*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>🟢</span>
                        <span>Status Ketersediaan</span>
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.categories.index') ? route('panel.categories.index') : url('/panel/categories') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.categories.*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>🏷️</span>
                        <span>Kategori Produk</span>
                    </a>
                </div>

                <!-- MANAJEMEN PENYEWAAN -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#F3D5A5]/60">
                        Manajemen Penyewaan
                    </div>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.rentals.index') ? route('panel.rentals.index') : url('/panel/rentals') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.rentals.index') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>📄</span>
                        <span>Penyewaan</span>
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.rentals.history') ? route('panel.rentals.history') : url('/panel/rentals-history') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.rentals.history') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>📜</span>
                        <span>Riwayat Penyewaan</span>
                    </a>
                    <a href="{{ \Illuminate\Support\Facades\Route::has('panel.rentals.returns') ? route('panel.rentals.returns') : url('/panel/rentals-returns') }}"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.rentals.returns') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                        <span>📦</span>
                        <span>Status Pengembalian</span>
                    </a>
                </div>

                <!-- KEUANGAN & ANALISIS (Disembunyikan untuk Staff) -->
                @unless($isStaff)
                    <div class="space-y-1">
                        <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#F3D5A5]/60">
                            Keuangan & Analisis
                        </div>
                        <a href="{{ \Illuminate\Support\Facades\Route::has('panel.reports.index') ? route('panel.reports.index') : url('/panel/reports') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.reports.*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                            <span>📈</span>
                            <span>Laporan Butik</span>
                        </a>
                    </div>
                @endunless

                <!-- PENGATURAN & PUBLIK -->
                <div class="space-y-1">
                    <div class="px-3 pb-1 text-[10px] font-bold uppercase tracking-widest text-[#F3D5A5]/60">
                        Pengaturan & Publik
                    </div>

                    @if(\Illuminate\Support\Facades\Route::has('panel.settings.profile'))
                        <a href="{{ route('panel.settings.profile') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.settings.profile*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                            <span>👤</span>
                            <span>Profil Pengguna</span>
                        </a>
                    @elseif(\Illuminate\Support\Facades\Route::has('panel.profile.index'))
                        <a href="{{ route('panel.profile.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.profile.*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                            <span>👤</span>
                            <span>Profil Pengguna</span>
                        </a>
                    @endif

                    @if(\Illuminate\Support\Facades\Route::has('panel.settings.account'))
                        <a href="{{ route('panel.settings.account') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.settings.account*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                            <span>⚙️</span>
                            <span>Pengaturan Akun</span>
                        </a>
                    @elseif(\Illuminate\Support\Facades\Route::has('panel.account.index'))
                        <a href="{{ route('panel.account.index') }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition {{ request()->routeIs('panel.account.*') ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                            <span>⚙️</span>
                            <span>Pengaturan Akun</span>
                        </a>
                    @endif

                    @if($isOwner)
                        <a href="{{ $staffUrl }}"
                           class="flex items-center gap-3 px-4 py-2.5 rounded-xl text-xs font-semibold transition {{ $isStaffActive ? 'bg-white/15 text-white shadow-sm' : 'text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white' }}">
                            <span>👥</span>
                            <span>Kelola Akun Staff</span>
                        </a>
                    @endif

                    <a href="{{ \Illuminate\Support\Facades\Route::has('catalog.index') ? route('catalog.index') : url('/') }}"
                       target="_blank"
                       rel="noopener noreferrer"
                       class="flex items-center gap-3 px-4 py-2.5 rounded-xl font-semibold transition text-[#F3D5A5]/85 hover:bg-white/10 hover:text-white">
                        <span>🌐</span>
                        <span>Lihat Katalog Publik ↗</span>
                    </a>
                </div>

            </nav>

            <!-- Footer Sidebar / Logout -->
            @auth
                <div class="p-4 border-t border-white/10">
                    <form action="{{ \Illuminate\Support\Facades\Route::has('logout') ? route('logout') : url('/logout') }}" method="POST">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center justify-center gap-2 px-4 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-xs font-bold text-white transition cursor-pointer">
                            <span>🚪</span>
                            <span>Keluar</span>
                        </button>
                    </form>
                </div>
            @endauth

        </aside>

        <!-- =================================================================== -->
        <!-- KONTEN UTAMA KANAN                                                  -->
        <!-- =================================================================== -->
        <div class="flex-1 flex flex-col min-w-0">

            <!-- Topbar -->
            <header class="bg-white border-b border-[#E8DEC8] px-6 py-4 flex items-center justify-between gap-4">
                <div class="flex items-center gap-3 min-w-0">
                    <button type="button"
                            onclick="toggleSidebar(true)"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden w-10 h-10 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-[#6B1D24] flex items-center justify-center font-bold shrink-0 cursor-pointer">
                        ☰
                    </button>
                    <div class="min-w-0">
                        <h2 class="font-serif text-xl sm:text-2xl font-bold text-[#231F20] truncate">
                            @yield('page_title', 'Dashboard Ringkas Butik')
                        </h2>
                        <p class="text-[11px] text-stone-500 truncate">
                            Sistem Informasi Manajemen & Katalog Produk Butik Lolita Ende
                        </p>
                    </div>
                </div>

                @auth
                    <div class="flex items-center gap-3 shrink-0">
                        <div class="text-right">
                            <div class="text-xs font-bold text-[#231F20]">{{ $currentUser->name }}</div>
                            <span class="inline-block px-2 py-0.5 text-[10px] font-bold uppercase rounded-full bg-[#F3D5A5]/50 text-[#6B1D24]">
                                {{ $isOwner ? 'OWNER BUTIK' : 'STAFF OPERASIONAL' }}
                            </span>
                        </div>
                        <div class="w-9 h-9 rounded-full bg-[#6B1D24] text-white font-bold text-xs flex items-center justify-center">
                            {{ strtoupper(substr((string) ($currentUser->name ?? 'U'), 0, 1)) }}
                        </div>
                    </div>
                @endauth
            </header>

            <!-- Isi Halaman -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>

        </div>

    </div>

    <script>
        function toggleSidebar(open) {
            const sidebar = document.getElementById('panelSidebar');
            const overlay = document.getElementById('sidebarOverlay');
            if (!sidebar || !overlay) return;

            if (open) {
                sidebar.classList.remove('-translate-x-full');
                overlay.classList.remove('hidden');
            } else {
                sidebar.classList.add('-translate-x-full');
                overlay.classList.add('hidden');
            }
        }
    </script>

</body>
</html>