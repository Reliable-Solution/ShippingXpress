<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use App\Models\Courier;
use App\Models\CourierShippingDetail;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use Illuminate\Support\Facades\Auth;

class OrderApiController extends Controller
{
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required|string|max:254|unique:couriers,order_id',
            'payment_method' => 'required|in:COD,Prepaid',
            // 'courier_category' => 'required|string|in:B2B,B2C',
            'shipping_name' => 'required|string|max:254',
            'shipping_lname' => 'nullable|string|max:254',
            'shipping_company_name' => 'nullable|string|max:254',
            'shipping_address_1' => 'required|string',
            'shipping_address_2' => 'nullable|string',
            'shipping_pincode' => 'required|string',
            'shipping_city' => 'required|string|max:254',
            'shipping_state' => 'required|string|max:254',
            'shipping_phone' => 'required|string|regex:/^[0-9]{10}$/',
            'shipping_Alternative_phoneno' => 'required|string|regex:/^[0-9]{10}$/',
            'toshipping_checkbox' => 'nullable|boolean',
            'billing_name' => 'required_without:toshipping_checkbox|nullable|string|max:254',
            'billing_lname' => 'nullable|string|max:254',
            'billing_company_name' => 'nullable|string|max:254',
            'billing_address_1' => 'required_without:toshipping_checkbox|nullable|string',
            'billing_address_2' => 'nullable|string',
            'billing_pincode' => 'required_without:toshipping_checkbox|nullable|string',
            'billing_city' => 'required_without:toshipping_checkbox|nullable|string|max:254',
            'billing_state' => 'required_without:toshipping_checkbox|nullable|string|max:254',
            'billing_phone' => 'required_without:toshipping_checkbox|nullable|string|regex:/^[0-9]{10}$/',
            'billing_Alternative_phoneNo' => 'required_without:toshipping_checkbox|nullable|string|regex:/^[0-9]{10}$/',
            'billing_gst_number' => 'nullable|string|max:100',
            'products' => 'required|array|min:1',
            'products.*.product_name' => 'required|string|max:254',
            'products.*.product_qty' => 'required|integer|min:1',
            'products.*.product_price' => 'required|numeric|min:0',
            'products.*.product_sku' => 'nullable|string|max:254',
            'weight' => 'required|numeric|min:0.01',
            'length' => 'required|numeric|min:0.1',
            'breadth' => 'required|numeric|min:0.1',
            'height' => 'required|numeric|min:0.1',
            'volumetric_weight' => 'nullable|numeric|min:0',
            'vol_weight' => 'nullable|numeric|min:0',
            'shipping_charges' => 'nullable|numeric|min:0',
            'cod_charges' => 'nullable|numeric|min:0',
            'cod_amt' => 'required_if:payment_method,COD|nullable|numeric|min:0',
            'tax_amount' => 'nullable|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'transport_mode' => 'nullable|string|in:Surface,Air',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();

