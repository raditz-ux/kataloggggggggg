<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Modern</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.8); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-gray-50 min-h-screen">

    <nav class="bg-white border-b border-gray-200 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16 items-center">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 bg-blue-600 rounded-lg flex items-center justify-center text-white font-bold">A</div>
                    <span class="text-xl font-bold text-gray-800">Admin<span class="text-blue-600"></span></span>
                </div>
                <a href="/logout" onclick="return confirm('Yakin ingin logout?')" 
                   class="text-sm font-medium text-red-600 hover:bg-red-50 px-4 py-2 rounded-lg transition-all">
                    Logout
                </a>
            </div>
        </div>
    </nav>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @if(session('success'))
        <div class="mb-6 flex items-center p-4 text-green-800 bg-green-50 border-l-4 border-green-500 rounded-r-lg shadow-sm">
            <svg class="w-5 h-5 mr-3" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
            <span class="font-medium">{{ session('success') }}</span>
        </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            
            <div class="lg:col-span-1 space-y-6">
                <div class="bg-gradient-to-br from-blue-600 to-blue-700 p-6 rounded-2xl shadow-lg text-white">
                    <h2 class="text-lg font-light">Selamat Datang,</h2>
                    <p class="text-2xl font-bold mt-1">Administrator 👋</p>
                    <div class="mt-4 pt-4 border-t border-blue-500/50 flex justify-between items-center">
                        <span>Total Produk</span>
                        <span class="text-3xl font-bold">{{ $produk->count() }}</span>
                    </div>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                        Tambah Produk Baru
                    </h3>
                    <form action="/produk/tambah" method="POST" enctype="multipart/form-data" class="space-y-4">
                        @csrf
                        <input type="text" name="nama" placeholder="Nama Produk" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all">
                        
                        <textarea name="deskripsi" placeholder="Deskripsi Singkat" rows="3" required
                            class="w-full px-4 py-2.5 rounded-xl border border-gray-200 focus:ring-2 focus:ring-blue-500 outline-none transition-all"></textarea>
                        
                        <div class="relative">
                            <label class="block text-xs font-semibold text-gray-500 mb-1 ml-1 uppercase">Foto Produk</label>
                            <input type="file" name="foto" required
                                class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                        </div>

                        <button type="submit" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl shadow-md hover:shadow-blue-500/40 transition-all active:scale-95">
                            Simpan Produk
                        </button>
                    </form>
                </div>
            </div>

            <div class="lg:col-span-2">
                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100 min-h-full">
                    <div class="flex justify-between items-center mb-6">
                        <h3 class="text-xl font-bold text-gray-800">Katalog Produk</h3>
                        <span class="text-xs font-bold text-gray-400 uppercase tracking-widest">Inventory</span>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                        @forelse($produk as $p)
                        <div class="group border border-gray-100 rounded-2xl p-4 transition-all hover:shadow-xl hover:border-blue-100 relative bg-white">
                            <div class="aspect-square overflow-hidden rounded-xl bg-gray-50 mb-4">
                                <img src="/img/{{ $p->foto }}" alt="{{ $p->nama_produk }}" 
                                     class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-300">
                            </div>
                            
                            <h4 class="font-bold text-gray-800 truncate">{{ $p->nama_produk }}</h4>
                            <p class="text-sm text-gray-500 mt-1 line-clamp-2 leading-relaxed">
                                {{ Str::limit($p->deskripsi, 60) }}
                            </p>

                            <div class="grid grid-cols-3 gap-2 mt-4">
                                <a href="/chat/{{ $p->id }}" class="flex justify-center py-2 bg-blue-50 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                                </a>
                                <a href="/produk/edit/{{ $p->id }}" class="flex justify-center py-2 bg-orange-50 text-orange-600 rounded-lg hover:bg-orange-600 hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                </a>
                                <a href="/produk/hapus/{{ $p->id }}" onclick="return confirm('Hapus produk ini?')" class="flex justify-center py-2 bg-red-50 text-red-600 rounded-lg hover:bg-red-600 hover:text-white transition-colors">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                </a>
                            </div>
                        </div>
                        @empty
                        <div class="col-span-full py-12 text-center italic text-gray-400">
                            Belum ada produk untuk ditampilkan.
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

        </div>
    </div>

</body>
</html>