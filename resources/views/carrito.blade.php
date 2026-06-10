<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mi Carrito - Skate Life</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0a0a0a] text-white font-serif min-h-screen flex flex-col">

    <nav class="sticky top-0 z-50 bg-black/90 border-b-4 border-red-600 p-4">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <a href="/" class="text-2xl font-black italic tracking-tighter uppercase">SK8 LIFE</a>
            <div class="space-x-6 text-xs font-black uppercase tracking-[0.2em]">
                <a href="{{ route('productos.index') }}" class="hover:text-red-500 transition">VOLVER A PRODUCTOS</a>
            </div>
        </div>
    </nav>

    <main class="max-w-5xl mx-auto py-12 px-6 flex-grow w-full">
        <h1 class="text-6xl md:text-8xl font-black uppercase italic mb-12 border-b-8 border-white inline-block">
            TU <span class="text-red-600">CARRITO</span>
        </h1>

        @if(count($carrito) > 0)
            <div class="bg-gray-900 border-2 border-white/20 p-6">
                <div class="grid grid-cols-4 gap-4 border-b border-white/20 pb-4 mb-4 text-sm font-black uppercase tracking-widest text-gray-400">
                    <div class="col-span-2">Producto</div>
                    <div>Precio</div>
                    <div>Acción</div>
                </div>

                @foreach($carrito as $id => $item)
                    <div class="grid grid-cols-4 gap-4 items-center mb-6">
                        <div class="col-span-2 flex items-center gap-4">
                            @if($item['imagen'])
                                <img src="{{ asset('storage/' . $item['imagen']) }}" alt="{{ $item['nombre'] }}" class="w-20 h-20 object-cover bg-white">
                            @else
                                <div class="w-20 h-20 bg-gray-800 border border-gray-600 flex items-center justify-center text-xs">SIN FOTO</div>
                            @endif
                            <span class="font-black uppercase text-xl">{{ $item['nombre'] }}</span>
                        </div>
                        <div class="font-bold text-lg">${{ number_format($item['precio'], 2) }}</div>
<form action="{{ route('carrito.quitar', $id) }}" method="POST">
    @csrf
    <button type="submit" class="text-red-500 hover:text-white transition text-sm uppercase font-black">Quitar</button>
</form>
                    </div>
                @endforeach

                <div class="mt-8 pt-8 border-t-2 border-white flex flex-col items-end">
                    <p class="text-2xl font-black uppercase mb-4">TOTAL: <span class="text-red-600">${{ number_format($total, 2) }}</span></p>
<form action="{{ route('carrito.pagar') }}" method="POST">
    @csrf
<a href="{{ route('checkout') }}" class="inline-block bg-red-600 hover:bg-white text-white hover:text-black transition duration-300 font-black uppercase text-xl px-12 py-4">
    PROCEDER AL PAGO
</a>
</form>
                </div>
            </div>
        @else
            <div class="text-center py-20 bg-gray-900 border-2 border-white/20">
                <p class="text-2xl font-black uppercase text-gray-400 mb-6">Tu carrito está más vacío que un skatepark un lunes a las 6 AM.</p>
                <a href="{{ route('productos.index') }}" class="inline-block bg-white text-black hover:bg-red-600 hover:text-white transition duration-300 font-black uppercase px-8 py-3">
                    IR A COMPRAR
                </a>
            </div>
        @endif
    </main>

</body>
</html>