<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class StoreInvoiceRequest extends FormRequest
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
            'client_id' => [
                'required',
                'integer',
                'exists:clients,id'
            ],
            'invoice_number' => [
                'sometimes',
                'string',
                'max:50',
                'unique:invoices,invoice_number'
            ],
            'issue_date' => [
                'required',
                'date',
                'after_or_equal:today'
            ],
            'due_date' => [
                'required',
                'date',
                'after:issue_date'
            ],
            'description' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'notes' => [
                'nullable',
                'string',
                'max:1000'
            ],
            'status' => [
                'sometimes',
                'string',
                'in:draft,sent,paid,overdue,cancelled'
            ],
            'items' => [
                'required',
                'array',
                'min:1'
            ],
            'items.*.name' => [
                'required',
                'string',
                'max:255'
            ],
            'items.*.description' => [
                'nullable',
                'string',
                'max:500'
            ],
            'items.*.quantity' => [
                'required',
                'integer',
                'min:1',
                'max:999999'
            ],
            'items.*.unit_price' => [
                'required',
                'numeric',
                'min:0',
                'max:999999.99'
            ],
            'items.*.tax_rate' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100'
            ],
            'attachments' => [
                'sometimes',
                'array',
                'max:5' // Maximum 5 attachments
            ],
            'attachments.*' => [
                'file',
                'mimes:pdf,jpeg,jpg,png',
                'max:5120' // 5MB max
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'client_id.required' => 'El cliente es requerido.',
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'invoice_number.unique' => 'Este número de factura ya existe.',
            'issue_date.required' => 'La fecha de emisión es requerida.',
            'issue_date.after_or_equal' => 'La fecha de emisión no puede ser anterior a hoy.',
            'due_date.required' => 'La fecha de vencimiento es requerida.',
            'due_date.after' => 'La fecha de vencimiento debe ser posterior a la fecha de emisión.',
            'items.required' => 'Se requiere al menos un artículo.',
            'items.min' => 'Se requiere al menos un artículo.',
            'items.*.name.required' => 'El nombre del artículo es requerido.',
            'items.*.quantity.required' => 'La cantidad es requerida.',
            'items.*.quantity.min' => 'La cantidad debe ser al menos 1.',
            'items.*.unit_price.required' => 'El precio unitario es requerido.',
            'items.*.unit_price.min' => 'El precio unitario debe ser mayor o igual a 0.',
            'attachments.max' => 'Máximo 5 archivos adjuntos permitidos.',
            'attachments.*.mimes' => 'Los archivos deben ser PDF, JPEG, JPG o PNG.',
            'attachments.*.max' => 'Cada archivo no puede exceder 5MB.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Set default tax rate if not provided
        if ($this->has('items')) {
            $items = collect($this->items)->map(function ($item) {
                if (!isset($item['tax_rate'])) {
                    $item['tax_rate'] = 19.00; // Default IVA in Colombia
                }
                return $item;
            });

            $this->merge(['items' => $items->toArray()]);
        }
    }
}
