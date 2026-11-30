<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RequestRol extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
    $isUpdate = $this->isMethod('PUT') || $this->isMethod('PATCH');
    $roleId = $this->route('role') ?? $this->route('id');

    return [
        'nombre' => [
            $isUpdate ? 'sometimes' : 'required',
            'string',
            'max:50',
            Rule::unique('roles', 'nombre')->ignore($roleId, 'id'),
            ],

            'description' => [
                'nullable',
                'string',
            ],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'El campo nombre es obligatorio.',
            'name.string' => 'El campo nombre debe ser texto.',
            'name.unique' => 'El campo nombre ya está registrado.',
            'name.max' => 'El campo nombre no puede exceder :max caracteres.',
            'description.string' => 'El campo descripción debe ser texto.',
        ];
    }
}