<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index() {
        // Los datos de prueba
        $posts = [
            ['title' => 'Mi camino en la programación', 'category' => 'Código', 'excerpt' => 'Cómo empecé con PHP y Laravel...'],
            ['title' => 'Producción musical en FL Studio', 'category' => 'Música', 'excerpt' => 'Tips para superar el bloqueo creativo.'],
            ['title' => 'Preparándome para cálculo', 'category' => 'Estudios', 'excerpt' => 'Mi método para el examen de pensamiento numérico.']
        ];

        return view('welcome', compact('posts'));
    }
} // <--- Esta llave debe ser la ÚLTIMA del archivo