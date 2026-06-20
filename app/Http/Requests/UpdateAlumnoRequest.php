<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAlumnoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'nombre_alumno' => 'required|string|max:255',
            'email'         => ['required', 'email', Rule::unique('alumnos', 'email')->ignore($this->route('alumno'))],
            'id_curso'      => 'required|exists:cursos,id',
        ];
    }

    public function messages(): array
    {
        return [
            'nombre_alumno.required' => '⚠️ El nombre del alumno es obligatorio',
            'email.required'         => '⚠️ El email es obligatorio',
            'email.email'            => '⚠️ El email no tiene un formato válido',
            'email.unique'           => '⚠️ Ese email ya está registrado',
            'id_curso.required'      => '⚠️ Debes seleccionar un curso',
            'id_curso.exists'        => '⚠️ El curso seleccionado no existe',
        ];
    }
}
