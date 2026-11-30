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
        $required = $this->isMethod('POST')
            ? 'required'
            : 'sometimes';

        $id = filter_var(
            $this->route('id'),
            FILTER_VALIDATE_INT
        ) ?: null;

        return [
            'name' => [
                $required,
                'required',
                'string',
                'max:100',
                Rule::unique('roles', 'name')->ignore($id),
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