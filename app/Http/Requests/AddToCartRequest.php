<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class AddToCartRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1|max:10'
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.exists' => 'The selected product does not exist.',
            'quantity.max' => 'You cannot add more than 10 items at once.',
            'quantity.min' => 'Quantity must be at least 1.',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            if ($this->product_id) {
                $product = \App\Models\Product::find($this->product_id);
                if ($product && $product->status !== 'available') {
                    $validator->errors()->add('product_id', 'This product is currently not available.');
                }
            }
        });
    }
}