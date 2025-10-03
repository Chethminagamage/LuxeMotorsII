<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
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
            'customer_id' => 'sometimes|exists:customers,id',
            'status' => 'sometimes|string|in:pending,confirmed,processing,shipped,delivered,cancelled',
            'total_amount' => 'sometimes|numeric|min:0',
            'shipping_address_id' => 'nullable|exists:addresses,id',
            'notes' => 'nullable|string|max:1000',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'customer_id.exists' => 'The selected customer does not exist.',
            'status.in' => 'The selected status is invalid.',
            'total_amount.numeric' => 'The total amount must be a valid number.',
            'total_amount.min' => 'The total amount must be greater than or equal to 0.',
            'shipping_address_id.exists' => 'The selected shipping address does not exist.',
            'notes.max' => 'Notes cannot exceed 1000 characters.',
        ];
    }
}