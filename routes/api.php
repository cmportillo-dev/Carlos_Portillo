<?php

use App\Http\Controllers\Api\AlumnoController;
use App\Http\Controllers\Api\CursoController;
use Illuminate\Support\Facades\Route;

Route::get('/cursos', [CursoController::class, 'index']);
Route::get('/cursos/arbol', [CursoController::class, 'arbol']);

Route::apiResource('alumnos', AlumnoController::class);
