<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Foundation\Http\FormRequest;

class RateCalculatorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return Auth::check();
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\Rule|array|string>
     */
    public function rules(): array
    {
        return [
            'origin_pincode' => 'required|string|max:10',
            'destination_pincode' => 'required|string|max:10',
            'weight' => 'required|numeric|min:0.01',
            'length' => 'required|numeric|min:1',
            'height' => 'required|numeric|min:1',
            'breadth' => 'required|numeric|min:1',
            'order_value' => 'required_if:order_type,Cod|nullable|numeric|min:0',
            'order_type' => 'required|in:Prepaid,Cod',
            'vendor_id' => 'nullable|exists:users,id',
        ];
    }

    /**
     * Get the error messages for the defined validation rules.
     *
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'origin_pincode.required' => 'The origin pincode is required.',
            'origin_pincode.max' => 'The origin pincode must not exceed 10 characters.',
            'destination_pincode.required' => 'The destination pincode is required.',
            'destination_pincode.max' => 'The destination pincode must not exceed 10 characters.',
            'weight.required' => 'The weight is required.',
            'weight.numeric' => 'The weight must be a number.',
            'weight.min' => 'The weight must be at least 0.01 KG.',
            'length.required' => 'The length is required.',
            'length.numeric' => 'The length must be a number.',
            'length.min' => 'The length must be at least 1 cm.',
            'height.required' => 'The height is required.',
            'height.numeric' => 'The height must be a number.',
            'height.min' => 'The height must be at least 1 cm.',
            'breadth.required' => 'The breadth is required.',
            'breadth.numeric' => 'The breadth must be a number.',
            'breadth.min' => 'The breadth must be at least 1 cm.',
            'order_value.required_if' => 'The order value is required when order type is COD.',
            'order_value.numeric' => 'The order value must be a number.',
            'order_value.min' => 'The order value must be at least 0.',
            'order_type.required' => 'The order type is required.',
            'order_type.in' => 'The selected order type is invalid.',
        ];
    }
} 