<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreProductRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        // Only authenticated users can create products
        // In a real app, you might check for admin role
        return auth()->check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'brand' => 'required|string|max:255',
            'model' => 'required|string|max:255',
            'year' => 'required|integer|min:1900|max:' . (date('Y') + 1),
            'price' => 'required|numeric|min:0|max:99999999.99',
            'odometer_km' => 'nullable|integer|min:0|max:999999',
            'status' => 'nullable|string|in:available,sold,pending',
            'admin_id' => 'nullable|exists:admins,id'
        ];
    }

    /**
     * Get custom error messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'brand.required' => 'The vehicle brand is required.',
            'model.required' => 'The vehicle model is required.',
            'year.required' => 'The manufacturing year is required.',
            'year.min' => 'The year must be 1900 or later.',
            'year.max' => 'The year cannot be more than next year.',
            'price.required' => 'The price is required.',
            'price.numeric' => 'The price must be a valid number.',
            'price.min' => 'The price cannot be negative.',
            'odometer_km.integer' => 'The odometer reading must be a whole number.',
            'status.in' => 'The status must be either available, sold, or pending.',
        ];
    }

    /**
     * Get custom attributes for validator errors.
     *
     * @return array<string, string>
     */
    public function attributes(): array
    {
        return [
            'odometer_km' => 'odometer reading',
            'admin_id' => 'administrator',
        ];
    }
}