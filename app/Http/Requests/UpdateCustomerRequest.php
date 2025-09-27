<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-customers') ?? true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer')->id;
        
        return [
            'first_name' => 'sometimes|required|string|max:255',
            'last_name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|string|email|max:255|unique:customers,email,' . $customerId,
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'date_of_birth' => 'nullable|date|before:today',
            'status' => 'sometimes|in:active,inactive',
        ];
    }

    public function messages(): array
    {
        return [
            'email.unique' => 'A customer with this email address already exists.',
            'phone.regex' => 'The phone number format is invalid.',
            'date_of_birth.before' => 'Date of birth must be a date in the past.',
        ];
    }
}