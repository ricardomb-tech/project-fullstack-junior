<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class StoreClientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-ZÀ-ÿ\s\.\-]+$/' // Letters, spaces, dots, and hyphens
            ],
            'email' => [
                'required',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:clients,email'
            ],
            'phone' => [
                'nullable',
                'string',
                'max:20',
                'regex:/^[+]?[0-9\s\-\(\)]+$/' // Phone number format
            ],
            'address' => [
                'nullable',
                'string',
                'max:500'
            ],
            'document_type' => [
                'required',
                'string',
                'in:CC,NIT,CE,PA,TI' // Colombian document types
            ],
            'document_number' => [
                'required',
                'string',
                'max:20',
                'unique:clients,document_number',
                'regex:/^[0-9\-]+$/' // Numbers and hyphens only
            ],
            'is_active' => [
                'sometimes',
                'boolean'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'El nombre es requerido.',
            'name.max' => 'El nombre no puede tener más de 255 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras, espacios, puntos y guiones.',
            'email.required' => 'El correo electrónico es requerido.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'phone.regex' => 'El formato del teléfono no es válido.',
            'document_type.required' => 'El tipo de documento es requerido.',
            'document_type.in' => 'El tipo de documento debe ser: CC, NIT, CE, PA o TI.',
            'document_number.required' => 'El número de documento es requerido.',
            'document_number.unique' => 'Este número de documento ya está registrado.',
            'document_number.regex' => 'El número de documento solo puede contener números y guiones.',
        ];
    }

    /**
     * Get custom attribute names for error messages.
     */
    public function attributes(): array
    {
        return [
            'name' => 'nombre',
            'email' => 'correo electrónico',
            'phone' => 'teléfono',
            'address' => 'dirección',
            'document_type' => 'tipo de documento',
            'document_number' => 'número de documento',
        ];
    }
}
