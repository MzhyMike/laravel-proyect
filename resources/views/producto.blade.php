@extends('layouts.tienda')

@section('content')
<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    
    <div class="mb-8">
        <a href="{{ route('productos.index') }}" class="text-gray-400 hover:text-red-500 transition text-sm font-black uppercase tracking-widest">
            ← Volver al catálogo
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-12 bg-zinc-900 border border-zinc-800 p-8 md:p-12">
        
        <div class="flex items-center justify-center bg-zinc-950 p-8 border border-zinc-800">
            @if(!empty($producto->imagen))
                <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="w-full h-auto object-contain drop-shadow-2xl">
            @else
                <div class="w-full aspect-square bg-zinc-800 flex items-center justify-center text-zinc-500 font-bold tracking-wider uppercase">
                    SIN IMAGEN
                </div>
            @endif
        </div>

        <div class="flex flex-col justify-center">
            
            <p class="text-red-600 font-bold tracking-widest text-sm uppercase mb-2">// {{ $producto->categoria ?? 'GENERAL' }}</p>
            
            <h1 class="text-4xl md:text-5xl font-black uppercase tracking-tighter text-white mb-6">
                {{ $producto->nombre }}
            </h1>
            
            <div class="text-4xl font-black text-white mb-8 border-b border-zinc-800 pb-8">
                ${{ number_format($producto->precio, 2) }}
            </div>

            <div class="prose prose-invert max-w-none mb-10 text-zinc-400 leading-relaxed">
                <h3 class="text-white font-bold uppercase tracking-widest mb-4">Detalles del Producto</h3>
                <p>
                    {{ $producto->descripcion ?? 'Este producto no tiene descripción por el momento, pero confía en nosotros, está brutal.' }}
                </p>
            </div>

            <div class="flex items-center gap-6 mt-auto">
                <div class="text-sm font-bold uppercase tracking-widest text-zinc-500">
                    Stock Disponible: <span class="text-white">{{ $producto->stock ?? 0 }} u.</span>
                </div>
                
                <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST" class="ml-auto">
                    @csrf
                    <button type="submit" class="bg-red-600 hover:bg-white text-white hover:text-black font-black text-lg uppercase tracking-widest px-8 py-4 transition-colors duration-300">
                        ADD TO CART
                    </button>
                </form>
            </div>

        </div>
    </div>
</main>
@endsection