<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestProyecto extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
        $routeProyecto = $this->route('proyecto') ?? $this->route('project') ?? $this->route('id');
        $proyectoId = is_object($routeProyecto) ? $routeProyecto->getKey() : $routeProyecto;

        return [
            'usuario_id' => [
                $isUpdate ? 'sometimes' : 'required',
                'integer',
                'exists:usuario,id',
            ],

            'codigo' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:50',
                Rule::unique('proyectos', 'codigo')->ignore($proyectoId),
            ],

            'nombre' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:150',
            ],

            'descripcion' => [
                'nullable',
                'string',
            ],

            'fecha_inicio' => [
                $isUpdate ? 'sometimes' : 'required',
                'date_format:Y-m-d',
            ],

            'fecha_fin' => [
                'nullable',
                'date_format:Y-m-d',
                'after_or_equal:fecha_inicio',
            ],

            'estado' => [
                $isUpdate ? 'sometimes' : 'required',
                'string',
                'max:30',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'user_id.required' => 'El usuario es obligatorio.',
            'user_id.integer' => 'El ID del usuario debe ser un número entero.',
            'user_id.exists' => 'El usuario seleccionado no existe.',

            'codigo.required' => 'El código del proyecto es obligatorio.',
            'codigo.string' => 'El código debe ser una cadena de texto.',
            'codigo.max' => 'El código no puede superar los 50 caracteres.',
            'codigo.unique' => 'El código del proyecto ya está registrado.',

            'nombre.required' => 'El nombre del proyecto es obligatorio.',
            'nombre.string' => 'El nombre debe ser una cadena de texto.',
            'nombre.max' => 'El nombre no puede superar los 150 caracteres.',

            'descripcion.string' => 'La descripción debe ser una cadena de texto.',

            'fecha_inicio.required' => 'La fecha de inicio es obligatoria.',
            'fecha_inicio.date_format' => 'La fecha de inicio debe tener el formato AAAA-MM-DD.',

            'fecha_fin.date_format' => 'La fecha de finalización debe tener el formato AAAA-MM-DD.',
            'fecha_fin.after_or_equal' => 'La fecha de finalización no puede ser anterior a la fecha de inicio.',

            'estado.required' => 'El estado del proyecto es obligatorio.',
            'estado.string' => 'El estado debe ser una cadena de texto.',
            'estado.max' => 'El estado no puede superar los 30 caracteres.',
        ];
    }
}