<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Curso extends Model
{
    protected $fillable = ['nombre_curso', 'turno'];

    // Un curso puede tener muchos alumnos
    public function alumnos()
    {
        return $this->hasMany(Alumno::class, 'id_curso');
    }
}
