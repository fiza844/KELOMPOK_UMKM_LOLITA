<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - Staf Butik Lolita Ende</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 py-10 px-4">
    <div class="max-w-2xl mx-auto bg-white p-8 rounded-2xl shadow-lg border border-gray-100">
        <div class="mb-6 pb-4 border-b border-gray-100">
            <h2 class="text-2xl font-bold text-gray-800">Tambah Koleksi Busana Baru</h2>
            <p class="text-sm text-gray-500">Produk yang ditambahkan akan langsung terhubung ke katalog publik toko.</p>
        </div>

        @if($errors->any())
            <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-lg text-sm">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('staff.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Kode Produk</label>
                    <input type="text" name="kode_produk" value="{{ old('kode_produk') }}" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Contoh: PRD005">
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Nama Busana</label>
                    <input type="text" name="nama_busana" value="{{ old('nama_busana') }}" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Contoh: Baju Ende Modern">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">Kategori Resmi</label>
                <select name="category_id" required 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                    <option value="">-- Pilih Kategori --</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->id }}">{{ $category->nama_kategori }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Status Awal</label>
                    <select name="status_ketersediaan" required 
                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm bg-white focus:ring-2 focus:ring-indigo-500 outline-none">
                        <option value="Tersedia">Tersedia</option>
                        <option value="Disewa">Disewa</option>
                        <option value="Habis">Habis</option>
                    </select>
                </div>
                <div>
                    <label class="block text-gray-700 text-sm font-semibold mb-2">Foto Busana (Wajib untuk Katalog)</label>
                    <input type="file" name="foto" required 
                        class="w-full px-3 py-[7px] border border-gray-300 rounded-lg text-sm text-gray-500 bg-white file:mr-4 file:py-1 file:px-3 file:rounded-md file:border-0 file:text-xs file:font-semibold file:bg-indigo-50 file:text-indigo-700">
                </div>
            </div>

            <div>
                <label class="block text-gray-700 text-sm font-semibold mb-2">Deskripsi Bahan & Detail</label>
                <textarea name="deskripsi" rows="3" 
                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-indigo-500 outline-none" placeholder="Jelaskan detail bahan...">{{ old('deskripsi') }}</textarea>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('staff.products.index') }}" class="px-6 py-2.5 bg-gray-200 text-gray-700 rounded-xl font-semibold text-sm hover:bg-gray-300">Batal</a>
                <button type="submit" class="px-6 py-2.5 bg-indigo-600 text-white rounded-xl font-semibold text-sm hover:bg-indigo-700 shadow">Simpan & Tampilkan di Katalog →</button>
            </div>
        </form>
    </div>
</body>
</html>