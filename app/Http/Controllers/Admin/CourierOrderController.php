<?php

namespace App\Http\Controllers\Admin;

use DataTables;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Http\Requests\CourierRequest;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use App\Models\CourierShippingDetail;

class CourierOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {                
        if ($request->ajax()) {            
            $type=isset($request->type)?$request->type:'';

            if($type=='not-ship')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('status','=',0)->latest()->get();
            }
            else if($type=='cancel')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('status','=',2)->latest()->get();
            }
            else
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->latest()->get();
            }
            
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){

                        $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
    
                        return $btn;
                })
                ->rawColumns(['action']) 
                ->make(true);
        }
        $type=isset($_GET['type'])?$_GET['type']:'all';
        
        $nonShipCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('status','=',0)->latest()->count();        
        $cancelCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('status','=',2)->latest()->count();        
        $allCount = Courier::with([ 'billingDetail', 'firstProduct' ])->latest()->count();        
        
        return view('admin.orders.index',compact('type','nonShipCount','cancelCount','allCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $orderType=isset($_GET['ordertype'])?$_GET['ordertype']:'';
        
        if($orderType=='Reverse')
        {
            return view('admin.orders.reverseOrderCreate');
        }
        else
        {
            return view('admin.orders.create');
        }        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourierRequest $request)
    {
        $type='Forward';
        $type=isset($_GET['ordertype'])?$_GET['ordertype']:'';

        $resonse = DB::transaction(function () use ($request) {
            $courier = new Courier();
            $courier->order_id = $request->order_id;
            $courier->courier_category = 'B2C';
            $courier->courier_type = 'forward';
            $courier->payment_method = $request->payment_method;
            $courier->weight = $request->weight;
            $courier->length = $request->length;
            $courier->breadth = $request->breadth;
            $courier->height = $request->height;
            $courier->volumetric_weight = $request->volumetric_weight; // In Grams
            $courier->vol_weight = $request->vol_weight; // In KG
            $courier->shipping_charges = $request->shipping_charges;
            $courier->cod_charges = $request->cod_charges;
            $courier->tax_amount = $request->tax_amount;
            $courier->discount = $request->discount;
            $courier->status = 0; // 0 = Orders, 1 = Shipments
            $courier->save();

            $courierShippingDetail = new CourierShippingDetail();
            $courierShippingDetail->courier_id = $courier->id;
            $courierShippingDetail->first_name = $request->shipping_name;
            $courierShippingDetail->last_name = $request->shipping_lname;
            $courierShippingDetail->company_name = $request->shipping_company_name;
            $courierShippingDetail->address_1 = $request->shipping_address_1;
            $courierShippingDetail->address_2 = $request->shipping_address_2;
            $courierShippingDetail->pin_code = $request->shipping_pincode;
            $courierShippingDetail->city = $request->shipping_city;
            $courierShippingDetail->state = $request->shipping_state;
            $courierShippingDetail->phone = $request->shipping_phone;
            $courierShippingDetail->save();

            $courierBillingDetail = new CourierBillingDetail();
            $courierBillingDetail->courier_id = $courier->id;
            if ($request->toshipping_checkbox) {
                $courierBillingDetail->same_as_shipping = "YES"; // enum
            }
            $courierBillingDetail->first_name = $request->billing_name;
            $courierBillingDetail->last_name = $request->billing_lname;
            $courierBillingDetail->company_name = $request->billing_company_name;
            $courierBillingDetail->address_1 = $request->billing_address_1;
            $courierBillingDetail->address_2 = $request->billing_address_2;
            $courierBillingDetail->pin_code = $request->billing_pincode;
            $courierBillingDetail->city = $request->billing_city;
            $courierBillingDetail->state = $request->billing_state;
            $courierBillingDetail->phone = $request->billing_phone;
            $courierBillingDetail->gst_number = $request->billing_gst_number;
            $courierBillingDetail->save();

            foreach ($request->products as $key => $product) {
                $courierProduct = new CourierProduct();
                $courierProduct->courier_id = $courier->id;
                $courierProduct->name = $product['product_name'];
                $courierProduct->qty = $product['product_qty'] ?? 1;
                $courierProduct->amount = $product['product_price'];
                $courierProduct->sku = $product['product_sku'] ?? NULL;
                $courierProduct->save();
            }

            return true;
        });

        if ($resonse == true) {
            return redirect()->route('admin.orders.index')->with('success', __('Order Created Successfully'));
        }

        return redirect()->back()->with('error', __('Something Went Wrong.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $courier = Courier::findOrFail($id);
        return view('admin.orders.show', compact('courier'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