        try {
            DB::beginTransaction();

            $courier = new Courier();
            $courier->order_id = $request->order_id;
            $courier->courier_category = 'B2C';
            $courier->seller_name = $request->seller_name ?? $user->name;
            $courier->courier_type = $request->payment_method == 'COD' ? 'COD' : 'Prepaid';
            $courier->payment_method = $request->payment_method;
            $courier->courier_status = 0; // 0 for pending, 1 for processed, 2 for cancelled
            $courier->courier_type = 'Forward';
            $weightInKg = floatval($request->weight);
            $courier->weight = (ceil($weightInKg * 2) / 2) * 1000;
            $courier->length = $request->length;
            $courier->breadth = $request->breadth;
            $courier->height = $request->height;
            
            // Volumetric calculation: (L * B * H) / 5000 in grams
            $volWeight = ($request->length * $request->breadth * $request->height) / 5000;
            $courier->volumetric_weight = $request->volumetric_weight ?? ($volWeight * 1000);
            $courier->vol_weight = $request->vol_weight ?? $volWeight;

            $courier->shipping_charges = $request->shipping_charges ?? 0;
            $courier->cod_charges = $request->cod_charges ?? 0;
            $courier->cod_amt = $request->cod_amt ?? 0;
            $courier->tax_amount = $request->tax_amount ?? 0;
            $courier->discount = $request->discount ?? 0;
            $courier->status = 0; // Order state
            $courier->vendor_id = $user->id;
            $courier->warehouse_id = null;
            $courier->transport_mode = $request->transport_mode ?? 'Surface';
            $courier->save();

            // Shipping Details
            $shippingDetail = new CourierShippingDetail();
            $shippingDetail->courier_id = $courier->id;
            $shippingDetail->first_name = $request->shipping_name;
            $shippingDetail->last_name = $request->shipping_lname ?? '';
            $shippingDetail->company_name = $request->shipping_company_name ?? '';
            $shippingDetail->address_1 = $request->shipping_address_1;
            $shippingDetail->address_2 = $request->shipping_address_2 ?? '';
            $shippingDetail->pin_code = $request->shipping_pincode;
            $shippingDetail->city = $request->shipping_city;
            $shippingDetail->state = $request->shipping_state;
            $shippingDetail->phone = $request->shipping_phone;
            $shippingDetail->Alternative_phoneno = $request->shipping_Alternative_phoneno;
            $shippingDetail->save();

            // Billing Details
            $billingDetail = new CourierBillingDetail();
            $billingDetail->courier_id = $courier->id;
            if ($request->toshipping_checkbox) {
                $billingDetail->same_as_shipping = "YES";
                $billingDetail->first_name = $request->shipping_name;
                $billingDetail->last_name = $request->shipping_lname ?? '';
                $billingDetail->company_name = $request->shipping_company_name ?? '';
                $billingDetail->address_1 = $request->shipping_address_1;
                $billingDetail->address_2 = $request->shipping_address_2 ?? '';
                $billingDetail->pin_code = $request->shipping_pincode;
                $billingDetail->city = $request->shipping_city;
                $billingDetail->state = $request->shipping_state;
                $billingDetail->phone = $request->shipping_phone;
                $billingDetail->Alternative_phoneNo = $request->shipping_Alternative_phoneno;
            } else {
                $billingDetail->same_as_shipping = "NO";
                $billingDetail->first_name = $request->billing_name;
                $billingDetail->last_name = $request->billing_lname ?? '';
                $billingDetail->company_name = $request->billing_company_name ?? '';
                $billingDetail->address_1 = $request->billing_address_1;
                $billingDetail->address_2 = $request->billing_address_2 ?? '';
                $billingDetail->pin_code = $request->billing_pincode;
                $billingDetail->city = $request->billing_city;
                $billingDetail->state = $request->billing_state;
                $billingDetail->phone = $request->billing_phone;
                $billingDetail->Alternative_phoneNo = $request->billing_Alternative_phoneNo;
                $billingDetail->gst_number = $request->billing_gst_number ?? '';
            }
            $billingDetail->save();

            // Products
            foreach ($request->products as $prod) {
                $product = new CourierProduct();
                $product->courier_id = $courier->id;
                $product->name = $prod['product_name'];
                $product->qty = $prod['product_qty'];
                $product->amount = $prod['product_price'];
                $product->sku = $prod['product_sku'] ?? null;
                $product->save();
            }

            DB::commit();

            return response()->json([
                'status' => true,
                'message' => 'Order created successfully',
                'data' => [
                    'id' => $courier->id,
                    'order_id' => $courier->order_id
                ]
            ], 201);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json([
                'status' => false,
                'message' => 'Failed to create order. Please try again.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function cancel(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required_without:awb_number|string',
            'awb_number' => 'required_without:order_id|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $query = Courier::where('vendor_id', $user->id);

        if ($request->filled('awb_number')) {
            $query->where('awb_number', $request->awb_number);
        } else {
            $query->where('order_id', $request->order_id);
        }

        $order = $query->first();

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found or does not belong to you.'
            ], 404);
        }

        if ($order->status == 1 && !in_array($order->courier_status, [0, 1])) {
            return response()->json([
                'status' => false,
                'message' => 'This order is already in-transit or shipped and cannot be cancelled.'
            ], 400);
        }

        try {
            $order->courier_status = 2; // Cancelled
            $order->save();

            return response()->json([
                'status' => true,
                'message' => 'Order cancelled successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to cancel order.',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    public function track(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'order_id' => 'required_without:awb_number|string',
            'awb_number' => 'required_without:order_id|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status' => false,
                'message' => 'Validation error',
                'errors' => $validator->errors()
            ], 422);
        }

        $user = Auth::user();
        $query = Courier::where('vendor_id', $user->id);

        if ($request->filled('awb_number')) {
            $query->where('awb_number', $request->awb_number);
        } else {
            $query->where('order_id', $request->order_id);
        }

        $order = $query->first();

        if (!$order) {
            return response()->json([
                'status' => false,
                'message' => 'Order not found or does not belong to you.'
            ], 404);
        }

        $statusLabels = [
            0 => 'Order Created',
            1 => 'Shipment Created',
            2 => 'Order Cancelled',
            3 => 'Ready For Pickup',
            4 => 'Pickup Done',
            5 => 'In Transit',
            6 => 'Reached at Destination',
            7 => 'Out For Delivery',
            8 => 'Delivered',
            9 => 'RTO Order created',
            10 => 'RTO In Transit',
            11 => 'RTO Reached at Destination',
            12 => 'Out For Delivery (RTO)',
            13 => 'RTO Delivered',
            14 => 'NDR'
        ];

        return response()->json([
            'status' => true,
            'data' => [
                'order_id' => $order->order_id,
                'awb_number' => $order->awb_number ?? null,
                'courier_company' => $order->courier_company ?? null,
                'status_code' => $order->courier_status,
                'status_text' => $statusLabels[$order->courier_status] ?? 'Unknown',
                'ndr_status' => $order->ndr_status ?? null,
                'ndr_reason' => $order->ndr_reason ?? null,
                'ndr_comment' => $order->ndr_comment ?? null,
                'created_at' => $order->created_at->format('Y-m-d H:i:s'),
                'updated_at' => $order->updated_at->format('Y-m-d H:i:s')
            ]
        ]);
    }
}
