<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Skate Life</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0a0a0a] text-white font-serif min-h-screen flex flex-col selection:bg-red-600 selection:text-white">

    <nav class="sticky top-0 z-50 bg-black/90 border-b-4 border-red-600 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-black italic tracking-tighter uppercase">SK8 LIFE</a>
            
<div class="space-x-6 text-xs font-black uppercase tracking-[0.2em] flex items-center">
    
    <a href="{{ route('productos.index') }}" class="hover:text-red-500 transition">PRODUCTOS</a>
    <a href="/contacto" class="hover:text-red-500 transition">CONTACTO</a>
    
    @auth
        <a href="{{ route('carrito.index') }}" class="hover:text-red-500 transition">
            CARRITO ({{ count(auth()->user()->carrito ?? []) }})
        </a>
        <form method="POST" action="{{ route('logout') }}" class="inline m-0 p-0">
            @csrf
            <button type="submit" class="hover:text-red-500 transition font-black uppercase tracking-[0.2em] text-xs">
                SALIR
            </button>
        </form>
    @else
        <a href="{{ route('login') }}" class="hover:text-red-500 transition">LOGIN</a>
        <a href="{{ route('register') }}" class="hover:text-red-500 transition">REGISTRO</a>
    @endauth
    
</div>
        </div>
    </nav>

    <main class="flex-grow">
        @yield('content')
    </main>

    @if (session('success'))
        <div id="toast-success" class="fixed bottom-5 right-5 bg-red-600 border border-white text-white px-6 py-4 shadow-2xl z-50 flex items-center gap-4 transition-all duration-500">
            <span class="font-black uppercase tracking-widest text-sm">
                🛒 {{ session('success') }}
            </span>
            <button onclick="document.getElementById('toast-success').style.display='none'" class="text-white hover:text-black font-bold">X</button>
        </div>
        <script>setTimeout(() => { document.getElementById('toast-success').style.display = 'none'; }, 3000);</script>
    @endif

</body>
</html>