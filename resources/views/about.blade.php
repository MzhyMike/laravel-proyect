@extends('layouts.tienda') @section('content') <header class="py-16 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-b border-zinc-800">
    <div class="flex flex-col md:flex-row md:justify-between md:items-end gap-6">
        <div>
            <p class="text-red-600 font-bold tracking-widest text-sm uppercase mb-2">// OUR GEAR</p>
            <h1 class="text-6xl md:text-8xl font-black uppercase tracking-tighter text-white drop-shadow-[4px_4px_0px_rgba(220,38,38,1)]">
                PRODUCTOS
            </h1>
        </div>
        
        <div class="pb-2">
            @if (auth()->check() && auth()->user()->is_admin)
            <a href="{{ route('admin.productos.index') }}" class="inline-flex items-center gap-2 bg-zinc-900 hover:bg-red-600 text-zinc-400 hover:text-white border border-zinc-800 hover:border-red-600 font-black text-xs uppercase tracking-widest px-5 py-3 transition-all duration-200 group">
                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 transition-transform group-hover:rotate-45">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M10.343 3.94c.09-.542.56-.94 1.11-.94h1.093c.55 0 1.02.398 1.11.94l.149.894c.07.424.384.764.78.93.398.164.855.142 1.205-.108l.737-.527a1.125 1.125 0 0 1 1.45.12l.773.774a1.125 1.125 0 0 1 .12 1.45l-.527.737c-.25.35-.272.806-.107 1.204.165.397.505.71.93.78l.893.15c.543.09.94.559.94 1.109v1.094c0 .55-.397 1.02-.94 1.11l-.894.149c-.424.07-.764.383-.929.78-.165.398-.143.854.107 1.204l.527.738a1.125 1.125 0 0 1-.12 1.45l-.774.773a1.125 1.125 0 0 1-1.449.12l-.738-.527c-.35-.25-.806-.272-1.203-.107-.398.165-.71.505-.781.929l-.149.894c-.09.542-.56.94-1.11.94h-1.094c-.55 0-1.019-.398-1.11-.94l-.148-.894c-.071-.424-.384-.764-.781-.93-.398-.164-.854-.142-1.204.108l-.738.527a1.125 1.125 0 0 1-1.448-.12l-.774-.774a1.125 1.125 0 0 1-.12-1.45l.527-.737c.25-.35.272-.806.108-1.204-.165-.397-.506-.71-.93-.78l-.894-.15c-.542-.09-.94-.56-.94-1.109v-1.094c0-.55.398-1.02.94-1.11l.894-.149c.424-.07.765-.383.93-.78.165-.398.143-.854-.108-1.204l-.526-.738a1.125 1.125 0 0 1 .12-1.45l.773-.773a1.125 1.125 0 0 1 1.45-.12l.737.527c.35.25.807.272 1.204.107.397-.165.71-.505.78-.929l.15-.894Z" />
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                </svg>
                Administrar Inventario
            </a>
            @endif
        </div>
    </div>
</header>

