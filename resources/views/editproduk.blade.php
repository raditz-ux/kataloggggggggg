<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Produk - {{ $produk->nama_produk }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 flex items-center justify-center min-h-screen p-4">

    <div class="w-full max-w-2xl bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">
        <div class="bg-white border-b px-8 py-6 flex justify-between items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">Edit Produk</h2>
                <p class="text-sm text-gray-500">Perbarui informasi produk Anda</p>
            </div>
            <a href="javascript:history.back()" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
            </a>
        </div>

        <form action="/produk/update/{{ $produk->id }}" method="POST" enctype="multipart/form-data" class="p-8 space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Produk</label>
                <input type="text" name="nama" value="{{ $produk->nama_produk }}" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Deskripsi Produk</label>
                <textarea name="deskripsi" rows="5" required
                    class="w-full px-4 py-3 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 focus:border-blue-500 outline-none transition-all">{{ $produk->deskripsi }}</textarea>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-end">
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Foto Saat Ini</label>
                    <div class="w-full h-48 bg-gray-50 rounded-xl border-2 border-dashed border-gray-200 flex items-center justify-center overflow-hidden">
                        <img src="/img/{{ $produk->foto }}" class="max-h-full object-contain p-2" alt="Old Photo">
                    </div>
                </div>
                
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Ganti Foto (Opsional)</label>
                    <div class="relative group">
                        <input type="file" name="foto" 
                            class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 transition-all cursor-pointer">
                    </div>
                    <p class="text-xs text-gray-400 mt-2">*Kosongkan jika tidak ingin mengubah foto</p>
                </div>
            </div>

            <hr class="border-gray-100 my-2">

            <div class="flex gap-4 pt-2">
                <button type="button" onclick="window.history.back()"
                    class="flex-1 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold py-3 rounded-xl transition-all">
                    Batal
                </button>
                <button type="submit" 
                    class="flex-[2] bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-lg hover:shadow-blue-500/30 transition-all transform active:scale-95">
                    Update Produk
                </button>
            </div>
        </form>
    </div>

</body>
</html>