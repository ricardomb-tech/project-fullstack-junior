<?php

namespace App\Http\Requests\Invoice;

use Illuminate\Foundation\Http\FormRequest;

class UpdateInvoiceRequest extends FormRequest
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
        $invoiceId = $this->route('invoice');

        return [
            'client_id' => [
                'sometimes',
                'integer',
                'exists:clients,id'
            ],
            'invoice_number' => [
                'sometimes',
                'string',
                'max:50',
                'unique:invoices,invoice_number,' . $invoiceId
            ],
            'issue_date' => [
                'sometimes',
                'date'
            ],
            'due_date' => [
                'sometimes',
                'date',
                'after:issue_date'
            ],
            'description' => [
                'sometimes',
                'nullable',
                'string',
                'max:1000'
            ],
            'notes' => [
                'sometimes',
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
                'sometimes',
                'array',
                'min:1'
            ],
            'items.*.name' => [
                'required_with:items',
                'string',
                'max:255'
            ],
            'items.*.description' => [
                'nullable',
                'string',
                'max:500'
            ],
            'items.*.quantity' => [
                'required_with:items',
                'integer',
                'min:1',
                'max:999999'
            ],
            'items.*.unit_price' => [
                'required_with:items',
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
                'max:5'
            ],
            'attachments.*' => [
                'file',
                'mimes:pdf,jpeg,jpg,png',
                'max:5120'
            ]
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'client_id.exists' => 'El cliente seleccionado no existe.',
            'invoice_number.unique' => 'Este número de factura ya existe.',
            'due_date.after' => 'La fecha de vencimiento debe ser posterior a la fecha de emisión.',
            'items.min' => 'Se requiere al menos un artículo.',
            'items.*.name.required_with' => 'El nombre del artículo es requerido.',
            'items.*.quantity.required_with' => 'La cantidad es requerida.',
            'items.*.quantity.min' => 'La cantidad debe ser al menos 1.',
            'items.*.unit_price.required_with' => 'El precio unitario es requerido.',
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
        if ($this->has('items')) {
            $items = collect($this->items)->map(function ($item) {
                if (!isset($item['tax_rate'])) {
                    $item['tax_rate'] = 19.00;
                }
                return $item;
            });

            $this->merge(['items' => $items->toArray()]);
        }
    }
}
