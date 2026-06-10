<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class CursoController extends Controller
{
    //
    private $cursos = [
    ['id' => 1, 'nombre' => 'Laravel Pro', 'precio' => 45, 'duracion' => '30h', 'nivel' => 'Intermedio', 'img' => 'https://images.unsplash.com/photo-1599507593499-a3f7d7d97667?w=400'],
    ['id' => 2, 'nombre' => 'React & Next.js', 'precio' => 50, 'duracion' => '25h', 'nivel' => 'Avanzado', 'img' => 'https://images.unsplash.com/photo-1633356122544-f134324a6cee?w=400'],
    ['id' => 3, 'nombre' => 'Python para IA', 'precio' => 60, 'duracion' => '40h', 'nivel' => 'Básico', 'img' => 'https://images.unsplash.com/photo-1527474305487-b87b222841cc?w=400'],
    ['id' => 4, 'nombre' => 'Ciberseguridad 101', 'precio' => 40, 'duracion' => '15h', 'nivel' => 'Básico', 'img' => 'https://images.unsplash.com/photo-1550751827-4bd374c3f58b?w=400'],
    ['id' => 5, 'nombre' => 'Node.js Backend', 'precio' => 35, 'duracion' => '20h', 'nivel' => 'Intermedio', 'img' => 'https://images.unsplash.com/photo-1502945015378-0e284ca1a5be?w=400'],
    ['id' => 6, 'nombre' => 'Diseño UI/UX', 'precio' => 30, 'duracion' => '12h', 'nivel' => 'Básico', 'img' => 'https://images.unsplash.com/photo-1586717791821-3f44a563eb4c?w=400'],
    ['id' => 7, 'nombre' => 'AWS Cloud Foundations', 'precio' => 55, 'duracion' => '22h', 'nivel' => 'Avanzado', 'img' => 'https://images.unsplash.com/photo-1451187580459-43490279c0fa?w=400'],
    ['id' => 8, 'nombre' => 'Base de Datos NoSQL', 'precio' => 38, 'duracion' => '18h', 'nivel' => 'Intermedio', 'img' => 'https://images.unsplash.com/photo-1544383835-bda2bc66a55d?w=400'],
    ];

    public function inicio()
    {
        return view('inicio');
    }

    public function cursos()
    {
        $cursos = $this->cursos;
        return view('cursos', compact('cursos'));
    }

   public function detalle($id)
{
    // Usamos firstWhere para obtener el objeto individual, no una lista
    $curso = collect($this->cursos)->firstWhere('id', $id);

    // Si el ID no existe, lanzamos un error 404
    if (!$curso) {
        abort(404);
    }

    return view('detalle', compact('curso'));
}

    public function contacto()
    {
        return view('contacto');
    }
}