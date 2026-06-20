<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Curso;
use Illuminate\Http\Request;

class CursoController extends Controller
{
    // GET /api/cursos?search=texto  -> usado por el <select> buscable (carga al escribir)
    public function index(Request $request)
    {
        $query = Curso::query();

        if ($request->filled('search')) {
            $query->where('nombre_curso', 'like', '%' . $request->search . '%');
        }

        return response()->json($query->orderBy('nombre_curso')->limit(20)->get());
    }

    // GET /api/cursos/arbol -> cursos con sus alumnos anidados (vista tipo árbol)
    public function arbol()
    {
        $cursos = Curso::with('alumnos')->orderBy('nombre_curso')->get();

        return response()->json($cursos);
    }
}
