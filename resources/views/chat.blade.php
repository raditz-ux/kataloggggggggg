<!DOCTYPE html>
<html lang="id">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Chat - {{ $product->nama_produk }}</title>

<script src="https://cdn.tailwindcss.com"></script>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">

<style>
body { font-family: 'Inter', sans-serif; }

.custom-scrollbar::-webkit-scrollbar {
    width:6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background:transparent;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background:#e5e7eb;
    border-radius:10px;
}
</style>
</head>

<body class="bg-gray-100 h-screen flex flex-col">

<!-- HEADER -->
<header class="bg-white border-b px-6 py-4 flex items-center shadow-sm">

    <!-- Tombol Kembali -->
    <a href="javascript:history.back()" 
       class="flex items-center gap-2 mr-4 text-gray-500 hover:text-blue-600 transition">

        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
            d="M15 19l-7-7 7-7"></path>
        </svg>

        <span class="text-sm font-semibold">Kembali</span>
    </a>

    <!-- Info Produk -->
    <div class="flex items-center gap-3">
        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center text-blue-600 font-bold">
            {{ substr($product->nama_produk,0,1) }}
        </div>

        <div>
            <h2 class="font-bold text-gray-800 leading-tight">
                {{ $product->nama_produk }}
            </h2>

            <p class="text-xs text-green-500 flex items-center">
                <span class="w-2 h-2 bg-green-500 rounded-full mr-1"></span>
                Online
            </p>
        </div>
    </div>

</header>

<!-- CHAT AREA -->
<main class="flex-1 overflow-y-auto p-4 space-y-4 custom-scrollbar" id="chat-box">

@forelse($messages as $m)

<div class="flex {{ $m->sender == 'Admin' ? 'justify-end' : 'justify-start' }}">

<div class="max-w-[75%] rounded-2xl px-4 py-2 shadow-sm
{{ $m->sender == 'Admin'
? 'bg-blue-600 text-white rounded-tr-none'
: 'bg-white text-gray-800 border border-gray-100 rounded-tl-none' }}">

@if($m->sender != 'Admin')
<p class="text-[10px] font-bold uppercase tracking-wide mb-1 opacity-70">
{{ $m->sender }}
</p>
@endif

<p class="text-sm leading-relaxed">
{{ $m->message }}
</p>

<p class="text-[9px] mt-1 text-right opacity-60">
{{ date('H:i') }}
</p>

</div>

</div>

@empty

<div class="text-center py-10">

<div class="bg-blue-50 text-blue-400 inline-block p-4 rounded-full mb-3">

<svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"></path>
</svg>

</div>

<p class="text-gray-400 text-sm italic">
Belum ada percakapan...
</p>

</div>

@endforelse

</main>

<!-- INPUT CHAT -->
<footer class="bg-white p-4 border-t">

<form action="/chat/send" method="POST" class="max-w-4xl mx-auto flex items-center gap-2">

@csrf

<input type="hidden" name="product_id" value="{{ $product->id }}">

<div class="flex-1">

<input type="text"
name="message"
autocomplete="off"
placeholder="Tulis pesan..."
required

class="w-full bg-gray-100 rounded-full px-5 py-3 focus:ring-2 focus:ring-blue-500 outline-none text-sm">

</div>

<button type="submit"
class="bg-blue-600 hover:bg-blue-700 text-white p-3 rounded-full shadow-lg hover:shadow-blue-500/30 transition">

<svg class="w-5 h-5 rotate-90" fill="currentColor" viewBox="0 0 20 20">
<path d="M10.894 2.553a1 1 0 00-1.788 0l-7 14a1 1 0 001.169 1.409l5-1.429A1 1 0 009 15.571V11a1 1 0 112 0v4.571a1 1 0 00.725.962l5 1.428a1 1 0 001.17-1.408l-7-14z"></path>
</svg>

</button>

</form>

</footer>

<script>

const chatBox = document.getElementById('chat-box');
chatBox.scrollTop = chatBox.scrollHeight;

</script>

</body>
</html>