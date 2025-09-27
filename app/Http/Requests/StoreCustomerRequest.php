<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('manage-customers') ?? true;
    }

    public function rules(): array
    {
        return [
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone' => 'nullable|string|max:20|regex:/^[\d\s\-\+\(\)]+$/',
            'date_of_birth' => 'nullable|date|before:today',
            'status' => 'in:active,inactive',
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