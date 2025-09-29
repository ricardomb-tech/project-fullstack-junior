<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class InvoiceRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $invoiceId = $this->route('invoice') ? $this->route('invoice')->id : null;

        return [
            'invoice_number' => 'sometimes|string|unique:invoices,invoice_number,' . $invoiceId,
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'description' => 'nullable|string|max:1000',
            'subtotal' => 'sometimes|numeric|min:0',
            'tax_amount' => 'sometimes|numeric|min:0',
            'total_amount' => 'sometimes|numeric|min:0',
            'status' => 'sometimes|in:draft,pending,sent,paid,overdue,cancelled',
            'notes' => 'nullable|string|max:1000',

            // Items validation
            'items' => 'required|array|min:1',
            'items.*.description' => 'required|string|max:255',
            'items.*.quantity' => 'required|integer|min:1',
            'items.*.price' => 'required|numeric|min:0',
            'items.*.unit_price' => 'sometimes|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'client_id.required' => 'Client is required',
            'client_id.exists' => 'Selected client does not exist',
            'issue_date.required' => 'Issue date is required',
            'due_date.required' => 'Due date is required',
            'due_date.after_or_equal' => 'Due date must be on or after the issue date',
            'subtotal.numeric' => 'Subtotal must be a number',
            'subtotal.min' => 'Subtotal must be greater than or equal to 0',
            'tax_amount.numeric' => 'Tax amount must be a number',
            'tax_amount.min' => 'Tax amount must be greater than or equal to 0',
            'total_amount.numeric' => 'Total amount must be a number',
            'total_amount.min' => 'Total amount must be greater than or equal to 0',
            'status.in' => 'Status must be one of: draft, pending, sent, paid, overdue, cancelled',
            'invoice_number.unique' => 'Invoice number already exists',

            // Items validation messages
            'items.required' => 'At least one item is required',
            'items.array' => 'Items must be an array',
            'items.min' => 'At least one item is required',
            'items.*.description.required' => 'Item description is required',
            'items.*.description.string' => 'Item description must be text',
            'items.*.description.max' => 'Item description cannot exceed 255 characters',
            'items.*.quantity.required' => 'Item quantity is required',
            'items.*.quantity.integer' => 'Item quantity must be a whole number',
            'items.*.quantity.min' => 'Item quantity must be at least 1',
            'items.*.price.required' => 'Item price is required',
            'items.*.price.numeric' => 'Item price must be a number',
            'items.*.price.min' => 'Item price must be greater than or equal to 0',
            'items.*.unit_price.numeric' => 'Item unit price must be a number',
            'items.*.unit_price.min' => 'Item unit price must be greater than or equal to 0',
        ];
    }
}
