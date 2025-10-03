<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateOrderRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // Authorization handled by middleware
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'status' => 'sometimes|in:pending,processing,shipped,delivered,cancelled',
            'total' => 'sometimes|numeric|min:0',
            'shipping_address' => 'sometimes|json',
            'billing_address' => 'sometimes|json',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'status.in' => 'Invalid order status. Must be: pending, processing, shipped, delivered, or cancelled.',
            'total.min' => 'Order total must be greater than or equal to 0.',
            'shipping_address.json' => 'Invalid shipping address format.',
            'billing_address.json' => 'Invalid billing address format.',
        ];
    }
}
