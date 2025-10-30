<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use Inertia\Inertia;

class AlumnoController extends Controller
{
    /**
     * 📋 Listar alumnos con filtros
     */
    public function index(Request $request)
{
    $query = Alumno::query();

    // Filtrado por texto
    if ($request->filled('buscar')) {
        $buscar = $request->buscar;
        $query->where(function ($q) use ($buscar) {
            $q->where('nombre', 'like', "%$buscar%")
              ->orWhere('apellido', 'like', "%$buscar%")
              ->orWhere('dni', 'like', "%$buscar%");
        });
    }

    // Filtrado por curso
    if ($request->filled('curso')) {
        $query->where('curso', $request->curso);
    }

    // Orden de carga: primero el más antiguo
    $alumnos = $query->orderBy('created_at', 'asc')->get();

    return Inertia::render('Alumnos/Index', [
        'alumnos' => $alumnos,
        'filtros' => $request->only(['buscar', 'curso']),
    ]);
}

    /**
     * 🟢 Crear alumno
     */
    public function store(Request $request)
    {
$data = $request->validate([
    'dni' => 'required|string|size:8|unique:tbl_alumnos,dni',
    'apellido' => 'required|string|max:255',
    'nombre' => 'required|string|max:255',
    'curso' => 'required|string|max:255',
    'fecha_ingreso' => 'required|date',
    'carrera' => 'required|string|max:255',
    'email' => 'nullable|email|max:255|unique:tbl_alumnos,email', // ✅ email único
], [
    'dni.unique' => '⚠️ El DNI ya ha sido registrado',
    'dni.size' => '⚠️ El DNI debe tener exactamente 8 caracteres',
    'email.unique' => '⚠️ El correo electrónico ya está registrado', // ✅ mensaje en español
]);


        Alumno::create($data);

        return redirect()->route('alumnos.index')->with('success', 'Alumno agregado correctamente.');
    }

    /**
     * 🟡 Actualizar alumno
     */
    public function update(Request $request, Alumno $alumno)
    {
$data = $request->validate([
    'dni' => 'required|string|size:8|unique:tbl_alumnos,dni,' . $alumno->id,
    'apellido' => 'required|string|max:255',
    'nombre' => 'required|string|max:255',
    'curso' => 'required|string|max:255',
    'fecha_ingreso' => 'required|date',
    'carrera' => 'required|string|max:255',
    'email' => 'nullable|email|max:255|unique:tbl_alumnos,email,' . $alumno->id, // ✅ excluir actual
], [
    'dni.unique' => '⚠️ El DNI ya ha sido registrado',
    'dni.size' => '⚠️ El DNI debe tener exactamente 8 caracteres',
    'email.unique' => '⚠️ El correo electrónico ya está registrado',
]);

        $alumno->update($data);

        return redirect()->route('alumnos.index')->with('success', 'Alumno actualizado correctamente.');
    }

    /**
     * 🔴 Eliminar alumno
     */
    public function destroy(Alumno $alumno)
    {
        $alumno->delete();

        return redirect()->route('alumnos.index')->with('success', 'Alumno eliminado correctamente.');
    }
}