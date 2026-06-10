<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf; // Importación oficial para que no marque error

class AdminProductoController extends Controller
{
    // Listar inventario en el panel de administración
    public function index()
    {
        $productos = DB::table('productos')->get();
        return view('admin.productos.index', compact('productos'));
    }

    // Mostrar formulario de creación de producto
    public function create()
    {
        return view('admin.productos.create');
    }

    // Guardar nuevo registro con foto y stock
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'categoria' => 'required',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0', // <-- ¡Agrega esta línea!
        ]);

        $rutaImagen = null;
        if ($request->hasFile('imagen')) {
            $rutaImagen = $request->file('imagen')->store('productos', 'public');
        }

        DB::table('productos')->insert([
            'nombre' => $request->nombre,
            'categoria' => $request->categoria,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion,
            'stock' => $request->stock, // <-- ¡Asegúrate de que esta línea esté así!
            'imagen' => $rutaImagen,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.productos.index');
    }

    // Mostrar formulario de edición con los datos actuales
    public function edit($id)
    {
        $producto = DB::table('productos')->where('id', $id)->first();
        return view('admin.productos.edit', compact('producto'));
    }

    // Procesar la actualización, reemplazando la imagen vieja si se sube una nueva
    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required',
            'precio' => 'required|numeric',
            'categoria' => 'required',
            'imagen' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'stock' => 'required|integer|min:0', // <-- ¡Agrega esta línea!
        ]);

        $producto = DB::table('productos')->where('id', $id)->first();
        $rutaImagen = $producto->imagen;

        if ($request->hasFile('imagen')) {
            if ($producto->imagen) {
                Storage::disk('public')->delete($producto->imagen);
            }
            $rutaImagen = $request->file('imagen')->store('productos', 'public');
        }

        DB::table('productos')->where('id', $id)->update([
            'nombre' => $request->nombre,
            'categoria' => $request->categoria,
            'precio' => $request->precio,
            'descripcion' => $request->descripcion,
            'stock' => $request->stock,
            'imagen' => $rutaImagen,
            'updated_at' => now(),
        ]);

        return redirect()->route('admin.productos.index');
    }

    // Eliminar producto de la base de datos y su respectiva foto del almacenamiento
    public function destroy($id)
    {
        $producto = DB::table('productos')->where('id', $id)->first();
        
        if ($producto && $producto->imagen) {
            Storage::disk('public')->delete($producto->imagen);
        }
        
        DB::table('productos')->where('id', $id)->delete();
        return redirect()->route('admin.productos.index');
    }

    // Genera el reporte PDF ejecutivo y fuerza la descarga sin errores de buffer o sintaxis
    public function generarPdf()
    {
        if (ob_get_level()) {
            ob_end_clean();
        }

        $productos = DB::table('productos')->get();

        $fechaEmision = Carbon::now()->format('d/m/Y');
        $horaEmision = Carbon::now()->format('h:i:s A');

        // Generación limpia usando el alias importado 'Pdf'
        $pdf = Pdf::loadView('admin.productos.pdf', compact('productos', 'fechaEmision', 'horaEmision'));
        
        return $pdf->stream('reporte-ejecutivo-stock.pdf');
    }
}