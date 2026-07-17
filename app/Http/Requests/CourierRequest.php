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
            'payment_method' => 'required|in:COD,Prepaid,reverse',
            'shipping_name' => 'required|string|max:254',
            'seller_name' => 'nullable|string|min:3',
            // 'shipping_lname' => 'nullable|string|max:254',
            'shipping_company_name' => 'nullable|string|max:254',
            'shipping_address_1' => 'required',
            'shipping_address_2' => 'nullable',
            'shipping_pincode' => 'required',
            'shipping_city' => 'required|string|max:254',
            'shipping_state' => 'required|string|max:254',
            'shipping_phone' => 'required|string|regex:/^[0-9]{10}$/|max:10',
            'shipping_Alternative_phoneno' => 'required|string|regex:/^[0-9]{10}$/|max:10',
            'billing_name' => 'required_without:toshipping_checkbox|string|max:254',
            // 'billing_lname' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_company_name' => 'nullable|string|max:254',
            'billing_address_1' => 'required_without:toshipping_checkbox',
            'billing_address_2' => 'nullable',
            'billing_pincode' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_city' => 'required_without:toshipping_checkbox|string|max:254',
            'billing_state' => 'required_without:toshipping_checkbox|string|max:254',
            // 'billing_phone' => 'required_without:toshipping_checkbox|string|max:100',
            'billing_phone' => 'required_without:toshipping_checkbox|string|regex:/^[0-9]{10}$/|max:10',
            'billing_Alternative_phoneNo'=> 'required_without:toshipping_checkbox|string|regex:/^[0-9]{10}$/|max:10',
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
            'cod_amt' => 'required_if:payment_method,COD|nullable|numeric|min:0',
            'tax_amount' => 'required|numeric|min:0',
            'discount' => 'required|numeric|min:0',
            'inv_num' => 'required_if:courier_category,B2B|nullable|string',
            'inv_amt' => 'required_if:courier_category,B2B|nullable|numeric',
            'box_count' => 'required_if:courier_category,B2B|nullable|integer|min:1',
            'description' => 'required_if:courier_category,B2B|nullable|string',
            'doc_file' => 'required_if:courier_category,B2B|nullable|file|mimes:png,jpg,jpeg,pdf|max:20480',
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
            'seller_name.min' => 'The seller name must be at least 3 characters.',
            // 'order_id.required' => 'The order ID is required.',
            // 'order_id.unique' => 'The order ID must be unique.',
            // 'payment_method.required' => 'The payment method is required.',
            // 'payment_method.in' => 'The selected payment method is invalid.',
            // 'shipping_name.required' => 'The shipping name is required.',
            // 'shipping_address_1.required' => 'The shipping address 1 is required.',
            // 'shipping_pincode.required' => 'The shipping pincode is required.',
            // 'shipping_city.required' => 'The shipping city is required.',
            // 'shipping_state.required' => 'The shipping state is required.',
            'shipping_phone.required' => 'The shipping phone is required.',
            'shipping_phone.regex' => 'The shipping phone must be a valid 10-digit number.',
            // 'billing_name.required_without' => 'The billing name is required when the toshipping checkbox is not checked.',
            // 'billing_address_1.required_without' => 'The billing address 1 is required when the toshipping checkbox is not checked.',
            // 'billing_pincode.required_without' => 'The billing pincode is required when the toshipping checkbox is not checked.',
            // 'billing_city.required_without' => 'The billing city is required when the toshipping checkbox is not checked.',
            // 'billing_state.required_without' => 'The billing state is required when the toshipping checkbox is not checked.',
            'billing_phone.required_without' => 'The billing phone is required when the toshipping checkbox is not checked.',
            'billing_phone.regex' => 'The billing phone must be a valid 10-digit number.',
            // 'products.required' => 'At least one product is required.',
            // 'products.*.product_name.required' => 'The product name is required.',
            // 'products.*.product_qty.required' => 'The product quantity is required.',
            // 'products.*.product_price.required' => 'The product price is required.',
            // 'weight.required' => 'The weight is required.',
            // 'weight.numeric' => 'The weight must be a number.',
            // 'length.required' => 'The length is required.',
            // 'length.numeric' => 'The length must be a number.',
            // 'breadth.required' => 'The breadth is required.',
            // 'breadth.numeric' => 'The breadth must be a number.',
            // 'height.required' => 'The height is required.',
            // 'height.numeric' => 'The height must be a number.',
            // 'volumetric_weight.required' => 'The volumetric weight is required.',
            // 'volumetric_weight.numeric' => 'The volumetric weight must be a number.',
            // 'vol_weight.required' => 'The volumetric weight is required.',
            // 'vol_weight.numeric' => 'The volumetric weight must be a number.',
            // 'shipping_charges.required' => 'The shipping charges are required.',
            // 'shipping_charges.numeric' => 'The shipping charges must be a number.',
            // 'cod_charges.required' => 'The COD charges are required.',
            // 'cod_charges.numeric' => 'The COD charges must be a number.',
            // 'tax_amount.required' => 'The tax amount is required.',
            // 'tax_amount.numeric' => 'The tax amount must be a number.',
            // 'discount.required' => 'The discount is required.',
            // 'discount.numeric' => 'The discount must be a number.',
        ];
    }
}
