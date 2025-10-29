<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use Inertia\Inertia;

class AlumnoController extends Controller
{
    public function index(Request $request)
    {
        $query = Alumno::query();

        // Filtros
        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->where(function ($q) use ($buscar) {
                $q->where('apellido', 'like', "%$buscar%")
                  ->orWhere('nombre', 'like', "%$buscar%")
                  ->orWhere('dni', 'like', "%$buscar%");
            });
        }

        if ($request->filled('anno')) {
            $query->where('anno', $request->anno);
        }

        $alumnos = $query->orderBy('apellido')->get();

        return Inertia::render('Alumnos/Index', [
            'alumnos' => $alumnos,
            'filtros' => $request->only(['buscar', 'anno']),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'dni' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'curso' => 'required|integer',
            'division' => 'required|integer',
            'email' => 'nullable|string',
            'telefono' => 'nullable|string',
            'celular' => 'nullable|string',
            'legajo' => 'nullable|string',
            'descripcion_personalizada' => 'nullable|string',
            'anno' => 'nullable|string',
            'carrera' => 'nullable|integer',
            'materia' => 'nullable|integer',
            'turno' => 'nullable|integer',
            'fecha' => 'nullable|date',
        ]);

        $data['fecha'] = now();

        Alumno::create($data);

        return redirect()->route('alumnos.index');
    }

    public function update(Request $request, Alumno $alumno)
    {
        $data = $request->validate([
            'dni' => 'required|string|max:255',
            'apellido' => 'required|string|max:255',
            'nombre' => 'required|string|max:255',
            'curso' => 'required|integer',
            'division' => 'required|integer',
            'email' => 'nullable|string',
            'telefono' => 'nullable|string',
            'celular' => 'nullable|string',
            'legajo' => 'nullable|string',
            'descripcion_personalizada' => 'nullable|string',
            'anno' => 'nullable|string',
            'carrera' => 'nullable|integer',
            'materia' => 'nullable|integer',
            'turno' => 'nullable|integer',
            'fecha' => 'nullable|date',
        ]);

        $alumno->update($data);

        return redirect()->route('alumnos.index');
    }

    public function destroy(Alumno $alumno)
    {
        $alumno->delete();
        return redirect()->route('alumnos.index');
    }
}
