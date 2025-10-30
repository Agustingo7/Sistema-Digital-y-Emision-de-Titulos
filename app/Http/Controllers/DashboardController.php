<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Alumno;
use Inertia\Inertia;

class DashboardController extends Controller
{
    /**
     * Muestra el dashboard principal con estadísticas
     */
    public function index()
    {
        $alumnos = Alumno::orderBy('apellido')->get();

        return Inertia::render('Dashboard', [
            'alumnos' => $alumnos,
        ]);
    }
}