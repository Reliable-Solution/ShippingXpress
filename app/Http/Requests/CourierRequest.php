<?php

namespace App\Http\Requests;

use Auth;
use Illuminate\Foundation\Http\FormRequest;

class CourierRequest extends FormRequest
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
            'order_id' => 'required|string|max:254|unique:couriers,order_id',
            'payment_method' => 'required|in:COD,prepaid,reverse',
            'shipping_name' => 'required|string|max:254',
            // 'shipping_lname' => 'nullable|string|max:254',
            'shipping_company_name' => 'nullable|string|max:254',
            'shipping_address_1' => 'required',
            'shipping_address_2' => 'nullable',
            'shipping_pincode' => 'required',
            'shipping_city' => 'required|string|max:254',
            'shipping_state' => 'required|string|max:254',
            'shipping_phone' => 'required|string|max:254',
            'billing_name' => 'required_without:toshipping_checkbox|string|max:254',
            // 'billing_lname' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_company_name' => 'nullable|string|max:254',
            'billing_address_1' => 'required_without:toshipping_checkbox',
            'billing_address_2' => 'nullable',
            'billing_pincode' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_city' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_state' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_phone' => 'required_without:toshipping_checkbox|string|max:100',
            'billing_gst_number' => 'nullable|string|max:100',
            'products' => 'required|array|min:1',
            'products.*.product_name' => 'required|string|max:254',
            'products.*.product_qty' => 'required|string|min:1',
            'products.*.product_price' => 'required|string|max:254',
            'products.*.product_sku' => 'nullable|string|max:254',
            'weight' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'breadth' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'volumetric_weight' => 'required|numeric|min:0',
            'vol_weight' => 'required|numeric|min:0',
            'shipping_charges' => 'required|numeric|min:0',
            'cod_charges' => 'required|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
        ];
    }
}
