<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TicketRequest extends FormRequest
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
        return [
            'awb_number' => 'required|string|max:255|unique:tickets,awb_number,' . $this->route('ticket'),
            'contact_name' => 'string|max:255',
            'contact_phone' => 'required|string|max:20|regex:/^[0-9+\-\s()]+$/',
            'description' => 'nullable|string|max:1000',
            'description1' => 'nullable|string',
            'status' => 'in:open,resolved,closed',
        ];
    }

    /**
     * Get custom messages for validator errors.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'awb_number.required' => 'AWB Number is required.',
            'awb_number.unique' => 'This AWB Number already exists.',
            'contact_name.required' => 'Contact name is required.',
            'contact_phone.required' => 'Contact phone is required.',
            'contact_phone.regex' => 'Please enter a valid phone number.',
            'status.required' => 'Status is required.',
            'status.in' => 'Invalid status selected.',
        ];
    }
}
