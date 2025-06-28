<?php

namespace App\Http\Controllers\Admin;

use DataTables;
use Auth;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Exports\ShipmentSummaryExport;
use App\Http\Requests\CourierRequest;
use App\Models\CourierBillingDetail;
use App\Models\CourierProduct;
use App\Models\CourierShippingDetail;
use App\Models\courier_qc_question;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\Remittance;
use App\Exports\RemittanceExport;
use Barryvdh\DomPDF\Facade\Pdf;

class CourierOrderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function indexOld(Request $request)
    {                
        if ($request->ajax()) {            
            $type=isset($request->type)?$request->type:'';

            if($type=='not-ship')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->where('is_deleted','=',0)->latest()->get();
            }
            else if($type=='cancel')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->where('is_deleted','=',0)->latest()->get();
            }
            else
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('is_deleted','=',0)->latest()->get();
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
        
        $nonShipCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->where('is_deleted','=',0)->latest()->count();
        $cancelCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->where('is_deleted','=',0)->latest()->count();        
        $allCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('is_deleted','=',0)->latest()->count();        
        
        return view('admin.orders.index',compact('type','nonShipCount','cancelCount','allCount'));
    }

    public function index(Request $request)
    {
        if(Auth::user()->type == 1){
            abort(403, "You don't have permission to access this page.");
        }

        if ($request->ajax()) {            
            $type = $request->input('type', '');

            // Base query
            $query = Courier::with(['billingDetail', 'firstProduct', 'vendor'])
                ->where('is_deleted', 0);

            // Apply filters based on type
            if ($type == 'not-ship') {
                $query->where('courier_status', 0);
            } elseif ($type == 'cancel') {
                $query->where('courier_status', 2);
            }

            // Order by latest
            $query->latest();

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('order_id', 'like', "%{$search}%")
                                ->orWhere('vendor_order_no', 'like', "%{$search}%")
                                ->orWhere('created_at', 'like', "%{$search}%")
                                ->orWhere(function ($q4) use ($search) {
                                    $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                })
                                ->orWhere('payment_method', 'like', "%{$search}%")
                                ->orWhere('weight', 'like', "%{$search}%")
                                ->orWhereHas('billingDetail', function ($q2) use ($search) {
                                    $q2->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                })
                                ->orWhereHas('products', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%"); // Make sure 'name' exists in your DB
                                });
                        });
                    }
                })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('vendor_order_no', function ($row) {
                    if ($row->vendor_order_no && $row->vendor_order_no > 0) {
                        $url = route('admin.track_order', ['awbno' => $row->vendor_order_no]);
                        return '<a href="' . $url . '" target="_blank">' . $row->vendor_order_no . '</a>';
                    }
                    return '';
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('label', function ($row) {
                    $newUrl = route('admin.labelPrint', ['orderId' => $row->id]);
                    if ($row->courier_status >= 1 && in_array($row->courier_company, ['xpressbee', 'delhivery'])) {
                        return '<a href="' . $newUrl . '" target="_blank"><i class="fa fa-tag" aria-hidden="true"></i></a>';
                    }
                    return '';
                })
                ->addColumn('action', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    $deleteOption = '&nbsp;&nbsp;<a href="javascript:void(0)" class="deleteOrder" onclick="deleteOrder(' . $row->id . ')" style="color: red !important;"><i class="fa fa-trash" aria-hidden="true"></i></a>';

                    if ($row->courier_status == 0) {
                        return '<button type="button" onclick="myAjax(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Ship</button>' . $deleteOption;
                    } elseif ($row->courier_status == 1 && $row->courier_company == 'xpressbee') {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="' . $row->order_id . '">Pickup Shipment</button>' . $deleteOption;
                    } elseif ($row->courier_status == 1 && $row->courier_company == 'delhivery') {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder(' . $row->order_id . ')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="' . $row->order_id . '">Cancel</button>' . $deleteOption;
                    } elseif ($row->courier_status == 2) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-danger shipnowbtn btn-sm btn-disable">Order Cancelled</button>' . $deleteOption;
                    } elseif ($row->courier_status == 3) {
                        return '<a href="' . $url . '"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>' . $deleteOption;
                    } else {
                        return $deleteOption;
                    }
                })
                ->rawColumns(['order_id', 'vendor_order_no', 'label', 'action'])
                ->make(true);
        }

        $type = $request->query('type', 'all');
        
        $nonShipCount = Courier::where('courier_status', 0)->where('is_deleted', 0)->count();
        $cancelCount = Courier::where('courier_status', 2)->where('is_deleted', 0)->count();
        $allCount = Courier::where('is_deleted', 0)->count();

        return view('admin.orders.index', compact('type', 'nonShipCount', 'cancelCount', 'allCount'));
    }

    public function getNextVendorOrderNo(Request $request)
    {
        $vendorId = $request->input('vendor_id');
        $response = ['success' => false, 'message' => ''];

        if ($vendorId) {
            // Get all used vendor order numbers for this vendor
            $usedNumbers = DB::table('couriers')
                ->where('vendor_id', $vendorId)
                ->whereNotNull('vendor_order_no')
                ->pluck('vendor_order_no')
                ->toArray();

            // Get the latest range for this vendor
            $vendorRange = DB::table('vendor_ranges')
                ->where('user_id', $vendorId)
                ->where('is_deleted', 0)
                ->orderByDesc('id')
                ->first();

            if ($vendorRange) {
                // Find the lowest available number in the range
                $startRange = $vendorRange->start_range;
                $endRange = $vendorRange->end_range;

                // Handle not_use_range values
                $notUseRange = [];
                if (!empty($vendorRange->unavailable_range)) {
                    $notUseRange = array_map('intval', explode(',', $vendorRange->unavailable_range));
                }

                // Merge usedNumbers with notUseRange to get all unavailable numbers
                $unavailableNumbers = array_unique(array_merge($usedNumbers, $notUseRange));
                
                // Find the first number in range that hasn't been used
                $nextNumber = $startRange;
                while ($nextNumber <= $endRange) {
                    if (!in_array($nextNumber, $unavailableNumbers)) {
                        break;
                    }
                    $nextNumber++;
                }

                if ($nextNumber <= $endRange) {
                    $response['success'] = true;
                    $response['next_vendor_order_no'] = $nextNumber;
                    $response['range'] = [
                        'start' => $startRange,
                        'end' => $endRange
                    ];
                } else {
                    $response['message'] = __('No available numbers in the current range. Please add a new range.');
                }
            } else {
                $response['message'] = __('No Vendor Range Defined. Please Add a Range.');
            }
        } else {
            $response['message'] = __('Invalid Vendor ID.');
        }

        return response()->json($response);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $userType = Auth::user()->type;

        $orderType=isset($_GET['ordertype'])?$_GET['ordertype']:'';

        if($userType == 1)
        {
            $vendorUser = Auth::user();
            if($vendorUser->booking_enable == 0){
                abort(403, "You don't have permission to access this page.");
            }

            $vendorSql="SELECT * FROM `users` WHERE type=1 and id=".Auth::user()->id;
        }
        else
        {
            $vendorSql="SELECT * FROM `users` WHERE type=1";
        }

        $vendorData = DB::select($vendorSql);
        
        if($orderType=='Reverse')
        {
            return view('admin.orders.reverseOrderCreate',compact('vendorData'));
        }
        else if($orderType=='QCReverse')
        {
            $product_categories = DB::select("SELECT * FROM product_categories ORDER BY name ASC");            
            return view('admin.orders.reverseQcOrderCreate',compact('product_categories','vendorData'));
        }
        else
        {
            return view('admin.orders.create',compact('vendorData'));
        }        
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CourierRequest $request)
    {
        $resonse = DB::transaction(function () use ($request) {
            $type = isset($request->payment_method) && $request->payment_method == 'reverse' ? 'reverse' : 'forward';

            // Validate vendor order number if provided
            if ($request->vendor_id && $request->vendor_order_no) {
                // Get the latest range for this vendor
                $vendorRange = DB::table('vendor_ranges')
                    ->where('user_id', $request->vendor_id)
                    ->where('is_deleted', 0)
                    ->orderByDesc('id')
                    ->first();

                if (!$vendorRange) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('No Vendor Range Defined. Please Add a Range.'));
                }

                // Check if number is within range
                if ($request->vendor_order_no < $vendorRange->start_range || $request->vendor_order_no > $vendorRange->end_range) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('Vendor order number must be between ') . $vendorRange->start_range . __(' and ') . $vendorRange->end_range);
                }

                // Check if number is already used
                $existingOrder = DB::table('couriers')
                    ->where('vendor_id', $request->vendor_id)
                    ->where('vendor_order_no', $request->vendor_order_no)
                    ->first();

                if ($existingOrder) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('This vendor order number is already in use.'));
                }
            }

            $courier = new Courier();
            $courier->order_id = $request->order_id;
            $courier->courier_category = 'B2C';
            $courier->seller_name = $request->seller_name??'';
            $courier->courier_type = $type;
            $courier->payment_method = $request->payment_method;
            $courier->weight = $request->weight * 1000;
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
            $courier->vendor_id = $request->vendor_id;
            $courier->vendor_order_no = $request->vendor_order_no;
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
            if(Auth::user()->type == 1)
            {
                return redirect()->route('admin.vendorOrder')->with('success', __('Order Created Successfully'));
            }
            else
            {
                return redirect()->route('admin.orders.index')->with('success', __('Order Created Successfully'));
            }
        }

        return redirect()->back()->with('error', __('Something Went Wrong.'));
    }

    public function storeNew(Request $request)
    {        
        // dd($request->all());die;        
        if($request->qccheck==1){
            $this->validate($request,[
            'order_id' => 'required|string|max:254|unique:couriers,order_id',
            'payment_method' => 'required|in:COD,prepaid,reverse',
            'shipping_name' => 'required|string|max:254',
            'seller_name' => 'nullable|string|min:3',
            // 'shipping_lname' => 'nullable|string|max:254',
            'shipping_company_name' => 'nullable|string|max:254',
            'shipping_address_1' => 'required',
            'shipping_address_2' => 'nullable',
            'shipping_pincode' => 'required',
            'shipping_city' => 'required|string|max:254',
            'shipping_state' => 'required|string|max:254',
            'shipping_phone' => 'required|string|max:254',
            'order_category_id' => 'required',            
            'weight' => 'required|numeric|min:0',
            'length' => 'required|numeric|min:0',
            'breadth' => 'required|numeric|min:0',
            'height' => 'required|numeric|min:0',
            'volumetric_weight' => 'required|numeric|min:0',
            'vol_weight' => 'required|numeric|min:0',
            'product_usage' => 'required|string|min:0',
            'brandname' => 'required|string|min:0',
            'productsize' => 'required|string|min:0',
            'productcolor' => 'required',
            'product_img_1' => 'required',
         ]);    
        }
        else
        {
            $this->validate($request,[
                'order_id' => 'required|string|max:254|unique:couriers,order_id',
                'payment_method' => 'required|in:COD,prepaid,reverse',
                'shipping_name' => 'required|string|max:254',
                'seller_name' => 'nullable|string|min:3',
                // 'shipping_lname' => 'nullable|string|max:254',
                'shipping_company_name' => 'nullable|string|max:254',
                'shipping_address_1' => 'required',
                'shipping_address_2' => 'nullable',
                'shipping_pincode' => 'required',
                'shipping_city' => 'required|string|max:254',
                'shipping_state' => 'required|string|max:254',
                'shipping_phone' => 'required|string|max:254',       
                'weight' => 'required|numeric|min:0',
                'length' => 'required|numeric|min:0',
                'breadth' => 'required|numeric|min:0',
                'height' => 'required|numeric|min:0',
                'vol_weight' => 'required|numeric|min:0',                
             ]); 
        }        

        $resonse = DB::transaction(function () use ($request) {

            // Validate vendor order number if provided
            if ($request->vendor_id && $request->vendor_order_no) {
                // Get the latest range for this vendor
                $vendorRange = DB::table('vendor_ranges')
                    ->where('user_id', $request->vendor_id)
                    ->where('is_deleted', 0)
                    ->orderByDesc('id')
                    ->first();

                if (!$vendorRange) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('No Vendor Range Defined. Please Add a Range.'));
                }

                // Check if number is within range
                if ($request->vendor_order_no < $vendorRange->start_range || $request->vendor_order_no > $vendorRange->end_range) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('Vendor order number must be between ') . $vendorRange->start_range . __(' and ') . $vendorRange->end_range);
                }

                // Check if number is already used
                $existingOrder = DB::table('couriers')
                    ->where('vendor_id', $request->vendor_id)
                    ->where('vendor_order_no', $request->vendor_order_no)
                    ->first();

                if ($existingOrder) {
                    return redirect()->back()
                        ->withInput()
                        ->with('error', __('This vendor order number is already in use.'));
                }
            }
            // 
            $courier = new Courier();
            $courier->order_id = $request->order_id;
            $courier->courier_category = 'B2C';
            $courier->seller_name = $request->seller_name??'';
            $courier->courier_type = isset($_GET['ordertype'])?$_GET['ordertype']:'Forward';
            $courier->payment_method = $request->payment_method;
            $courier->weight = $request->weight * 1000;
            $courier->length = $request->length;
            $courier->breadth = $request->breadth;
            $courier->height = $request->height;
            $courier->volumetric_weight = $request->volumetric_weight; // In Grams
            $courier->vol_weight = $request->vol_weight; // In KG
            $courier->shipping_charges = $request->shipping_charges ?? 0;
            $courier->cod_charges = $request->cod_charges ?? 0;
            $courier->tax_amount = $request->tax_amount ?? 0;
            $courier->discount = $request->discount ?? 0;
            $courier->status = 0; // 0 = Orders, 1 = Shipments
            $courier->vendor_id = $request->vendor_id;
            $courier->vendor_order_no = $request->vendor_order_no;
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

            $courierProduct = new CourierProduct();
            $courierProduct->courier_id = $courier->id;
            $courierProduct->name = $request->product_name ?? 0;
            $courierProduct->qty = $request->product_qty ?? 1;
            $courierProduct->amount = $request->product_price;
            $courierProduct->sku = $request->product_sku ?? NULL;
            $courierProduct->save();            
            if($request->qccheck == 1){                
                if ($request->hasFile('product_img_1')) {
                    $image=$request->product_img_1;
                    $logo1=$image->getClientOriginalName();
                    $image->storeAs('public/img', $logo1);
                    $request->product_img_1=$logo1;
                }
                if ($request->hasFile('product_img_2')) {
                    $image=$request->product_img_2;
                    $logo2=$image->getClientOriginalName();
                    $image->storeAs('public/img', $logo2);
                    $request->product_img_2=$logo2;
                }
                if ($request->hasFile('product_img_3')) {
                    $image=$request->product_img_3;
                    $logo3=$image->getClientOriginalName();
                    $image->storeAs('public/img', $logo3);
                    $request->product_img_3=$logo3;
                }
                if ($request->hasFile('product_img_4')) {
                    $image=$request->product_img_4;
                    $logo4=$image->getClientOriginalName();
                    $image->storeAs('public/img', $logo4);
                    $request->product_img_4=$logo4;
                }

                $DateandTime=date("Y-m-d H:i:s");
                $courier_qc_question = new courier_qc_question();
                $courier_qc_question->courier_id = $courier->id;
                $courier_qc_question->product_category_id = $request->order_category_id;
                $courier_qc_question->used_product = $request->product_usage;
                $courier_qc_question->damaged_product = $request->product_damage;
                $courier_qc_question->match_brand_name = $request->brandname;
                $courier_qc_question->match_product_size = $request->productsize;
                $courier_qc_question->match_product_color = $request->productcolor;
                $courier_qc_question->image1 = $request->product_img_1;
                $courier_qc_question->image2 = $request->product_img_2;
                $courier_qc_question->image3 = $request->product_img_3;
                $courier_qc_question->image4 = $request->product_img_4;
                $courier_qc_question->save();                
                // DB::select("Insert into courier_qc_questions (product_category_id,
                // used_product,damaged_product,match_brand_name,match_product_size,match_product_color,
                // image1,image2,image3,image4,updated_at) values ($request->order_category_id,'$request->product_usage',
                // '$request->product_damage','$request->brandname','$request->productsize','$request->productcolor',
                // '$request->product_img_1','$request->product_img_2','$request->product_img_3','$request->uploadedimage_4','$DateandTime')");
            }
            return true;
        });

        if ($resonse == true) {
            if(Auth::user()->type == 1)
            {
                return redirect()->route('admin.vendorOrder')->with('success', __('Order Created Successfully'));
            }
            else
            {
                return redirect()->route('admin.orders.index')->with('success', __('Order Created Successfully'));
            }
        }

        return redirect()->back()->with('error', __('Something Went Wrong.'));
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $courier = Courier::findOrFail($id);
        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");

        return view('admin.orders.show', compact('courier','settingData'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $userType = Auth::user()->type;

        if($userType == 1)
        {
            abort(403, "You don't have permission to access this page.");
            $couriersData = DB::select("SELECT * FROM `couriers` WHERE id=$id AND vendor_id=".Auth::user()->id);
        }
        else
        {
            $couriersData = DB::select("SELECT * FROM `couriers` WHERE id=$id");
        }


        $couriersBillingData = DB::select("SELECT * FROM `courier_billing_details` WHERE courier_id=$id");
        $couriersProductData = DB::select("SELECT * FROM `courier_products` WHERE courier_id=$id");
        $couriersShippingData = DB::select("SELECT * FROM `courier_shipping_details` WHERE courier_id=$id");
        // echo "<pre>";print_r($couriersData);print_r($couriersBillingData);print_r($couriersProductData);print_r($couriersShippingData);die;

        if(!empty($couriersData) && $couriersData[0]->courier_type =='QCReverse')
        {    
            $couriersQCQuestionData = DB::select("SELECT * FROM `courier_qc_questions` WHERE courier_id=$id");
            $product_categories = DB::select("SELECT * FROM `product_categories`");
            // echo "<pre>";print_r($couriersQCQuestionData);die;
            return view('admin.orders.updateReverseQcOrderCreate',compact('couriersData','couriersBillingData','couriersProductData','couriersShippingData','couriersQCQuestionData','product_categories'));
        }        
        else
            return view('admin.orders.orderedit',compact('couriersData','couriersBillingData','couriersProductData','couriersShippingData'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // $type='Forward';
        // $type=isset($_GET['ordertype'])?$_GET['ordertype']:'';
        $userType = Auth::user()->type;

        $resonse = DB::transaction(function () use ($request) {
            if($request->courier_type=='QCReverse')
            {
                // echo "<pre>";print_r($_POST);die;
                $courier = new Courier();
                $courier = Courier::find($request->couriersDataId);
                $courier->courier_category = 'B2C';
                $courier->seller_name = $request->seller_name??'';
                $courier->courier_type = $request->courier_type;
                $courier->payment_method = $request->payment_method;
                $courier->weight = $request->weight * 1000;
                $courier->length = $request->length;
                $courier->breadth = $request->breadth;
                $courier->height = $request->height;
                $courier->volumetric_weight = $request->volumetric_weight; // In Grams
                $courier->vol_weight = $request->vol_weight; // In KG
                $courier->shipping_charges = $request->shipping_charges;
                $courier->cod_charges = $request->cod_charges;
                $courier->tax_amount = $request->tax_amount;
                $courier->discount = $request->discount;
                $courier->save();

                $courierShippingDetail = new CourierShippingDetail();
                $courierShippingDetail = CourierShippingDetail::find($request->couriersBillingDataId);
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

                $courierProduct = new CourierProduct();
                $courierProduct = CourierProduct::find($request->Productid);
                $courierProduct->name = $request->product_name;
                $courierProduct->amount = $request->product_price;
                $courierProduct->save();
                
                if($request->qcQuestionId !="")
                {
                    $courierQCQuestion = new courier_qc_question();
                    $courierQCQuestion = courier_qc_question::find($request->qcQuestionId);
                    $courierQCQuestion->product_category_id = $request->order_category_id;
                    $courierQCQuestion->used_product = $request->product_usage;
                    $courierQCQuestion->damaged_product = $request->product_damage;
                    $courierQCQuestion->match_brand_name = $request->brandname;
                    $courierQCQuestion->match_product_size = $request->productsize;
                    $courierQCQuestion->match_product_color = $request->productcolor;
                    if ($request->hasFile('product_img_1')) {
                        $image=$request->product_img_1;
                        $logo1=$image->getClientOriginalName();
                        $image->storeAs('public/img', $logo1);
                        $courierQCQuestion->image1=$logo1;
                    }
                    if ($request->hasFile('product_img_2')) {
                        $image=$request->product_img_2;
                        $logo2=$image->getClientOriginalName();
                        $image->storeAs('public/img', $logo2);
                        $courierQCQuestion->image2=$logo2;
                    }
                    if ($request->hasFile('product_img_3')) {
                        $image=$request->product_img_3;
                        $logo3=$image->getClientOriginalName();
                        $image->storeAs('public/img', $logo3);
                        $courierQCQuestion->image3=$logo3;
                    }
                    if ($request->hasFile('product_img_4')) {
                        $image=$request->product_img_4;
                        $logo4=$image->getClientOriginalName();
                        $image->storeAs('public/img', $logo4);
                        $courierQCQuestion->image4=$logo4;
                    }

                    if(isset($request->qccheck))
                        $courierQCQuestion->courier_qc_status=0;
                    else
                        $courierQCQuestion->courier_qc_status=1;

                    $courierQCQuestion->save();
                }
                return true;
            }
            else
            {
                $courier = new Courier();
                $courier = Courier::find($request->couriersDataId);
                $courier->courier_category = 'B2C';
                $courier->seller_name = $request->seller_name??'';
                $courier->courier_type = $request->courier_type;
                $courier->payment_method = $request->payment_method;
                $courier->weight = $request->weight * 1000;
                $courier->length = $request->length;
                $courier->breadth = $request->breadth;
                $courier->height = $request->height;
                $courier->volumetric_weight = $request->volumetric_weight; // In Grams
                $courier->vol_weight = $request->vol_weight; // In KG
                $courier->shipping_charges = $request->shipping_charges;
                $courier->cod_charges = $request->cod_charges;
                $courier->tax_amount = $request->tax_amount;
                $courier->discount = $request->discount;
                $courier->save();

                $courierShippingDetail = new CourierShippingDetail();
                $courierShippingDetail = CourierShippingDetail::find($request->couriersShippingDataId);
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
                $courierBillingDetail = CourierBillingDetail::find($request->couriersBillingDataId);
                $courierBillingDetail->courier_id = $courier->id;
                if ($request->toshipping_checkbox) {
                    $courierBillingDetail->same_as_shipping = "YES"; // enum
                }
                else
                {
                    $courierBillingDetail->same_as_shipping = "NO"; // enum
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
                    $courierProduct = CourierProduct::find($product['Productid']);
                    $courierProduct->courier_id = $courier->id;
                    $courierProduct->name = $product['product_name'];
                    $courierProduct->qty = $product['product_qty'] ?? 1;
                    $courierProduct->amount = $product['product_price'];
                    $courierProduct->sku = $product['product_sku'] ?? NULL;
                    $courierProduct->save();
                }

                return true;
            }
        });

        if ($resonse == true) {
            if($userType == 0)
            {
                return redirect()->route('admin.orders.index')->with('success', __('Order Updated Successfully'));
            }
            else
            {
                return redirect()->route('admin.vendorOrder')->with('success', __('Order Updated Successfully'));
            }
        }

        return redirect()->back()->with('error', __('Something Went Wrong.'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    /**
     * Display a listing of the shipments.
     */
    public function shipmentShowOld(Request $request)
    {                        
        if ($request->ajax()) {            
            $type=isset($request->type)?$request->type:'';
            $awbno=isset($request->awbno)?$request->awbno:'';

            $query = Courier::with(['billingDetail', 'firstProduct'])->where('is_deleted', 0);

            // Apply filters based on type
            if ($type == 'pendingPickup') {
                $query->where('courier_status', 1);
            } else if ($type == 'inTransit') {
                $query->whereIn('courier_status', [3, 4, 5, 6]);
            } else if ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } else if ($type == 'delivered') {
                $query->where('courier_status', 8);
            } else if ($type == 'cancel') {
                $query->where('courier_status', 2);
            } else if ($type == 'rto') {
                $query->where('courier_status', 9);
            } else if ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } else if ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } else if ($type == 'book') {
                $query->where('courier_status', 0);
            }

            // Apply AWB number filter if it exists
            if (!empty($awbno)) {
                $query->where('awb_number', $awbno);
            }

            $data = $query->latest()->get();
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
        
        $nonShipCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->where('is_deleted','=',0)->latest()->count();                
        $pendingPickupCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',1)->where('is_deleted','=',0)->latest()->count();
        $inTransitCount = Courier::with([ 'billingDetail', 'firstProduct' ])->whereIn('courier_status',[3,4,5,6])->where('is_deleted','=',0)->latest()->count();
        $outForDeliveryCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',7)->where('is_deleted','=',0)->latest()->count();
        $deliveredCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',8)->where('is_deleted','=',0)->latest()->count();
        $rtoCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',9)->where('is_deleted','=',0)->latest()->count();
        $rtoInTransitCount = Courier::with([ 'billingDetail', 'firstProduct' ])->whereIn('courier_status',[10,11,12])->where('is_deleted','=',0)->latest()->count();
        $rtoDeliveredCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',13)->where('is_deleted','=',0)->latest()->count();
        

        $cancelCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->where('is_deleted','=',0)->latest()->count();

        $allCount = Courier::with([ 'billingDetail', 'firstProduct' ])->latest()->where('is_deleted','=',0)->count();        
        
        return view('admin.orders.shipments',compact('type','nonShipCount','cancelCount','allCount','pendingPickupCount','inTransitCount','outForDeliveryCount','deliveredCount','rtoCount','rtoInTransitCount','rtoDeliveredCount'));
    }
    public function shipmentShow(Request $request)
    {
        if(Auth::user()->type == 1){
            abort(403, "You don't have permission to access this page.");
        }
        if ($request->ajax()) {            
            $type = $request->type ?? '';
            $awbno = $request->awbno ?? '';

            $search = $request->search['value'] ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct', 'vendor'])->where('is_deleted', 0);

            // Apply filters based on type
            if ($type == 'pendingPickup') {
                $query->where('courier_status', 1);
            } else if ($type == 'inTransit') {
                $query->whereIn('courier_status', [3, 4, 5, 6]);
            } else if ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } else if ($type == 'delivered') {
                $query->where('courier_status', 8);
            } else if ($type == 'cancel') {
                $query->where('courier_status', 2);
            } else if ($type == 'rto') {
                $query->where('courier_status', 9);
            } else if ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } else if ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } else if ($type == 'book') {
                $query->where('courier_status', 0);
            }

            // Apply AWB number filter if provided
            if (!empty($awbno)) {
                // $query->where('awb_number', $awbno);

                $query->where(function($q) use ($awbno) {
                    $q->where('order_id', 'like', "%$awbno%")
                      ->orWhere('awb_number', 'like', "%$awbno%")
                      ->orWhere('vendor_order_no', 'like', "%$awbno%")
                      ->orWhereHas('billingDetail', function($q2) use ($awbno) {
                          $q2->where('first_name', 'like', "%$awbno%")
                             ->orWhere('phone', 'like', "%$awbno%");
                      })
                      ->orWhereHas('products', function($q3) use ($awbno) {
                          $q3->where('name', 'like', "%$awbno%");
                      });
                });
            }

            // Apply additional filters from the DataTables request
            if ($filter = $request->input('filter')) {
                if (!empty($filter['start_date'])) {
                    $query->whereDate('created_at', '>=', $filter['start_date']);
                }
                if (!empty($filter['end_date'])) {
                    $query->whereDate('created_at', '<=', $filter['end_date']);
                }
                if (!empty($filter['payment_type'])) {
                    $query->where('payment_method', '=', $filter['payment_type']);
                }
                if (!empty($filter['order_ids'])) {
                    $order_ids = explode(',', $filter['order_ids']);
                    $query->whereIn('order_id', $order_ids);
                }
                if (!empty($filter['search_query'])) {
                    $search_query = $filter['search_query'];
                    $query->where(function($q) use ($search_query) {
                        $q->where('order_id', 'like', "%$search_query%")
                          ->orWhere('awb_number', 'like', "%$search_query%")
                          ->orWhere('vendor_order_no', 'like', "%$search_query%")
                          ->orWhereHas('billingDetail', function($q2) use ($search_query) {
                              $q2->where('first_name', 'like', "%$search_query%")
                                 ->orWhere('phone', 'like', "%$search_query%");
                          })
                          ->orWhereHas('products', function($q3) use ($search_query) {
                              $q3->where('name', 'like', "%$search_query%");
                          });
                    });
                }
                if (!empty($filter['awb_nos'])) {
                    $awb_nos = explode(',', $filter['awb_nos']);
                    $query->whereIn('awb_number', $awb_nos);
                }
            }
            // Apply additional filters from the DataTables request

            if($type == 'delivered'){
                $query->orderByDesc('courier_status_date')->orderByDesc('created_at');
            }else{
                $query->orderBy('id', 'desc');
            }

            return DataTables::of($query)
                ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->input('search.value')) {
                            $query->where(function($q) use ($search) {
                                $q->where('order_id', 'like', "%{$search}%")
                                  ->orWhere('vendor_order_no', 'like', "%{$search}%")
                                  ->orWhere('created_at', 'like', "%{$search}%")
                                  ->orWhere(function ($q4) use ($search) {
                                        $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                    })
                                  ->orWhere('awb_number', 'like', "%{$search}%")
                                  ->orWhere('payment_method', 'like', "%{$search}%")
                                  ->orWhere('weight', 'like', "%{$search}%")
                                  ->orWhereHas('products', function ($q3) use ($search) {
                                        $q3->where('name', 'like', "%{$search}%"); // Make sure 'name' exists in your DB
                                    })
                                  ->orWhereHas('billingDetail', function($q) use ($search) {
                                      $q->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                  });
                            });
                        }
                    })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('awb_number', function ($row) {
                    return $row->awb_number;
                })
                ->addColumn('vendor_order_no', function ($row) {
                    return $row->vendor_order_no;
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('action', function ($row) {
                    return ''; // Action will be handled in the frontend
                })
                ->rawColumns(['order_id', 'awb_number', 'vendor_order_no', 'action'])
                ->make(true);
        }

        $type = $request->query('type', 'all');
        
        $nonShipCount = Courier::where('courier_status', 0)->where('is_deleted', 0)->count();
        $pendingPickupCount = Courier::where('courier_status', 1)->where('is_deleted', 0)->count();
        $inTransitCount = Courier::whereIn('courier_status', [3, 4, 5, 6])->where('is_deleted', 0)->count();
        $outForDeliveryCount = Courier::where('courier_status', 7)->where('is_deleted', 0)->count();
        $deliveredCount = Courier::where('courier_status', 8)->where('is_deleted', 0)->count();
        $rtoCount = Courier::where('courier_status', 9)->where('is_deleted', 0)->count();
        $rtoInTransitCount = Courier::whereIn('courier_status', [10, 11, 12])->where('is_deleted', 0)->count();
        $rtoDeliveredCount = Courier::where('courier_status', 13)->where('is_deleted', 0)->count();
        $cancelCount = Courier::where('courier_status', 2)->where('is_deleted', 0)->count();

        return view('admin.orders.shipments_new', compact('type', 'nonShipCount', 'cancelCount', 'pendingPickupCount', 'inTransitCount', 'outForDeliveryCount', 'deliveredCount', 'rtoCount', 'rtoInTransitCount', 'rtoDeliveredCount'));
    }

    public function deleteShipment(Request $request)
    {
        if(Auth::user()->type == 1){
            abort(403, "You don't have permission to access this page.");
        }
        if ($request->ajax()) {            
            $type = $request->type ?? '';
            $search = $request->search['value'] ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct', 'vendor'])->where('is_deleted', 1);

            // Apply additional filters from the DataTables request
            if ($filter = $request->input('filter')) {
                if (!empty($filter['start_date'])) {
                    $query->whereDate('created_at', '>=', $filter['start_date']);
                }
                if (!empty($filter['end_date'])) {
                    $query->whereDate('created_at', '<=', $filter['end_date']);
                }
                if (!empty($filter['payment_type'])) {
                    $query->where('payment_method', '=', $filter['payment_type']);
                }
                if (!empty($filter['order_ids'])) {
                    $order_ids = explode(',', $filter['order_ids']);
                    $query->whereIn('order_id', $order_ids);
                }
                if (!empty($filter['search_query'])) {
                    $search_query = $filter['search_query'];
                    $query->where(function($q) use ($search_query) {
                        $q->where('order_id', 'like', "%$search_query%")
                          ->orWhere('awb_number', 'like', "%$search_query%")
                          ->orWhere('vendor_order_no', 'like', "%$search_query%")
                          ->orWhereHas('billingDetail', function($q2) use ($search_query) {
                              $q2->where('first_name', 'like', "%$search_query%")
                                 ->orWhere('phone', 'like', "%$search_query%");
                          })
                          ->orWhereHas('products', function($q3) use ($search_query) {
                              $q3->where('name', 'like', "%$search_query%");
                          });
                    });
                }
                if (!empty($filter['awb_nos'])) {
                    $awb_nos = explode(',', $filter['awb_nos']);
                    $query->whereIn('awb_number', $awb_nos);
                }
            }
            // Apply additional filters from the DataTables request

            $query->orderBy('id', 'desc');

            return DataTables::of($query)
                ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->input('search.value')) {
                            $query->where(function($q) use ($search) {
                                $q->where('order_id', 'like', "%{$search}%")
                                  ->orWhere('vendor_order_no', 'like', "%{$search}%")
                                  ->orWhere('created_at', 'like', "%{$search}%")
                                  ->orWhere(function ($q4) use ($search) {
                                        $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                    })
                                  ->orWhere('awb_number', 'like', "%{$search}%")
                                  ->orWhere('payment_method', 'like', "%{$search}%")
                                  ->orWhere('weight', 'like', "%{$search}%")
                                  ->orWhereHas('products', function ($q3) use ($search) {
                                        $q3->where('name', 'like', "%{$search}%"); // Make sure 'name' exists in your DB
                                    })
                                  ->orWhereHas('billingDetail', function($q) use ($search) {
                                      $q->where('first_name', 'like', "%{$search}%")
                                        ->orWhere('phone', 'like', "%{$search}%");
                                  });
                            });
                        }
                    })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('awb_number', function ($row) {
                    return $row->awb_number;
                })
                ->addColumn('vendor_order_no', function ($row) {
                    return $row->vendor_order_no;
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('action', function ($row) {
                    return ''; // Action will be handled in the frontend
                })
                ->rawColumns(['order_id', 'awb_number', 'vendor_order_no', 'action'])
                ->make(true);
        }

        $type = $request->query('type', 'all');

        return view('admin.orders.delete_shipments_new', compact('type'));
    }

    /**
     * Display a listing of the NDR shipments.
     */
    public function ndrShipmentShow(Request $request)
    {
        $userType = Auth::user()->type;
        if ($request->ajax()) {            
            $type = $request->type ?? '';
            $search = $request->search['value'] ?? '';
            $start = $request->start ?? 0;
            $length = $request->length ?? 50;

            $query = Courier::with(['billingDetail', 'firstProduct'])
                ->where('is_deleted', 0);

            if($userType != 0){
                $query->where('vendor_id', Auth::user()->id);
            }

            // Apply filters based on type
            if($type == 'inTransit') {
                $query->where('ndr_status', 2)
                      ->where('courier_status', 14);
            } else if($type == 'delivered') {
                $query->whereIn('ndr_status', [1, 2, 3, 4])
                      ->whereNotNull('ndr_type')
                      ->where('courier_status', 8);
            } else if($type == 'rto') {
                $query->whereIn('ndr_status', [1, 2, 3, 4])
                      ->whereNotNull('ndr_type')
                      ->whereIn('courier_status', [9,10,11,12,13]);
            } else {
                $query->where('ndr_status', 1)
                      ->where('courier_status', 14);
            }

            // Apply search if provided
            if (!empty($search)) {
                $query->where(function($q) use ($search) {
                    $q->where('order_id', 'like', "%{$search}%")
                      ->orWhere('awb_number', 'like', "%{$search}%")
                      ->orWhereHas('billingDetail', function($q) use ($search) {
                          $q->where('first_name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                      });
                });
            }

            // Get total records count
            $totalRecords = $query->count();

            // Apply pagination
            $data = $query->skip($start)
                         ->take($length)
                         ->latest()
                         ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row) {
                    $url = route('admin.orders.show', $row->id);
                    if($row->courier_status == 0) {
                        return '<button type="button" onclick="myAjax('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'.$row->order_id.'">Ship</button>';
                    } else if($row->courier_status == 1 && $row->courier_company == 'xpressbee') {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'.$row->order_id.'">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="'.$row->order_id.'">Pickup Shipment</button>';
                    } else if($row->courier_status == 1 && $row->courier_company == 'delhivery') {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'.$row->order_id.'">Cancel</button>';
                    } else if($row->courier_status == 2) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Order Cancel</button>';
                    } else if($row->courier_status == 3) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
                    } else if($row->courier_status == 4) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
                    } else if($row->courier_status == 5) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
                    } else if($row->courier_status == 6) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
                    } else if($row->courier_status == 7) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if($row->courier_status == 8) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="'.$row->order_id.'">RTO</button>&nbsp;&nbsp;<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>';
                    } else if($row->courier_status == 9) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order created</button>';
                    } else if($row->courier_status == 10) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                    } else if($row->courier_status == 11) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                    } else if($row->courier_status == 12) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if($row->courier_status == 13) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                    }
                    return '';
                })
                ->rawColumns(['action'])
                ->setTotalRecords($totalRecords)
                ->setFilteredRecords($totalRecords)
                ->make(true);
        }

        $type = $request->query('type', 'all');

        if($userType == 0){
            $ActionRequiredCount = Courier::where('ndr_status', 1)->where('courier_status', 14)->where('is_deleted', 0)->count();
            $ActionRequestedCount = Courier::where('ndr_status', 2)->where('courier_status', 14)->where('is_deleted', 0)->count();
            $NDRDeliveredCount = Courier::whereIn('ndr_status', [1, 2, 3, 4])->where('courier_status', '=', 8)->whereNotNull('ndr_type')->where('is_deleted', 0)->count();
            $NDRRTOCount = Courier::whereIn('ndr_status', [1, 2, 3, 4])->whereIn('courier_status', [9,10,11,12,13])->whereNotNull('ndr_type')->where('is_deleted', 0)->count();
        }else{
            $ActionRequiredCount = Courier::where('ndr_status', 1)->where('courier_status', 14)->where('is_deleted', 0)->where('vendor_id', Auth::user()->id)->count();
            $ActionRequestedCount = Courier::where('ndr_status', 2)->where('courier_status', 14)->where('is_deleted', 0)->where('vendor_id', Auth::user()->id)->count();
            $NDRDeliveredCount = Courier::whereIn('ndr_status', [1, 2, 3, 4])->where('courier_status', '=', 8)->where('vendor_id', Auth::user()->id)->whereNotNull('ndr_type')->where('is_deleted', 0)->count();
            $NDRRTOCount = Courier::whereIn('ndr_status', [1, 2, 3, 4])->whereIn('courier_status', [9,10,11,12,13])->where('vendor_id', Auth::user()->id)->whereNotNull('ndr_type')->where('is_deleted', 0)->count();
        }
        
        return view('admin.orders.ndrShipments', compact('type', 'ActionRequiredCount', 'ActionRequestedCount', 'NDRDeliveredCount', 'NDRRTOCount'));
    }

    /**
     * Display a listing of the remittancesShow.
     */
    public function remittancesShow(Request $request)
    {
        $userType = Auth::user()->type;
        if ($request->ajax()) {            
            $remittance_type=isset($request->remittance_type)?$request->remittance_type:'';
            $vendorId = request()->get('vendor_id');

            if($userType == 0)
            {
                $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct', 'courier.vendor'])
                    ->whereHas('courier', function ($q) use ($vendorId, $remittance_type) {
                        $q->where('payment_method', 'COD')
                        ->where('is_deleted', 0);

                        if (!empty($vendorId)) {
                            $q->where('vendor_id', $vendorId);
                        }
                        // $q->where('date', date('Y-m-d'));
                        if ($remittance_type == 'today') {
                            $q->where('status', 'today');
                            $q->whereIn('next_remittance', [1,2]);
                        } else {
                            $q->where('status', 'pending');
                            $q->whereIn('next_remittance', [0,2]);
                        }
                    });

                $data = $query->latest()->get();
                // new query
            }
            else
            {
                $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
                    ->select(
                        'remittances.*',
                        DB::raw("SUM(
                            CASE 
                                WHEN couriers.courier_status = 8 THEN courier_products.amount
                                ELSE 0
                            END
                        ) as delivery_total"),
                        DB::raw("SUM(
                            CASE 
                                WHEN couriers.courier_status IN (9,10,11,12,13) THEN courier_products.amount
                                ELSE 0
                            END
                        ) as rto_total"),
                        DB::raw('SUM(remittances.shipping_charge) as shipping_charge_amount')
                    )
                    ->join('couriers', 'remittances.awb', '=', 'couriers.awb_number')
                    ->join('courier_products', 'couriers.id', '=', 'courier_products.courier_id')
                    ->whereHas('courier', function ($q) use ($remittance_type) {
                        $q->where('payment_method', 'COD')
                          ->where('is_deleted', 0)
                          ->where('vendor_id', Auth::user()->id);

                        if ($remittance_type == 'today') {
                            $q->where('status', 'today');
                            $q->whereIn('next_remittance', [1,2]);
                        } else {
                            $q->where('status', 'pending');
                            $q->whereIn('next_remittance', [0,2]);
                        }
                    })
                    ->groupBy('remittances.date')
                    ->orderByDesc('remittances.date');

                $data = $query->get();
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
        $remittance_type=isset($_GET['remittance_type'])?$_GET['remittance_type']:'';
        $currentMonth = date('m');
        $lastMonth = date("m", strtotime("first day of previous month"));

        if($userType == 0)
        {
            $vendorCondition = '';

            if (!empty($vendorId)) {
                $vendorCondition = " AND couriers.vendor_id = " . intval($vendorId);
            }

            // 1. RemittedTillDate (all remitted)
            // SELECT (SUM(remittances.collectable_amount) - SUM(remittances.shipping_charge)) AS RemittedTillDate
            $RemittedTillDate = DB::select("
                SELECT 
                    (SUM(CASE WHEN couriers.courier_status = 8 THEN courier_products.amount ELSE 0 END)
                        - SUM(remittances.shipping_charge)
                    ) AS RemittedTillDate
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                $vendorCondition
            ");

            // 2. LastRemittance (last month, completed only)
            // (SUM(remittances.collectable_amount) - SUM(remittances.shipping_charge)) AS LastRemittance
            $LastRemittance = DB::select("
                SELECT 
                (SUM(CASE WHEN couriers.courier_status = 8 THEN courier_products.amount ELSE 0 END)
                        - SUM(remittances.shipping_charge)
                    ) AS LastRemittance
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                GROUP BY remittances.date
                ORDER BY remittances.date DESC
                LIMIT 1
                $vendorCondition
            ");

            // 3. NextRemittance (current month, completed only)
            $NextRemittance = DB::select("
                SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS NextRemittance
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND MONTH(couriers.created_at) = $currentMonth
                $vendorCondition
            ");

            // 4. TodayExpectedRemittance (flagged for next remittance, pending)
            // $TodayExpectedRemittance = DB::select("
            //     SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS TodayExpectedRemittance
            //     FROM couriers
            //     JOIN courier_products ON courier_products.courier_id = couriers.id
            //     JOIN remittances ON remittances.awb = couriers.awb_number
            //     WHERE couriers.payment_method = 'COD'
            //     AND couriers.is_deleted = 0
            //     AND remittances.date = '" . date('Y-m-d') . "'
            //     AND (remittances.status IS NULL OR remittances.status = 'pending' OR remittances.status = 'today' OR remittances.status = 'done')
            //     $vendorCondition
            // ");
            $TodayExpectedRemittance = DB::select("
                SELECT (SUM(CASE WHEN couriers.courier_status = 8 THEN courier_products.amount ELSE 0 END) - SUM(remittances.shipping_charge)) AS TodayExpectedRemittance
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND remittances.status = 'today'
                $vendorCondition
            ");

            // 5. RemittedPendingTill (all pending remittances)
            $RemittedPendingTill = DB::select("
                SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS RemittedPendingTill
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND (remittances.status IS NULL OR remittances.status = 'pending')
                $vendorCondition
            ");
        }
        else
        {
            // 1. RemittedTillDate (all remitted)
            // (SUM(remittances.collectable_amount) - SUM(remittances.shipping_charge)) AS RemittedTillDate
            $RemittedTillDate = DB::select("
                SELECT 
                (SUM(CASE WHEN couriers.courier_status = 8 THEN courier_products.amount ELSE 0 END)
                        - SUM(remittances.shipping_charge)
                    ) AS RemittedTillDate
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND vendor_id =".Auth::user()->id."
            ");

            // 2. LastRemittance (last month, completed only)
            // (SUM(remittances.collectable_amount) - SUM(remittances.shipping_charge)) AS LastRemittance
            $LastRemittance = DB::select("
                SELECT 
                (SUM(CASE WHEN couriers.courier_status = 8 THEN courier_products.amount ELSE 0 END)
                        - SUM(remittances.shipping_charge)
                    ) AS LastRemittance
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND vendor_id = " . Auth::user()->id . "
                AND remittances.status = 'done'
                GROUP BY remittances.date
                ORDER BY remittances.date DESC
                LIMIT 1
            ");

            // 3. NextRemittance (current month, completed only)
            $NextRemittance = DB::select("
                SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS NextRemittance
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND MONTH(couriers.created_at) = $currentMonth
                AND vendor_id =".Auth::user()->id."
            ");

            // 4. TodayExpectedRemittance (flagged for next remittance, pending)
            // $TodayExpectedRemittance = DB::select("
            //     SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS TodayExpectedRemittance
            //     FROM couriers
            //     JOIN courier_products ON courier_products.courier_id = couriers.id
            //     JOIN remittances ON remittances.awb = couriers.awb_number
            //     WHERE couriers.payment_method = 'COD'
            //     AND couriers.is_deleted = 0
            //     AND remittances.date = '" . date('Y-m-d') . "'
            //     AND (remittances.status IS NULL OR remittances.status = 'pending' OR remittances.status = 'today' OR remittances.status = 'done')
            //     AND vendor_id =".Auth::user()->id."
            // ");
            $TodayExpectedRemittance = DB::select("
                SELECT (SUM(CASE WHEN couriers.courier_status = 8 THEN courier_products.amount ELSE 0 END) - SUM(remittances.shipping_charge)) AS TodayExpectedRemittance
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND remittances.status = 'today'
                AND vendor_id =".Auth::user()->id."
            ");

            // 5. RemittedPendingTill (all pending remittances)
            $RemittedPendingTill = DB::select("
                SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS RemittedPendingTill
                FROM couriers
                JOIN courier_products ON courier_products.courier_id = couriers.id
                JOIN remittances ON remittances.awb = couriers.awb_number
                WHERE couriers.payment_method = 'COD'
                AND couriers.is_deleted = 0
                AND (remittances.status IS NULL OR remittances.status = 'pending')
                AND vendor_id =".Auth::user()->id."
            ");
        }

        $allVendorData = DB::table('users')->where('type', 1)->get();
        return view('admin.orders.remittances',compact('remittance_type','RemittedTillDate','LastRemittance','NextRemittance','RemittedPendingTill','TodayExpectedRemittance','allVendorData'));
    }
    public function remittancesDetailVednorShow(Request $request)
    {
        // dd($date);
        $userType = Auth::user()->type;
        if ($request->ajax()) {            
            $date=isset($request->date)?$request->date:'';

            $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
                ->whereHas('courier', function ($q) use ($date) {
                    $q->where('payment_method', 'COD')
                    ->where('is_deleted', 0);

                    $q->where('vendor_id', Auth::user()->id);
                    // $q->where('status', 'done');
                    // $q->whereIn('next_remittance', [2]);
                    $q->where('date', date('Y-m-d', strtotime($date)));
                });

            $data = $query->latest()->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('action', function($row){

                        $btn = '<a href="javascript:void(0)" class="edit btn btn-primary btn-sm">View</a>';
    
                        return $btn;
                })
                ->rawColumns(['action']) 
                ->make(true);
        }
        $remittance_type=isset($_GET['date'])?$_GET['date']:'';

        return view('admin.orders.vendor_remittances',compact('remittance_type'));
    }

    /**
     * report.
     */
    public function report(Request $request)
    {
        $type=isset($_GET['type'])?$_GET['type']:'all';
        
        $nonShipCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->latest()->count();                
        $pendingPickupCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',1)->latest()->count();
        $inTransitCount = Courier::with([ 'billingDetail', 'firstProduct' ])->whereIn('courier_status',[3,4,5,6])->latest()->count();
        $outForDeliveryCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',7)->latest()->count();
        $deliveredCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',8)->latest()->count();
        

        $cancelCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->latest()->count();
        $allCount = Courier::with([ 'billingDetail', 'firstProduct' ])->latest()->count();        
        
        return view('admin.orders.reports',compact('type','nonShipCount','cancelCount','allCount','pendingPickupCount','inTransitCount','outForDeliveryCount','deliveredCount'));
    }

    public function dailyReport(Request $request)
    {                        
        if ($request->ajax()) {            
            $type=isset($request->type)?$request->type:'';
            $getDate=isset($request->range)?$request->range:'';
            $dateArray = explode('-',$getDate);
            $startDate = date('Y-m-d');
            $endDate = date('Y-m-d', strtotime('-30 days'));
            if(isset($dateArray[0]))
            {
                $dateArray1 = explode('/',$dateArray[0]);
                $startDate = trim($dateArray1[2]).'-'.trim($dateArray1[1]).'-'.trim($dateArray1[0]);
            }

            if(isset($dateArray[1]))
            {
                $dateArray2 = explode('/',$dateArray[1]);
                $endDate = trim($dateArray2[2]).'-'.trim($dateArray2[1]).'-'.trim($dateArray2[0]);
            }
        //     echo $startDate.' = '.$endDate;
        //     $period = new DatePeriod(
        //         new DateTime('2010-10-01'),
        //         new DateInterval('P1D'),
        //         new DateTime('2010-10-05')
        //    );
        //     echo "<pre>";print_r($dateArray);die;

            if($type=='pendingPickup')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',1)->latest()->get();
            }
            else if($type=='inTransit')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->whereIn('courier_status',[3,4,5,6])->latest()->get();
            }
            else if($type=='outForDelivery')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',7)->latest()->get();
            }
            else if($type=='delivered')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',8)->latest()->get();
            }
            else
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->latest()->get();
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
    }

    // delivery order pickup count count
    public function deliveryShipmentCount()
    {
        $userType = Auth::user()->type;

        if($userType == 0)
        {
            $courierDetailSql="SELECT id FROM `couriers` WHERE courier_status=1 AND courier_company='delhivery'";
        }
        else
        {
            $courierDetailSql="SELECT id FROM `couriers` WHERE courier_status=1 AND courier_company='delhivery' AND vendor_id=".Auth::user()->id;
        }

        $courierDetails = DB::select($courierDetailSql);
        // echo "<pre>";print_r($courierDetails);die;
        if(empty($courierDetails))
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Data Not Found"
            );
        }
        else
        {
            $reponse = array(
                'status' => true,
                'data' => array(
                    'count' => count($courierDetails)
                ),
                'message' => "Shipment Found successfully"
            );
        }        
        return $reponse;
    }

    // vendor order show
    public function vendorOrder(Request $request)
    {
        $userId = Auth::id();
        $vendorUser = Auth::user();
        
        if ($request->ajax()) {            
            $type=isset($request->type)?$request->type:'';

            if($type=='not-ship')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->get();
            }
            else if($type=='cancel')
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->where('is_deleted','=',0)->where('vendor_id','=',$userId)->latest()->get();
            }
            else
            {
                $data = Courier::with([ 'billingDetail', 'firstProduct' ])->where('is_deleted','=',0)->where('vendor_id','=',$userId)->latest()->get();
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
        
        $nonShipCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $cancelCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();        
        $allCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();        
        
        return view('admin.orders.vendorOrder',compact('type','nonShipCount','cancelCount','allCount','vendorUser'));
    }

    public function vendorShipmentShow(Request $request)
    {
        $userId = Auth::id();
        if ($request->ajax()) {            
            $type = $request->type ?? '';
            $awbno = $request->awbno ?? '';
            $search = $request->search['value'] ?? '';

            $query = Courier::with(['billingDetail', 'firstProduct'])
                ->where('is_deleted', 0)
                ->where('vendor_id', $userId);

            // Apply filters based on type
            if ($type == 'pendingPickup') {
                $query->where('courier_status', 1);
            } else if ($type == 'inTransit') {
                $query->whereIn('courier_status', [3, 4, 5, 6]);
            } else if ($type == 'outForDelivery') {
                $query->where('courier_status', 7);
            } else if ($type == 'delivered') {
                $query->where('courier_status', 8);
            } else if ($type == 'cancel') {
                $query->where('courier_status', 2);
            } else if ($type == 'rto') {
                $query->where('courier_status', 9);
            } else if ($type == 'rtoInTransit') {
                $query->whereIn('courier_status', [10, 11, 12]);
            } else if ($type == 'rtoDelivered') {
                $query->where('courier_status', 13);
            } else if ($type == 'book') {
                $query->where('courier_status', 0);
            }

            // Apply AWB number filter if provided
            if (!empty($awbno)) {
                $query->where('awb_number', $awbno);
            }

            // Apply additional filters from the DataTables request
            if ($filter = $request->input('filter')) {
                if (!empty($filter['start_date'])) {
                    $query->whereDate('created_at', '>=', $filter['start_date']);
                }
                if (!empty($filter['end_date'])) {
                    $query->whereDate('created_at', '<=', $filter['end_date']);
                }
                if (!empty($filter['payment_type'])) {
                    $query->where('payment_method', '=', $filter['payment_type']);
                }
                if (!empty($filter['order_ids'])) {
                    $order_ids = explode(',', $filter['order_ids']);
                    $query->whereIn('order_id', $order_ids);
                }
                if (!empty($filter['search_query'])) {
                    $search_query = $filter['search_query'];
                    $query->where(function($q) use ($search_query) {
                        $q->where('order_id', 'like', "%$search_query%")
                          ->orWhere('awb_number', 'like', "%$search_query%")
                          ->orWhere('vendor_order_no', 'like', "%$search_query%")
                          ->orWhereHas('billingDetail', function($q2) use ($search_query) {
                              $q2->where('first_name', 'like', "%$search_query%")
                                 ->orWhere('phone', 'like', "%$search_query%");
                          })
                          ->orWhereHas('products', function($q3) use ($search_query) {
                              $q3->where('name', 'like', "%$search_query%");
                          });
                    });
                }
                if (!empty($filter['awb_nos'])) {
                    $awb_nos = explode(',', $filter['awb_nos']);
                    $query->whereIn('awb_number', $awb_nos);
                }
            }

            if($type == 'delivered'){
                $query->orderByDesc('courier_status_date')->orderByDesc('created_at');
            }else{
                $query->orderBy('id', 'desc');
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function($q) use ($search) {
                            $q->where('order_id', 'like', "%{$search}%")
                              ->orWhere('vendor_order_no', 'like', "%{$search}%")
                              ->orWhere('created_at', 'like', "%{$search}%")
                              ->orWhere(function ($q4) use ($search) {
                                    $q4->whereRaw("CAST((SELECT SUM(qty*amount) FROM courier_products WHERE courier_products.courier_id = couriers.id) AS CHAR) LIKE ?", ["%{$search}%"]);
                                })
                              ->orWhere('awb_number', 'like', "%{$search}%")
                              ->orWhere('payment_method', 'like', "%{$search}%")
                              ->orWhere('weight', 'like', "%{$search}%")
                              ->orWhereHas('products', function ($q3) use ($search) {
                                    $q3->where('name', 'like', "%{$search}%");
                                })
                              ->orWhereHas('billingDetail', function($q) use ($search) {
                                  $q->where('first_name', 'like', "%{$search}%")
                                    ->orWhere('phone', 'like', "%{$search}%");
                              });
                        });
                    }
                })
                ->addColumn('order_id', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    return '<a href="' . $url . '">' . $row->order_id . '</a>';
                })
                ->addColumn('awb_number', function ($row) {
                    return $row->awb_number;
                })
                ->addColumn('vendor_order_no', function ($row) {
                    return $row->vendor_order_no;
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('Y-m-d');
                })
                ->addColumn('products', function ($row) {
                    return collect($row->products)->pluck('name_qty')->implode(', ');
                })
                ->addColumn('grand_total', function ($row) {
                    return $row->grand_total ?? 0;
                })
                ->addColumn('payment_method', function ($row) {
                    return $row->payment_method;
                })
                ->addColumn('billing_detail.first_name', function ($row) {
                    return $row->billingDetail->first_name ?? '';
                })
                ->addColumn('billing_detail.phone', function ($row) {
                    return $row->billingDetail->phone ?? '';
                })
                ->addColumn('weight', function ($row) {
                    $weight = $row->weight / 1000; // Convert grams to kg
                    return round($weight, 2) . ' Kg';
                })
                ->addColumn('action', function ($row) {
                    $url = route('admin.orders.show', $row->id);
                    if ($row->courier_status == 0) {
                        return '<button type="button" onclick="myAjax('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'.$row->order_id.'">Ship</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'xpressbee') {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'.$row->order_id.'">Cancel</button>&nbsp;&nbsp;<button type="button" onclick="pickupShipment('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm mt-2" data-order-id="'.$row->order_id.'">Pickup Shipment</button>';
                    } else if ($row->courier_status == 1 && $row->courier_company == 'delhivery') {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" onclick="cancelOrder('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable" data-order-id="'.$row->order_id.'">Cancel</button>';
                    } else if ($row->courier_status == 2) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-danger shipnowbtn btn-sm btn-disable">Order Cancelled</button>';
                    } else if ($row->courier_status == 3) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Ready For Pickup</button>';
                    } else if ($row->courier_status == 4) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Pickup Done</button>';
                    } else if ($row->courier_status == 5) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">In Transit</button>';
                    } else if ($row->courier_status == 6) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Reached at Destination</button>';
                    } else if ($row->courier_status == 7) {
                        return '<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>&nbsp;&nbsp;<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if ($row->courier_status == 8) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Delivered</button>&nbsp;&nbsp;<button type="button" onclick="rtoShipment('.$row->order_id.')" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable mt-2" data-order-id="'.$row->order_id.'">RTO</button>&nbsp;&nbsp;<a href="'.$url.'"><i class="fa fa-print" aria-hidden="true"></i></a>';
                    } else if ($row->courier_status == 9) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Order created</button>';
                    } else if ($row->courier_status == 10) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO In Transit</button>';
                    } else if ($row->courier_status == 11) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Reached at Destination</button>';
                    } else if ($row->courier_status == 12) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">Out For Delivery</button>';
                    } else if ($row->courier_status == 13) {
                        return '<button type="button" class="btn btn-outline-primary shipnowbtn btn-sm btn-disable">RTO Delivered</button>';
                    }
                    return '';
                })
                ->rawColumns(['order_id', 'action'])
                ->make(true);
        }
        $type=isset($_GET['type'])?$_GET['type']:'all';
        
        $nonShipCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',0)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();                
        $pendingPickupCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',1)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $inTransitCount = Courier::with([ 'billingDetail', 'firstProduct' ])->whereIn('courier_status',[3,4,5,6])->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $outForDeliveryCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',7)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $deliveredCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',8)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $rtoCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',9)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $rtoInTransitCount = Courier::with([ 'billingDetail', 'firstProduct' ])->whereIn('courier_status',[10,11,12])->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();
        $rtoDeliveredCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',13)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();

        $cancelCount = Courier::with([ 'billingDetail', 'firstProduct' ])->where('courier_status','=',2)->where('vendor_id','=',$userId)->where('is_deleted','=',0)->latest()->count();

        $allCount = Courier::with([ 'billingDetail', 'firstProduct' ])->latest()->where('vendor_id','=',$userId)->where('is_deleted','=',0)->count();        
        
        return view('admin.orders.vendorShipments',compact('type','nonShipCount','cancelCount','allCount','pendingPickupCount','inTransitCount','outForDeliveryCount','deliveredCount','rtoCount','rtoInTransitCount','rtoDeliveredCount'));
    }

    public function deleteOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) 
        {
                $courier = new Courier();
                $courier = Courier::find($request->id);
                $courier->is_deleted = 1;
                $courier->save();
                return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }

    public function deleteMultipleOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) 
        {
            $ids = '';
            for($i=0;$i<count($request->id);$i++)
            {
                if($i == count($request->id)-1)
                {
                    $ids .=$request->id[$i];
                }
                else
                {
                    $ids .=$request->id[$i].',';
                }
            }

            $delhiveryOrderSql = "update `couriers` set is_deleted=1 WHERE couriers.id IN (".$ids.")";
            $delhiveryCourier = DB::select($delhiveryOrderSql);
            return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }

    // parameter delete
    public function parameterDeleteMultipleOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) 
        {
            $ids = '';
            for($i=0;$i<count($request->id);$i++)
            {
                if($i == count($request->id)-1)
                {
                    $ids .=$request->id[$i];
                }
                else
                {
                    $ids .=$request->id[$i].',';
                }
            }

            $delhiveryOrderSql = "DELETE FROM `couriers` WHERE couriers.id IN (".$ids.")";
            $delhiveryCourier = DB::select($delhiveryOrderSql);
            return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }
    // parameter delete

    // restore delete multiple order
    public function restoreDeleteMultipleOrder(Request $request)
    {
        $resonse = DB::transaction(function () use ($request) 
        {
            $ids = '';
            for($i=0;$i<count($request->id);$i++)
            {
                if($i == count($request->id)-1)
                {
                    $ids .=$request->id[$i];
                }
                else
                {
                    $ids .=$request->id[$i].',';
                }
            }

            $delhiveryOrderSql = "UPDATE `couriers` SET is_deleted=0 WHERE couriers.id IN (".$ids.")";
            $delhiveryCourier = DB::select($delhiveryOrderSql);
            return true;
        });

        if ($resonse == true) {
            return 1;
        }

        return 0;
    }

    // sjr add for print multiple invoice 17-11-2023
    public function invoicePrintAll()
    {
        $orderId = $_GET['orderId'];

        $courierDetailSqlNew="SELECT * FROM `couriers` WHERE couriers.id IN (".$orderId.")";
        $courier = DB::select($courierDetailSqlNew);

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        // echo "<pre>";print_r($courier);die;
        return view('admin.orders.showAllInvoice', compact('courier','settingData'));
    }
    // sjr end

    // sjr add for print multiple invoice 17-11-2023
    public function printPickList()
    {
        $orderId = $_GET['orderId'];

        // $courierDetailSqlNew="SELECT * FROM `couriers` WHERE couriers.id IN (".$orderId.")";
        $courierDetailSqlNew="SELECT *,SUM(qty) as total_qty FROM `courier_products` WHERE courier_id IN(".$orderId.") GROUP BY name";
        $courier = DB::select($courierDetailSqlNew);

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        // echo "<pre>";print_r($courier);die;
        return view('admin.orders.showPickupList', compact('courier','settingData'));
    }
    // sjr end

    // sjr add show Shipment Summary report
    public function shipmentSummaryReport(Request $request)
    {
        $data = array();
        if ($request->isMethod('post'))
        {
            $selectedFields = $request->input('fields', []);

            // Fetch your data based on ShipmentType or other filters
            $query = Courier::with(['billingDetail', 'products'])->where('is_deleted', 0);

            if (auth()->user()->type == 1) {
                $vendorId = auth()->user()->id;
                $query->where('vendor_id', $vendorId);
            }

            // Filter by date range
            if ($request->has('date_range') && !empty($request->input('date_range'))) {
                $dateRange = explode(' - ', $request->input('date_range'));
                if (count($dateRange) === 2) {
                    $startDate = date('Y-m-d 00:00:00', strtotime($dateRange[0]));
                    $endDate = date('Y-m-d 23:59:59', strtotime($dateRange[1]));
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }
            } else {
                $startDate = now()->startOfMonth()->format('Y-m-d 00:00:00');
                $endDate = now()->endOfMonth()->format('Y-m-d 23:59:59');
                $query->whereBetween('created_at', [$startDate, $endDate]);
            }

            $data = $query->latest()->get();

            foreach ($data as $courier) {
                $courier->product_summary = $courier->products->map(function ($product) {
                    return $product['name'] . ' (' . $product['qty'] . ')';
                })->implode(', ');

                $courier->total_qty = $courier->products->sum('qty');
            }
            // Export to Excel
            return Excel::download(new ShipmentSummaryExport($data, $selectedFields), 'shipment_summary.xlsx');
        }
        
        return view('admin.orders.shipmentSummaryReport',compact('data'));
    }
    // sjr end

    // sjr add for Add Remittances 
    public function addRemittances(Request $request)
    {
        $this->validate($request,[
            'transactionId' => 'required',
        ]);

        $resonse = DB::transaction(function () use ($request) 
        {   
            if ($request->hasFile('transactionSlipImage')) {
                $image=$request->transactionSlipImage;
                $logo1=$image->getClientOriginalName();
                $image->storeAs('public/remittances_img', $logo1);
                $request->transactionSlipImage=$logo1;
            }
            else
            {
                $request->transactionSlipImage = "NULL";
            }

            if($request->remittancesType == 'all')
            {
                if($request->next_remittance == 'today')
                    $delhiveryOrderSql = "update `couriers` set transaction_image='".$request->transactionSlipImage."',remittances_status='Completed',bank_transaction_id='".$request->transactionId."',remittances_payment_date='".date('Y-m-d H:i:s')."',next_remittance=2 WHERE couriers.id IN (".$request->remittancesOrderId.")";
                else
                    $delhiveryOrderSql = "update `couriers` set transaction_image='".$request->transactionSlipImage."',remittances_status='Completed',bank_transaction_id='".$request->transactionId."',remittances_payment_date='".date('Y-m-d H:i:s')."',next_remittance=2 WHERE couriers.id IN (".$request->remittancesOrderId.")";
                $delhiveryCourier = DB::select($delhiveryOrderSql);

                // Get the awb_number for this orderId
                $couriers = DB::table('couriers')->whereIn('id', explode(',', $request->remittancesOrderId))->get();

                foreach ($couriers as $courier) {
                    $awbNumber = $courier->awb_number ?? null;
                    if ($awbNumber) {
                        $delhiveryOrderSql = "update `remittances` set status='done' WHERE awb = ?";
                        DB::update($delhiveryOrderSql, [$awbNumber]);
                    }
                }
                // Get the awb_number for this orderId
            }
            else
            {
                $courier = new Courier();
                $courier = Courier::find($request->remittancesOrderId);
                $courier->transaction_image = $request->transactionSlipImage;
                $courier->remittances_status = 'Completed';
                $courier->bank_transaction_id = $request->transactionId;

                // if($request->next_remittance == 'today')
                    $courier->next_remittance = '2';

                $courier->remittances_payment_date = date('Y-m-d H:i:s');
                $courier->save();

                // Get the awb_number for this orderId
                $courier = DB::table('couriers')->where('id', $request->remittancesOrderId)->first();
                $awbNumber = $courier ? $courier->awb_number : null;

                if ($awbNumber) {
                    $delhiveryOrderSql = "update `remittances` set status='done' WHERE awb = ?";
                    $delhiveryCourier = DB::update($delhiveryOrderSql, [$awbNumber]);
                }
                // Get the awb_number for this orderId
            }
            return true;
        });

        if ($resonse == true) {
            $reponse = array(
                'status' => true,
                'data' => array(),
                'message' => "Remittances detail added successfully."
            );
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Something Went Wrong."
            );
        }

        return $reponse;
    }
    // sjr end

    // sjr add for Add Remittances 
    public function todayExpectedRemittance(Request $request)
    {
        $validatedData = $request->validate([
            '*' => 'integer|exists:couriers,id',
        ]);

        $resonse = DB::transaction(function () use ($request) 
        {   
            $orderIds = $request->json()->all();
            foreach ($orderIds as $orderId) {
                $order = Courier::find($orderId);
                if ($order) {
                    $delhiveryOrderSql = "update `couriers` set next_remittance='1' WHERE id = ".$orderId;
                    $delhiveryCourier = DB::select($delhiveryOrderSql);

                    // Get the awb_number for this orderId
                    $courier = DB::table('couriers')->where('id', $orderId)->first();
                    $awbNumber = $courier ? $courier->awb_number : null;

                    // Update remittances table with status='today' for this awb_number
                    if ($awbNumber) {
                        $delhiveryOrderSql = "update `remittances` set status='today' WHERE awb = ?";
                        $delhiveryCourier = DB::update($delhiveryOrderSql, [$awbNumber]);
                    }
                }
            }
            return true;
        });

        if ($resonse == true) {
            $reponse = array(
                'status' => true,
                'data' => array(),
                'message' => "Today Expected Remittance added successfully."
            );
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Something Went Wrong."
            );
        }

        return $reponse;
    }
    // sjr end

    public function fetchNdr()
    {
        try {
            \Artisan::call('get:ndr-list');
            return response()->json([
                'status' => true,
                'message' => 'NDR records fetched successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error fetching NDR records: ' . $e->getMessage()
            ]);
        }
    }

    public function downloadRemittances(Request $request)
    {
        $userType = Auth::user()->type;
        $remittance_type = $request->input('remittance_type', '');
        // $vendorId = $request->input('vendor_id');

        $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
            ->whereHas('courier', function ($q) use ($remittance_type) {
                $q->where('payment_method', 'COD')
                ->where('is_deleted', 0);

                $q->where('vendor_id', Auth::user()->id);
                $q->where('status', 'done');
                $q->whereIn('next_remittance', [2]);
                $q->where('date', date('Y-m-d', strtotime($remittance_type)));
            });

        $data = $query->latest()->get();

        return Excel::download(new RemittanceExport($data), 'remittances.xlsx');
    }

    public function downloadRemittancesPdf($date)
    {
        // Static data based on the provided image
        $query = Remittance::with(['courier.billingDetail', 'courier.firstProduct'])
            ->whereHas('courier', function ($q) use ($date) {
                $q->where('payment_method', 'COD')
                ->where('is_deleted', 0);

                $q->where('vendor_id', Auth::user()->id);
                $q->where('status', 'done');
                $q->whereIn('next_remittance', [2]);
                $q->where('date', date('Y-m-d', strtotime($date)));
            });

        $data = $query->latest()->get();
        // dd($data);
        // 
        $delivered = [];
        $returned = [];

        $totalCodAmount = 0;
        $totalRtoAmount = 0;
        $totalCourierChargeDelivered = 0;
        $totalCourierChargeReturned = 0;

        foreach ($data as $item) {
            $commonData = [
                'booking_date' => \Carbon\Carbon::parse($item->created_at)->format('d/m/Y'),
                'consignment_no' => $item->courier->awb_number,
                'receiver' => $item->courier->billingDetail->first_name . ' ' . $item->courier->billingDetail->last_name,
                'pincode' => $item->courier->billingDetail->pin_code,
                'shipping_mode' => $item->courier->transport_mode,
                'weight' => $item->courier->weight . ' gm',
                'cod_charge' => $item->courier->grand_total,
                'courier_charge' => $item->shipping_charge,
            ];

            if ($item->courier->courier_status == 8) {
                // Delivered
                $delivered[] = array_merge($commonData, [
                    'refundal_amount' => $item->courier->grand_total - $item->shipping_charge,
                ]);
                $totalCodAmount += (int) $item->courier->grand_total;
                $totalCourierChargeDelivered += (int) $item->shipping_charge;

            } elseif (in_array($item->courier->courier_status, [9,10,11,12,13,14])) {
                // Returned/rejected
                $returned[] = array_merge($commonData, [
                    'return_charge' => 0,
                ]);
                $totalRtoAmount += (int) $item->courier->grand_total;
                $totalCourierChargeReturned += (int) $item->shipping_charge;
            }
        }

        // Use first item for top-level info
        $first = $data->first();

        $remittanceData = [
            'remittance_id' => $first->courier->bank_transaction_id ?? '',
            'vendor_firm_name' => Auth::user()->name ?? '',
            'remittance_date' => \Carbon\Carbon::parse($first->date)->format('d/m/Y'),
            'total_consignments' => $data->count(),
            'returned_rejected_consignments' => $returned,
            'delivered_consignments' => $delivered,
            'rto_consignment_charge' => $totalCourierChargeReturned,
            'delivered_consignment_charge' => $totalCourierChargeDelivered,
            'total_return_rejected_consignments' => count($returned),
            'total_delivered_consignments' => count($delivered),
            'return_extra_charge' => 0,
            'total_cod_amount' => number_format($totalCodAmount),
            'total_rto_amount' => number_format($totalRtoAmount),
            'final_remittance_amount' => $totalCodAmount - ($totalCourierChargeDelivered + $totalCourierChargeReturned),
        ];
        // 

        // dd($remittanceData);die;
        // $remittanceData = [
        //     'remittance_id' => '17890416131050',
        //     'vendor_firm_name' => 'Ali',
        //     'remittance_date' => '16/04/2025',
        //     'total_consignments' => 7,
        //     'returned_rejected_consignments' => [
        //         [
        //             'booking_date' => '24/03/2025',
        //             'consignment_no' => '32653810870531',
        //             'receiver' => 'ANUSURI',
        //             'pincode' => '533232',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1399',
        //             'courier_charge' => '140',
        //             'return_charge' => '70',
        //         ],
        //         [
        //             'booking_date' => '24/03/2025',
        //             'consignment_no' => '32653810870402',
        //             'receiver' => 'SANDIP CHOUHAN',
        //             'pincode' => '260005',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '1000 gm',
        //             'cod_charge' => '5000',
        //             'courier_charge' => '245',
        //             'return_charge' => '70',
        //         ],
        //     ],
        //     'delivered_consignments' => [
        //         [
        //             'booking_date' => '14/03/2025\n12:00:00 AM',
        //             'consignment_no' => '32653810874090\n100',
        //             'receiver' => 'DEEP DASGUPTA\n550',
        //             'pincode' => '799002',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1300',
        //             'courier_charge' => '160',
        //             'refundal_amount' => '1140',
        //         ],
        //         [
        //             'booking_date' => '14/07/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811075874\n100',
        //             'receiver' => 'NIKHIL\n1400',
        //             'pincode' => '201005',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '2300',
        //             'courier_charge' => '140',
        //             'refundal_amount' => '2160',
        //         ],
        //         [
        //             'booking_date' => '14/08/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811076832\n100',
        //             'receiver' => 'MARIF ALI\n550',
        //             'pincode' => '277232',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1400',
        //             'courier_charge' => '140',
        //             'refundal_amount' => '1260',
        //         ],
        //         [
        //             'booking_date' => '14/09/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811077893\n100.',
        //             'receiver' => 'RAM DHARMEDDI\n600',
        //             'pincode' => '530006',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '500 gm',
        //             'cod_charge' => '1700',
        //             'courier_charge' => '140',
        //             'refundal_amount' => '1560',
        //         ],
        //         [
        //             'booking_date' => '14/10/2025\n12:00:00 AM',
        //             'consignment_no' => '32653811078066\n100.',
        //             'receiver' => 'AMARNATH\n1000',
        //             'pincode' => '272151',
        //             'shipping_mode' => 'AIR',
        //             'weight' => '1000 gm',
        //             'cod_charge' => '2000',
        //             'courier_charge' => '180',
        //             'refundal_amount' => '1820',
        //         ],
        //     ],
        //     'rto_consignment_charge' => '385',
        //     'delivered_consignment_charge' => '760',
        //     'total_return_rejected_consignments' => 2,
        //     'total_delivered_consignments' => 5,
        //     'return_extra_charge' => '0',
        //     'total_cod_amount' => '8,700',
        //     'final_remittance_amount' => '7555',
        // ];

        // Read the logo file and encode it as a data URI
        $logoPath = public_path('img/logo-small-dark.svg');
        $logoData = file_get_contents($logoPath);
        $logoBase64 = base64_encode($logoData);
        $logoMime = 'image/svg+xml'; // Or 'image/png', 'image/jpeg', etc.
        $logoDataUri = 'data:' . $logoMime . ';base64,' . $logoBase64;

        $settingData = DB::select("SELECT * FROM `general_settings` order by id DESC LIMIT 1");
        $pdf = PDF::loadView('admin.remittances.remittance_pdf', compact('remittanceData', 'logoDataUri', 'settingData'));
        // Show PDF in browser for testing
        // return $pdf->stream('remittance_' . date('Y-m-d', strtotime($date)) . '.pdf');
        return $pdf->download('remittance_' . date('Y-m-d', strtotime($date)) . '.pdf');
    }

    public function verifyVendorOrderNo(Request $request)
    {
        $vendorId = $request->input('vendor_id');
        $vendorOrderNo = $request->input('vendor_order_no');
        $response = ['success' => false, 'message' => ''];

        if (!$vendorId || !$vendorOrderNo) {
            $response['message'] = __('Invalid vendor ID or order number.');
            return response()->json($response);
        }

        // Get the latest range for this vendor
        $vendorRange = DB::table('vendor_ranges')
            ->where('user_id', $vendorId)
            ->where('is_deleted', 0)
            ->orderByDesc('id')
            ->first();

        if (!$vendorRange) {
            $response['message'] = __('No Vendor Range Defined. Please Add a Range.');
            return response()->json($response);
        }

        // Check if number is within range
        if ($vendorOrderNo < $vendorRange->start_range || $vendorOrderNo > $vendorRange->end_range) {
            $response['message'] = __('Vendor order number must be between ') . $vendorRange->start_range . __(' and ') . $vendorRange->end_range;
            return response()->json($response);
        }

         // Check if number is in unavailable range
        if (!empty($vendorRange->unavailable_range)) {
            $unavailableNumbers = explode(',', $vendorRange->unavailable_range);
            if (in_array($vendorOrderNo, $unavailableNumbers)) {
                $response['message'] = __('This vendor order number is unavailable.');
                return response()->json($response);
            }
        }

        // Check if number is already used
        $existingOrder = DB::table('couriers')
            ->where('vendor_id', $vendorId)
            ->where('vendor_order_no', $vendorOrderNo)
            ->first();

        if ($existingOrder) {
            $response['message'] = __('This vendor order number is already in use.');
            return response()->json($response);
        }

        $response['success'] = true;
        return response()->json($response);
    }

    /**
     * Update shipping charges via AJAX
     */
    public function updateShippingCharges(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:couriers,id',
            'shipping_charges' => 'required|numeric|min:0',
        ]);

        $courier = Courier::find($request->id);
        $courier->shipping_charges = $request->shipping_charges;
        $courier->save();

        return response()->json([
            'status' => true,
            'message' => __('Shipping charges updated successfully.'),
        ]);
    }

    /**
     * Update weight via AJAX
     */
    public function updateWeight(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:couriers,id',
            'weight' => 'required|numeric|min:0',
        ]);

        $courier = Courier::find($request->id);
        $courier->weight = $request->weight * 1000;
        $courier->save();

        return response()->json([
            'status' => true,
            'message' => __('Weight updated successfully.'),
        ]);
    }
}
