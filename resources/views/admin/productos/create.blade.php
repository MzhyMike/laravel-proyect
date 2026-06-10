<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Nuevo Producto - Panel Admin</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#111111] text-white p-8 font-sans antialiased selection:bg-red-600 selection:text-white">

    <div class="max-w-2xl mx-auto bg-zinc-900/50 border border-zinc-800 p-8">
        <div class="mb-6 border-l-4 border-red-600 pl-3">
            <p class="text-zinc-500 font-bold tracking-widest text-xs uppercase mb-1">// STOCK INVENTORY</p>
            <h2 class="text-2xl font-black uppercase tracking-tight">Nuevo Producto</h2>
        </div>
        
        <form action="{{ route('admin.productos.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf
            
            <div>
                <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Nombre del Artículo</label>
                <input type="text" name="nombre" required placeholder="Ej. Tabla Element 8.0" 
                    class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600 placeholder:text-zinc-700 rounded-none transition-colors">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Categoría</label>
                    <select name="categoria" required 
                        class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600 rounded-none uppercase text-sm tracking-wider cursor-pointer transition-colors">
                        <option value="" disabled selected class="text-zinc-600">Selecciona categoría</option>
                        <option value="Tablas completas">Tablas completas</option>
                        <option value="Tablas (Decks)">Tablas (Decks)</option>
                        <option value="Trucks">Trucks</option>
                        <option value="Ruedas / Rodos">Ruedas / Rodos</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Precio ($)</label>
                    <input type="number" step="0.01" name="precio" required placeholder="0.00" 
                        class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600 placeholder:text-zinc-700 rounded-none transition-colors">
                </div>
            </div>

            <div class="mt-4 mb-4">
    <label class="block text-xs font-black text-gray-400 uppercase tracking-widest mb-2">
        STOCK (CANTIDAD DISPONIBLE)
    </label>
    <input type="number" name="stock" min="0" value="{{ old('stock', $producto->stock ?? 0) }}" required 
            class="w-full bg-black border border-gray-700 text-white p-3 focus:border-red-600 focus:outline-none">
</div>

            <div>
                <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Descripción</label>
                <textarea name="descripcion" rows="4" placeholder="Detalles del material, cóncavo, medidas..." 
                    class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600 placeholder:text-zinc-700 rounded-none transition-colors"></textarea>
            </div>

            <div>
                <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Foto del Producto</label>
                <input type="file" name="imagen" accept="image/*" 
                    class="w-full bg-zinc-950 border border-zinc-800 p-3 text-zinc-400 focus:outline-none focus:border-red-600 file:mr-4 file:py-1 file:px-4 file:border-0 file:text-xs file:font-black file:uppercase file:bg-zinc-800 file:text-white hover:file:bg-red-600 file:cursor-pointer file:transition-colors rounded-none">
            </div>

            <div class="flex space-x-4 pt-4 border-t border-zinc-800/50">
                <button type="submit" 
                    class="bg-red-600 hover:bg-white text-white hover:text-black font-black uppercase text-xs tracking-widest px-6 py-4 transition-colors duration-200 rounded-none">
                    Guardar Producto
                </button>
                <a href="{{ route('admin.productos.index') }}" 
                    class="bg-zinc-800 hover:bg-zinc-700 text-zinc-400 hover:text-white font-black uppercase text-xs tracking-widest px-6 py-4 transition-colors duration-200 flex items-center rounded-none">
                    Cancelar
                </a>
            </div>
        </form>
    </div>

</body>
</html>