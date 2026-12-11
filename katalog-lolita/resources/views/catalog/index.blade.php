<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Toko Lolita Wedding Gown & Kebaya Ende — Sejak 1996</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        section, main { scroll-margin-top: 90px; }
    </style>
</head>
<body class="bg-[#FBF8F3] text-[#231F20] antialiased selection:bg-[#6B1D24] selection:text-white">

    @php
        $cartSession = session()->get('lolita_cart', []);
        $cartTotalQty = collect($cartSession)->sum('qty');
        $cartSubtotalAll = collect($cartSession)->sum('subtotal');
        $allCategories = $categories ?? collect();

        $loginUrl = \Illuminate\Support\Facades\Route::has('login')
            ? route('login')
            : url('/login');
        $dashboardUrl = \Illuminate\Support\Facades\Route::has('panel.dashboard')
            ? route('panel.dashboard')
            : url('/panel/dashboard');
        $cartUrl = \Illuminate\Support\Facades\Route::has('cart.index')
            ? route('cart.index')
            : url('/keranjang');
    @endphp

    <!-- ========================================================================= -->
    <!-- 1. NAVBAR PUBLIK -->
    <!-- ========================================================================= -->
    <header class="bg-white/95 backdrop-blur-md border-b border-[#E8DEC8] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-4 flex justify-between items-center gap-3 sm:gap-4">
            <a href="{{ route('catalog.index') }}" class="flex flex-col min-w-0">
                <span class="font-serif text-xl sm:text-2xl font-bold tracking-wider text-[#6B1D24] truncate">LOLITA ENDE</span>
                <span class="text-[10px] font-semibold tracking-widest text-stone-500 uppercase truncate">Wedding Gown & Kebaya</span>
            </a>

            <nav class="hidden lg:flex items-center space-x-8 text-sm font-semibold text-stone-700">
                <a href="#beranda" class="hover:text-[#6B1D24] transition">Beranda & Sejarah</a>
                <a href="#koleksi" class="hover:text-[#6B1D24] transition">Koleksi Butik</a>
                <a href="#penyewaan" class="hover:text-[#6B1D24] transition">Form Penyewaan</a>
                <a href="#kunjungi-toko" class="hover:text-[#6B1D24] transition">Kunjungi Toko</a>
            </nav>

            <!-- Tombol Keranjang (Kiri) + Tombol Login / Masuk Panel (Kanan) -->
            <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                <a href="{{ $cartUrl }}"
                   title="Buka Keranjang Belanja"
                   aria-label="Keranjang Belanja"
                   class="relative inline-flex items-center gap-2 bg-[#FBF8F3] hover:bg-[#F3E5D0] text-[#6B1D24] px-3 sm:px-4 py-2.5 rounded-2xl text-xs font-bold transition border border-[#DEC9AC] shadow-sm">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span class="hidden sm:inline">Keranjang</span>
                    <span class="inline-flex items-center justify-center min-w-[20px] h-5 px-1.5 rounded-full bg-[#6B1D24] text-[#FBF8F3] text-[10px] font-bold">
                        {{ $cartTotalQty }}
                    </span>
                </a>

                @auth
                    <a href="{{ $dashboardUrl }}"
                       class="inline-flex items-center gap-1.5 bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-4 sm:px-5 py-2.5 rounded-2xl text-xs font-bold transition shadow-md border border-[#52151B] shrink-0">
                        <span>📊</span>
                        <span>Buka Panel</span>
                    </a>
                @else
                    <a href="{{ $loginUrl }}"
                       class="inline-flex items-center gap-1.5 bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-4 sm:px-5 py-2.5 rounded-2xl text-xs font-bold transition shadow-md border border-[#52151B] shrink-0">
                        <span>🔑</span>
                        <span>Login</span>
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <!-- Notifikasi Sukses / Error Global -->
    @if(session('success') || session('error') || $errors->any())
        <div class="max-w-7xl mx-auto px-6 pt-6 space-y-2">
            @if(session('success'))
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold flex flex-wrap items-center justify-between gap-3 shadow-sm">
                    <span>✅ {{ session('success') }}</span>
                    <div class="flex flex-wrap items-center gap-3">
                        @if($cartTotalQty > 0)
                            <a href="{{ $cartUrl }}" class="underline font-bold text-[#6B1D24]">
                                Lihat Keranjang ({{ $cartTotalQty }} item) &rarr;
                            </a>
                        @endif
                        <a href="https://wa.me/6281234567890?text={{ urlencode('Halo Admin Toko Lolita Ende, ' . session('success')) }}"
                           target="_blank" rel="noopener noreferrer"
                           class="px-3.5 py-1.5 rounded-xl bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold transition">
                            💬 Konfirmasi WhatsApp
                        </a>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold shadow-sm">
                    ⚠️ {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-medium shadow-sm space-y-1">
                    @foreach($errors->all() as $err)
                        <div>• {{ $err }}</div>
                    @endforeach
                </div>
            @endif
        </div>
    @endif

    <!-- ========================================================================= -->
    <!-- 2. BERANDA & SEJARAH 1996 (DENGAN SLIDER GAMBAR OTOMATIS) -->
    <!-- ========================================================================= -->
    <section id="beranda" class="max-w-7xl mx-auto px-6 pt-12 pb-16">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">

            <div class="lg:col-span-7 space-y-6">
                <div class="inline-flex items-center space-x-2 bg-[#F3E5D0] text-[#6B1D24] text-xs font-bold px-4 py-1.5 rounded-full border border-[#E3CCA9]">
                    <span>🏛️ Berdiri Sejak Tahun 1996</span>
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl lg:text-5xl font-bold text-[#6B1D24] leading-tight">
                    Toko Lolita Wedding Gown & Kebaya Ende
                </h1>

                <p class="text-sm text-stone-600 leading-relaxed text-justify">
                    Berdiri sejak tahun <strong>1996</strong> di Kabupaten Ende, Nusa Tenggara Timur, <strong>Toko Lolita</strong> menyediakan berbagai koleksi busana resmi, pakaian adat, kain tenun, set couple Baju Ende, hingga gaun dan jas pengantin terbaik dengan pelayanan profesional.
                </p>

                <!-- Tombol Sosial Media & Kontak Sesuai Tema -->
                <div class="pt-2 space-y-2.5">
                    <span class="block text-[11px] font-bold uppercase tracking-wider text-stone-500">Ikuti & Hubungi Kami:</span>
                    <div class="flex flex-wrap items-center gap-3">
                        <a href="https://www.instagram.com/dwioctaviani84.do/?hl=en" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-white border border-[#DEC9AC] hover:bg-[#6B1D24] hover:border-[#6B1D24] hover:text-white text-[#6B1D24] text-xs font-bold transition shadow-sm">Instagram</a>
                        <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-white border border-[#DEC9AC] hover:bg-[#6B1D24] hover:border-[#6B1D24] hover:text-white text-[#6B1D24] text-xs font-bold transition shadow-sm">Facebook</a>
                        <a href="https://www.tiktok.com/@lolita.wedding" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-white border border-[#DEC9AC] hover:bg-[#231F20] hover:border-[#231F20] hover:text-white text-[#231F20] text-xs font-bold transition shadow-sm">TikTok</a>
                        <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer" class="px-4 py-2.5 rounded-xl bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] text-xs font-bold transition shadow-sm">💬 WhatsApp Admin</a>
                    </div>
                </div>
            </div>

            <!-- Samping Kanan: Banner / Foto Toko Geser Otomatis -->
            @php
                $heroSlides = [
                    [
                        'src' => 'https://images.unsplash.com/photo-1595777457583-95e059d581b8?auto=format&fit=crop&w=800&q=80',
                        'tag' => 'Butik Resmi Kabupaten Ende',
                        'title' => 'Koleksi Busana & Tenun Eksklusif',
                    ],
                    [
                        'src' => 'https://images.unsplash.com/photo-1519741497674-611481863552?auto=format&fit=crop&w=800&q=80',
                        'tag' => 'Gaun & Jas Pengantin',
                        'title' => 'Tampil Anggun di Hari Istimewa',
                    ],
                    [
                        'src' => 'https://images.unsplash.com/photo-1610030469983-98e550d6193c?auto=format&fit=crop&w=800&q=80',
                        'tag' => 'Kebaya & Baju Ende Modern',
                        'title' => 'Set Couple & Bordir Tenun Pilihan',
                    ],
                ];
            @endphp

            <div class="lg:col-span-5">
                <div id="heroCarousel"
                     onmouseenter="pauseHeroSlider()"
                     onmouseleave="resumeHeroSlider()"
                     class="relative rounded-3xl overflow-hidden shadow-2xl aspect-[4/5] bg-stone-200 border border-[#E8DEC8] group">

                    <div id="heroTrack" class="flex h-full w-full transition-transform duration-700 ease-in-out">
                        @foreach($heroSlides as $slide)
                            <div class="relative w-full h-full shrink-0">
                                <img src="{{ $slide['src'] }}" alt="{{ $slide['title'] }}" class="w-full h-full object-cover">
                                <div class="absolute inset-0 bg-gradient-to-t from-[#231F20]/80 via-transparent to-transparent flex flex-col justify-end p-6 pb-12 text-white">
                                    <span class="text-[10px] uppercase tracking-widest text-[#F3D5A5] font-bold">{{ $slide['tag'] }}</span>
                                    <p class="font-serif text-lg font-bold">{{ $slide['title'] }}</p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Tombol Geser Kiri & Kanan -->
                    <button type="button" onclick="prevHeroSlide()" aria-label="Gambar sebelumnya"
                            class="w-9 h-9 rounded-full bg-white/85 hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white font-bold flex items-center justify-center absolute left-3 top-1/2 -translate-y-1/2 shadow transition cursor-pointer">
                        &lsaquo;
                    </button>
                    <button type="button" onclick="nextHeroSlide()" aria-label="Gambar berikutnya"
                            class="w-9 h-9 rounded-full bg-white/85 hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white font-bold flex items-center justify-center absolute right-3 top-1/2 -translate-y-1/2 shadow transition cursor-pointer">
                        &rsaquo;
                    </button>

                    <!-- Indikator Slide (Dots) -->
                    <div class="absolute bottom-4 left-1/2 -translate-x-1/2 flex items-center gap-2 z-10">
                        @foreach($heroSlides as $index => $slide)
                            <button type="button"
                                    onclick="goToHeroSlide({{ $index }})"
                                    aria-label="Slide {{ $index + 1 }}"
                                    class="hero-dot h-2 rounded-full transition-all duration-300 cursor-pointer {{ $index === 0 ? 'w-6 bg-[#F3D5A5]' : 'w-2 bg-white/60 hover:bg-white' }}">
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>

        </div>
    </section>

    <!-- ========================================================================= -->
    <!-- 3. KOLEKSI BUTIK (ARAHKAN KE KATEGORI MASING-MASING + PAGINATION) -->
    <!-- ========================================================================= -->
    <main id="koleksi" class="max-w-7xl mx-auto px-6 py-10 space-y-6">

        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 border-b border-[#E8DEC8] pb-4">
            <div>
                <h2 class="font-serif text-3xl font-bold text-[#6B1D24]">Koleksi Butik</h2>
                <p class="text-xs text-stone-500 mt-1">Pilih beberapa koleksi ke keranjang lalu checkout sekaligus lewat WhatsApp, atau ajukan penyewaan langsung di bawah.</p>
            </div>

            <a href="{{ $cartUrl }}" class="inline-flex items-center gap-2 bg-white hover:bg-[#F3E5D0] text-[#6B1D24] border border-[#DEC9AC] px-4 py-2 rounded-xl text-xs font-bold transition shadow-sm">
                <span>🛒 Lihat Keranjang ({{ $cartTotalQty }})</span>
                @if($cartSubtotalAll > 0)
                    <span class="text-stone-600">• Rp {{ number_format($cartSubtotalAll, 0, ',', '.') }}</span>
                @endif
            </a>
        </div>

        @php
            $searchQuery = trim((string) request('q', ''));
            $explicitCategoryId = request('category');
            $isPaginator = $products instanceof \Illuminate\Contracts\Pagination\Paginator;
            $sourceProducts = $isPaginator ? $products->getCollection() : ($products ?? collect());

            $matchedProductsByKeyword = collect();
            $resolvedCategoryId = $explicitCategoryId;

            if ($searchQuery !== '') {
                $lowerQ = strtolower($searchQuery);

                $matchedProductsByKeyword = $sourceProducts->filter(function ($p) use ($lowerQ) {
                    $prodName = strtolower($p->nama_busana ?? '');
                    $descText = strtolower($p->deskripsi ?? '');
                    $catName = strtolower(optional($p->category)->nama_kategori ?? '');

                    return str_contains($prodName, $lowerQ)
                        || str_contains($descText, $lowerQ)
                        || str_contains($catName, $lowerQ);
                })->values();

                if (! $resolvedCategoryId) {
                    $matchedCategory = $allCategories->first(function ($c) use ($lowerQ) {
                        $catName = strtolower(trim((string) ($c->nama_kategori ?? '')));
                        return $catName !== '' && (str_contains($catName, $lowerQ) || str_contains($lowerQ, $catName));
                    });

                    if ($matchedCategory) {
                        $resolvedCategoryId = $matchedCategory->id;
                    } elseif ($matchedProductsByKeyword->isNotEmpty()) {
                        $resolvedCategoryId = $matchedProductsByKeyword->first()->category_id;
                    }
                }
            }
        @endphp

        <!-- Bar Pencarian Nama Busana / Kategori (Tema Lolita Ende) -->
        <div class="flex flex-wrap items-center gap-3">
            <form action="{{ route('catalog.index') }}#koleksi" method="GET"
                  class="flex items-center bg-white rounded-2xl border border-[#DEC9AC] overflow-hidden shadow-sm focus-within:border-[#6B1D24] w-full sm:w-96">
                <input type="text"
                       name="q"
                       value="{{ $searchQuery }}"
                       placeholder="Search nama busana atau kategori (cth: baju ende, kebaya)..."
                       aria-label="Cari nama busana atau kategori"
                       class="flex-1 min-w-0 px-4 py-2.5 bg-transparent text-xs sm:text-sm text-[#231F20] placeholder:text-stone-400 focus:outline-none">
                <button type="submit"
                        class="px-4 py-2.5 bg-[#FBF8F3] hover:bg-[#6B1D24] text-[#6B1D24] hover:text-[#FBF8F3] border-l border-[#DEC9AC] text-xs font-bold inline-flex items-center gap-1.5 transition shrink-0 cursor-pointer">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-3.5 h-3.5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.4">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 104.5 4.5a7.5 7.5 0 0012.15 12.15z" />
                    </svg>
                    <span>Cari</span>
                </button>
            </form>

            @if($searchQuery !== '' || $explicitCategoryId)
                <a href="{{ route('catalog.index') }}#koleksi"
                   class="px-4 py-2.5 rounded-2xl bg-[#F3E5D0] hover:bg-[#E7D2B3] text-[#6B1D24] border border-[#DEC9AC] text-xs font-bold transition">
                    &times; Tampilkan Semua
                </a>
            @endif
        </div>

        <!-- Baris Kategori dari Database (`categories`: id, nama_kategori) dengan Tombol Geser Kiri & Kanan -->
        <div class="flex items-center gap-2">
            <button type="button" onclick="scrollCategories(-260)" aria-label="Geser kategori ke kiri"
                    class="w-10 h-10 rounded-2xl bg-[#F3E5D0] hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white border border-[#DEC9AC] hover:border-[#6B1D24] font-bold flex items-center justify-center shrink-0 transition shadow-sm cursor-pointer">
                &lsaquo;
            </button>

            <div id="categorySlider" class="flex items-center gap-2 overflow-x-auto no-scrollbar py-1 scroll-smooth flex-1">
                <a href="{{ route('catalog.index') }}#koleksi"
                   class="px-5 py-2.5 rounded-2xl text-xs font-bold shrink-0 transition shadow-sm {{ !$resolvedCategoryId ? 'bg-[#6B1D24] text-[#FBF8F3] border border-[#6B1D24]' : 'bg-white text-[#6B1D24] border border-[#DEC9AC] hover:bg-[#F3E5D0]/60' }}">
                    ✨ Semua Kategori
                </a>

                @foreach($allCategories as $cat)
                    <a href="{{ route('catalog.index', ['category' => $cat->id]) }}#koleksi"
                       class="px-5 py-2.5 rounded-2xl text-xs font-bold shrink-0 transition shadow-sm {{ (string) $resolvedCategoryId === (string) $cat->id ? 'bg-[#6B1D24] text-[#FBF8F3] border border-[#6B1D24]' : 'bg-white text-[#6B1D24] border border-[#DEC9AC] hover:bg-[#F3E5D0]/60' }}">
                        {{ $cat->nama_kategori }}
                    </a>
                @endforeach
            </div>

            <button type="button" onclick="scrollCategories(260)" aria-label="Geser kategori ke kanan"
                    class="w-10 h-10 rounded-2xl bg-[#F3E5D0] hover:bg-[#6B1D24] text-[#6B1D24] hover:text-white border border-[#DEC9AC] hover:border-[#6B1D24] font-bold flex items-center justify-center shrink-0 transition shadow-sm cursor-pointer">
                &rsaquo;
            </button>
        </div>

        <!-- Penyaringan Kategori Masing-Masing & Pagination -->
        @php
            $perPage = 8;

            $filteredCollection = $sourceProducts->filter(function ($p) use ($resolvedCategoryId, $searchQuery, $matchedProductsByKeyword) {
                $inResolvedCategory = ! $resolvedCategoryId || (string) $p->category_id === (string) $resolvedCategoryId;

                if ($searchQuery === '') {
                    return $inResolvedCategory;
                }

                $lowerQ = strtolower($searchQuery);
                $prodName = strtolower($p->nama_busana ?? '');
                $descText = strtolower($p->deskripsi ?? '');
                $catName = strtolower(optional($p->category)->nama_kategori ?? '');

                $matchesKeyword = str_contains($prodName, $lowerQ)
                    || str_contains($descText, $lowerQ)
                    || str_contains($catName, $lowerQ);

                if ($resolvedCategoryId) {
                    if ($matchedProductsByKeyword->isNotEmpty()) {
                        return $inResolvedCategory && $matchesKeyword;
                    }
                    return $inResolvedCategory;
                }

                return $matchesKeyword;
            })->values();

            $totalFiltered = $filteredCollection->count();
            $currentPage = max(1, (int) request()->get('page', 1));
            $lastPage = max(1, (int) ceil($totalFiltered / $perPage));
            $currentPage = min($currentPage, $lastPage);
            $offset = ($currentPage - 1) * $perPage;
            $displayProducts = $filteredCollection->slice($offset, $perPage);
            $fromItem = $totalFiltered > 0 ? $offset + 1 : 0;
            $toItem = $totalFiltered > 0 ? min($offset + $perPage, $totalFiltered) : 0;
            $activeCategoryObj = $resolvedCategoryId
                ? $allCategories->first(fn($c) => (string) $c->id === (string) $resolvedCategoryId)
                : null;
        @endphp

        @if($totalFiltered > 0)
            <div class="flex flex-wrap items-center justify-between gap-2 text-xs text-stone-500 pt-1">
                <span>
                    @if($activeCategoryObj)
                        Kategori <strong class="text-[#6B1D24]">{{ $activeCategoryObj->nama_kategori }}</strong>
                        @if($searchQuery !== '')
                            (kata kunci <strong class="text-[#6B1D24]">"{{ $searchQuery }}"</strong>)
                        @endif
                        —
                    @elseif($searchQuery !== '')
                        Kata kunci <strong class="text-[#6B1D24]">"{{ $searchQuery }}"</strong> —
                    @endif
                    Menampilkan <strong class="text-[#231F20]">{{ $fromItem }}–{{ $toItem }}</strong> dari <strong class="text-[#231F20]">{{ $totalFiltered }}</strong> koleksi
                </span>
                @if($lastPage > 1)
                    <span>Halaman <strong class="text-[#231F20]">{{ $currentPage }}</strong> dari <strong class="text-[#231F20]">{{ $lastPage }}</strong></span>
                @endif
            </div>
        @endif

        @if($displayProducts->count() > 0)
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6 pt-2 items-start">
                @foreach($displayProducts as $product)
                    @php
                        $katName = strtolower(trim((string) (optional($product->category)->nama_kategori ?? '')));

                        $isBajuEnde = str_contains($katName, 'baju ende');
                        $isRentalCategory = str_contains($katName, 'pengantin') || str_contains($katName, 'sambut baru');

                        $rawFoto = $product->foto ?? $product->foto_produk ?? $product->gambar ?? null;
                        if (!$rawFoto) {
                            $imgSrc = 'https://placehold.co/600x800?text=Lolita+Ende';
                        } elseif (\Illuminate\Support\Str::startsWith($rawFoto, ['http://', 'https://'])) {
                            $imgSrc = $rawFoto;
                        } else {
                            $cleanPath = ltrim($rawFoto, '/');
                            $cleanPath = preg_replace('#^(storage/|public/)#', '', $cleanPath);

                            if (file_exists(public_path('storage/' . $cleanPath))) {
                                $imgSrc = asset('storage/' . $cleanPath);
                            } elseif (file_exists(public_path('storage/products/' . $cleanPath))) {
                                $imgSrc = asset('storage/products/' . $cleanPath);
                            } elseif (file_exists(public_path($cleanPath))) {
                                $imgSrc = asset($cleanPath);
                            } else {
                                $imgSrc = asset('storage/' . $cleanPath);
                            }
                        }

                        if ($isBajuEnde) {
                            $infoHargaModal = 'Set/Retail: Rp ' . ($product->harga_retail ?? '-')
                                . (!empty($product->harga_grosir) ? ' | Grosir Set: Rp ' . $product->harga_grosir : '')
                                . ' | Kemeja Retail: Rp ' . ($product->harga_retail_kemeja ?? '-')
                                . ' | Kemeja Grosir: Rp ' . ($product->harga_grosir_kemeja ?? '-');
                        } elseif ($isRentalCategory && !empty($product->harga_retail)) {
                            $infoHargaModal = 'Sewa: Rp ' . ($product->harga_sewa ?? '-')
                                . ' | Jual/Retail: Rp ' . $product->harga_retail
                                . (!empty($product->harga_grosir) ? ' | Grosir: Rp ' . $product->harga_grosir : '');
                        } elseif ($isRentalCategory) {
                            $infoHargaModal = 'Sewa: Rp ' . ($product->harga_sewa ?? '-');
                        } else {
                            $infoHargaModal = 'Retail: Rp ' . ($product->harga_retail ?? '-')
                                . (!empty($product->harga_grosir) ? ' | Grosir: Rp ' . $product->harga_grosir : '')
                                . (!empty($product->harga_sewa) ? ' | Sewa: Rp ' . $product->harga_sewa : '');
                        }

                        $priceOptions = [];
                        if (!empty($product->harga_retail)) {
                            $priceOptions[] = ['value' => 'retail', 'label' => 'Retail - Rp ' . $product->harga_retail];
                        }
                        if (!empty($product->harga_grosir)) {
                            $priceOptions[] = ['value' => 'grosir', 'label' => 'Grosir - Rp ' . $product->harga_grosir];
                        }
                        if (!empty($product->harga_sewa)) {
                            $priceOptions[] = ['value' => 'sewa', 'label' => 'Sewa - Rp ' . $product->harga_sewa];
                        }
                        if (!empty($product->harga_retail_kemeja)) {
                            $priceOptions[] = ['value' => 'retail_kemeja', 'label' => 'Retail Kemeja - Rp ' . $product->harga_retail_kemeja];
                        }
                        if (!empty($product->harga_grosir_kemeja)) {
                            $priceOptions[] = ['value' => 'grosir_kemeja', 'label' => 'Grosir Kemeja - Rp ' . $product->harga_grosir_kemeja];
                        }
                        if (empty($priceOptions)) {
                            $priceOptions[] = ['value' => 'retail', 'label' => 'Harga Default'];
                        }
                    @endphp

                    <article class="bg-white rounded-3xl border border-[#E8DEC8] shadow-sm overflow-hidden hover:border-[#6B1D24]/60 transition-all group flex flex-col">
                        <!-- Frame Foto Mengikuti Rasio/Besar Asli Gambar -->
                        <div class="w-full bg-[#FBF8F3] overflow-hidden">
                            <img src="{{ $imgSrc }}"
                                 alt="{{ $product->nama_busana }}"
                                 class="w-full h-auto object-cover group-hover:scale-105 transition duration-500 block">
                        </div>

                        <div class="p-5 space-y-3">
                            <div class="flex items-center justify-between gap-2">
                                <span class="bg-[#F3E5D0] text-[#6B1D24] text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase truncate">
                                    {{ optional($product->category)->nama_kategori ?? 'Koleksi' }}
                                </span>
                                <span class="text-[10px] font-bold uppercase tracking-wider shrink-0 {{ $product->status_ketersediaan === 'Tersedia' ? 'text-[#6B1D24]' : 'text-amber-700' }}">
                                    - {{ $product->status_ketersediaan }}
                                </span>
                            </div>

                            <h3 class="font-serif text-base font-bold text-[#231F20] group-hover:text-[#6B1D24] transition leading-snug">
                                {{ $product->nama_busana }}
                            </h3>

                            @if($isBajuEnde)
                                <div class="text-[11px] text-stone-700 bg-[#FBF8F3] border border-[#E8DEC8] rounded-2xl p-2.5 space-y-1">
                                    <div class="font-bold text-[#6B1D24]">Set Couple & Kemeja</div>
                                    <div>Set / Retail: <span class="font-semibold">Rp {{ $product->harga_retail ?? '-' }}</span></div>
                                    @if(!empty($product->harga_grosir))
                                        <div>Grosir Set: <span class="font-semibold">Rp {{ $product->harga_grosir }}</span></div>
                                    @endif
                                    <div>Kemeja Retail: <span class="font-semibold">Rp {{ $product->harga_retail_kemeja ?? '-' }}</span></div>
                                    <div>Kemeja Grosir: <span class="font-semibold">Rp {{ $product->harga_grosir_kemeja ?? '-' }}</span></div>
                                </div>
                            @elseif($isRentalCategory && !empty($product->harga_retail))
                                <div class="text-xs font-bold text-[#6B1D24] space-y-0.5">
                                    <div>Sewa: Rp {{ $product->harga_sewa ?? '-' }}</div>
                                    <div class="text-[11px] font-semibold text-stone-700">Jual / Retail: Rp {{ $product->harga_retail }}</div>
                                    @if(!empty($product->harga_grosir))
                                        <div class="text-[11px] font-medium text-stone-500">Grosir: Rp {{ $product->harga_grosir }}</div>
                                    @endif
                                </div>
                            @elseif($isRentalCategory)
                                <div class="text-xs font-bold text-[#6B1D24]">
                                    Sewa: Rp {{ $product->harga_sewa ?? '-' }}
                                </div>
                            @else
                                <div class="text-xs font-bold text-[#6B1D24]">
                                    Retail: Rp {{ $product->harga_retail ?? '-' }}
                                    @if(!empty($product->harga_grosir))
                                        <span class="block text-[11px] font-medium text-stone-500">Grosir: Rp {{ $product->harga_grosir }}</span>
                                    @endif
                                </div>
                            @endif

                            <!-- Form Tambah ke Keranjang -->
                            @if(\Illuminate\Support\Facades\Route::has('cart.add'))
                                <form action="{{ route('cart.add', $product->id) }}" method="POST" class="space-y-2 pt-1">
                                    @csrf
                                    <div class="flex items-center gap-2">
                                        <select name="price_type" required
                                                class="flex-1 min-w-0 px-3 py-2 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-[11px] font-semibold text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
                                            @foreach($priceOptions as $opt)
                                                <option value="{{ $opt['value'] }}">{{ $opt['label'] }}</option>
                                            @endforeach
                                        </select>
                                        <input type="number" name="qty" value="1" min="1" aria-label="Jumlah"
                                               class="w-16 px-2.5 py-2 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs font-bold text-center text-[#231F20] focus:outline-none focus:border-[#6B1D24]">
                                    </div>

                                    <button type="submit"
                                            class="w-full bg-[#F3E5D0] hover:bg-[#E7D2B3] text-[#6B1D24] border border-[#DEC9AC] px-4 py-2 rounded-2xl text-xs font-bold transition cursor-pointer">
                                        🛒 + Keranjang
                                    </button>
                                </form>
                            @endif

                            <button type="button" onclick="openProductModal({
                                nama: '{{ addslashes($product->nama_busana) }}',
                                kategori: '{{ addslashes(optional($product->category)->nama_kategori ?? 'Umum') }}',
                                infoHarga: '{{ addslashes($infoHargaModal) }}',
                                deskripsi: '{{ addslashes($product->deskripsi ?? 'Koleksi eksklusif Toko Lolita Ende.') }}',
                                fotoUtama: '{{ $imgSrc }}'
                            })" class="w-full bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-4 py-2.5 rounded-2xl text-xs font-bold transition shadow-sm cursor-pointer">
                                🎨 Detail & Pemesanan
                            </button>
                        </div>
                    </article>
                @endforeach
            </div>

            <!-- Navigasi Pagination -->
            @if($lastPage > 1)
                <div class="pt-6 flex flex-wrap items-center justify-center gap-2">
                    @php
                        $baseQuery = array_filter([
                            'q' => $searchQuery !== '' ? $searchQuery : null,
                            'category' => $resolvedCategoryId,
                        ]);
                    @endphp

                    <a href="{{ route('catalog.index', array_merge($baseQuery, ['page' => max(1, $currentPage - 1)])) }}#koleksi"
                       class="px-4 py-2 rounded-2xl text-xs font-bold border transition {{ $currentPage <= 1 ? 'pointer-events-none opacity-40 bg-white text-stone-400 border-[#E8DEC8]' : 'bg-white hover:bg-[#F3E5D0] text-[#6B1D24] border-[#DEC9AC]' }}">
                        &lsaquo; Sebelumnya
                    </a>

                    @for($pageNum = 1; $pageNum <= $lastPage; $pageNum++)
                        <a href="{{ route('catalog.index', array_merge($baseQuery, ['page' => $pageNum])) }}#koleksi"
                           class="w-10 h-10 rounded-2xl text-xs font-bold flex items-center justify-center border transition {{ $pageNum === $currentPage ? 'bg-[#6B1D24] text-[#FBF8F3] border-[#6B1D24] shadow-sm' : 'bg-white hover:bg-[#F3E5D0] text-[#6B1D24] border-[#DEC9AC]' }}">
                            {{ $pageNum }}
                        </a>
                    @endfor

                    <a href="{{ route('catalog.index', array_merge($baseQuery, ['page' => min($lastPage, $currentPage + 1)])) }}#koleksi"
                       class="px-4 py-2 rounded-2xl text-xs font-bold border transition {{ $currentPage >= $lastPage ? 'pointer-events-none opacity-40 bg-white text-stone-400 border-[#E8DEC8]' : 'bg-white hover:bg-[#F3E5D0] text-[#6B1D24] border-[#DEC9AC]' }}">
                        Berikutnya &rsaquo;
                    </a>
                </div>
            @endif
        @else
            <div class="bg-white py-16 text-center rounded-3xl border border-[#E8DEC8] space-y-3">
                <p class="text-2xl">🛍️</p>
                <h3 class="font-bold text-base text-[#231F20]">Belum Ada Koleksi yang Sesuai</h3>
                <p class="text-xs text-stone-500">Coba ubah kata kunci pencarian atau pilih kategori lain.</p>
                @if($searchQuery !== '' || $resolvedCategoryId)
                    <a href="{{ route('catalog.index') }}#koleksi"
                       class="inline-block mt-1 px-4 py-2 rounded-xl bg-[#6B1D24] text-white text-xs font-bold hover:bg-[#471015] transition">
                        Tampilkan Semua Koleksi
                    </a>
                @endif
            </div>
        @endif

    </main>

    <!-- ========================================================================= -->
    <!-- 4. FORM PENYEWAAN / PEMESANAN -->
    <!-- ========================================================================= -->
    <section id="penyewaan" class="max-w-7xl mx-auto px-6 py-14 space-y-8">

        <div class="max-w-3xl space-y-3">
            <span class="bg-[#F3E5D0] text-[#6B1D24] text-xs font-bold px-3.5 py-1.5 rounded-full uppercase tracking-wider border border-[#E3CCA9]">
                Booking / Pemesanan Penyewaan Langsung
            </span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-[#6B1D24] leading-tight">
                Formulir Penyewaan Busana
            </h2>
            <p class="text-sm text-stone-600 leading-relaxed">
                Isi formulir di bawah ini untuk mengajukan penyewaan koleksi Toko Lolita. Data penyewaan Anda akan langsung tercatat di sistem manajemen toko dan dapat segera dikonfirmasi ke WhatsApp Admin.
            </p>
        </div>

        @php
            $rentalCategories = $allCategories->filter(function ($c) {
                $n = strtolower(trim((string) ($c->nama_kategori ?? '')));
                return str_contains($n, 'pengantin') || str_contains($n, 'sambut baru');
            });
            $selectedRentalJenis = old('jenis_busana');
            $rentalStoreUrl = \Illuminate\Support\Facades\Route::has('catalog.rental.store')
                ? route('catalog.rental.store') . '#penyewaan'
                : url('/sewa') . '#penyewaan';
        @endphp

        <div class="bg-white rounded-3xl border border-[#E8DEC8] p-8 sm:p-12 shadow-sm">
            <form action="{{ $rentalStoreUrl }}" method="POST" class="space-y-6 text-xs font-medium">
                @csrf

                <div>
                    <label for="rentalProductSelect" class="block font-bold text-[#231F20] mb-2 text-sm">
                        Pilih Busana Tersedia <span class="text-[#6B1D24]">*</span>
                    </label>
                    <select id="rentalProductSelect" name="jenis_busana" required
                            class="w-full px-5 py-4 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm shadow-sm">
                        <option value="">-- Pilih Busana yang Tersedia --</option>
                        @foreach($rentalCategories as $rcat)
                            <option value="{{ $rcat->nama_kategori }}" {{ $selectedRentalJenis === $rcat->nama_kategori ? 'selected' : '' }}>
                                {{ $rcat->nama_kategori }}
                            </option>
                        @endforeach
                        @if($rentalCategories->isEmpty())
                            <option value="Gaun pengantin" {{ $selectedRentalJenis === 'Gaun pengantin' ? 'selected' : '' }}>Gaun pengantin</option>
                            <option value="Gaun sambut baru" {{ $selectedRentalJenis === 'Gaun sambut baru' ? 'selected' : '' }}>Gaun sambut baru</option>
                            <option value="Jas pengantin" {{ $selectedRentalJenis === 'Jas pengantin' ? 'selected' : '' }}>Jas pengantin</option>
                            <option value="Jas sambut baru" {{ $selectedRentalJenis === 'Jas sambut baru' ? 'selected' : '' }}>Jas sambut baru</option>
                        @endif
                    </select>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="rentalNama" class="block font-bold text-[#231F20] mb-2 text-sm">
                            Nama Lengkap Pelanggan <span class="text-[#6B1D24]">*</span>
                        </label>
                        <input type="text" id="rentalNama" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required
                               placeholder="Masukkan nama lengkap Anda"
                               class="w-full px-5 py-4 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm shadow-sm">
                    </div>

                    <div>
                        <label for="rentalNoHp" class="block font-bold text-[#231F20] mb-2 text-sm">
                            No. HP / WhatsApp <span class="text-[#6B1D24]">*</span>
                        </label>
                        <input type="text" id="rentalNoHp" name="no_hp" value="{{ old('no_hp') }}" required
                               placeholder="Contoh: 081234567890"
                               class="w-full px-5 py-4 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm shadow-sm">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label for="rentalTanggalSewa" class="block font-bold text-[#231F20] mb-2 text-sm">
                            Tanggal Mulai Sewa <span class="text-[#6B1D24]">*</span>
                        </label>
                        <input type="date" id="rentalTanggalSewa" name="tanggal_sewa" value="{{ old('tanggal_sewa', date('Y-m-d')) }}" required
                               class="w-full px-5 py-4 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm shadow-sm">
                    </div>

                    <div>
                        <label for="rentalTanggalKembali" class="block font-bold text-[#231F20] mb-2 text-sm">
                            Tanggal Pengembalian <span class="text-[#6B1D24]">*</span>
                        </label>
                        <input type="date" id="rentalTanggalKembali" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}" required
                               class="w-full px-5 py-4 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] focus:outline-none focus:border-[#6B1D24] text-sm shadow-sm">
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 pt-2">
                    <button type="submit"
                            class="flex-1 bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold py-4 px-6 rounded-2xl transition shadow-lg text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer">
                        <span>📝 Ajukan Penyewaan Sekarang</span>
                    </button>

                    <button type="button" onclick="sendRentalPreviewToWhatsApp()"
                            class="sm:w-auto bg-[#F3E5D0] hover:bg-[#E7D2B3] text-[#6B1D24] border border-[#DEC9AC] font-bold py-4 px-6 rounded-2xl transition text-xs sm:text-sm uppercase tracking-wider flex items-center justify-center gap-2 cursor-pointer">
                        <span>💬 Tanya via WhatsApp</span>
                    </button>
                </div>

            </form>
        </div>

    </section>

    <!-- ========================================================================= -->
    <!-- 5. KUNJUNGI TOKO -->
    <!-- ========================================================================= -->
    <section id="kunjungi-toko" class="max-w-7xl mx-auto px-6 py-14 space-y-6">

        <div class="flex flex-col md:flex-row justify-between items-start md:items-end gap-6 px-2">
            <div class="space-y-3 max-w-2xl">
                <span class="text-xs font-bold uppercase tracking-widest text-[#6B1D24] bg-[#F3E5D0] px-3.5 py-1.5 rounded-full border border-[#E3CCA9]">
                    Lokasi Butik Fisik
                </span>
                <h2 class="font-serif text-3xl font-bold text-[#6B1D24]">Kunjungi Toko Kami</h2>
                <p class="text-xs sm:text-sm text-stone-600 leading-relaxed">
                    Silakan datang langsung ke toko kami di Kabupaten Ende untuk mencoba ukuran busana atau melihat motif kain tenun secara langsung.
                </p>
                <div class="flex flex-wrap gap-6 text-xs text-stone-700 pt-1">
                    <div class="flex items-center space-x-2">
                        <span class="text-base">📍</span>
                        <p class="font-semibold text-[#231F20]">Lolita Wedding Gown & Kebaya, Ende, NTT</p>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="text-base">⏰</span>
                        <p class="font-semibold text-[#231F20]">Senin – Sabtu: 08.30 – 20.00 WITA</p>
                    </div>
                </div>
            </div>

            <div>
                <a href="https://www.google.com/maps/place/Lolita+Wedding+Gown+%26+Kebaya/@-8.8473105,121.6442956,17z" target="_blank" rel="noopener noreferrer" class="inline-flex items-center space-x-2 bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold px-6 py-3.5 rounded-2xl text-xs transition shadow-md">
                    <span>🗺️ Buka Rute di Google Maps</span>
                </a>
            </div>
        </div>

        <div class="w-full h-96 sm:h-[450px] rounded-3xl overflow-hidden border border-[#E8DEC8] shadow-sm bg-white p-2">
            <iframe
                src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.425121992762!2d121.6442956!3d-8.8473105!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2dad58ba0bf5f733%3A0x471a2cc46068a508!2sLolita+Wedding+Gown+%26+Kebaya!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid"
                class="w-full h-full rounded-2xl border-0"
                allowfullscreen=""
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade">
            </iframe>
        </div>

    </section>

    <!-- ========================================================================= -->
    <!-- MODAL DETAIL PRODUK -->
    <!-- ========================================================================= -->
    <dialog id="productModal" class="bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 max-w-xl w-full shadow-2xl backdrop:bg-stone-950/80 backdrop:backdrop-blur-md m-auto outline-none">
        <div class="space-y-6">
            <div class="flex justify-between items-center border-b border-[#E8DEC8] pb-4">
                <div>
                    <span id="modalCategory" class="text-[10px] font-bold uppercase tracking-wider bg-[#F3E5D0] text-[#6B1D24] px-2.5 py-1 rounded-full">Kategori</span>
                    <h3 id="modalTitle" class="font-serif text-xl font-bold text-[#6B1D24] mt-1.5">Nama Produk</h3>
                </div>
                <button type="button" onclick="closeProductModal()" class="w-10 h-10 rounded-full bg-[#FBF8F3] hover:bg-[#6B1D24] hover:text-white text-[#6B1D24] border border-[#DEC9AC] font-bold text-2xl flex items-center justify-center transition cursor-pointer">&times;</button>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 items-start">
                <div class="bg-[#FBF8F3] rounded-2xl overflow-hidden border border-[#E8DEC8]">
                    <img id="modalImage" src="" alt="Busana Toko Lolita" class="w-full h-auto object-cover block">
                </div>

                <div class="space-y-3 text-xs font-medium">
                    <div class="bg-[#FBF8F3] p-3 rounded-2xl border border-[#E8DEC8] space-y-1.5">
                        <span class="text-stone-500 block text-[10px] font-bold uppercase">Informasi Harga</span>
                        <div id="modalHarga" class="font-bold text-[#6B1D24] text-xs leading-relaxed">Rp 0</div>
                    </div>

                    <div>
                        <span class="text-stone-500 block text-[10px] font-bold uppercase">Deskripsi & Keterangan</span>
                        <p id="modalDesc" class="text-stone-600 text-xs mt-0.5 leading-relaxed">Deskripsi...</p>
                    </div>
                </div>
            </div>

            <div class="pt-4 border-t border-[#E8DEC8] flex justify-end gap-3">
                <button type="button" onclick="closeProductModal()" class="px-5 py-3 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-[#6B1D24] font-bold hover:bg-[#F3E5D0] transition text-xs uppercase cursor-pointer">Tutup</button>
                <button type="button" onclick="selectProductToForm()" class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-6 py-3 rounded-xl font-bold transition text-xs uppercase tracking-wider shadow-md cursor-pointer">📝 Pesan / Sewa Ini</button>
            </div>
        </div>
    </dialog>

    <!-- ========================================================================= -->
    <!-- 6. FOOTER (TAUTAN NAVBAR & MEDIA SOSIAL) -->
    <!-- ========================================================================= -->
    <footer class="bg-white border-t border-[#E8DEC8] mt-12">
        <div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 md:grid-cols-12 gap-8 text-xs text-stone-600">

            <!-- Profil Singkat Butik -->
            <div class="md:col-span-5 space-y-3">
                <div class="flex flex-col">
                    <span class="font-serif text-xl sm:text-2xl font-bold tracking-wider text-[#6B1D24]">LOLITA ENDE</span>
                    <span class="text-[10px] font-semibold tracking-widest text-stone-500 uppercase">Wedding Gown & Kebaya</span>
                </div>
                <p class="leading-relaxed text-stone-600">
                    Melayani dengan sepenuh hati sejak tahun <strong>1996</strong> di Kabupaten Ende, NTT. Menyediakan koleksi busana resmi, pakaian adat, kain tenun, set couple Baju Ende, serta gaun dan jas pengantin.
                </p>
            </div>

            <!-- Tautan Halaman / Navigasi Navbar -->
            <div class="md:col-span-3 space-y-3">
                <h3 class="font-bold text-[#231F20] uppercase tracking-wider text-[11px]">Navigasi Halaman</h3>
                <ul class="space-y-2 font-medium">
                    <li><a href="#beranda" class="hover:text-[#6B1D24] transition">Beranda & Sejarah</a></li>
                    <li><a href="#koleksi" class="hover:text-[#6B1D24] transition">Koleksi Butik</a></li>
                    <li><a href="#penyewaan" class="hover:text-[#6B1D24] transition">Form Penyewaan</a></li>
                    <li><a href="#kunjungi-toko" class="hover:text-[#6B1D24] transition">Kunjungi Toko</a></li>
                    <li>
                        @auth
                            <a href="{{ $dashboardUrl }}" class="hover:text-[#6B1D24] transition font-semibold text-[#6B1D24]">Buka Panel Manajemen</a>
                        @else
                            <a href="{{ $loginUrl }}" class="hover:text-[#6B1D24] transition font-semibold text-[#6B1D24]">Login Pengelola</a>
                        @endauth
                    </li>
                </ul>
            </div>

            <!-- Tautan Media Sosial & Kontak -->
            <div class="md:col-span-4 space-y-3">
                <h3 class="font-bold text-[#231F20] uppercase tracking-wider text-[11px]">Media Sosial & Kontak</h3>
                <div class="flex flex-wrap gap-2">
                    <a href="https://www.instagram.com/dwioctaviani84.do/?hl=en" target="_blank" rel="noopener noreferrer"
                       class="px-3.5 py-2 rounded-xl bg-[#FBF8F3] border border-[#DEC9AC] hover:bg-[#6B1D24] hover:border-[#6B1D24] hover:text-white text-[#6B1D24] font-bold transition">
                        Instagram
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer"
                       class="px-3.5 py-2 rounded-xl bg-[#FBF8F3] border border-[#DEC9AC] hover:bg-[#6B1D24] hover:border-[#6B1D24] hover:text-white text-[#6B1D24] font-bold transition">
                        Facebook
                    </a>
                    <a href="https://www.tiktok.com/@lolita.wedding" target="_blank" rel="noopener noreferrer"
                       class="px-3.5 py-2 rounded-xl bg-[#FBF8F3] border border-[#DEC9AC] hover:bg-[#231F20] hover:border-[#231F20] hover:text-white text-[#231F20] font-bold transition">
                        TikTok
                    </a>
                    <a href="https://wa.me/6281234567890" target="_blank" rel="noopener noreferrer"
                       class="px-3.5 py-2 rounded-xl bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold transition">
                        💬 WhatsApp Admin
                    </a>
                </div>
                <p class="text-[11px] text-stone-500 pt-1">📍 Kabupaten Ende, Nusa Tenggara Timur • Senin–Sabtu (08.30–20.00 WITA)</p>
            </div>

        </div>

        <div class="border-t border-[#E8DEC8] py-5 px-6 text-center text-[11px] text-stone-400">
            &copy; {{ date('Y') }} Toko Lolita Wedding Gown & Kebaya Ende. Seluruh Hak Cipta Dilindungi.
        </div>
    </footer>

    <!-- JAVASCRIPT -->
    <script>
        // Animasi Slider Otomatis Beranda
        (function () {
            const track = document.getElementById('heroTrack');
            const dots = document.querySelectorAll('.hero-dot');
            const totalSlides = track ? track.children.length : 0;
            let currentSlide = 0;
            let heroTimer = null;

            function updateHeroSlider() {
                if (!track || totalSlides === 0) return;
                track.style.transform = `translateX(-${currentSlide * 100}%)`;
                dots.forEach((dot, idx) => {
                    if (idx === currentSlide) {
                        dot.classList.remove('w-2', 'bg-white/60');
                        dot.classList.add('w-6', 'bg-[#F3D5A5]');
                    } else {
                        dot.classList.remove('w-6', 'bg-[#F3D5A5]');
                        dot.classList.add('w-2', 'bg-white/60');
                    }
                });
            }

            window.goToHeroSlide = function (index) {
                if (totalSlides === 0) return;
                currentSlide = (index + totalSlides) % totalSlides;
                updateHeroSlider();
                restartHeroSlider();
            };

            window.nextHeroSlide = function () {
                goToHeroSlide(currentSlide + 1);
            };

            window.prevHeroSlide = function () {
                goToHeroSlide(currentSlide - 1);
            };

            window.pauseHeroSlider = function () {
                if (heroTimer) {
                    clearInterval(heroTimer);
                    heroTimer = null;
                }
            };

            window.resumeHeroSlider = function () {
                if (totalSlides <= 1) return;
                pauseHeroSlider();
                heroTimer = setInterval(() => {
                    currentSlide = (currentSlide + 1) % totalSlides;
                    updateHeroSlider();
                }, 4000);
            };

            function restartHeroSlider() {
                resumeHeroSlider();
            }

            document.addEventListener('DOMContentLoaded', () => {
                updateHeroSlider();
                resumeHeroSlider();
            });
        })();

        function scrollCategories(offset) {
            const slider = document.getElementById('categorySlider');
            if (slider) {
                slider.scrollBy({ left: offset, behavior: 'smooth' });
            }
        }

        const productModal = document.getElementById('productModal');
        let currentSelectedCategory = '';
        let currentSelectedName = '';

        function openProductModal(data) {
            currentSelectedCategory = (data.kategori || '').toLowerCase();
            currentSelectedName = (data.nama || '').toLowerCase();
            document.getElementById('modalTitle').innerText = data.nama;
            document.getElementById('modalCategory').innerText = data.kategori;
            document.getElementById('modalHarga').innerText = data.infoHarga;
            document.getElementById('modalDesc').innerText = data.deskripsi;
            document.getElementById('modalImage').src = data.fotoUtama;

            if (productModal && typeof productModal.showModal === 'function') {
                productModal.showModal();
            }
        }

        function closeProductModal() {
            if (productModal) productModal.close();
        }

        function selectProductToForm() {
            closeProductModal();
            const selectEl = document.getElementById('rentalProductSelect');
            if (selectEl) {
                const matchedOption = Array.from(selectEl.options).find(opt => {
                    const valLower = (opt.value || '').toLowerCase();
                    return valLower !== '' && (
                        valLower === currentSelectedCategory ||
                        currentSelectedCategory.includes(valLower) ||
                        currentSelectedName.includes(valLower)
                    );
                });

                if (matchedOption) {
                    selectEl.value = matchedOption.value;
                } else if (currentSelectedCategory.includes('jas') || currentSelectedName.includes('jas')) {
                    const jasOpt = Array.from(selectEl.options).find(o => (o.value || '').toLowerCase().includes('jas'));
                    if (jasOpt) selectEl.value = jasOpt.value;
                } else if (currentSelectedCategory.includes('gaun') || currentSelectedName.includes('gaun')) {
                    const gaunOpt = Array.from(selectEl.options).find(o => (o.value || '').toLowerCase().includes('gaun'));
                    if (gaunOpt) selectEl.value = gaunOpt.value;
                }
            }
            document.getElementById('penyewaan').scrollIntoView({ behavior: 'smooth' });
        }

        function sendRentalPreviewToWhatsApp() {
            const nama = document.getElementById('rentalNama')?.value || '-';
            const noHp = document.getElementById('rentalNoHp')?.value || '-';
            const selectEl = document.getElementById('rentalProductSelect');
            const produk = selectEl && selectEl.value
                ? selectEl.value
                : 'Belum dipilih';
            const tglSewa = document.getElementById('rentalTanggalSewa')?.value || '-';
            const tglKembali = document.getElementById('rentalTanggalKembali')?.value || '-';

            const pesan = `Halo Admin *Toko Lolita Wedding Gown & Kebaya Ende*, saya ingin menanyakan ketersediaan penyewaan:\n\n` +
                          `• *Nama Pelanggan:* ${nama}\n` +
                          `• *No. HP:* ${noHp}\n` +
                          `• *Busana:* ${produk}\n` +
                          `• *Tanggal Sewa:* ${tglSewa}\n` +
                          `• *Tanggal Kembali:* ${tglKembali}\n\n` +
                          `Terima kasih!`;

            const nomorWaAdmin = '6281234567890';
            window.open(`https://wa.me/${nomorWaAdmin}?text=${encodeURIComponent(pesan)}`, '_blank');
        }
    </script>

</body>
</html>