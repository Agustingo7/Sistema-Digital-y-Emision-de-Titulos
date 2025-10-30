<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Alumno extends Model
{
    use HasFactory;

    protected $table = 'tbl_alumnos';

    protected $fillable = [
        'dni',
        'apellido',
        'nombre',
        'curso',
        'fecha_ingreso',
        'division',
        'email',
        'telefono',
        'celular',
        'legajo',
        'descripcion_personalizada',
        'anno',
        'carrera',
        'materia',
        'turno',
        'fecha',
    ];

    
}
