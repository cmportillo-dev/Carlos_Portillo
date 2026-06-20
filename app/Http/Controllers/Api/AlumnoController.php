<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreAlumnoRequest;
use App\Http\Requests\UpdateAlumnoRequest;
use App\Models\Alumno;
use Illuminate\Http\Request;

class AlumnoController extends Controller
{
    // GET /api/alumnos -> lista con filtros (nombre, curso, turno, rango de fechas)
    public function index(Request $request)
    {
        $query = Alumno::with('curso');

        if ($request->filled('nombre')) {
            $query->where('nombre_alumno', 'like', '%' . $request->nombre . '%');
        }

        if ($request->filled('id_curso')) {
            $query->where('id_curso', $request->id_curso);
        }

        if ($request->filled('turno')) {
            $query->whereHas('curso', function ($q) use ($request) {
                $q->where('turno', $request->turno);
            });
        }

        if ($request->filled('fecha_desde')) {
            $query->whereDate('created_at', '>=', $request->fecha_desde);
        }

        if ($request->filled('fecha_hasta')) {
            $query->whereDate('created_at', '<=', $request->fecha_hasta);
        }

        return response()->json($query->orderByDesc('created_at')->get());
    }

    public function store(StoreAlumnoRequest $request)
    {
        $alumno = Alumno::create($request->validated());
        $alumno->load('curso');

        return response()->json([
            'message' => '✅ Alumno registrado con éxito 🎉',
            'alumno'  => $alumno,
        ], 201);
    }

    public function show(Alumno $alumno)
    {
        return response()->json($alumno->load('curso'));
    }

    public function update(UpdateAlumnoRequest $request, Alumno $alumno)
    {
        $alumno->update($request->validated());
        $alumno->load('curso');

        return response()->json([
            'message' => '✏️ Alumno actualizado correctamente 👍',
            'alumno'  => $alumno,
        ]);
    }

    public function destroy(Alumno $alumno)
    {
        $nombre = $alumno->nombre_alumno;
        $alumno->delete();

        return response()->json([
            'message' => "🗑️ {$nombre} fue eliminado",
        ]);
    }
}
