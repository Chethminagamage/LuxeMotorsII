<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CreateOrderRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'shipping_address_id' => 'required|exists:addresses,id',
            'payment_method' => 'required|string|in:credit_card,debit_card,paypal,bank_transfer',
            'notes' => 'nullable|string|max:500'
        ];
    }

    public function messages(): array
    {
        return [
            'shipping_address_id.exists' => 'The selected shipping address is invalid.',
            'payment_method.in' => 'The selected payment method is not supported.',
            'notes.max' => 'Notes cannot exceed 500 characters.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Check if the address belongs to the authenticated user
            if ($this->shipping_address_id) {
                $address = \App\Models\Address::find($this->shipping_address_id);
                if ($address && $address->customer_id !== auth()->id()) {
                    $validator->errors()->add('shipping_address_id', 'You can only use your own addresses.');
                }
            }

            // Check if cart is not empty
            $cart = \App\Models\Cart::with('items')->where('customer_id', auth()->id())->first();
            if (!$cart || $cart->items->isEmpty()) {
                $validator->errors()->add('cart', 'Your cart is empty. Please add items before placing an order.');
            }
        });
    }
}