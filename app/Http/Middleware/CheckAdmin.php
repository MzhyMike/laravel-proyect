<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
public function handle(Request $request, Closure $next): Response
{
    // Verificamos si el usuario está logueado Y si es administrador
    if (auth()->check() && auth()->user()->is_admin) {
        return $next($request); // Si no es admin, continúa con la solicitud
    }

    // Si el usuario no está logueado, lo mandamos a la página de login
    if (!auth()->check()) {
        return redirect('/login')->with('error', 'Debes iniciar sesión para acceder a esta sección.');
    }

    // Si no es admin, lo mandamos a la página principal con un mensaje (o un error 403)
    return redirect('/')->with('error', 'Acceso denegado. Zona exclusiva para Admins.');
}
}
