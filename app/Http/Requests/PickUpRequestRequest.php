<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PickUpRequestRequest extends FormRequest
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
        $rules = [
            'shipping_company' => 'required|string|max:255',
            'warehouse_location' => 'required|string|max:255',
            'expected_package' => 'required|integer|min:1',
            'pickup_date' => 'required|date|after_or_equal:today',
            'pickup_time' => 'required|date_format:H:i',
            'status' => 'required|in:open,closed',
            'type' => 'required|in:B2B,B2C',
        ];

        // Add user_id validation for admin users
        if (auth()->check() && auth()->user()->type == 0) {
            $rules['user_id'] = 'required|exists:users,id';
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'pickup_time.regex' => 'The pickup time must be in HH:MM format (24-hour).',
        ];
    }
}
