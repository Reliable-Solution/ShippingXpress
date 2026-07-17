<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class WarehouseRequest extends FormRequest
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
             // Basic details
            'type'          => 'required|string|in:B2B,B2C',
            'CompanyName'   => 'required|string|max:255',
            'warehouse_name' => 'required|string|max:255',
            'contact_name'   => 'nullable|string|max:255',
            'contact_number' => 'nullable|string|max:20',

            // Address
            'address'   => 'nullable|string',
            'zip_code'  => 'nullable|string|max:10',
            'country'   => 'required|string|max:100',
            'state'     => 'nullable|string|max:100',
            'city'      => 'nullable|string|max:100',

            // Label info
            'label_logo' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'label_note' => 'nullable|string|max:255',

            // Status
            'status'     => 'required|boolean',
            'is_default' => 'required|boolean',

            // ✅ JSON checkbox data
            'label_settings'   => 'nullable|array',
            'label_settings.*' => 'in:1,true,on',
        ];
    }

    public function messages(): array
    {
        return [
            'type.required'           => 'Warehouse type is required.',
            'type.in'                 => 'Warehouse type must be B2B or B2C.',
            'company_name.required'   => 'Company name is required.',
            'warehouse_name.required' => 'Warehouse name is required.',
            'country.required'        => 'Country is required.',
            'status.required'         => 'Status is required.',
            'is_default.required'     => 'Default status is required.',
            'label_logo.image'        => 'Label logo must be an image.',
        ];
    }
}
