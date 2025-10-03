<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->guard('admin')->check();
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'customer_id' => 'required|exists:customers,id',
            'status' => 'nullable|string|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'total_amount' => 'required|numeric|min:0',
            'shipping_address_id' => 'nullable|exists:addresses,id',
            'notes' => 'nullable|string|max:1000',
            'items' => 'nullable|array',
            'items.*.product_id' => 'required_with:items|exists:products,id',
            'items.*.quantity' => 'required_with:items|integer|min:1',
            'items.*.unit_price' => 'required_with:items|numeric|min:0',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'customer_id.required' => 'Please select a customer for this order.',
            'customer_id.exists' => 'The selected customer does not exist.',
            'total_amount.required' => 'Please enter the total amount for this order.',
            'total_amount.numeric' => 'The total amount must be a valid number.',
            'total_amount.min' => 'The total amount must be greater than or equal to 0.',
            'items.*.product_id.required_with' => 'Each order item must have a product selected.',
            'items.*.product_id.exists' => 'One or more selected products do not exist.',
            'items.*.quantity.required_with' => 'Each order item must have a quantity specified.',
            'items.*.quantity.integer' => 'The quantity must be a whole number.',
            'items.*.quantity.min' => 'The quantity must be at least 1.',
            'items.*.unit_price.required_with' => 'Each order item must have a unit price specified.',
            'items.*.unit_price.numeric' => 'The unit price must be a valid number.',
            'items.*.unit_price.min' => 'The unit price must be greater than or equal to 0.',
        ];
    }

    /**
     * Prepare the data for validation.
     */
    protected function prepareForValidation(): void
    {
        // Calculate total amount from items if not provided
        if (!$this->has('total_amount') && $this->has('items')) {
            $total = collect($this->items)->sum(function ($item) {
                return ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0);
            });
            
            $this->merge([
                'total_amount' => $total
            ]);
        }

        // Set default status if not provided
        if (!$this->has('status')) {
            $this->merge([
                'status' => 'pending'
            ]);
        }
    }
}