<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Katalog - Temukan Produk Terbaik</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .product-card:hover .chat-badge { transform: translateY(0); opacity: 1; }
    </style>
</head>
<body class="bg-gray-50 text-gray-900">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-gray-100">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20 items-center">
                <div class="flex items-center space-x-2">
                    <div class="w-10 h-10 bg-blue-600 rounded-xl flex items-center justify-center text-white shadow-lg shadow-blue-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <span class="text-2xl font-extrabold tracking-tight text-gray-800">E-KATALOG</span>
                </div>
                
                <div class="flex items-center gap-6">
                    @if(Session::has('user'))
                        <div class="flex items-center gap-4">
                            <span class="text-sm text-gray-500 hidden md:block">Halo, <span class="font-semibold text-gray-800 text-sm">Pengguna</span></span>
                            <a href="/logout" class="bg-red-50 text-red-600 px-5 py-2.5 rounded-full font-bold text-sm hover:bg-red-100 transition-all">Logout</a>
                        </div>
                    @else
                        <a href="/login" class="bg-blue-600 text-white px-8 py-2.5 rounded-full font-bold text-sm shadow-md hover:shadow-blue-500/30 hover:bg-blue-700 transition-all">Login</a>
                    @endif
                </div>
            </div>
        </div>
    </nav>

    <header class="py-16 px-4 text-center">
        <h1 class="text-4xl md:text-5xl font-extrabold text-gray-900 mb-4 italic">Koleksi Produk Pilihan</h1>
        <p class="text-gray-500 max-w-2xl mx-auto text-lg leading-relaxed">
            Temukan berbagai produk berkualitas tinggi dengan harga terbaik. Chat admin langsung untuk informasi lebih lanjut.
        </p>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-20">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-8">
            
            @foreach($produk as $p)
            <div class="product-card group bg-white rounded-[2rem] border border-gray-100 overflow-hidden shadow-sm hover:shadow-2xl hover:-translate-y-2 transition-all duration-300 relative">
                
                <div class="chat-badge absolute top-4 right-4 opacity-0 -translate-y-2 transition-all duration-300 z-10">
                    <div class="bg-green-500 text-white p-2 rounded-full shadow-lg">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M2 5a2 2 0 012-2h7a2 2 0 012 2v4a2 2 0 01-2 2H9l-3 3v-3H4a2 2 0 01-2-2V5z"></path></svg>
                    </div>
                </div>

                <div class="aspect-[4/3] bg-gray-50 overflow-hidden flex items-center justify-center p-6">
                    <img src="/img/{{ $p->foto }}" alt="{{ $p->nama_produk }}" 
                         class="w-full h-full object-contain group-hover:scale-110 transition-transform duration-500">
                </div>

                <div class="p-6">
                    <div class="mb-3">
                        <span class="text-[10px] font-bold uppercase tracking-widest text-blue-600 bg-blue-50 px-3 py-1 rounded-full">Katalog</span>
                    </div>
                    <h3 class="text-xl font-bold text-gray-800 mb-2 truncate">{{ $p->nama_produk }}</h3>
                    <p class="text-gray-500 text-sm line-clamp-2 leading-relaxed mb-6">
                        {{ $p->deskripsi }}
                    </p>

                    <a href="/chat/{{ $p->id }}" 
                       class="flex items-center justify-center w-full gap-2 bg-gray-900 text-white py-4 rounded-2xl font-bold hover:bg-blue-600 transition-colors shadow-lg shadow-gray-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h.01M12 10h.01M16 10h.01M9 16H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-5l-5 5v-5z"></path></svg>
                        Chat Admin
                    </a>
                </div>
            </div>
            @endforeach

        </div>
    </main>

    <footer class="bg-white border-t border-gray-100 py-12 text-center">
        <p class="text-gray-400 text-sm font-medium">© 2024 E-Katalog. Semua produk dalam kondisi terbaik.</p>
    </footer>

</body>
</html>