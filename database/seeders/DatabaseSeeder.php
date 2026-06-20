<?php

namespace Database\Seeders;

use App\Models\Alumno;
use App\Models\Curso;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $cursos = [
            ['nombre_curso' => 'Programación I', 'turno' => 'Mañana'],
            ['nombre_curso' => 'Base de Datos',   'turno' => 'Tarde'],
            ['nombre_curso' => 'Redes',           'turno' => 'Noche'],
            ['nombre_curso' => 'Ingeniería de Software', 'turno' => 'Mañana'],
        ];

        foreach ($cursos as $curso) {
            Curso::create($curso);
        }

        $alumnos = [
            ['nombre_alumno' => 'Ana Gómez',     'email' => 'ana@example.com',     'id_curso' => 1],
            ['nombre_alumno' => 'Luis Pérez',    'email' => 'luis@example.com',    'id_curso' => 1],
            ['nombre_alumno' => 'María Duarte',  'email' => 'maria@example.com',   'id_curso' => 2],
            ['nombre_alumno' => 'Carlos Ruiz',   'email' => 'carlos@example.com',  'id_curso' => 3],
            ['nombre_alumno' => 'Sofía Benítez', 'email' => 'sofia@example.com',   'id_curso' => 4],
        ];

        foreach ($alumnos as $alumno) {
            Alumno::create($alumno);
        }
    }
}
