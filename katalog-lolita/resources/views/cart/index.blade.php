<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Keranjang Pesanan — Toko Lolita Ende</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,600;0,700;1,600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
    </style>
</head>
<body class="bg-[#FBF8F3] text-[#231F20] antialiased selection:bg-[#6B1D24] selection:text-white">

    @php
        $cartItems = is_array($cart ?? null) ? $cart : session()->get('lolita_cart', []);
        $grandTotal = isset($total) ? (float) $total : (float) collect($cartItems)->sum('subtotal');
        $totalQty = collect($cartItems)->sum('qty');
    @endphp

    <!-- NAVBAR -->
    <header class="bg-white/95 backdrop-blur-md border-b border-[#E8DEC8] sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center gap-4">
            <a href="{{ route('catalog.index') }}" class="flex flex-col">
                <span class="font-serif text-xl sm:text-2xl font-bold tracking-wider text-[#6B1D24]">LOLITA ENDE</span>
                <span class="text-[10px] font-semibold tracking-widest text-stone-500 uppercase">Wedding Gown & Kebaya</span>
            </a>

            <div class="flex items-center gap-2.5 sm:gap-3">
                <a href="{{ route('catalog.index') }}#koleksi" class="bg-[#FBF8F3] hover:bg-[#F3E5D0] text-[#6B1D24] border border-[#DEC9AC] px-4 py-2.5 rounded-2xl text-xs font-bold transition">
                    &larr; Lanjut Belanja
                </a>
                <a href="{{ route('login') }}" class="bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-4 sm:px-5 py-2.5 rounded-2xl text-xs font-bold transition shadow-md border border-[#52151B]">
                    🔑 Masuk Panel
                </a>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-10 space-y-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end gap-4 border-b border-[#E8DEC8] pb-4">
            <div>
                <span class="bg-[#F3E5D0] text-[#6B1D24] text-xs font-bold px-3.5 py-1 rounded-full border border-[#E3CCA9]">
                    🛒 Daftar Pesanan Anda ({{ $totalQty }} item)
                </span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-[#6B1D24] mt-2">Keranjang Belanja & Sewa</h1>
            </div>

            @if(count($cartItems) > 0)
                <form action="{{ route('cart.clear') }}" method="POST" onsubmit="return confirm('Kosongkan semua item di keranjang?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-4 py-2 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 text-xs font-bold transition cursor-pointer">
                        🗑️ Kosongkan Keranjang
                    </button>
                </form>
            @endif
        </div>

        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold">
                ✅ {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-semibold">
                ⚠️ {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-rose-50 border border-rose-200 text-rose-800 px-5 py-3.5 rounded-2xl text-xs sm:text-sm font-medium space-y-1">
                @foreach($errors->all() as $err)
                    <div>• {{ $err }}</div>
                @endforeach
            </div>
        @endif

        @if(count($cartItems) > 0)
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

                <!-- DAFTAR ITEM DI KERANJANG -->
                <div class="lg:col-span-7 space-y-4">
                    @foreach($cartItems as $itemKey => $item)
                        @php
                            $keyParam = $item['key'] ?? $itemKey;
                            $priceVal = (float) ($item['price'] ?? 0);
                            $subtotalVal = (float) ($item['subtotal'] ?? ($priceVal * ($item['qty'] ?? 1)));
                            $fotoRaw = $item['foto'] ?? null;

                            if (!$fotoRaw) {
                                $fotoUrl = 'https://placehold.co/160x200?text=Lolita+Ende';
                            } elseif (\Illuminate\Support\Str::startsWith($fotoRaw, ['http://', 'https://'])) {
                                $fotoUrl = $fotoRaw;
                            } else {
                                $cleanFoto = preg_replace('#^(storage/|public/)#', '', ltrim($fotoRaw, '/'));
                                $fotoUrl = asset('storage/' . $cleanFoto);
                            }
                        @endphp

                        <div class="bg-white rounded-3xl border border-[#E8DEC8] p-5 shadow-sm flex flex-col sm:flex-row gap-4 items-start sm:items-center justify-between">
                            <div class="flex items-center gap-4">
                                <img src="{{ $fotoUrl }}" alt="{{ $item['nama_busana'] ?? 'Produk' }}"
                                     class="w-20 h-24 object-cover rounded-2xl border border-[#E8DEC8] bg-[#FBF8F3] shrink-0">
                                <div class="space-y-1">
                                    <span class="inline-block bg-[#F3E5D0] text-[#6B1D24] text-[10px] font-bold px-2.5 py-0.5 rounded-full uppercase">
                                        {{ $item['price_label'] ?? ucfirst($item['price_type'] ?? 'Retail') }}
                                    </span>
                                    <h2 class="font-serif text-base font-bold text-[#231F20]">
                                        {{ $item['nama_busana'] ?? 'Koleksi Busana' }}
                                    </h2>
                                    <p class="text-xs text-stone-500">
                                        Kode: {{ $item['kode_produk'] ?? '-' }} • Satuan: <strong class="text-[#6B1D24]">Rp {{ number_format($priceVal, 0, ',', '.') }}</strong>
                                    </p>
                                    <p class="text-xs font-bold text-[#6B1D24] pt-0.5">
                                        Subtotal: Rp {{ number_format($subtotalVal, 0, ',', '.') }}
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center gap-2 self-end sm:self-center">
                                <form action="{{ route('cart.update', $keyParam) }}" method="POST" class="flex items-center gap-1.5">
                                    @csrf
                                    @method('PATCH')
                                    <input type="number" name="qty" value="{{ $item['qty'] ?? 1 }}" min="1" aria-label="Jumlah item"
                                           class="w-16 px-2.5 py-2 rounded-xl border border-[#DEC9AC] bg-[#FBF8F3] text-xs font-bold text-center focus:outline-none focus:border-[#6B1D24]">
                                    <button type="submit" class="px-3 py-2 rounded-xl bg-[#F3E5D0] hover:bg-[#E7D2B3] text-[#6B1D24] text-xs font-bold transition cursor-pointer">
                                        Update
                                    </button>
                                </form>

                                <form action="{{ route('cart.remove', $keyParam) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" title="Hapus item" class="px-3 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-700 border border-rose-200 text-xs font-bold transition cursor-pointer">
                                        &times;
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- FORM DATA PEMESAN & KIRIM KE WHATSAPP -->
                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#E8DEC8] p-6 sm:p-8 shadow-sm space-y-6">
                    <div class="border-b border-[#E8DEC8] pb-4">
                        <h2 class="font-serif text-xl font-bold text-[#6B1D24]">Ringkasan & Kirim ke WhatsApp</h2>
                        <p class="text-xs text-stone-500 mt-1">Lengkapi data pemesan lalu kirim seluruh isi keranjang ke admin.</p>
                    </div>

                    <div class="bg-[#FBF8F3] border border-[#E8DEC8] rounded-2xl p-4 flex justify-between items-center">
                        <span class="text-xs font-bold text-stone-600 uppercase">Total Keseluruhan</span>
                        <span class="font-serif text-xl font-bold text-[#6B1D24]">
                            Rp {{ number_format($grandTotal, 0, ',', '.') }}
                        </span>
                    </div>

                    <form action="{{ route('cart.checkout.wa') }}" method="POST" class="space-y-4 text-xs font-medium">
                        @csrf

                        <div>
                            <label class="block font-bold text-[#231F20] mb-1.5">Nama Lengkap Pemesan <span class="text-[#6B1D24]">*</span></label>
                            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan') }}" required placeholder="Masukkan nama lengkap"
                                   class="w-full px-4 py-3 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm focus:outline-none focus:border-[#6B1D24]">
                        </div>

                        <div>
                            <label class="block font-bold text-[#231F20] mb-1.5">Nomor WhatsApp / HP <span class="text-[#6B1D24]">*</span></label>
                            <input type="text" name="no_hp" value="{{ old('no_hp') }}" required placeholder="Contoh: 081234567890"
                                   class="w-full px-4 py-3 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm focus:outline-none focus:border-[#6B1D24]">
                        </div>

                        <div>
                            <label class="block font-bold text-[#231F20] mb-1.5">Alamat Lengkap</label>
                            <textarea name="alamat" rows="2" placeholder="Alamat pengiriman atau domisili di Ende"
                                      class="w-full px-4 py-3 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm focus:outline-none focus:border-[#6B1D24]">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block font-bold text-[#231F20] mb-1.5">Tanggal Sewa / Acara</label>
                                <input type="date" name="tanggal_sewa" value="{{ old('tanggal_sewa') }}"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm focus:outline-none focus:border-[#6B1D24]">
                            </div>
                            <div>
                                <label class="block font-bold text-[#231F20] mb-1.5">Tanggal Kembali (Jika Sewa)</label>
                                <input type="date" name="tanggal_kembali" value="{{ old('tanggal_kembali') }}"
                                       class="w-full px-4 py-3 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm focus:outline-none focus:border-[#6B1D24]">
                            </div>
                        </div>

                        <div>
                            <label class="block font-bold text-[#231F20] mb-1.5">Catatan Ukuran / Tambahan</label>
                            <textarea name="catatan" rows="3" placeholder="Contoh: Ukuran M & L, request warna..."
                                      class="w-full px-4 py-3 rounded-2xl border border-[#DEC9AC] bg-[#FBF8F3] text-sm focus:outline-none focus:border-[#6B1D24]">{{ old('catatan') }}</textarea>
                        </div>

                        <button type="submit" class="w-full bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] font-bold py-4 rounded-2xl transition shadow-lg text-xs sm:text-sm uppercase tracking-wider cursor-pointer">
                            💬 Checkout & Kirim ke WhatsApp
                        </button>
                    </form>
                </div>

            </div>
        @else
            <div class="bg-white rounded-3xl border border-[#E8DEC8] p-14 text-center space-y-4 shadow-sm">
                <p class="text-4xl">🛍️</p>
                <h2 class="font-serif text-xl font-bold text-[#231F20]">Keranjang Kamu Masih Kosong</h2>
                <p class="text-xs sm:text-sm text-stone-500 max-w-md mx-auto">
                    Silakan kembali ke katalog busana lalu klik tombol <strong>+ Keranjang</strong> pada koleksi yang ingin dipesan atau disewa.
                </p>
                <div class="pt-2">
                    <a href="{{ route('catalog.index') }}#koleksi" class="inline-block bg-[#6B1D24] hover:bg-[#471015] text-[#FBF8F3] px-6 py-3 rounded-2xl text-xs font-bold transition shadow-md">
                        Jelajahi Koleksi Butik
                    </a>
                </div>
            </div>
        @endif
    </main>

</body>
</html>