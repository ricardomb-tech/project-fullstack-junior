<?php

namespace App\Http\Requests\Client;

use Illuminate\Foundation\Http\FormRequest;

class UpdateClientRequest extends FormRequest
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
        $client = $this->route('client');
        $clientId = is_object($client) ? $client->id : $client;

        return [
            'name' => [
                'sometimes',
                'string',
                'max:255',
                'regex:/^[a-zA-ZÀ-ÿ\s\.\-]+$/'
            ],
            'email' => [
                'sometimes',
                'string',
                'email:rfc,dns',
                'max:255',
                'unique:clients,email,' . $clientId
            ],
            'phone' => [
                'sometimes',
                'nullable',
                'string',
                'max:20',
                'regex:/^[+]?[0-9\s\-\(\)]+$/'
            ],
            'address' => [
                'sometimes',
                'nullable',
                'string',
                'max:500'
            ],
            'document_type' => [
                'sometimes',
                'string',
                'in:CC,NIT,CE,PA,TI'
            ],
            'document_number' => [
                'sometimes',
                'string',
                'max:20',
                'unique:clients,document_number,' . $clientId,
                'regex:/^[0-9\-]+$/'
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
            'name.max' => 'El nombre no puede tener más de 255 caracteres.',
            'name.regex' => 'El nombre solo puede contener letras, espacios, puntos y guiones.',
            'email.email' => 'El formato del correo electrónico no es válido.',
            'email.unique' => 'Este correo electrónico ya está registrado.',
            'phone.regex' => 'El formato del teléfono no es válido.',
            'document_type.in' => 'El tipo de documento debe ser: CC, NIT, CE, PA o TI.',
            'document_number.unique' => 'Este número de documento ya está registrado.',
            'document_number.regex' => 'El número de documento solo puede contener números y guiones.',
        ];
    }
}
