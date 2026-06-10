<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Panel Skateshop - Inventario</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#111111] text-white p-8 font-sans antialiased selection:bg-red-600 selection:text-white">
    <div class="max-w-6xl mx-auto">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center border-b border-zinc-800 pb-6 mb-8 gap-4">
            <div>
                <p class="text-red-600 font-bold tracking-widest text-sm uppercase mb-1">// MANAGEMENT</p>
                <h1 class="text-3xl font-black uppercase tracking-wider">Control de Inventario</h1>
            </div>
            
            <div class="flex items-center space-x-3 w-full sm:w-auto">
                <a href="{{ route('productos.index') }}" class="bg-red-600 hover:bg-white text-white hover:text-black font-black text-xs uppercase tracking-widest px-4 py-3 transition-colors duration-200">
                    Volver a Tienda
                </a>
                <a href="{{ route('admin.productos.pdf') }}" class="bg-red-600 hover:bg-white text-white hover:text-black font-black text-xs uppercase tracking-widest px-4 py-3 transition-colors duration-200">
                    Ver Reporte
                </a>
                <a href="{{ route('admin.productos.create') }}" class="bg-red-600 hover:bg-white text-white hover:text-black font-black text-xs uppercase tracking-widest px-4 py-3 transition-colors duration-200">
                    + AGREGAR PRODUCTO
                </a>
            </div>
        </div>

        <div class="bg-zinc-900/50 border border-zinc-800 overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-zinc-800 bg-zinc-950 text-zinc-400 text-xs font-black uppercase tracking-widest">
                        <th class="p-4">Nombre</th>
                        <th class="p-4">Categoría</th>
                        <th class="p-4">Precio</th>
                        <th class="p-4">Stock</th>
                        <th class="p-4 text-center">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-800/50 text-sm">
                    @forelse($productos as $producto)
                    <tr class="hover:bg-zinc-900/30 transition-colors">
                        <td class="p-4 font-bold text-white">{{ $producto->nombre }}</td>
                        <td class="p-4 text-zinc-400 uppercase text-xs tracking-wider">{{ $producto->categoria }}</td>
                        <td class="p-4 text-red-500 font-black">${{ number_format($producto->precio, 2) }}</td>
                        <td class="p-4 text-zinc-400 font-bold">{{ $producto->stock }} u.</td>
                        <td class="p-4 flex justify-center space-x-3">
                            <a href="{{ route('admin.productos.edit', $producto->id) }}" class="text-xs font-black bg-zinc-800 hover:bg-white hover:text-black px-3 py-1.5 uppercase tracking-wider transition-colors duration-200">
                                Editar
                            </a>
                            <form action="{{ route('admin.productos.destroy', $producto->id) }}" method="POST" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-xs font-black bg-red-600/20 text-red-500 hover:bg-red-600 hover:text-white px-3 py-1.5 uppercase tracking-wider transition-colors duration-200">
                                    Borrar
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="p-12 text-center text-zinc-600 uppercase tracking-widest font-black text-sm border-dashed border border-zinc-800">// No hay registros en el almacén.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>