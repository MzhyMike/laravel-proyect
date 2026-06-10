<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\AdminProductoController;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

// --- VISTAS PÚBLICAS ---

Route::get('/', function () {
    return view('welcome');
});

// Catálogo de Productos
Route::get('/about', function () {
    $productos = DB::table('productos')->get();
    return view('about', compact('productos'));
})->name('productos.index');

// Detalle del Producto Individual
Route::get('/producto/{id}', function ($id) {
    $producto = DB::table('productos')->where('id', $id)->first();
    
    if (!$producto) {
        abort(404); // Si alguien pone un ID que no existe, tira error 404
    }
    
    return view('producto', compact('producto'));
})->name('producto.show');

// Detalle de Post y Categorías (Ajusta los controladores si los usabas)
Route::get('/categoria/{slug}', function ($slug) {
    $category = strtoupper($slug);
    $posts = [['title' => 'Sample Post Title', 'slug' => 'sample-post', 'excerpt' => 'This is a test description.']];
    return view('category', compact('category', 'posts'));
});

Route::get('/blog/{slug}', function ($slug) {
    $post = ['title' => 'ARTÍCULO DE EJEMPLO', 'excerpt' => 'Breve resumen del contenido.'];
    return view('show', compact('post'));
});

Route::get('/contacto', function () { return view('contacto'); });

Route::post('/carrito/agregar/{id}', function($id) {
    return back()->with('success', 'Producto agregado al carrito (Simulado)');
})->name('carrito.agregar');


// --- RUTAS DE BREEZE (Usuarios logueados) ---
//Route::get('/dashboard', function () {
  //  return view('dashboard');
//})->middleware(['auth', 'verified'])->name('dashboard');

// --- RUTAS PROTEGIDAS (Solo usuarios logueados) ---
Route::middleware('auth')->group(function () {
    
// VER el carrito
    Route::get('/carrito', function () {
        $carrito = auth()->user()->carrito ?? []; 
        $total = array_sum(array_column($carrito, 'precio'));
        return view('carrito', compact('carrito', 'total'));
    })->name('carrito.index');

// AGREGAR al carrito
    Route::post('/carrito/agregar/{id}', function($id) {
        $producto = DB::table('productos')->where('id', $id)->first();
        if(!$producto) return back()->with('error', 'Producto no encontrado');

        $user = auth()->user();
        $carrito = $user->carrito ?? [];

        $carrito[$id] = [
            "nombre" => $producto->nombre,
            "precio" => $producto->precio,
            "imagen" => $producto->imagen
        ];

        $user->carrito = $carrito;
        $user->save(); // Guardamos en la base de datos

        return back()->with('success', '¡Producto agregado a tu cuenta!');
    })->name('carrito.agregar');

// QUITAR del carrito
    Route::post('/carrito/quitar/{id}', function($id) {
        $user = auth()->user();
        $carrito = $user->carrito ?? [];
        
        if(isset($carrito[$id])) {
            unset($carrito[$id]);
            $user->carrito = $carrito;
            $user->save();
        }
        return back()->with('success', 'Producto eliminado.');
    })->name('carrito.quitar');

    // Ruta para SIMULAR el pago
    Route::post('/carrito/pagar', function() {
        $user = auth()->user();
        $user->carrito = [];
        $user->save();
        return redirect('/')->with('success', '¡Compra realizada con éxito! Preparando tu envío.');
    })->name('carrito.pagar');

    // Las rutas de Breeze que ya tenías
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Vista del formulario de pago
    Route::get('/checkout', function() {
        $carrito = auth()->user()->carrito ?? [];
        if(empty($carrito)) return redirect('/carrito'); // Si está vacío, lo regresamos
        
        $total = array_sum(array_column($carrito, 'precio'));
        return view('checkout', compact('total'));
    })->name('checkout');

    // Procesar el pago simulado
    Route::post('/pagar', function() {
        $user = auth()->user();
        $user->carrito = null; // Vaciamos el carrito en la BD
        $user->save();

        return redirect('/')->with('success', '¡Pago aprobado! Preparando tu envío.');
    })->name('pagar');


// --- PANEL DE ADMINISTRACIÓN (CRUD) Protegido ---
Route::prefix('admin/productos')
    ->name('admin.productos.')
    ->middleware(['auth', \App\Http\Middleware\CheckAdmin::class]) 
    ->group(function () {
        Route::get('/exportar-pdf', [AdminProductoController::class, 'generarPdf'])->name('pdf');
        Route::get('/', [AdminProductoController::class, 'index'])->name('index');
        Route::get('/create', [AdminProductoController::class, 'create'])->name('create');
        Route::post('/', [AdminProductoController::class, 'store'])->name('store');
        Route::get('/{id}/edit', [AdminProductoController::class, 'edit'])->name('edit');
        Route::put('/{id}', [AdminProductoController::class, 'update'])->name('update');
        Route::delete('/{id}', [AdminProductoController::class, 'destroy'])->name('destroy');
});

// Rutas de autenticación de Breeze (Login, Registro, etc.)
require __DIR__.'/auth.php';