<main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
        
        <aside class="space-y-8">
            <div>
                <h3 class="text-lg font-bold uppercase tracking-wider border-l-4 border-red-600 pl-3 mb-4">Categorías</h3>
                <ul class="space-y-2 text-zinc-400 font-medium">
                    <li><a href="#" class="hover:text-white transition-colors block py-1 text-white font-bold">Ver Todo</a></li>
                    <li><a href="#" class="hover:text-white transition-colors block py-1">Tablas (Decks)</a></li>
                    <li><a href="#" class="hover:text-white transition-colors block py-1">Trucks</a></li>
                    <li><a href="#" class="hover:text-white transition-colors block py-1">Ruedas</a></li>
                    <li><a href="#" class="hover:text-white transition-colors block py-1">Rulemanes / Baleros</a></li>
                    <li><a href="#" class="hover:text-white transition-colors block py-1">Ropa & Accesorios</a></li>
                </ul>
            </div>

            <div class="pt-6 border-t border-zinc-800">
                <h3 class="text-lg font-bold uppercase tracking-wider border-l-4 border-red-600 pl-3 mb-4">Ordenar por</h3>
                <select class="w-full bg-zinc-900 border border-zinc-700 text-zinc-300 py-2 px-3 rounded-none focus:outline-none focus:border-red-600 uppercase text-sm tracking-wider">
                    <option>Lo más reciente</option>
                    <option>Precio: Menor a Mayor</option>
                    <option>Precio: Mayor a Menor</option>
                </select>
            </div>
        </aside>

        <section class="lg:col-span-3">
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                
                @forelse($productos as $producto)
                <div class="group bg-zinc-900/50 border border-zinc-800 hover:border-red-600 transition-all duration-300 flex flex-col justify-between">
                    
                    <div class="relative bg-zinc-950 aspect-square overflow-hidden flex items-center justify-center p-6 border-b border-zinc-800">
                        @if(isset($producto->on_sale) && $producto->on_sale)
                            <span class="absolute top-3 left-3 bg-red-600 text-white font-black text-xs px-2 py-1 uppercase tracking-wider z-10">
                                SALE
                            </span>
                        @endif
                        
                        @if(!empty($producto->imagen))
                            <img src="{{ asset('storage/' . $producto->imagen) }}" alt="{{ $producto->nombre }}" class="max-h-full max-w-full object-contain filter grayscale group-hover:grayscale-0 transition-all duration-500 transform group-hover:scale-105">
                        @else
                            <div class="w-full h-full bg-zinc-800 flex items-center justify-center text-zinc-500 font-bold text-xs tracking-wider uppercase">NO IMAGE</div>
                        @endif
                        
<div class="absolute inset-0 bg-black/70 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
    <a href="{{ route('producto.show', $producto->id) }}" class="bg-white text-black font-black text-xs uppercase tracking-widest px-4 py-2 hover:bg-red-600 hover:text-white transition-colors duration-200">
        Ver Detalle
    </a>
</div>
                    </div>

                    <div class="p-4 flex-grow flex flex-col justify-between">
                        <div>
                            <p class="text-xs text-zinc-500 uppercase tracking-widest font-bold mb-1">{{ $producto->categoria }}</p>
                            <h2 class="text-xl font-black uppercase tracking-tight text-white group-hover:text-red-500 transition-colors line-clamp-2">
                                {{ $producto->nombre }}
                            </h2>
                        </div>
                        
                        <div class="mt-4 pt-3 border-t border-zinc-800/60 flex items-center justify-between">
                            <span class="text-2xl font-black text-white">
                                ${{ number_format($producto->precio, 2) }}
                            </span>
                            
                            <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="bg-red-600 hover:bg-white text-white hover:text-black font-black text-xs uppercase tracking-wider px-3 py-2 transition-colors duration-200">
                                    ADD TO CART
                                </button>
                            </form>
                        </div>
                    </div>

                </div>
                @empty
                <div class="col-span-1 sm:col-span-2 md:col-span-3 text-center py-24 border border-dashed border-zinc-800 bg-zinc-950/20">
                    <p class="text-red-600 font-bold tracking-widest text-sm uppercase mb-2">// OUT OF STOCK</p>
                    <h3 class="text-2xl font-black uppercase tracking-tight text-zinc-500">No hay productos disponibles</h3>
                </div>
                @endforelse

            </div>

            <div class="mt-12 pt-6 border-t border-zinc-800 flex justify-center">
                <nav class="inline-flex space-x-2">
                    <a href="#" class="px-4 py-2 bg-zinc-900 border border-zinc-800 font-bold hover:border-red-600 transition-colors text-sm">PREV</a>
                    <a href="#" class="px-4 py-2 bg-red-600 font-bold text-sm">1</a>
                    <a href="#" class="px-4 py-2 bg-zinc-900 border border-zinc-800 font-bold hover:border-red-600 transition-colors text-sm">2</a>
                    <a href="#" class="px-4 py-2 bg-zinc-900 border border-zinc-800 font-bold hover:border-red-600 transition-colors text-sm">3</a>
                    <a href="#" class="px-4 py-2 bg-zinc-900 border border-zinc-800 font-bold hover:border-red-600 transition-colors text-sm">NEXT</a>
                </nav>
            </div>
        </section>

    </div>
</main>

@endsection