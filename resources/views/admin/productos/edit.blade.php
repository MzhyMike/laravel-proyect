<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Producto</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#111111] text-white p-8">
    <div class="max-w-2xl mx-auto bg-zinc-900/50 border border-zinc-800 p-8">
        <h2 class="text-2xl font-black uppercase tracking-tight mb-6 border-l-4 border-red-600 pl-3">Modificar Producto</h2>
        
        <form action="{{ route('admin.productos.update', $producto->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')
            <div>
                <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Nombre del Artículo</label>
                <input type="text" name="nombre" value="{{ $producto->nombre }}" required class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Categoría</label>
                    <input type="text" name="categoria" value="{{ $producto->categoria }}" required class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600">
                </div>
                <div>
                    <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Precio ($)</label>
                    <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}" required class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600">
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
                <textarea name="descripcion" rows="4" class="w-full bg-zinc-950 border border-zinc-800 p-3 text-white focus:outline-none focus:border-red-600">{{ $producto->descripcion }}</textarea>
            </div>
            <div class="flex space-x-4 pt-4">
                <button type="submit" class="bg-red-600 hover:bg-white text-white hover:text-black font-black uppercase text-xs tracking-widest px-6 py-3 transition-colors">Actualizar Cambios</button>
                <a href="{{ route('admin.productos.index') }}" class="bg-zinc-800 hover:bg-zinc-700 text-zinc-400 hover:text-white font-black uppercase text-xs tracking-widest px-6 py-3 transition-colors flex items-center">Cancelar</a>
            </div>
            <div>
        <label class="block text-xs font-black uppercase text-zinc-400 tracking-wider mb-2">Cambiar Foto del Producto (Opcional)</label>
        <input type="file" name="imagen" accept="image/*" class="w-full bg-zinc-950 border border-zinc-800 p-3 text-zinc-400 focus:outline-none focus:border-red-600 file:mr-4 file:py-1 file:px-4 file:border-0 file:text-xs file:font-black file:uppercase file:bg-zinc-800 file:text-white hover:file:bg-red-600 file:cursor-pointer">
    </div>

    <div class="flex space-x-4 pt-4">
        <button type="submit" class="bg-red-600 hover:bg-white text-white hover:text-black font-black uppercase text-xs tracking-widest px-6 py-3 transition-colors">Actualizar Cambios</button>
        <a href="{{ route('admin.productos.index') }}" class="bg-zinc-800 hover:bg-zinc-700 text-zinc-400 hover:text-white font-black uppercase text-xs tracking-widest px-6 py-3 transition-colors flex items-center">Cancelar</a>
    </div>
        </form>
    </div>
</body>
</html>