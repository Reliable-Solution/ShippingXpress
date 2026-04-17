<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use PDF;
use App\Models\TrackingHistory;
use App\Http\Requests\RateCalculatorRequest;
use App\Helpers\VendorRateHelper;
use Illuminate\Support\Facades\Log;
use App\Models\CourierCredential;

// use DB;

class XpressbeeController extends Controller
{
    public function token_generate()
    {
        if (Auth::check()) {
            try
            {
                $data=DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
                $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                // live Url enter here
                if (!empty($SettingData) && $SettingData[0]->xpressbess_live_api_use == 1) {
                    $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlLive');
                }
                if(!empty($data))
                {
                    $payload = json_encode([
                        "email" => $data[0]->user_name ?? '',
                        "password" => $data[0]->password ?? ''
                    ]);

                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $XpressbeeTokenUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $payload,
                        CURLOPT_HTTPHEADER => array(
                            'content-type: application/json',
                            'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);

                    if (isset($resule->status) && $resule->status)
                    {
                        $checkToken = isset($resule->status)?$resule->status:'';
                        $type=isset($_GET['type'])?$_GET['type']:'';

                        if($type == 'web')
                        {
                            $newResult=array();
                            if($checkToken !="")
                            {
                                $rateFind =$this->rate_calculate($resule->data,$_GET['id']);
                            }
                            else
                            {
                                $rateFind = array();
                            }

                            $rateFindNew = $this->rate_calculate_delhivery_api($_GET['id']);
                            $rateFindNew2 = $this->rate_calculate_surface_delhivery_api($_GET['id']);

                            $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=".$_GET['id'];
                            $product_categories = DB::select($sql);

                            $shipping_charges = 0;
                            $automatic_shipping_charges = 0;
                            if(!empty($product_categories))
                            {
                                $shipping_charges=$product_categories[0]->shipping_charges;
                            }

                            // Collect all messages that are not empty
                            $newResult['shipping_charges']=$shipping_charges;
                            if($product_categories[0]->vendor_id > 0){
                                $automatic_shipping_charges = VendorRateHelper::calculateShippingRate($product_categories[0]->vendor_id, $product_categories[0]->weight, $product_categories[0]->totalamount, $product_categories[0]->payment_method);

                                if($automatic_shipping_charges > 0){
                                    $newResult['shipping_charges']=$automatic_shipping_charges;
                                }
                            }
                            $messages = [];
                            if (!empty($rateFind['message'])) $messages[] = $rateFind['message'];
                            if (!empty($rateFindNew['message'])) $messages[] = $rateFindNew['message'];
                            if (!empty($rateFindNew2['message'])) $messages[] = $rateFindNew2['message'];
                            $newResult['status'] = implode(',', $messages);

                            // Collect all name that are not empty
                            $rates = [];
                            if (!empty($rateFind['data']['name'])) $rates[] = $rateFind['data']['name'];
                            if (!empty($rateFindNew['data']['name'])) $rates[] = $rateFindNew['data']['name'];
                            if (!empty($rateFindNew2['data']['name'])) $rates[] = $rateFindNew2['data']['name'];
                            $newResult['data']['name'] = implode(',', $rates);

                            // Collect all rate that are not empty
                            $rateValues = [];
                            if (!empty($rateFind['data']['price'])) $rateValues[] = $rateFind['data']['price'];
                            if (!empty($rateFindNew['data']['price'])) $rateValues[] = $rateFindNew['data']['price'];
                            if (!empty($rateFindNew2['data']['price'])) $rateValues[] = $rateFindNew2['data']['price'];
                            $newResult['data']['price'] = implode(',', $rateValues);

                            // Collect all html that are not empty
                            $htmlValues = [];
                            if (!empty($rateFind['data']['html'])) $htmlValues[] = $rateFind['data']['html'];
                            if (!empty($rateFindNew['data']['html'])) $htmlValues[] = $rateFindNew['data']['html'];
                            if (!empty($rateFindNew2['data']['html'])) $htmlValues[] = $rateFindNew2['data']['html'];
                            $newResult['data']['html'] = implode('', $htmlValues);

                            $reponse = $newResult;
                        }
                        elseif($type == 'token')
                        {
                            //  echo $resule->data;
                            return $resule->data;
                        }
                        else
                        {
                            $reponse = array(
                                'status' => true,
                                'data' => array(
                                    "toekn" => $resule->data
                                ),
                                'message' => "Token Generated"
                            );
                        }
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => $resule->message
                        );
                    }
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => "API Data Not Found."
                    );
                }
                header('Content-Type: application/json; charset=utf-8');
    			echo json_encode($reponse);

            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }
        }
    }

    public function rate_calculate($token,$OrderId)
    {
        if (Auth::check()) {
            try
            {
                $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                $product_categories = DB::select($sql);

                if(empty($product_categories))
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => "Data Not Found"
                    );
                }
                else
                {
                    $XpressbeeRateCalculateUrl = config('variables.XpressbeeRateCalculateUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->xpressbess_live_api_use == 1)
                            $XpressbeeRateCalculateUrl = config('variables.XpressbeeRateCalculateUrlLive');
                    }

                    $destination=$product_categories[0]->pin_code;
                    $weight=$product_categories[0]->weight/1000;
                    $length=$product_categories[0]->length;
                    $height=$product_categories[0]->height;
                    $breadth=$product_categories[0]->breadth;
                    $cod_amount=$product_categories[0]->totalamount;
                    if($product_categories[0]->payment_method == 'COD')
                        $cod='yes';
                    else
                        $cod='no';

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $XpressbeeRateCalculateUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                        "order_type_user":"ecom",
                        "origin":"395003",
                        "destination":"'.$destination.'",
                        "weight":"'.$weight.'",
                        "length":"'.$length.'",
                        "height":"'.$height.'",
                        "breadth":"'.$breadth.'",
                        "cod_amount":"'.$cod_amount.'",
                        "cod":"'.$cod.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule);die;
                    curl_close($curl);

                    if(isset($resule->status) && $resule->status)
                    {
                        // old code with shipping rate
                        // $str="
                        //     <div class='form-check col-md-6'>
                        //         <div style='margin-left:20px;margin-top:20px;'>
                        //             <input type='hidden' value='".$token."' name='xpressbee_token'>
                        //             <input class='form-check-input' type='radio' value='".$OrderId."-xpressbee' id='flexCheckDefault' name='xpressbee'>
                        //             <label class='form-check-label' for='flexCheckDefault'>
                        //             Xpressbee (₹ ".$resule->message[0]->total_price.")
                        //             </label>
                        //         </div>
                        //     </div>
                        // ";

                        // new code without shipping rate
                        $str="
                            <div class='form-check col-md-6'>
                                <div style='margin-left:20px;margin-top:20px;'>
                                    <input type='hidden' value='".$token."' name='xpressbee_token'>
                                    <input class='form-check-input' type='radio' value='".$OrderId."-xpressbee' id='flexCheckDefault' name='xpressbee'>
                                    <label class='form-check-label' for='flexCheckDefault'>
                                    Xpressbee
                                    </label>
                                </div>
                            </div>
                        ";

                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "name" => 'Xpressbee',
                                "price" => $resule->message[0]->total_price,
                                "html" => $str,
                            ),
                            'message' => "Price calculate"
                        );
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => isset($resule->message)?$resule->message:'Error in Xpressbee API,Please check Pincode.'
                        );
                    }
                }

                return $reponse;
                // header('Content-Type: application/json; charset=utf-8');
    			// echo json_encode($reponse);
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }
        }
    }

    public function xpressbee_order_create()
    {
        $token = isset($_POST['xpressbee_token'])?$_POST['xpressbee_token']:'';
        $OrderId = isset($_POST['xpressbee'])?$_POST['xpressbee']:'';

        // Ensure $OrderId is set correctly from $_POST['xpressbee']
        $orderIdWithCompanyNmae = explode('-', $_POST['xpressbee']);
        $OrderId = isset($orderIdWithCompanyNmae[0]) ? $orderIdWithCompanyNmae[0] : '';
        $transport_mode = isset($orderIdWithCompanyNmae[1]) ? $orderIdWithCompanyNmae[1] : '';

        if($transport_mode == 'delhivery'){
            $transport_mode = 'air';
        }else if($transport_mode == 'delhivery_Surface'){
            $transport_mode = 'surface';
        }else{
            $transport_mode = 'surface';
        }

        // $OrderDataSql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
        // $orderData = DB::select($OrderDataSql);
        $orderData = \App\Models\Courier::withSum('products', 'amount')
        ->where('order_id', $OrderId)
        ->first();

        $shippingRate =  VendorRateHelper::calculateShippingRate(
            $orderData->vendor_id,
            $orderData->weight,
            $orderData->grand_total,
            $orderData->payment_method,
            $transport_mode,
        );

        $_POST['shippingrate'] = $shippingRate;
        // $shippingRate = (isset($_POST['shippingrate']) && $_POST['shippingrate'] !== '') ? $_POST['shippingrate'] : 0;

        if($shippingRate <= 0 && Auth::user()->type == 0)
        {
            $reponse = array(
            'status' => false,
            'data' => array(),
            'message' => "Please check your rate cart. Shipping rate must be greater than zero."
            );
        }
        else if($OrderId != "")
        {
            $newvalue= explode('-',$_POST['xpressbee']);
            // echo "<pre>";print_r($newvalue);die;
            if($newvalue[1] == 'delhivery')
            {
                $reponse = $this->delhivery_order_create($_POST,'EXPRESS');
            }
            else if($newvalue[1] == 'delhivery_Surface')
            {
                $reponse = $this->delhivery_order_create($_POST,'SURFACE');
            }
            else
            {
                if($token != "" && $OrderId != "")
                {
                    $companyPincode ="395009";
                    $OrderId = $newvalue[0];
                    $sql="SELECT *,SUM(courier_products.amount) as totalamount,courier_shipping_details.first_name as first_name1,courier_shipping_details.phone as phone1
                    ,courier_shipping_details.pin_code as pin_code1,courier_shipping_details.city as city1,courier_shipping_details.state as state1,
                    courier_shipping_details.address_1 as address_11,courier_shipping_details.address_2 as address_21,vendor.name as user_vendor_name FROM `couriers`
                    LEFT JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id
                    LEFT JOIN courier_products on courier_products.courier_id=couriers.id
                    LEFT JOIN `users` as vendor ON couriers.vendor_id = vendor.id
                    WHERE couriers.order_id=$OrderId";

                    $product_categories = DB::select($sql);

                    $productDetailSql="SELECT * FROM `couriers` JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                    $productDetails = DB::select($productDetailSql);

                    $productStr ="";
                    for($i=0;$i<count($productDetails);$i++)
                    {
                        if($i == count($productDetails)-1)
                        {
                            $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                            $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                            $productStr .='"product_price": "'.$productDetails[$i]->amount.'",';
                            $productStr .='"product_tax_per": "",';
                            $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                            $productStr .='"product_hsn": "" }';
                        }
                        else
                        {
                            $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                            $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                            $productStr .='"product_price": "'.$productDetails[$i]->amount.'",';
                            $productStr .='"product_tax_per": "",';
                            $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                            $productStr .='"product_hsn": "" },';
                        }
                    }

                    if(empty($product_categories))
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => "Data Not Found"
                        );
                    }
                    else
                    {
                        $order_id_new = "";

                        if($product_categories[0]->vendor_order_no !="" && $product_categories[0]->vendor_order_no >0)
                        {
                            $order_id_new = $product_categories[0]->vendor_order_no;
                        }
                        else
                        {
                            $order_id_new = $product_categories[0]->order_id;
                        }

                        $date=date('Y-m-d');
                        $destination        = $product_categories[0]->pin_code;
                        $weight             = $product_categories[0]->weight;
                        $length             = $product_categories[0]->length;
                        $height             = $product_categories[0]->height;
                        $breadth            = $product_categories[0]->breadth;
                        $cod_amount         = $product_categories[0]->totalamount;
                        $collectable_amount = 0;
                        if($product_categories[0]->payment_method == 'COD'){
                            $cod='COD';
                            $collectable_amount = $product_categories[0]->totalamount;
                        }
                        else
                            $cod='prepaid';

                        $shipping_charges         = $product_categories[0]->shipping_charges;
                        $cod_charges              = $product_categories[0]->cod_charges;
                        $discount                 = $product_categories[0]->discount;


                        $consignee_name = $product_categories[0]->first_name1;
                        $consignee_phone = $product_categories[0]->phone1;
                        $consignee_pincode = $product_categories[0]->pin_code1;
                        $consignee_city = $product_categories[0]->city1;
                        $consignee_state = $product_categories[0]->state1;
                        $consignee_address = $product_categories[0]->address_11 ." ".$product_categories[0]->address_21;

                        $pincodeMiddel="";
                        if(!empty($productDetails))
                        {
                            if($productDetails[0]->courier_type !='forward')
                            {
                                $pincodeMiddel = $consignee_pincode;
                                $consignee_pincode = $companyPincode;
                                $companyPincode = $pincodeMiddel;
                            }
                        }
                        $request="";
                        $request='{
                            "id": "'.$order_id_new.'",
                            "payment_method": "'.$cod.'",
                            "consigner_name": "GLOBAL NETWORK",
                            "consigner_phone": "8690690690",
                            "consigner_pincode": "'.$companyPincode.'",
                            "consigner_city": "SURAT",
                            "consigner_state": "gujarat",
                            "consigner_address": "Shop",
                            "consigner_gst_number": "24ARRPP0411G1ZZ",
                            "consignee_name": "'.$consignee_name.'",
                            "consignee_phone": "'.$consignee_phone.'",
                            "consignee_pincode": "'.$consignee_pincode.'",
                            "consignee_city": "'.$consignee_city.'",
                            "consignee_state": "'.$consignee_state.'",
                            "consignee_address": "'.preg_replace('/\s+/', ' ', trim($consignee_address)).'",
                            "consignee_gst_number": "",
                            "products": ['.$productStr.'],
                            "invoice": [
                                {
                                    "invoice_number": "'.$order_id_new.'",
                                    "invoice_date": "'.$date.'",
                                    "ebill_number": "",
                                    "ebill_expiry_date": ""
                                }
                            ],
                            "weight": "'.$weight.'",
                            "length": "'.$length.'",
                            "height": "'.$height.'",
                            "breadth": "'.$breadth.'",
                            "courier_id": "10746",
                            "pickup_location": "franchise",
                            "shipping_charges":"'.$shipping_charges.'",
                            "cod_charges":"'.$cod_charges.'",
                            "discount":"'.$discount.'",
                            "order_amount":"'.$cod_amount.'",
                            "collectable_amount":"'.$collectable_amount.'"
                        }';

                        $XpressbeeOrderCreateUrl = config('variables.XpressbeeOrderCreateUrlTest');
                        $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                        if(!empty($SettingData))
                        {
                            // live Url enter here
                            if($SettingData[0]->xpressbess_live_api_use == 1)
                                $XpressbeeOrderCreateUrl = config('variables.XpressbeeOrderCreateUrlLive');
                        }

                        $curl = curl_init();

                        curl_setopt_array($curl, array(
                        CURLOPT_URL => $XpressbeeOrderCreateUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS =>$request,
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            'Authorization: Bearer '.$token,
                            'Cookie: ci_session=3v5hlkkrp7ohsqaqrhpchhdts2mgg0ob'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                        ));

                        $resule = json_decode(curl_exec($curl));
                        // curl_close($curl);
                        // echo "<pre>";print_r($resule);die;
                        if(isset($resule->response) && $resule->response !="")
                        {
                            $updateSql="update couriers set transport_mode='SURFACE',courier_company='xpressbee',shipping_charges=".$shippingRate.",courier_status=1,awb_number='".$resule->awb_number."',shipping_id='".$resule->shipping_id."',label='".$resule->label."' where order_id=".$OrderId;
                            $updateData = DB::select($updateSql);

                            $reponse = array(
                                'status' => true,
                                'data' => array(),
                                'message' => "Order created successfully"
                            );

                            if(!empty($product_categories)){
                                $user_name = $product_categories[0]->first_name.' '.$product_categories[0]->last_name;
                                $vendor_order_no = isset($product_categories[0]->vendor_order_no) && !empty($product_categories[0]->vendor_order_no) ? $product_categories[0]->vendor_order_no : $resule->awb_number;
                                $vendor_name = isset($product_categories[0]->user_vendor_name) && !empty($product_categories[0]->user_vendor_name) ? $product_categories[0]->user_vendor_name : 'Globalship Network' ;

                                sendMessage($product_categories[0]->phone1, 'order_booked_v1', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);
                            }
                        }
                        else
                        {
                            $reponse = array(
                                'status' => false,
                                'data' => array(),
                                'message' => isset($resule->message)?$resule->message:'Issue in API'
                            );
                        }
                    }
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => "Xpressbee Order Create API Have Some Issue."
                    );
                }
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Select any one courier service."
            );
        }
        return $reponse;
    }

    // RTO order
    public function rto_shipment()
    {
        $shipmentTppe = isset($_GET['shipmentType'])?$_GET['shipmentType']:'';

        $orderSql = "
        SELECT c.*, csd.*
        FROM couriers c
        LEFT JOIN courier_shipping_details csd 
        ON csd.courier_id = c.id
        WHERE c.order_id = '".$_GET['id']."'
        ";

        $orderData = DB::select($orderSql);
        $OrderId = isset($_GET['id'])?$_GET['id']:'';

        if($OrderId != "" && !empty($orderData))
        {
            if($orderData[0]->courier_company == 'delhivery')
            {
                $sql="SELECT *,SUM(courier_products.amount * courier_products.qty) as totalamount,courier_shipping_details.first_name as first_name1,courier_shipping_details.last_name as last_name1,courier_shipping_details.phone as phone1
                ,courier_shipping_details.pin_code as pin_code1,courier_shipping_details.city as city1,courier_shipping_details.state as state1,
                courier_shipping_details.address_1 as address_11,courier_shipping_details.address_2 as address_21 FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";

                $product_categories = DB::select($sql);
                // echo "<pre>";print_r($product_categories);die;
                $productDetailSql="SELECT * FROM `couriers` JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                $productDetails = DB::select($productDetailSql);

                $productStr ="";
                for($i=0;$i<count($productDetails);$i++)
                {
                    if($i == count($productDetails)-1)
                    {
                        $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                        $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                        $productStr .='"product_price": "'.($productDetails[$i]->amount * $productDetails[$i]->qty).'",';
                        $productStr .='"product_tax_per": "",';
                        $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                        $productStr .='"product_hsn": "" }';
                    }
                    else
                    {
                        $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                        $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                        $productStr .='"product_price": "'.($productDetails[$i]->amount * $productDetails[$i]->qty).'",';
                        $productStr .='"product_tax_per": "",';
                        $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                        $productStr .='"product_hsn": "" },';
                    }
                }

                if(empty($product_categories))
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => "Data Not Found"
                    );
                }
                else
                {
                    $order_id_new = "";

                    if($product_categories[0]->vendor_order_no !="" && $product_categories[0]->vendor_order_no >0)
                    {
                        $order_id_new = $product_categories[0]->vendor_order_no;
                    }
                    else
                    {
                        $order_id_new = $product_categories[0]->order_id;
                    }

                    $date=date('Y-m-d');
                    $destination        = $product_categories[0]->pin_code;
                    $weight             = $product_categories[0]->weight;
                    $length             = $product_categories[0]->length;
                    $height             = $product_categories[0]->height;
                    $breadth            = $product_categories[0]->breadth;
                    $cod_amount         = $product_categories[0]->totalamount;
                    $collectable_amount = 0;
                    if($product_categories[0]->payment_method == 'COD'){
                        $cod='COD';
                        $collectable_amount = $product_categories[0]->totalamount + $product_categories[0]->shipping_charges + $product_categories[0]->cod_charges + $product_categories[0]->tax_amount;
                    }
                    else
                        $cod='Pre-paid';

                    if(!empty($product_categories))
                    {
                        if($product_categories[0]->courier_type !='forward')
                        {
                            $cod='Pickup';
                        }
                    }
                    $shipping_charges         = $product_categories[0]->shipping_charges;
                    $cod_charges              = $product_categories[0]->cod_charges;
                    $discount                 = $product_categories[0]->discount;


                    $consignee_name = $product_categories[0]->first_name1.' '.$product_categories[0]->last_name1;
                    $consignee_phone = $product_categories[0]->phone1;
                    $consignee_pincode = $product_categories[0]->pin_code1;
                    $consignee_city = $product_categories[0]->city1;
                    $consignee_state = $product_categories[0]->state1;
                    $consignee_address = $product_categories[0]->address_11 ." ".$product_categories[0]->address_21;

                    $consignee_full_address = $consignee_address.','.$consignee_city.','.$consignee_state.','.$consignee_pincode;

                    $request="";
                    $replace_array = array("&","/\/","%","#",";");

                    $delhiveryPickupLocation = config("variables.delhiveryPickupLocation");
                    // "name": "GLOBAL101 FRANCHISE",
                    $request='format=json&data={
                        "shipments": [
                            {
                                "add": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_address)).'",
                                "payment_mode": "Pickup",
                                "phone": "'.$consignee_phone.'",
                                "city": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_city)).'",
                                "state": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_state)).'",
                                "name": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_name)).'",
                                "order": "'.$order_id_new.'-R",
                                "cosignee_gst_amount": "0",
                                "integrated_gst_amount": "0",
                                "ewbn": "",
                                "cosignee_gst_tin": "",
                                "hsn_code": "",
                                "gst_cess_amount": "0",
                                "pin":"'.$consignee_pincode.'",
                                "cod_amount":"'.$collectable_amount.'",
                                "shipping_mode":"SURFACE"
                            }
                        ],
                        "pickup_location": {
                            "name": "'.$consignee_full_address.'"
                        }
                    }';

                    $credential = CourierCredential::getByCourierName('delhivery');
                    if (!$credential || !$credential->status) {
                        return response()->json([
                            'status' => false,
                            'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found in database'
                        ]);
                    }

                    $delhiveryOrderCreateUrl = ($credential->api_url ?? 'https://track.delhivery.com/api') . '/cmu/create.json';
                    $delhiveryToken = $credential->bearer_token;

                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $delhiveryOrderCreateUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>$request,
                    CURLOPT_HTTPHEADER => array(
                        'Authorization: Token '.$delhiveryToken,
                        'Content-Type: application/json',
                        'Cookie: sessionid=uhovngg3tcy9kd479gpcs498ouq5zlgq; sessionid=95ap6k67o6l9ho9cz0ne5nwm6zxaqyon'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule);die;
                    if(isset($resule->success) && $resule->success == true)
                    {
                        $sqlQuery = "";
                        if ($shipmentTppe == 'NDR') {
                            $sqlQuery = ", ndr_status = 4";
                        }
                        $updateSql = "UPDATE couriers SET courier_status = 9 $sqlQuery WHERE order_id = $OrderId";
                        $updateData = DB::select($updateSql);

                        $reponse = array(
                            'status' => true,
                            'data' => array(),
                            'message' => "Order created successfully"
                        );
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => isset($resule->packages[0]->remarks[0])?$resule->packages[0]->remarks[0]:'Issue in API'
                        );
                    }
                }
            }
            else if($orderData[0]->courier_company == 'ekart')
            {
                Log::info('Ekart RTO Action Started', ['order_id' => $OrderId]);
                
                $ekartService = new \App\Services\EkartShipmentService();
                $ekartService->setCourierName('ekart');
                $credential = CourierCredential::getByCourierName('ekart');
                if (!$credential || !$credential->status) {
                    return response()->json([
                        'status' => false,
                        'data' => [],
                        'message' => $credential ? 'this courier is not active' : 'Ekart credentials not found in database'
                    ]);
                }

                $token = $ekartService->getValidToken();

                if (!$token) {
                    Log::error('Ekart Token Not Found', ['order_id' => $OrderId]);
                    $reponse = [
                        'status' => false,
                        'data' => [],
                        'message' => "Ekart Token not found or courier inactive"
                    ];
                } else {
                    Log::info('Ekart Token Found', ['order_id' => $OrderId]);
                    
                    $apiurl = "https://app.elite.ekartlogistics.in";
                    $payload = [
                        'action' => 'RTO',
                        'wbn' => $orderData[0]->awb_number,
                        'date' => time() * 1000,
                        'phone' => $orderData[0]->phone ?? '',
                        'address' => $orderData[0]->address_1 ?? ''
                    ];

                    Log::info('Ekart RTO Payload', $payload);

                    $curl = curl_init();
                    curl_setopt_array($curl, [
                        CURLOPT_URL => $apiurl . '/api/v2/package/ndr',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => json_encode($payload),
                        CURLOPT_HTTPHEADER => [
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $token
                        ],
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                    ]);

                    $rawResponse = curl_exec($curl);
                    $curlError = curl_error($curl);
                    $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
                    curl_close($curl);

                    Log::info('Ekart RTO Raw Response', [
                        'order_id' => $OrderId,
                        'http_code' => $httpCode,
                        'response' => $rawResponse
                    ]);

                    if ($curlError) {
                        Log::error('Ekart Curl Error', [
                            'order_id' => $OrderId,
                            'error' => $curlError
                        ]);
                    }

                    $resule = json_decode($rawResponse);

                    if (isset($resule->status) && $resule->status === true) {
                        Log::info('Ekart RTO Success', [
                            'order_id' => $OrderId,
                            'message' => $resule->remark ?? 'RTO processed successfully'
                        ]);

                        $sqlQuery = "";
                        if ($shipmentTppe == 'NDR') {
                            $sqlQuery = ", ndr_status = 4";
                        }
                        $updateSql = "UPDATE couriers SET courier_status = 9 $sqlQuery WHERE order_id = $OrderId";
                        $updateData = DB::select($updateSql);

                        $reponse = [
                            'status' => true,
                            'data' => [],
                            'message' => $resule->remark ?? 'RTO processed successfully'
                        ];
                    } else {
                        Log::error('Ekart RTO Failed', [
                            'order_id' => $OrderId,
                            'response' => $resule,
                            'message' => $resule->remark ?? $resule->message ?? 'Issue in Ekart API'
                        ]);

                        $reponse = [
                            'status' => false,
                            'data' => [],
                            'message' => $resule->remark ?? $resule->message ?? 'Issue in Ekart API'
                        ];
                    }
                }
            }
            else if($orderData[0]->courier_company == 'xpressbees')
            {
                Log::info('Xpressbees RTO Action Started', ['order_id' => $OrderId]);
                
                $xpressbeeService = new \App\Services\XpressbeeShipmentService();
                $xpressbeeService->setCourierName('xpressbees');
                $credential = CourierCredential::getByCourierName('xpressbees');
                if (!$credential || !$credential->status) {
                    return response()->json([
                        'status' => false,
                        'data' => [],
                        'message' => $credential ? 'this courier is not active' : 'Xpressbees credentials not found in database'
                    ]);
                }

                $token = $xpressbeeService->getValidToken();

                if (!$token) {
                    Log::error('Xpressbees Token Not Found', ['order_id' => $OrderId]);
                    $reponse = [
                        'status' => false,
                        'data' => [],
                        'message' => "Xpressbees Token not found or courier inactive"
                    ];
                } else {
                    Log::info('Xpressbees Token Found', ['order_id' => $OrderId]);
                    
                    $credential = \App\Models\CourierCredential::getByCourierName('xpressbees');
                    $apiurl = $credential->api_url ?? 'https://shipment.xpressbees.com';
                    
                    $companyPincode ="395009";
                    $newvalue = explode('-', $OrderId);
                    $OrderId = $newvalue[0];
                    $sql="SELECT *,SUM(courier_products.amount) as totalamount,courier_shipping_details.first_name as first_name1,courier_shipping_details.phone as phone1
                    ,courier_shipping_details.pin_code as pin_code1,courier_shipping_details.city as city1,courier_shipping_details.state as state1,
                    courier_shipping_details.address_1 as address_11,courier_shipping_details.address_2 as address_21 FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";

                    $product_categories = DB::select($sql);

                    $productDetailSql="SELECT * FROM `couriers` JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                    $productDetails = DB::select($productDetailSql);

                    $productStr ="";
                    for($i=0;$i<count($productDetails);$i++)
                    {
                        if($i == count($productDetails)-1)
                        {
                            $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                            $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                            $productStr .='"product_price": "'.$productDetails[$i]->amount.'",';
                            $productStr .='"product_tax_per": "",';
                            $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                            $productStr .='"product_hsn": "" }';
                        }
                        else
                        {
                            $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                            $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                            $productStr .='"product_price": "'.$productDetails[$i]->amount.'",';
                            $productStr .='"product_tax_per": "",';
                            $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                            $productStr .='"product_hsn": "" },';
                        }
                    }

                    if(empty($product_categories))
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => "Data Not Found"
                        );
                    }
                    else
                    {
                        $order_id_new = "";

                        if($product_categories[0]->vendor_order_no !="" && $product_categories[0]->vendor_order_no >0)
                        {
                            $order_id_new = $product_categories[0]->vendor_order_no;
                        }
                        else
                        {
                            $order_id_new = $product_categories[0]->order_id;
                        }

                        $date=date('Y-m-d');
                        $destination        = $product_categories[0]->pin_code;
                        $weight             = $product_categories[0]->weight;
                        $length             = $product_categories[0]->length;
                        $height             = $product_categories[0]->height;
                        $breadth            = $product_categories[0]->breadth;
                        $cod_amount         = $product_categories[0]->totalamount;
                        $collectable_amount = 0;
                        if($product_categories[0]->payment_method == 'COD'){
                            $cod='COD';
                            $collectable_amount = $product_categories[0]->totalamount;
                        }
                        else
                            $cod='prepaid';

                        $shipping_charges         = $product_categories[0]->shipping_charges;
                        $cod_charges              = $product_categories[0]->cod_charges;
                        $discount                 = $product_categories[0]->discount;

                        $consignee_name = $product_categories[0]->first_name1;
                        $consignee_phone = $product_categories[0]->phone1;
                        $consignee_pincode = $product_categories[0]->pin_code1;
                        $consignee_city = $product_categories[0]->city1;
                        $consignee_state = $product_categories[0]->state1;
                        $consignee_address = $product_categories[0]->address_11 ." ".$product_categories[0]->address_21;

                        $pincodeMiddel="";
                        if(!empty($productDetails))
                        {
                            if($productDetails[0]->courier_type !='forward')
                            {
                                $pincodeMiddel = $consignee_pincode;
                                $consignee_pincode = $companyPincode;
                                $companyPincode = $pincodeMiddel;
                            }
                        }
                        $request="";
                        $request='{
                            "id": "'.$order_id_new.'-R",
                            "payment_method": "'.$cod.'",
                            "consigner_name": "'.$consignee_name.'",
                            "consigner_phone": "'.$consignee_phone.'",
                            "consigner_pincode": "'.$consignee_pincode.'",
                            "consigner_city": "'.$consignee_city.'",
                            "consigner_state": "'.$consignee_state.'",
                            "consigner_address": "'.$consignee_address.'",
                            "consigner_gst_number": "",
                            "consignee_name": "GLOBAL NETWORK",
                            "consignee_phone": "8690690690",
                            "consignee_pincode": "'.$companyPincode.'",
                            "consignee_city": "SURAT",
                            "consignee_state": "gujarat",
                            "consignee_address": "Shop",
                            "consignee_gst_number": "24ARRPP0411G1ZZ",
                            "products": ['.$productStr.'],
                            "invoice": [
                                {
                                    "invoice_number": "'.$order_id_new.'-R",
                                    "invoice_date": "'.$date.'",
                                    "ebill_number": "",
                                    "ebill_expiry_date": ""
                                }
                            ],
                            "weight": "'.$weight.'",
                            "length": "'.$length.'",
                            "height": "'.$height.'",
                            "breadth": "'.$breadth.'",
                            "courier_id": "10746",
                            "pickup_location": "customer",
                            "shipping_charges":"'.$shipping_charges.'",
                            "cod_charges":"'.$cod_charges.'",
                            "discount":"'.$discount.'",
                            "order_amount":"'.$cod_amount.'",
                            "collectable_amount":"'.$collectable_amount.'",
                        }';

                        $XpressbeeOrderCreateUrl = config('variables.XpressbeeOrderCreateUrlTest');
                        $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                        if(!empty($SettingData))
                        {
                            // live Url enter here
                            if($SettingData[0]->xpressbess_live_api_use == 1)
                                $XpressbeeOrderCreateUrl = config('variables.XpressbeeOrderCreateUrlLive');
                        }

                        $curl = curl_init();

                        curl_setopt_array($curl, array(
                        CURLOPT_URL => $XpressbeeOrderCreateUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS =>$request,
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            'Authorization: Bearer '.$token,
                            'Cookie: ci_session=3v5hlkkrp7ohsqaqrhpchhdts2mgg0ob'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                        ));

                        $resule = json_decode(curl_exec($curl));
                        if(isset($resule->response) && $resule->response !="")
                        {
                            $sqlQuery = "";
                            if ($shipmentTppe == 'NDR') {
                                $sqlQuery = ", ndr_status = 4";
                            }
                            $updateSql = "UPDATE couriers SET courier_status = 9 $sqlQuery WHERE order_id = $OrderId";
                            $updateData = DB::select($updateSql);

                            $reponse = array(
                                'status' => true,
                                'data' => array(),
                                'message' => "Order created successfully"
                            );
                        }
                        else
                        {
                            $reponse = array(
                                'status' => false,
                                'data' => array(),
                                'message' => isset($resule->message)?$resule->message:'Issue in API'
                            );
                        }
                    }
                }
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Select any one courier service."
            );
        }
        return $reponse;
    }

    // NDR action
    public function ndr_action()
    {
        $_GET['type'] = 'token';

        $OrderId = isset($_POST['order_id'])?$_POST['order_id']:'';
        $action = isset($_POST['action'])?$_POST['action']:'';
        $phone_number = isset($_POST['phone_number'])?$_POST['phone_number']:'';
        $alternateCustomerAddress = isset($_POST['alternateCustomerAddress'])?$_POST['alternateCustomerAddress']:'';
        $reattemptdate = isset($_POST['reattemptdate'])?$_POST['reattemptdate']:'';
        $remarks = isset($_POST['remarks'])?$_POST['remarks']:'';

        if($OrderId != "")
        {
            $orderData = DB::table('couriers as c')
            ->leftJoin('courier_shipping_details as csd', 'csd.courier_id', '=', 'c.id')
            ->where('c.order_id', $OrderId)
            ->select('c.*', 'csd.*')
            ->first();            
            // $orderData = DB::select($sql);

            if(!empty($orderData) && $OrderId != "" && $orderData->courier_company == 'xpressbees')
            {
                Log::info('===== XPRESSBEES NDR PROCESS START =====', [
                    'order_id' => $OrderId,
                    'action' => $action,
                    'reattempt_date' => $reattemptdate,
                    'remarks' => $remarks
                ]);

                if ($action != 're-attempt' && $action != 'change_address') {

                    Log::warning('Xpressbees Invalid Action', [
                        'order_id' => $OrderId,
                        'action' => $action
                    ]);

                    return [
                        'status' => false,
                        'data' => [],
                        'message' => "Invalid action. Only 're-attempt' and 'change_address' allowed"
                    ];
                }

                $xpressbeeService = new \App\Services\XpressbeeShipmentService();
                $xpressbeeService->setCourierName('xpressbees');

                Log::info('Fetching Xpressbees Token');

                $credential = CourierCredential::getByCourierName('xpressbees');
                if (!$credential || !$credential->status) {
                    return [
                        'status' => false,
                        'data' => [],
                        'message' => $credential ? 'this courier is not active' : 'Xpressbees credentials not found in database'
                    ];
                }

                $token = $xpressbeeService->getValidToken();

                if($token == "")
                {
                    Log::error('Xpressbees Token Missing', ['order_id'=>$OrderId]);

                    return [
                        'status'=>false,
                        'data'=>[],
                        'message'=>"Xpressbees Token not found or courier inactive"
                    ];
                }

                Log::info('Xpressbees Token Generated', [
                    'order_id'=>$OrderId,
                    'token_partial'=>substr($token,0,20).'****'
                ]);

                $credential = \App\Models\CourierCredential::getByCourierName('xpressbees');
                $apiurl = $credential->api_url ?? 'https://shipment.xpressbees.com';

                Log::info('Xpressbees API URL', [
                    'order_id'=>$OrderId,
                    'api_url'=>$apiurl
                ]);

                $request = '';

                if ($action == 'change_address') {

                    $payload = [
                        [
                            "awb" => $orderData->awb_number,
                            "action" => $action,
                            "action_data" => [
                                "name" => $orderData->first_name .' '. $orderData->last_name,
                                "address_1" => $alternateCustomerAddress
                            ],
                            // "re_attempt_date" => date('Y-m-d', strtotime($reattemptdate)),
                            "remarks" => $remarks
                        ]
                    ];

                } elseif ($action == 're-attempt') {

                    $payload = [
                        [
                            "awb" => $orderData->awb_number,
                            "action" => $action,
                            "action_data" => [
                                "re_attempt_date" => date('Y-m-d', strtotime($reattemptdate))
                            ],
                            "remarks" => $remarks
                        ]
                    ];
                }
                // dd($payload);
                $request = json_encode($payload);

                Log::info('Xpressbees NDR Request Payload', [
                    'order_id'=>$OrderId,
                    'payload'=>$payload
                ]);

                $curl = curl_init();

                $headers = [
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$token
                ];

                Log::info('Xpressbees Request Headers', [
                    'order_id'=>$OrderId,
                    'headers'=>$headers
                ]);

                curl_setopt_array($curl, [
                    CURLOPT_URL => $apiurl . '/api/ndr/create',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => $request,
                    CURLOPT_HTTPHEADER => $headers,
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false
                ]);

                Log::info('Xpressbees API Calling...', ['order_id'=>$OrderId]);

                $rawResponse = curl_exec($curl);
                // dd($rawResponse);
                $curlError = curl_error($curl);
                $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

                curl_close($curl);

                Log::info('Xpressbees Raw API Response', [
                    'order_id'=>$OrderId,
                    'http_code'=>$httpCode,
                    'raw_response'=>$rawResponse
                ]);

                if ($curlError) {

                    Log::error('Xpressbees CURL Error', [
                        'order_id'=>$OrderId,
                        'error'=>$curlError
                    ]);
                }

                $result = json_decode($rawResponse);

                Log::info('Xpressbees Decoded Response', [
                    'order_id'=>$OrderId,
                    'decoded_response'=>$result
                ]);

                if (isset($result[0]->status) && $result[0]->status)
                {
                    Log::info('Xpressbees NDR Success', [
                        'order_id'=>$OrderId,
                        'message'=>$result[0]->message ?? ''
                    ]);

                    $updateSql = "update couriers set ndr_status=2, ndr_type='".$action."' where order_id=".$OrderId;
                    DB::update($updateSql);

                    Log::info('Database Updated for NDR', [
                        'order_id'=>$OrderId,
                        'ndr_type'=>$action
                    ]);

                    return [
                        'status'=>true,
                        'data'=>[],
                        'message'=>$result[0]->message ?? 'NDR Success'
                    ];
                }
                else
                {
                    Log::error('Xpressbees NDR Failed', [
                        'order_id'=>$OrderId,
                        'api_response'=>$result
                    ]);

                    return [
                        'status'=>false,
                        'data'=>[],
                        'message'=> $result[0]->message ?? 'API Failed'
                    ];
                }
            }            
            
            else if(!empty($orderData) && $OrderId != "" && $orderData->courier_company == 'delhivery')
            {
                $credential = CourierCredential::getByCourierName('delhivery');
                if (!$credential || !$credential->status) {
                    return [
                        'status' => false,
                        'data' => [],
                        'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found in database'
                    ];
                }

                $delhiveryNdrUrl = ($credential->api_url ?? 'https://track.delhivery.com/api') . '/p/update';
                $delhiveryToken = $credential->bearer_token;

                $request = '';
                $data = [
                        "data" => [
                            [
                                "waybill" => $orderData->awb_number,
                                "act" => "RE-ATTEMPT"
                            ]
                        ]
                    ];
                $request = json_encode($data);
                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => $delhiveryNdrUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS => $request,
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Token '.$delhiveryToken,
                    'Content-Type: application/json',
                    'accept: application/json',
                    'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
                ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                ));

                $resule = json_decode(curl_exec($curl));

                if (isset($resule->message) && $resule->message == "Request submitted successfully!")
                {
                    $updateSql = "update couriers set ndr_status=2, ndr_type='" . $action . "',ndr_request_id='".$resule->request_id."' where order_id=" . $OrderId;
                    $updateData = DB::select($updateSql);

                    $reponse = array(
                        'status' => true,
                        'data' => array(),
                        'message' => $resule->message
                    );
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        // 'message' => isset($resule[0]->message) ? $resule[0]->message : 'Issue in API'
                        'message' => isset($resule->message) ? $resule->message : (isset($resule->error) ? $resule->error : 'Issue in API')
                    );
                }
            }
            else if(!empty($orderData) && $OrderId != "" && $orderData->courier_company == 'ekart')
            {
                    Log::info('Ekart NDR Action Started', ['order_id' => $OrderId, 'action' => $action]);
                    
                    $ekartService = new \App\Services\EkartShipmentService();
                    $ekartService->setCourierName('ekart');

                    $payload = [];

                    $phone = !empty($phone_number) ? $phone_number : ($orderData->phone ?? '');
                    $address = !empty($alternateCustomerAddress) ? $alternateCustomerAddress : ($orderData->address_1 ?? '');

                    if ($action == 're-attempt' || $action == 'rto') {

                        $payload = [
                            'action' => $action == 'rto' ? 'RTO' : 'Re-Attempt',
                            'wbn' => $orderData->awb_number,
                            'date' => strtotime($reattemptdate) * 1000,
                            'phone' => $phone,
                            'address' => $address
                        ];
                    }                    
                    // dd($payload);

                    Log::info('Ekart NDR Payload', $payload);

                    $credential = CourierCredential::getByCourierName('ekart');
                    if (!$credential || !$credential->status) {
                        return [
                            'status' => false,
                            'data' => [],
                            'message' => $credential ? 'this courier is not active' : 'Ekart credentials not found in database'
                        ];
                    }

                    $token = $ekartService->getValidToken();

                    if (!$token) {

                        Log::error('Ekart Token Not Found', ['order_id' => $OrderId]);

                        $reponse = [
                            'status' => false,
                            'data' => [],
                            'message' => "Ekart Token not found or courier inactive"
                        ];

                    } else {
                        Log::info('Ekart Token Found', ['order_id' => $OrderId]);

                        $apiurl = "https://app.elite.ekartlogistics.in";

                        $curl = curl_init();

                        curl_setopt_array($curl, [
                            CURLOPT_URL => $apiurl . '/api/v2/package/ndr',
                            CURLOPT_RETURNTRANSFER => true,
                            CURLOPT_ENCODING => '',
                            CURLOPT_MAXREDIRS => 10,
                            CURLOPT_TIMEOUT => 0,
                            CURLOPT_FOLLOWLOCATION => true,
                            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                            CURLOPT_CUSTOMREQUEST => 'POST',
                            CURLOPT_POSTFIELDS => json_encode($payload),
                            CURLOPT_HTTPHEADER => [
                                'Content-Type: application/json',
                                'Authorization: Bearer ' . $token
                            ],
                            CURLOPT_SSL_VERIFYHOST => false,
                            CURLOPT_SSL_VERIFYPEER => false,
                        ]);

                        $rawResponse = curl_exec($curl);
                        $curlError = curl_error($curl);
                        $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);

                        curl_close($curl);

                        Log::info('Ekart NDR Raw Response', [
                            'order_id' => $OrderId,
                            'http_code' => $httpCode,
                            'response' => $rawResponse
                        ]);

                        if ($curlError) {
                            Log::error('Ekart Curl Error', [
                                'order_id' => $OrderId,
                                'error' => $curlError
                            ]);
                        }

                        $resule = json_decode($rawResponse);

                        Log::info('Ekart NDR Decoded Response', [
                            'order_id' => $OrderId,
                            'response' => $resule
                        ]);

                        if (isset($resule->status) && $resule->status === true) {

                            Log::info('Ekart NDR Success', [
                                'order_id' => $OrderId,
                                'action' => $action,
                                'message' => $resule->remark ?? 'NDR action processed successfully'
                            ]);

                            DB::table('couriers')
                                ->where('order_id', $OrderId)
                                ->update([
                                    'ndr_status' => 2,
                                    'ndr_type' => $action
                                ]);

                            $reponse = [
                                'status' => true,
                                'data' => [],
                                'message' => $resule->remark ?? 'NDR action processed successfully'
                            ];

                        } else {

                            Log::error('Ekart NDR Failed', [
                                'order_id' => $OrderId,
                                'action' => $action,
                                'response' => $resule,
                                'message' => $resule->remark ?? $resule->message ?? 'Issue in Ekart API'
                            ]);

                            $reponse = [
                                'status' => false,
                                'data' => [],
                                'message' => $resule->remark ?? $resule->message ?? 'Issue in Ekart API'
                            ];
                        }
                    }            
            }
                
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Order not found"
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Order not found"
            );
        }
        return $reponse;
    }
    // NDR action

    public function xpressbee_cancel_order()
    {
        $_GET['type']='token';
        $token = $this->token_generate($_GET['type']);

        $OrderId = isset($_GET['id'])?$_GET['id']:'';

        if($token !="" && $OrderId !="")
        {
            $courierDetailSql="SELECT * FROM `couriers` WHERE couriers.order_id=$OrderId";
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
                if($courierDetails[0]->courier_company == 'delhivery')
                {
                    $reponse = $this->delhivery_cancel_order($courierDetails[0]->awb_number,$OrderId);
                }
                else
                {
                    $awb_number        = $courierDetails[0]->awb_number;

                    $XpressbeeCancelOrderUrl = config('variables.XpressbeeCancelOrderUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->xpressbess_live_api_use == 1)
                            $XpressbeeCancelOrderUrl = config('variables.XpressbeeCancelOrderUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $XpressbeeCancelOrderUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                    "awb_number": "'.$awb_number.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=uou3cla15hbl6mjmp8rfvretn1g0slpv'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);

                    if($resule->response)
                    {
                        $updateSql="update couriers set courier_status=2 where order_id=".$OrderId;
                        $updateData = DB::select($updateSql);

                        $reponse = array(
                            'status' => true,
                            'data' => array(),
                            'message' => "Order cancel successfully"
                        );
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => isset($resule->message)?$resule->message:'Issue in API'
                        );
                    }
                }
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Data Not Found,OrderId Missing."
            );
        }
        return $reponse;
    }

    public function delhivery_cancel_order($awsNo,$OrderId)
    {
        $awb_number        = $awsNo;

        $delhiveryCancelOrderUrl = config('variables.delhiveryCancelOrderUrlTest');
        $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
        $delhiveryToken = config('variables.delhiveryAPITokenTest');

        if(!empty($SettingData))
        {
            // live Url enter here
            if($SettingData[0]->delhivery_live_api_use == 1){
                $delhiveryCancelOrderUrl = config('variables.delhiveryCancelOrderUrlLive');
                $delhiveryToken = config('variables.delhiveryAPITokenLive');
            }
        }

        $curl = curl_init();

        curl_setopt_array($curl, array(
        CURLOPT_URL => $delhiveryCancelOrderUrl,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'POST',
        CURLOPT_POSTFIELDS =>'{
            "waybill":"'.$awb_number.'",
            "cancellation":"true"
        }',
        CURLOPT_HTTPHEADER => array(
            'Authorization: Token '.$delhiveryToken,
            'Content-Type: application/json',
            'accept: application/json',
            'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
        ),
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        ));

        $resule = json_decode(curl_exec($curl));
        // curl_close($curl);
        // echo "<pre>";print_r($resule);die;
        if($resule->status)
        {
            $updateSql="update couriers set courier_status=2 where order_id=".$OrderId;
            $updateData = DB::select($updateSql);

            $reponse = array(
                'status' => true,
                'data' => array(),
                'message' => "Order cancel successfully"
            );
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => isset($resule->error)?$resule->error:'Issue in API'
            );
        }
        return $reponse;
    }

    public function xpressbee_pickup_shipment()
    {
        $_GET['type']='token';
        $token = '';
        $token = $this->token_generate($_GET['type']);

        $OrderId = isset($_GET['id'])?$_GET['id']:'';

        if($token !="" && $OrderId !="")
        {
            $courierDetailSql="SELECT * FROM `couriers` WHERE couriers.order_id=$OrderId";
            $courierDetails = DB::select($courierDetailSql);
            // echo "<pre>";print_r($productDetails);die;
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
                $awb_number        = $courierDetails[0]->awb_number;

                $xpressbeesPickupOrderUrl = config('variables.xpressbeesPickupOrderUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->xpressbess_live_api_use == 1)
                        $xpressbeesPickupOrderUrl = config('variables.xpressbeesPickupOrderUrlLive');
                }

                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => $xpressbeesPickupOrderUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>'{
                "awb_numbers": "'.$awb_number.'"
                }',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer '.$token,
                    'Cookie: ci_session=uou3cla15hbl6mjmp8rfvretn1g0slpv'
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                ));

                $resule = json_decode(curl_exec($curl));
                curl_close($curl);

                if($resule->response)
                {
                    $updateSql="update couriers set courier_status=3,manifest_url='".$resule->data."' where order_id=".$OrderId;
                    $updateData = DB::select($updateSql);

                    $reponse = array(
                        'status' => true,
                        'data' => array(),
                        'message' => "Pickup Request Generated successfully"
                    );
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => isset($resule->message)?$resule->message:'Issue in API'
                    );
                }
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Data Not Found,OrderId Missing."
            );
        }
        return $reponse;
    }

    // delivery pick up request
    public function delhivery_pickup_shipment_request()
    {
        $time = isset($_POST['pickuptime'])?$_POST['pickuptime']:'';
        $date = isset($_POST['pickupdate'])?$_POST['pickupdate']:'';
        $count = isset($_POST['pickupcount'])?$_POST['pickupcount']:'';

        if($time == "")
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Select Pickup Shipment Time."
            );
        }
        else if($date =="")
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Select Pickup Shipment Date."
            );
        }
        else if($count < 0)
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Pickup Shipment Count always Greate then 0."
            );
        }
        else
        {
            $delhiveryPickupShipmentUrl = config('variables.delhiveryPickupShipmentUrlTest');
            $delhiveryToken = config('variables.delhiveryAPITokenTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->delhivery_live_api_use == 1){
                    $delhiveryPickupShipmentUrl = config('variables.delhiveryPickupShipmentUrlLive');
                    $delhiveryToken = config('variables.delhiveryAPITokenLive');
                }
            }
            $delhiveryPickupLocation = config("variables.delhiveryPickupLocation");
            // "pickup_location":"GLOBAL101 FRANCHISE",
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $delhiveryPickupShipmentUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
                "pickup_time":"'.$time.':00",
                "pickup_date":"'.$date.'",
                "pickup_location": "'.$delhiveryPickupLocation.'",
                "expected_package_count":'.$count.'
            }',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token '.$delhiveryToken,
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $resule = json_decode(curl_exec($curl));

            if(!isset($resule->error) && !isset($resule->status) && isset($resule->pickup_id))
            {
                $updateSql="update couriers set pickup_id=".$resule->pickup_id.",courier_status=3 where courier_company='delhivery' AND courier_status=1 LIMIT $count";
                $updateData = DB::select($updateSql);

                $reponse = array(
                    'status' => true,
                    'data' => array(),
                    'message' => "Pickup shipment request created successfully"
                );
            }
            else if(isset($resule->status) && $resule->status)
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->error->message)?$resule->error->message:'Issue in API'
                );
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->error)?$resule->error:'Issue in API'
                );
            }
        }

        return $reponse;
    }

    public function xpressbee_track_order()
    {
        // if (Auth::check() && Auth::user()->hasRole('Admin')) {
        if (Auth::check()) {
            // return view('admin.orders.track_courier');
            return view('admin.orders.track_courier_new');
        }
        abort(403, 'You are not allowed to access this page.');
    }

    public function xpressbee_track_order_ajax()
    {
        $_GET['type']='token';
        $token = '';
        // $token = $this->token_generate($_GET['type']);

        $awb_number = isset($_POST['awb_number'])?$_POST['awb_number']:'';

        if($awb_number !="")
        {
            $orderSql="select * from couriers where awb_number=".$awb_number." or vendor_order_no=".$awb_number;
            $oredrData = DB::select($orderSql);

            if(empty($oredrData))
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found.Please Check Awb Number."
                );
            }
            else if($oredrData[0]->courier_company == 'xpressbee')
            {
                $token = $this->token_generate($_GET['type']);
                if($token !="")
                {
                    $_POST['awb_number'] = $oredrData[0]->awb_number;
                    $awb_number = $oredrData[0]->awb_number;
                    $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->xpressbess_live_api_use == 1)
                            $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $xpressbeesTrackOrderUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                    "awb_number": "'.$awb_number.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);
                    $arrayKey="pending pickup";
                    //  print_r($resule->tracking_data->$h);die;
                    // echo "<pre>";print_r($resule);die;
                    if($resule->response)
                    {
                        $str ="<h3>Tracking History</h3>";
                        $str .= '<div class="timeline">';
                        $intransit="in transit";
                        $outfordelivery="out for delivery";
                        // $ii = count($resule->tracking_data->$arrayKey)-1;
                        // echo $ii;die;
                        if(isset($resule->tracking_data->delivered))
                        {
                            // $dd=count($resule->tracking_data->delivered)-1;
                            $dd=0;
                            while($dd<count($resule->tracking_data->delivered))
                            {
                            //   $str .='<div class="time-label">';
                            //   $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Delivered '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$dd]->event_time).'</span>';
                            //   $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                            //   $str .='<div class="timeline-item">';
                            //   $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$dd]->ship_status.'</h3>';
                            //   $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$dd]->status.'</h3>';
                            //   $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$intransit[$dd]->location.'</h3>';
                            //   $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$dd]->message.'</h3>';
                            //   $str .='</div></div>';
                            //   $dd--;
                                $str .='<div class="time-label">';
                                $str .='<span class="bg-red" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->delivered[$dd]->event_time).'</span>';
                                $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                                $str .='<div class="timeline-item">';
                                $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->delivered[$dd]->status.'</h3>';
                                $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->delivered[$dd]->location.'('.$resule->tracking_data->delivered[$dd]->message.')</h3>';
                                $str .='</div></div>';
                                $dd++;
                            }

                        }

                        if(isset($resule->tracking_data->$outfordelivery))
                        {
                            // $cc=count($resule->tracking_data->$outfordelivery)-1;
                            $cc=0;
                            while($cc<count($resule->tracking_data->$outfordelivery))
                            {
                            //   $str .='<div class="time-label">';
                            //   $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Out For Delivery '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$cc]->event_time).'</span>';
                            //   $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                            //   $str .='<div class="timeline-item">';
                            //   $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$cc]->ship_status.'</h3>';
                            //   $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$cc]->status.'</h3>';
                            //   $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$intransit[$cc]->location.'</h3>';
                            //   $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$cc]->message.'</h3>';
                            //   $str .='</div></div>';
                            //   $cc--;
                                $str .='<div class="time-label">';
                                $str .='<span class="bg-red" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$cc]->event_time).'</span>';
                                $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                                $str .='<div class="timeline-item">';
                                $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$outfordelivery[$cc]->status.'</h3>';
                                $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$outfordelivery[$cc]->location.'('.$resule->tracking_data->$outfordelivery[$cc]->message.')</h3>';
                                $str .='</div></div>';
                                $cc++;
                            }
                        }

                        if(isset($resule->tracking_data->$intransit))
                        {
                            // $jj=count($resule->tracking_data->$intransit)-1;
                            $jj=0;
                            while($jj<count($resule->tracking_data->$intransit))
                            {
                                // $str .='<div class="time-label">';
                                // $str .='<span class="bg-red" style="background-color: #ffb369 !important;">In-Transit '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$jj]->event_time).'</span>';
                                // $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                                // $str .='<div class="timeline-item">';
                                // $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$jj]->ship_status.'</h3>';
                                // $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$jj]->status.'</h3>';
                                // $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$intransit[$jj]->location.'</h3>';
                                // $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$jj]->message.'</h3>';
                                // $str .='</div></div>';
                                // $jj--;
                                $str .='<div class="time-label">';
                                $str .='<span class="bg-red" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$jj]->event_time).'</span>';
                                $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                                $str .='<div class="timeline-item">';
                                $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$jj]->status.'</h3>';
                                $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$jj]->location.'('.$resule->tracking_data->$intransit[$jj]->message.')</h3>';
                                $str .='</div></div>';
                                $jj++;
                            }
                        }
                        $ii=0;
                        while($ii<count($resule->tracking_data->$arrayKey))
                        {
                            //   $str .='<div class="time-label">';
                            //   $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$arrayKey[$ii]->event_time).'</span>';
                            //   $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                            //   $str .='<div class="timeline-item">';
                            //   $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$arrayKey[$ii]->ship_status.'</h3>';
                            //   $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$arrayKey[$ii]->status.'</h3>';
                            //   $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$arrayKey[$ii]->location.'</h3>';
                            //   $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$arrayKey[$ii]->message.'</h3>';
                            //   $str .='</div></div>';
                            //   $ii--;

                            $str .='<div class="time-label">';
                            $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$arrayKey[$ii]->event_time).'</span>';
                            $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                            $str .='<div class="timeline-item">';
                            $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$arrayKey[$ii]->status.'</h3>';
                            $str .='<h3 class="timeline-header">LOCATION : '.$resule->tracking_data->$arrayKey[$ii]->location.'('.$resule->tracking_data->$arrayKey[$ii]->message.')</h3>';
                            $str .='</div></div>';
                            $ii++;
                        }




                        $str .='</tbody>
                        </table>';
                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "trackingDetail" => $str
                            ),
                            'message' => "Tracking Detail Find successfully"
                        );
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => isset($resule->message)?$resule->message:'Issue in API'
                        );
                    }
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => 'Issue in API'
                    );
                }

            }
            else if($oredrData[0]->courier_company == 'delhivery')
            {
                $_POST['awb_number'] = $oredrData[0]->awb_number;
                $reponse = $this->delivery_track_order_ajax($_POST);
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found.Please Check Awb Number."
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }

        return $reponse;
    }

    public function xpressbee_track_order_ajax_new()
    {
        $_GET['type']='token';
        $token = '';
        // $token = $this->token_generate($_GET['type']);

        $awb_number = isset($_POST['awb_number'])?$_POST['awb_number']:'';

        if($awb_number !="")
        {
            $orderSql="select *,courier_billing_details.id as courier_billing_id from couriers left join courier_billing_details on couriers.id = courier_billing_details.courier_id
             where couriers.awb_number=".$awb_number." or couriers.vendor_order_no=".$awb_number;
            $oredrData = DB::select($orderSql);

            if(empty($oredrData))
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found.Please Check Awb Number."
                );
            }
            else if($oredrData[0]->courier_company == 'xpressbee')
            {
                $token = $this->token_generate($_GET['type']);

                if($token !="")
                {
                    $_POST['awb_number'] = $oredrData[0]->awb_number;
                    $awb_number = $oredrData[0]->awb_number;
                    $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->xpressbess_live_api_use == 1)
                            $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $xpressbeesTrackOrderUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                    "awb_number": "'.$awb_number.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);
                    $arrayKey="pending pickup";

                    if($resule->response)
                    {
                        $str = $this->generateTrackingTimeline($resule->tracking_data,$oredrData);
                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "trackingDetail" => $str
                            ),
                            'message' => "Tracking Detail Find successfully"
                        );
                    }
                    else
                    {
                        // Try to get cached tracking data from TrackingHistory if available
                        $trackData = TrackingHistory::where('awb_no', $awb_number)->latest()->first();

                        if (!empty($trackData)) {
                            $cachedResult = json_decode($trackData->tracking_response);
                            if (isset($cachedResult->tracking_data)) {
                                $str = $this->generateTrackingTimeline($cachedResult->tracking_data, $oredrData);
                                $reponse = array(
                                    'status' => true,
                                    'data' => array(
                                        "trackingDetail" => $str
                                    ),
                                    'message' => "Tracking Detail Find successfully (from database)"
                                );
                                return $reponse;
                            }
                        }

                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => isset($resule->message)?$resule->message:'Issue in API'
                        );
                    }
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => 'Issue in API'
                    );
                }

            }
            else if($oredrData[0]->courier_company == 'delhivery')
            {
                $_POST['awb_number'] = $oredrData[0]->awb_number;
                $reponse = $this->delivery_track_order_ajax_new($_POST,$oredrData);
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found.Please Check Awb Number."
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }

        return $reponse;
    }

    private function generateTrackingTimeline($trackingData,$oredrData) {
        $order_no = $oredrData[0]->order_id;
        $tracking_no = $oredrData[0]->awb_number;
        $vendor_order_no = $oredrData[0]->vendor_order_no;
        $expected_tat = $oredrData[0]->expected_tat ?? null;

        if (!empty($expected_tat)) {
            $expected_tat = \Carbon\Carbon::parse($expected_tat)->format('d M Y');
        } else {
            $expected_tat = 'N/A';
        }
        $generalSetting = \App\Models\GeneralSetting::first();
        $img = ($generalSetting && $generalSetting->company_logo) ? asset('img/' . $generalSetting->company_logo) : asset('img/logo-dark.png');
        $companyName = ($generalSetting && $generalSetting->company_name) ? $generalSetting->company_name : 'Global Ship';
        $customer_full_name = $oredrData[0]->first_name.' '.$oredrData[0]->last_name;

        // <div class="info-row"><span><i class="fa fa-calendar"></i> Promise Delivery Date:</span> <b>19-04-2025</b></div>
        $html = '<div class="order-info-card">
        <h3>Order Information</h3>
        <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>'.$order_no.'</b></div>
        <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Xpressbees</b></div>
        <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>'.$tracking_no.'</b></div>
        '.($vendor_order_no != "" ? '<div class="info-row"><span><i class="fa fa-calendar"></i> Vendor Order No:</span> <b>'.$vendor_order_no.'</b></div>' : '').'
        <div class="info-row"><span><i class="fa fa-user"></i> Customer Name:</span> <b>'.$customer_full_name.'</b></div>
        <div class="info-row"><span><i class="fa fa-clock"></i> Expected Delivery Date:</span> <b>'.$expected_tat.'</b></div>
        <div class="shipping-solution">
            Shipping solution by
            <img src="'.$img.'" alt="Logo" width="25">
            <span class="app-brand-text menu-text fw-bold ms-2">'.$companyName.'</span>
        </div>
        </div>
        <div class="tracking-history-card">
            <h3>Tracking History</h3>
            <div class="timeline">';

        // Combine all tracking events into a single array
        $allEvents = [];
        foreach ($trackingData as $status => $events) {
            foreach ($events as $event) {
                $allEvents[] = $event;
            }
        }

        // Sort events by timestamp in descending order
        usort($allEvents, function($a, $b) {
            return $b->event_time - $a->event_time;
        });

        // Generate timeline events
        foreach ($allEvents as $event) {
            $html .= '<div class="timeline-event">
                <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                <div class="timeline-content">
                    <div class="event-title">Activity : ' . $event->status . '</div>
                    <div class="event-location">' . $event->location . '</div>
                    <div class="event-desc">' . $event->message . '</div>
                </div>
                <div class="event-time">' . date('M d, Y H:i', $event->event_time) . '</div>
            </div>';
        }

        $html .= '</div></div>';
        return $html;
    }

    // DELHIVERY API rate calculate
    public function rate_calculate_delhivery_api($OrderId)
    {
        if (Auth::check()) {
            try
            {
                $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                $product_categories = DB::select($sql);

                if(empty($product_categories))
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => "Data Not Found"
                    );
                }
                else
                {
                    $payment_method = 'Pre-paid';
                    $destination=$product_categories[0]->pin_code;
                    $weight=$product_categories[0]->weight;
                    $length=$product_categories[0]->length;
                    $height=$product_categories[0]->height;
                    $breadth=$product_categories[0]->breadth;
                    $cod_amount=$product_categories[0]->totalamount;
                    if($product_categories[0]->payment_method == 'COD'){
                        $payment_method = 'COD';
                        $cod='yes';
                    }else{
                        $cod='no';
                    }
                    $delhiveryRateCalculateUrl = config('variables.delhiveryRateCalculateUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->delhivery_live_api_use == 1)
                            $delhiveryRateCalculateUrl = config('variables.delhiveryRateCalculateUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $delhiveryRateCalculateUrl.$weight.'&o_pin=395003&d_pin='.$destination.'&ss=Delivered&pt='.$payment_method,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'accept: application/json',
                        'Authorization: Token 7797f0f37df10c77d0c1d254973d547df1517054'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule);die;
                    curl_close($curl);
                    //

                    if (isset($resule->error)) {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => $resule->error
                        );
                    }
                    else if(isset($resule[0]->total_amount) && $resule[0]->total_amount >0)
                    {
                        // old code with shipping charge
                        // $str="
                        //     <div class='form-check col-md-6'>
                        //         <div style='margin-left:20px;margin-top:20px;'>
                        //             <input class='form-check-input' type='radio' value='".$OrderId."-delhivery' id='flexCheckdelhivery' name='xpressbee'>
                        //             <label class='form-check-label' for='flexCheckdelhivery'>
                        //             Delhivery Express (₹ ".$resule[0]->total_amount.")
                        //             </label>
                        //         </div>
                        //     </div>
                        // ";

                        // old code without shipping charge
                        $str="
                            <div class='form-check col-md-6'>
                                <div style='margin-left:20px;margin-top:20px;'>
                                    <input class='form-check-input' type='radio' value='".$OrderId."-delhivery' id='flexCheckdelhivery' name='xpressbee'>
                                    <label class='form-check-label' for='flexCheckdelhivery'>
                                    Delhivery Express
                                    </label>
                                </div>
                            </div>
                        ";

                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "name" => 'Delhivery',
                                "price" => $resule[0]->total_amount,
                                "html" => $str,
                            ),
                            'message' => "Price calculate"
                        );
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => "error"
                        );
                    }
                }

                return $reponse;
                // header('Content-Type: application/json; charset=utf-8');
    			// echo json_encode($reponse);
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }
        }
    }

    // Surface DELHIVERY API rate calculate
    public function rate_calculate_surface_delhivery_api($OrderId)
    {
        if (Auth::check()) {
            try
            {
                $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                $product_categories = DB::select($sql);

                if(empty($product_categories))
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => "Data Not Found"
                    );
                }
                else
                {
                    $payment_method = 'Pre-paid';
                    $destination=$product_categories[0]->pin_code;
                    $weight=$product_categories[0]->weight;
                    $length=$product_categories[0]->length;
                    $height=$product_categories[0]->height;
                    $breadth=$product_categories[0]->breadth;
                    $cod_amount=$product_categories[0]->totalamount;
                    if($product_categories[0]->payment_method == 'COD'){
                        $payment_method = 'COD';
                        $cod='yes';
                    }else{
                        $cod='no';
                    }
                    $delhiveryRateCalculateUrl = config('variables.delhiverySARFACERateCalculateUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->delhivery_live_api_use == 1)
                            $delhiveryRateCalculateUrl = config('variables.delhiverySARFACERateCalculateUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $delhiveryRateCalculateUrl.$weight.'&o_pin=395003&d_pin='.$destination.'&ss=Delivered&pt='.$payment_method,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'accept: application/json',
                        'Authorization: Token 7797f0f37df10c77d0c1d254973d547df1517054'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule[0]->total_amount);die;
                    curl_close($curl);
                    //

                    if (isset($resule->error)) {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => $resule->error
                        );
                    }
                    else if(isset($resule[0]->total_amount) && $resule[0]->total_amount >0)
                    {
                        // old code with shipping charge
                        // $str="
                        //     <div class='form-check col-md-6'>
                        //         <div style='margin-left:20px;margin-top:20px;'>
                        //             <input class='form-check-input' type='radio' value='".$OrderId."-delhivery_Surface' id='flexCheckdelhiverysurface' name='xpressbee'>
                        //             <label class='form-check-label' for='flexCheckdelhiverysurface'>
                        //             Delhivery Surface (₹ ".$resule[0]->total_amount.")
                        //             </label>
                        //         </div>
                        //     </div>
                        // ";

                        // old code without shipping charge
                        $str="
                            <div class='form-check col-md-6'>
                                <div style='margin-left:20px;margin-top:20px;'>
                                    <input class='form-check-input' type='radio' value='".$OrderId."-delhivery_Surface' id='flexCheckdelhiverysurface' name='xpressbee'>
                                    <label class='form-check-label' for='flexCheckdelhiverysurface'>
                                    Delhivery Surface
                                    </label>
                                </div>
                            </div>
                        ";

                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "name" => 'Delhivery',
                                "price" => $resule[0]->total_amount,
                                "html" => $str,
                            ),
                            'message' => "Price calculate"
                        );
                    }
                    else
                    {
                        $reponse = array(
                            'status' => false,
                            'data' => array(),
                            'message' => "error"
                        );
                    }
                }

                return $reponse;
                // header('Content-Type: application/json; charset=utf-8');
    			// echo json_encode($reponse);
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }
        }
    }

    /**
     * Fetch expected TAT from Delhivery and store it in `couriers.expected_tat` (date)
     *
     * Parameters: $id (couriers.id), $mot (S or E), $origin_pin, $destination_pin
     */
    /**
     * Fetch expected TAT from Delhivery and store it in `couriers.expected_tat` (date)
     * This method is void: it will NOT return values to callers. On errors it will only log and exit silently
     * Parameters: $id (couriers.id), $mot (S or E), $origin_pin, $destination_pin
     */
    public function delhivery_expected_tat($id, $mot = 'S', $origin_pin = '', $destination_pin = '')
    {
        // Ensure this function is silent to callers — log issues only
        if (!Auth::check()) {
            \Log::warning('delhivery_expected_tat called without authenticated user', ['id' => $id]);
            return;
        }

        try {
            if (empty($id) || empty($origin_pin) || empty($destination_pin)) {
                \Log::warning('delhivery_expected_tat missing parameters', ['id' => $id, 'origin_pin' => $origin_pin, 'destination_pin' => $destination_pin]);
                return;
            }

            $SettingData = DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            $delhiveryExpectedTATUrl = config('variables.delhiveryExpectedTATUrlTest');
            $delhiveryToken = config('variables.delhiveryAPITokenTest');

            if (!empty($SettingData) && $SettingData[0]->delhivery_live_api_use == 1) {
                $delhiveryExpectedTATUrl = config('variables.delhiveryExpectedTATUrlLive');
                $delhiveryToken = config('variables.delhiveryAPITokenLive');
            }

            $query = http_build_query([
                'mot' => $mot,
                'origin_pin' => $origin_pin,
                'destination_pin' => $destination_pin
            ]);

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $delhiveryExpectedTATUrl . '?' . $query,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Token ' . $delhiveryToken,
                    'Content-Type: application/json',
                    'accept: application/json'
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
            ));

            $res = curl_exec($curl);
            $httpCode = curl_getinfo($curl, CURLINFO_HTTP_CODE);
            curl_close($curl);

            if ($res === false || $httpCode >= 400) {
                \Log::error('Delhivery Expected TAT API failed', ['id' => $id, 'url' => $delhiveryExpectedTATUrl . '?' . $query, 'http_code' => $httpCode, 'response' => $res]);
                return;
            }

            $result = json_decode($res);

            \Log::info('Delhivery Expected TAT API response', ['id' => $id, 'response' => $result]);

            // Try to extract expected TAT value (support multiple response shapes; e.g. stdClass->data->tat)
            $expected = null;

            if (isset($result->expected_tat)) {
                $expected = $result->expected_tat;
            } elseif (isset($result->tat)) {
                $expected = $result->tat;
            } elseif (isset($result->data) && isset($result->data->tat)) {
                $expected = $result->data->tat;
            } elseif (isset($result->stdClass) && isset($result->stdClass->data) && isset($result->stdClass->data->tat)) {
                $expected = $result->stdClass->data->tat;
            } else {
                // Search recursively for a field that contains 'expected' or 'tat' in name
                $queue = [$result];
                while (!empty($queue)) {
                    $obj = array_shift($queue);
                    if (!is_object($obj) && !is_array($obj)) continue;
                    foreach ((array)$obj as $k => $v) {
                        if ((stripos($k, 'expected') !== false || stripos($k, 'tat') !== false) && (is_string($v) || is_numeric($v))) {
                            $expected = $v;
                            break 2;
                        }
                        if (is_object($v) || is_array($v)) $queue[] = $v;
                    }
                }
            }

            if ($expected === null || $expected === '') {
                \Log::info('Delhivery expected_tat not found in API response', ['id' => $id, 'response' => $result]);
                return;
            }

            // Normalize expected value to a Y-m-d date using Carbon
            try {
                if (is_numeric($expected)) {
                    // If API returns a numeric TAT (days), compute expected date from today
                    $date = \Carbon\Carbon::now()->addDays((int)$expected)->format('Y-m-d');
                } else {
                    $date = \Carbon\Carbon::parse($expected)->format('Y-m-d');
                }
            } catch (\Exception $e) {
                \Log::error('Failed to parse expected_tat', ['id' => $id, 'expected' => $expected, 'error' => $e->getMessage()]);
                return;
            }

            // Update couriers table - try by order_id first, then by primary id as fallback
            $update = DB::table('couriers')->where('order_id', $id)->update(['expected_tat' => $date]);
            if ($update && $update > 0) {
                \Log::info('Delhivery expected_tat saved (by order_id)', ['order_id' => $id, 'expected_tat' => $date]);
                return;
            }

            $update2 = DB::table('couriers')->where('id', $id)->update(['expected_tat' => $date]);
            if ($update2 && $update2 > 0) {
                \Log::info('Delhivery expected_tat saved (by id)', ['id' => $id, 'expected_tat' => $date]);
                return;
            }

            \Log::warning('Could not update courier expected_tat - no matching record', ['id' => $id, 'date' => $date]);
            return;

        } catch (\Exception $e) {
            \Log::error('delhivery_expected_tat exception', ['exception' => $e->getMessage(), 'id' => $id]);
            return;
        }
    }

    // DELHIVERY API Order Create
    public function delhivery_order_create($Data,$type)
    {
        $OrderId = isset($Data['xpressbee'])?$Data['xpressbee']:'';

        $newvalue= explode('-',$Data['xpressbee']);

        if($OrderId != "")
        {
            $OrderId = $newvalue[0];
            $sql="SELECT *,SUM(courier_products.amount * courier_products.qty) as totalamount,courier_shipping_details.first_name as first_name1,courier_shipping_details.last_name as last_name1,courier_shipping_details.phone as phone1
            ,courier_shipping_details.pin_code as pin_code1,courier_shipping_details.city as city1,courier_shipping_details.state as state1,
            courier_shipping_details.address_1 as address_11,courier_shipping_details.address_2 as address_21,vendor.name as user_vendor_name FROM `couriers`
            LEFT JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id
            LEFT JOIN courier_products on courier_products.courier_id=couriers.id
            LEFT JOIN `users` as vendor ON couriers.vendor_id = vendor.id
            WHERE couriers.order_id=$OrderId";

            $product_categories = DB::select($sql);
            // echo "<pre>";print_r($product_categories);die;
            $productDetailSql="SELECT * FROM `couriers` JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
            $productDetails = DB::select($productDetailSql);
            // echo "<pre>";print_r($productDetails);die;

            $productStr ="";
            for($i=0;$i<count($productDetails);$i++)
            {
                if($i == count($productDetails)-1)
                {
                    $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                    $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                    $productStr .='"product_price": "'.($productDetails[$i]->amount * $productDetails[$i]->qty).'",';
                    $productStr .='"product_tax_per": "",';
                    $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                    $productStr .='"product_hsn": "" }';
                }
                else
                {
                    $productStr .='{"product_name": "'.$productDetails[$i]->name.'",';
                    $productStr .='"product_qty": "'.$productDetails[$i]->qty.'",';
                    $productStr .='"product_price": "'.($productDetails[$i]->amount * $productDetails[$i]->qty).'",';
                    $productStr .='"product_tax_per": "",';
                    $productStr .='"product_sku": "'.$productDetails[$i]->sku.'",';
                    $productStr .='"product_hsn": "" },';
                }
            }

            if(empty($product_categories))
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Data Not Found"
                );
            }
            else
            {
                $order_id_new = "";

                if($product_categories[0]->vendor_order_no !="" && $product_categories[0]->vendor_order_no >0)
                {
                    $order_id_new = $product_categories[0]->vendor_order_no;
                }
                else
                {
                    $order_id_new = $product_categories[0]->order_id;
                }
                // echo $order_id_new;die;
                $date=date('Y-m-d');
                $destination        = $product_categories[0]->pin_code;
                $weight             = $product_categories[0]->weight;
                $length             = $product_categories[0]->length;
                $height             = $product_categories[0]->height;
                $breadth            = $product_categories[0]->breadth;
                $cod_amount         = $product_categories[0]->totalamount;
                $seller_name         = $product_categories[0]->seller_name;
                $collectable_amount = 0;
                $total_amount = 0;
                if($product_categories[0]->payment_method == 'COD'){
                    $cod='COD';
                    $collectable_amount = $product_categories[0]->totalamount + $product_categories[0]->shipping_charges + $product_categories[0]->cod_charges + $product_categories[0]->tax_amount;
                }
                else{
                    $cod='Pre-paid';
                    $total_amount = $product_categories[0]->totalamount + $product_categories[0]->shipping_charges + $product_categories[0]->cod_charges + $product_categories[0]->tax_amount;
                }

                if(!empty($product_categories))
                {
                    if($product_categories[0]->courier_type !='forward')
                    {
                        $cod='Pickup';
                    }
                }
                $shipping_charges         = $product_categories[0]->shipping_charges;
                $cod_charges              = $product_categories[0]->cod_charges;
                $discount                 = $product_categories[0]->discount;


                $consignee_name = $product_categories[0]->first_name1.' '.$product_categories[0]->last_name1;
                $consignee_phone = $product_categories[0]->phone1;
                $consignee_pincode = $product_categories[0]->pin_code1;
                $consignee_city = $product_categories[0]->city1;
                $consignee_state = $product_categories[0]->state1;
                $consignee_address = $product_categories[0]->address_11 ." ".$product_categories[0]->address_21;

                $request="";
                $replace_array = array("&","/\/","%","#",";");

                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                $delhiveryPickupLocation = config("variables.delhiveryPickupLocationTest");
                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->delhivery_live_api_use == 1){
                        $delhiveryPickupLocation = config("variables.delhiveryPickupLocationLive");
                    }
                }
                // "name": "GLOBAL101 FRANCHISE",
                $request='format=json&data={
                    "shipments": [
                        {
                            "add": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_address)).'",
                            "payment_mode": "'.$cod.'",
                            "phone": "'.$consignee_phone.'",
                            "city": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_city)).'",
                            "state": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_state)).'",
                            "name": "'.str_replace($replace_array,'',preg_replace('/\s+/', ' ',$consignee_name)).'",
                            "order": "'.$order_id_new.'",
                            "cosignee_gst_amount": "0",
                            "integrated_gst_amount": "0",
                            "ewbn": "",
                            "cosignee_gst_tin": "",
                            "hsn_code": "",
                            "gst_cess_amount": "0",
                            "pin":"'.$consignee_pincode.'",
                            "cod_amount":"'.$collectable_amount.'",
                            "shipping_mode":"'.$type.'",
                            "seller_name": "'.$seller_name.'",
                            "total_amount": "'.$total_amount.'",
                            "shipment_height": "'.$height.'",
				            "shipment_width": "'.$breadth.'",
				            "shipment_length": "'.$length.'",
                            "weight": "'.$weight.'"
                        }
                    ],
                    "pickup_location": {
                        "name": "'.$delhiveryPickupLocation.'"
                    }
                }';
                // echo "<pre>";echo $request;die;
                // EXPRESS SURFACE

                $delhiveryOrderCreateUrl = config('variables.delhiveryOrderCreateUrlTest');
                $delhiveryToken = config('variables.delhiveryAPITokenTest');

                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->delhivery_live_api_use == 1){
                        $delhiveryOrderCreateUrl = config('variables.delhiveryOrderCreateUrlLive');
                        $delhiveryToken = config('variables.delhiveryAPITokenLive');
                    }
                }

                $curl = curl_init();
                curl_setopt_array($curl, array(
                CURLOPT_URL => $delhiveryOrderCreateUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>$request,
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Token '.$delhiveryToken,
                    'Content-Type: application/json',
                    'Cookie: sessionid=uhovngg3tcy9kd479gpcs498ouq5zlgq; sessionid=95ap6k67o6l9ho9cz0ne5nwm6zxaqyon'
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                ));

                $resule = json_decode(curl_exec($curl));
                \Log::info('Delhivery Order Create Request:', ['response' => $request]);
                // Log Delhivery Order Create API Response in a human-readable format
                \Log::info('Delhivery Order Create API Response: ' . print_r($resule, true));

                if(isset($resule->success) && $resule->success == true)
                {
                    if (!isset($Data['shippingrate']) || $Data['shippingrate'] == "" || $Data['shippingrate'] < 0)
                        $Data['shippingrate'] = 0;

                    $shippingType = ($type == 'EXPRESS') ? "transport_mode='EXPRESS'" : "transport_mode='SURFACE'";
                    $updateSql="update couriers set $shippingType,courier_company='delhivery',shipping_charges=".$Data['shippingrate'].",courier_status=1,awb_number='".$resule->packages[0]->waybill."',shipping_id='".$resule->upload_wbn."' where order_id=".$OrderId;
                    $updateData = DB::select($updateSql);

                    $reponse = array(
                        'status' => true,
                        'data' => array(),
                        'message' => "Order created successfully"
                    );

                    $this->delhivery_expected_tat($OrderId, $type == 'EXPRESS' ? 'E' : 'S', '395003', $consignee_pincode);

                    if(!empty($product_categories)){
                        $user_name = $product_categories[0]->first_name.' '.$product_categories[0]->last_name;
                        $vendor_order_no = isset($product_categories[0]->vendor_order_no) && !empty($product_categories[0]->vendor_order_no) ? $product_categories[0]->vendor_order_no : $resule->packages[0]->waybill;
                        $vendor_name = isset($product_categories[0]->user_vendor_name) && !empty($product_categories[0]->user_vendor_name) ? $product_categories[0]->user_vendor_name : 'Globalship Network' ;

                        sendMessage($product_categories[0]->phone1, 'order_booked_v1', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);
                    }
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => isset($resule->packages[0]->remarks[0])?$resule->packages[0]->remarks[0]:'Issue in API'
                    );
                }
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Select any one courier service."
            );
        }
        return $reponse;
    }

    // label print
    public function labelPrint(Request $request)
    {
        // $courierDetailSql="SELECT * FROM `couriers` WHERE couriers.id=".$_GET['orderId'];
        // $courierDetails = DB::select($courierDetailSql);

        // $packageSlipData = array();
        // if(!empty($courierDetails))
        // {
        //     $packageSlipData = $this->DeliveryLabelPrint($courierDetails[0]->awb_number,$_GET['orderId']);
        // }

        $courierDetailSqlNew="SELECT couriers.*, users.id as user_id,users.profile_photo_path,users.name as vendor_name,users.email as vendor_email,users.mobile_no as vendor_mobile_no, vendor_details.gst_no as vendor_gst_no, warehouses.warehouse_name, warehouses.address as warehouse_address, warehouses.city as warehouse_city, warehouses.state as warehouse_state, warehouses.zip_code as warehouse_pin_code, warehouses.contact_number as warehouse_phone, warehouses.contact_name as warehouse_contact_name, warehouses.label_settings,warehouses.label_note, courier_credentials.api_key as courier_logo FROM `couriers` LEFT JOIN users ON couriers.vendor_id = users.id LEFT JOIN vendor_details ON users.id = vendor_details.user_id LEFT JOIN warehouses ON couriers.warehouse_id = warehouses.id LEFT JOIN courier_credentials ON couriers.courier_company = courier_credentials.courier_name WHERE couriers.id=".$_GET['orderId'];
        $courierDetailsNew = DB::select($courierDetailSqlNew);

        $courierProductSql="SELECT * FROM `courier_products` WHERE courier_id=".$_GET['orderId'];
        $courierProductData = collect(DB::select($courierProductSql))->groupBy('courier_id');

        $courierShippingSql="SELECT * FROM `courier_shipping_details` WHERE courier_id=".$_GET['orderId'];
        $courierShippingData = collect(DB::select($courierShippingSql))->keyBy('courier_id');

        $settingSql="SELECT * FROM `general_settings` order by id DESC limit 1";
        $settingData = DB::select($settingSql);

        $view = $request->query('label_size') == '4x4' ? 'admin.orders.label_4x4' : 'admin.orders.label_new_format';
        return view($view, compact('settingData', 'courierDetailsNew', 'courierProductData', 'courierShippingData'));
    }

    public function labelPrintAll(Request $request)
    {
        $orderId = $_GET['orderId'];

        $courierDetailSqlNew = "SELECT couriers.*, users.id as user_id,users.profile_photo_path,users.name as vendor_name,users.email as vendor_email,users.mobile_no as vendor_mobile_no, users.company as vendor_company, vendor_details.gst_no as vendor_gst_no, warehouses.warehouse_name, warehouses.address as warehouse_address, warehouses.city as warehouse_city, warehouses.state as warehouse_state, warehouses.zip_code as warehouse_pin_code, warehouses.contact_number as warehouse_phone, warehouses.contact_name as warehouse_contact_name, warehouses.label_settings, warehouses.label_note, courier_credentials.api_key as courier_logo FROM `couriers` LEFT JOIN users ON couriers.vendor_id = users.id LEFT JOIN vendor_details ON users.id = vendor_details.user_id LEFT JOIN warehouses ON couriers.warehouse_id = warehouses.id LEFT JOIN courier_credentials ON couriers.courier_company = courier_credentials.courier_name WHERE couriers.id IN (".$orderId.")";
        $courierDetailsNew = DB::select($courierDetailSqlNew);

        $courierProductSql="SELECT * FROM `courier_products` WHERE courier_id IN (".$orderId.")";
        $courierProductData = collect(DB::select($courierProductSql))->groupBy('courier_id');

        $courierShippingSql="SELECT * FROM `courier_shipping_details` WHERE courier_id IN (".$orderId.")";
        $courierShippingData = collect(DB::select($courierShippingSql))->keyBy('courier_id');

        $settingSql="SELECT * FROM `general_settings` order by id DESC limit 1";
        $settingData = DB::select($settingSql);
        
        $view = $request->query('label_size') == '4x4' ? 'admin.orders.label_4x4' : 'admin.orders.label_new_format';
        return view($view, compact('settingData', 'courierDetailsNew', 'courierShippingData', 'courierProductData'));
    }

    public function labelPrintMobile()
    {
        $courierDetailSqlNew="SELECT couriers.*, users.id as user_id,users.profile_photo_path,users.name as vendor_name,users.email as
        vendor_email,users.mobile_no as vendor_mobile_no FROM `couriers` LEFT JOIN users ON couriers.vendor_id = users.id WHERE
        couriers.awb_number='".$_GET['awbno']."' OR couriers.vendor_order_no='".$_GET['awbno']."'";
        $courierDetailsNew = DB::select($courierDetailSqlNew);

        if (empty($courierDetailsNew)) {
            echo '<script>alert("Courier details not found.");</script>';
            exit;
        }

        $courierProductSql="SELECT * FROM `courier_products` WHERE courier_id=".$courierDetailsNew[0]->id;
        $courierProductData = DB::select($courierProductSql);

        $courierShippingSql="SELECT * FROM `courier_shipping_details` WHERE courier_id=".$courierDetailsNew[0]->id;
        $courierShippingData = DB::select($courierShippingSql);

        $settingSql="SELECT * FROM `general_settings` order by id DESC limit 1";
        $settingData = DB::select($settingSql);

        $awbno = $_GET['awbno'];

        return view('admin.orders.label_new_format_mobile',compact('settingData','courierDetailsNew','courierProductData','courierShippingData','awbno'));
    }

    public function labelDownload()
    {
        $courierDetailSqlNew="SELECT * FROM `couriers` WHERE couriers.id=".$_GET['orderId'];
        $courierDetailsNew = DB::select($courierDetailSqlNew);

        $pdf = PDF::loadView('admin.orders.downloadLabel',compact('courierDetailsNew'));
        // echo "<pre>";print_r($pdf);die;
	    return $pdf->download('users_list.pdf');
    }

    public function DeliveryLabelPrint($awbNo,$id)
    {
        $delhiveryPrintLabelUrl = config('variables.delhiveryPrintLabelUrlTest');
        $delhiveryToken = config('variables.delhiveryAPITokenTest');
        $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

        if(!empty($SettingData))
        {
            // live Url enter here
            if($SettingData[0]->delhivery_live_api_use == 1){
                $delhiveryPrintLabelUrl = config('variables.delhiveryPrintLabelUrlLive');
                $delhiveryToken = config('variables.delhiveryAPITokenLive');
            }
        }
        // echo $delhiveryPrintLabelUrl.$awbNo.' - '.$delhiveryToken;
        $curl = curl_init();
        curl_setopt_array($curl, array(
        CURLOPT_URL => $delhiveryPrintLabelUrl.$awbNo,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_ENCODING => '',
        CURLOPT_MAXREDIRS => 10,
        CURLOPT_TIMEOUT => 0,
        CURLOPT_FOLLOWLOCATION => true,
        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
        CURLOPT_CUSTOMREQUEST => 'GET',
        CURLOPT_POSTFIELDS =>'{
            "waybill":"'.$awbNo.'",
            "cancellation":"true"
        }',
        CURLOPT_HTTPHEADER => array(
            'Authorization: Token '.$delhiveryToken,
            'Content-Type: application/json',
            'accept: application/json',
            'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
        ),
        CURLOPT_SSL_VERIFYHOST => false,
        CURLOPT_SSL_VERIFYPEER => false,
        ));
        $resule = json_decode(curl_exec($curl));
        // echo "<pre>";print_r($resule);die;
        if(isset($resule->packages[0]->barcode))
        {
            $courierDetailSql="UPDATE `couriers` set label='".$resule->packages[0]->barcode."' WHERE couriers.id=".$id;
            $courierDetails = DB::select($courierDetailSql);
        }
        if(!empty($resule))
            return $resule;
    }

    public function delivery_track_order_ajax($POST)
    {

        $awb_number = isset($POST['awb_number'])?$POST['awb_number']:'';

        if($awb_number !="")
        {
            $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->delhivery_live_api_use == 1)
                    $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlLive');
            }

            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $delhiverytrackOrderUrl.$awb_number,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_POSTFIELDS =>'{"waybill":"'.$awb_number.'","cancellation":"true"}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $resule = json_decode(curl_exec($curl));
            curl_close($curl);
            $arrayKey="pending pickup";
            //  print_r($resule->tracking_data->$h);die;
            // echo "<pre>";print_r($resule);die;
            if(!isset($resule->Error) && !empty($resule))
            {
                $str ="<h3>Tracking History</h3>str_1";
                $str .= '<div class="timeline">';

                $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                $delivery_date = isset($resule->ShipmentData[0]->Shipment->PromisedDeliveryDate)?$resule->ShipmentData[0]->Shipment->PromisedDeliveryDate:'';
                $delivery_date_new = str_replace('T',' ',$delivery_date);

                while($ii>=0)
                {
                  $str .='<div class="time-label">';
                  $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.substr(str_replace('T',' ',$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanDateTime),0,strpos(str_replace('T',' ',$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanDateTime), ".")).'</span>';
                  $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                  $str .='<div class="timeline-item">';
                  $shipmentStatus="In Transit";
                  if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Delivered to consignee')
                  {
                    $delivery_date_new = "";
                    $shipmentStatus="Delivered";
                  }
                  else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Out for delivery')
                  {
                    $shipmentStatus="Dispatched";
                  }
                  else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Manifest uploaded')
                  {
                    $shipmentStatus="Manifested";
                  }

                  $str .='<h3 class="timeline-header">STATUS : '.$shipmentStatus.'</h3>';
                  $str .='<h3 class="timeline-header">LOCATION : '.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScannedLocation.'('.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.')'.'</h3>';
                  $str .='</div></div>';
                  $ii--;
                }

                $str1="";

                if($delivery_date_new !="")
                {
                    $str1 .='<h5>Estimated Delivery Date : '.$delivery_date_new.'</h5>';
                    $str = str_replace('str_1',$str1,$str);
                }
                else
                {
                    $str = str_replace('str_1','',$str);
                }

                // echo $str1;die;
                $str .='</tbody>
                </table>';
                $reponse = array(
                    'status' => true,
                    'data' => array(
                        "trackingDetail" => $str
                    ),
                    'message' => "Tracking Detail Find successfully"
                );
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->Error)?$resule->Error:'Issue in API Or Data not get in API.'
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }
        return $reponse;
    }

    public function delivery_track_order_ajax_new($POST,$oredrData)
    {
        $awb_number = isset($POST['awb_number'])?$POST['awb_number']:'';

        if($awb_number !="")
        {
            $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->delhivery_live_api_use == 1)
                    $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlLive');
            }

            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $delhiverytrackOrderUrl.$awb_number,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_POSTFIELDS =>'{"waybill":"'.$awb_number.'","cancellation":"true"}',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $resule = json_decode(curl_exec($curl));
            curl_close($curl);
            $arrayKey="pending pickup";

            if(!isset($resule->Error) && !empty($resule))
            {
                $str ="<h3>Tracking History</h3>str_1";
                $str .= '<div class="timeline">';

                $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                $delivery_date = isset($resule->ShipmentData[0]->Shipment->PromisedDeliveryDate)?$resule->ShipmentData[0]->Shipment->PromisedDeliveryDate:'';
                $delivery_date_new = str_replace('T',' ',$delivery_date);

                $order_no = $oredrData[0]->order_id;
                $tracking_no = $oredrData[0]->awb_number;
                $vendor_order_no = $oredrData[0]->vendor_order_no;
                $expected_tat = $oredrData[0]->expected_tat ?? null;

                if (!empty($expected_tat)) {
                    $expected_tat = \Carbon\Carbon::parse($expected_tat)->format('d M Y');
                } else {
                    $expected_tat = 'N/A';
                }
                $generalSetting = \App\Models\GeneralSetting::first();
                $img = ($generalSetting && $generalSetting->company_logo) ? asset('storage/img/' . $generalSetting->company_logo) : asset('img/logo-dark.png');
                $companyName = ($generalSetting && $generalSetting->company_name) ? $generalSetting->company_name : 'Global Ship';
                $customer_full_name = $oredrData[0]->first_name.' '.$oredrData[0]->last_name;

                $html = '<div class="order-info-card">
                    <h3>Order Information</h3>
                    <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>'.$order_no.'</b></div>
                    <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Delhivery</b></div>
                    <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>'.$tracking_no.'</b></div>
                    '.($vendor_order_no != "" ? '<div class="info-row"><span><i class="fa fa-calendar"></i> Vendor Order No:</span> <b>'.$vendor_order_no.'</b></div>' : '').'
                    <div class="info-row"><span><i class="fa fa-user"></i> Customer Name:</span> <b>'.$customer_full_name.'</b></div>
                    <div class="info-row"><span><i class="fa fa-clock"></i> Expected Delivery Date:</span> <b>'.$expected_tat.'</b></div>
                    <div class="shipping-solution">
                        Shipping solution by
                        <img src="'.$img.'" alt="Logo" width="25">
                        <span class="app-brand-text menu-text fw-bold ms-2">'.$companyName.'</span>
                    </div>
                    </div>
                    <div class="tracking-history-card">
                        <h3>Tracking History</h3>
                        <div class="timeline">';

                while($ii>=0)
                {

                    $shipmentStatus="In Transit";
                    $ScanType = $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanType;

                    if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Delivered to consignee')
                    {
                        $delivery_date_new = "";
                        $shipmentStatus="Delivered";
                    }
                    else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Out for delivery')
                    {
                        $shipmentStatus="Dispatched";
                    }
                    else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Manifest uploaded')
                    {
                        $shipmentStatus="Manifested";
                    }

                    if($ScanType == 'RT'){
                        $shipmentStatus .= " (RTO)";
                    }else{
                        $shipmentStatus =$shipmentStatus;
                    }

                    $html .= '<div class="timeline-event">
                            <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                            <div class="timeline-content">
                                <div class="event-title">Activity : ' . $shipmentStatus . '</div>
                                <div class="event-location">' .$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScannedLocation.'('.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.')'. '</div>
                                <div class="event-desc">' . $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions . '</div>
                            </div>
                            <div class="event-time">' . date('M d, Y H:i', strtotime($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->StatusDateTime)) . '</div>
                        </div>';
                    $ii--;
                }

                $html .= '</div></div>';
                $reponse = array(
                    'status' => true,
                    'data' => array(
                        "trackingDetail" => $html
                    ),
                    'message' => "Tracking Detail Find successfully"
                );
            }
            else
            {
                // Try to get cached tracking data from TrackingHistory if available
                $trackData = TrackingHistory::where('awb_no', $awb_number)->latest()->first();

                if (!empty($trackData)) {
                    $str ="<h3>Tracking History</h3>str_1";
                    $str .= '<div class="timeline">';
                    $resule = json_decode($trackData->tracking_response);

                    if (!empty($resule)) {
                        $ii = count($resule->ShipmentData[0]->Shipment->Scans)-1;
                        $delivery_date = isset($resule->ShipmentData[0]->Shipment->PromisedDeliveryDate)?$resule->ShipmentData[0]->Shipment->PromisedDeliveryDate:'';
                        $delivery_date_new = str_replace('T',' ',$delivery_date);

                        $order_no = $oredrData[0]->order_id;
                        $tracking_no = $oredrData[0]->awb_number;
                        $vendor_order_no = $oredrData[0]->vendor_order_no;
                        $generalSetting = \App\Models\GeneralSetting::first();
                        $img = ($generalSetting && $generalSetting->company_logo) ? asset('storage/img/' . $generalSetting->company_logo) : asset('img/logo-dark.png');
                        $companyName = ($generalSetting && $generalSetting->company_name) ? $generalSetting->company_name : 'Global Ship';
                        $customer_full_name = $oredrData[0]->first_name.' '.$oredrData[0]->last_name;

                        $html = '<div class="order-info-card">
                            <h3>Order Information</h3>
                            <div class="info-row"><span><i class="fa fa-box"></i> Order number:</span> <b>'.$order_no.'</b></div>
                            <div class="info-row"><span><i class="fa fa-truck"></i> Courier:</span> <b>Delhivery</b></div>
                            <div class="info-row"><span><i class="fa fa-barcode"></i> Tracking No:</span> <b>'.$tracking_no.'</b></div>
                            '.($vendor_order_no != "" ? '<div class="info-row"><span><i class="fa fa-calendar"></i> Vendor Order No:</span> <b>'.$vendor_order_no.'</b></div>' : '').'
                            <div class="info-row"><span><i class="fa fa-user"></i> Customer Name:</span> <b>'.$customer_full_name.'</b></div>
                            <div class="shipping-solution">
                                Shipping solution by
                                <img src="'.$img.'" alt="Logo" width="25">
                                <span class="app-brand-text menu-text fw-bold ms-2">'.$companyName.'</span>
                            </div>
                            </div>
                            <div class="tracking-history-card">
                                <h3>Tracking History</h3>
                                <div class="timeline">';

                        while($ii>=0)
                        {

                            $shipmentStatus="In Transit";
                            $ScanType = $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScanType;

                            if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Delivered to consignee')
                            {
                                $delivery_date_new = "";
                                $shipmentStatus="Delivered";
                            }
                            else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Out for delivery')
                            {
                                $shipmentStatus="Dispatched";
                            }
                            else if($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions == 'Manifest uploaded')
                            {
                                $shipmentStatus="Manifested";
                            }

                            if($ScanType == 'RT'){
                                $shipmentStatus .= " (RTO)";
                            }else{
                                $shipmentStatus =$shipmentStatus;
                            }

                            $html .= '<div class="timeline-event">
                                    <div class="timeline-icon"><i class="fa fa-truck"></i></div>
                                    <div class="timeline-content">
                                        <div class="event-title">Activity : ' . $shipmentStatus . '</div>
                                        <div class="event-location">' .$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->ScannedLocation.'('.$resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions.')'. '</div>
                                        <div class="event-desc">' . $resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->Instructions . '</div>
                                    </div>
                                    <div class="event-time">' . date('M d, Y H:i', strtotime($resule->ShipmentData[0]->Shipment->Scans[$ii]->ScanDetail->StatusDateTime)) . '</div>
                                </div>';
                            $ii--;
                        }

                        $html .= '</div></div>';
                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "trackingDetail" => $html
                            ),
                            'message' => "Tracking Detail Find successfully (from database)"
                        );
                        return $reponse;
                    }
                }
                // Try to get cached tracking data from TrackingHistory if available

                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->Error)?$resule->Error:'Issue in API Or Data not get in API.'
                );
            }
        }
        else
        {
            $reponse = array(
                'status' => false,
                'data' => array(),
                'message' => "Please Add Awb No."
            );
        }
        return $reponse;
    }



    // all company common label print
    public function alllabelPrint()
    {
        return view('admin.orders.label_custom');
    }

    public function xpressbee_pickup_shipment_selected()
    {
        $orderId = $_GET['orderId'];

        $delhiveryOrderSql = "SELECT * FROM `couriers` WHERE couriers.courier_company='delhivery' AND couriers.id IN (".$orderId.")";
        $delhiveryCourier = DB::select($delhiveryOrderSql);

        $xpressbeeOrderSql = "SELECT * FROM `couriers` WHERE couriers.courier_company='xpressbee' AND couriers.id IN (".$orderId.")";
        $xpressbeecourier = DB::select($xpressbeeOrderSql);

        //
        $reponse = array();
        $reponse1 = array();
        if(!empty($delhiveryCourier))
        {
            $time = '10:00';
            $date = date('Y-m-d', strtotime(date('Y-m-d'). ' + 2 days'));;
            $count = count($delhiveryCourier);

            $delhiveryPickupShipmentUrl = config('variables.delhiveryPickupShipmentUrlTest');
            $delhiveryToken = config('variables.delhiveryAPITokenTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->delhivery_live_api_use == 1){
                    $delhiveryPickupShipmentUrl = config('variables.delhiveryPickupShipmentUrlLive');
                    $delhiveryToken = config('variables.delhiveryAPITokenLive');
                }
            }
            $delhiveryPickupLocation = config("variables.delhiveryPickupLocation");
            // "pickup_location":"GLOBAL101 FRANCHISE",
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => $delhiveryPickupShipmentUrl,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_POSTFIELDS =>'{
                "pickup_time":"'.$time.':00",
                "pickup_date":"'.$date.'",
                "pickup_location":"'.$delhiveryPickupLocation.'",
                "expected_package_count":'.$count.'
            }',
            CURLOPT_HTTPHEADER => array(
                'Authorization: Token '.$delhiveryToken,
                'Content-Type: application/json',
                'accept: application/json',
                'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $resule = json_decode(curl_exec($curl));

            if(!isset($resule->error) && !isset($resule->status) && isset($resule->pickup_id))
            {
                $updateSql="update couriers set pickup_id=".$resule->pickup_id.",courier_status=3 where courier_company='delhivery' AND courier_status=1 LIMIT $count";
                $updateData = DB::select($updateSql);

                $reponse = array(
                    'status' => true,
                    'data' => array(),
                    'message' => "Pickup shipment request created successfully"
                );
            }
            else if(isset($resule->prepaid) && $resule->prepaid)
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->prepaid)?$resule->prepaid:'Delhivery Wallet Balance Low.'
                );
            }
            else if(isset($resule->status) && $resule->status)
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->error->message)?$resule->error->message:'Issue in delhivery pickup API'
                );
            }
            else
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => isset($resule->error)?$resule->error:'Issue in delhivery pickup API'
                );
            }
        }

        if(!empty($xpressbeecourier))
        {
            $_GET['type']='token';
            $token = '';
            $token = $this->token_generate($_GET['type']);

            if($token !="")
            {
                $awb_number="";
                    for($z=0;$z<count($xpressbeecourier);$z++)
                    {
                        if($xpressbeecourier[$z]->awb_number !="")
                        {
                            if($z== count($xpressbeecourier)-1)
                            {
                                $awb_number .= $xpressbeecourier[$z]->awb_number;
                            }
                            else
                            {
                                $awb_number .= $xpressbeecourier[$z]->awb_number.',';
                            }
                        }

                    }
                    if($awb_number !="")
                    {
                        $xpressbeesPickupOrderUrl = config('variables.xpressbeesPickupOrderUrlTest');
                        $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                        if(!empty($SettingData))
                        {
                            // live Url enter here
                            if($SettingData[0]->xpressbess_live_api_use == 1)
                                $xpressbeesPickupOrderUrl = config('variables.xpressbeesPickupOrderUrlLive');
                        }

                        $curl = curl_init();

                        curl_setopt_array($curl, array(
                        CURLOPT_URL => $xpressbeesPickupOrderUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS =>'{
                        "awb_numbers": "'.$awb_number.'"
                        }',
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            'Authorization: Bearer '.$token,
                            'Cookie: ci_session=uou3cla15hbl6mjmp8rfvretn1g0slpv'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                        ));

                        $resule = json_decode(curl_exec($curl));
                        curl_close($curl);

                        if(isset($resule->response) && $resule->response)
                        {
                            $updateSql="update couriers set courier_status=3,manifest_url='".$resule->data."' where order_id=".$OrderId;
                            $updateData = DB::select($updateSql);

                            $reponse1 = array(
                                'status1' => true,
                                'data1' => array(),
                                'message1' => "Pickup Request Generated successfully"
                            );
                        }
                        else
                        {
                            $reponse1 = array(
                                'status1' => false,
                                'data1' => array(),
                                'message1' => isset($resule->message)?$resule->message:'Issue in xpress pickup API'
                            );
                        }
                    }
                    else
                    {
                        $reponse1 = array(
                            'status1' => false,
                            'data1' => array(),
                            'message1' => 'Issue in xpress pickup API'
                        );
                    }
            }
            else
            {
                $reponse1 = array(
                    'status1' => false,
                    'data1' => array(),
                    'message1' => "xpress API token not create for pickup."
                );
            }
        }

        return array_merge($reponse,$reponse1);
    }

    public function cancelMultipleOrder()
    {
        $orderId = $_GET['orderId'];

        $delhiveryOrderSql = "SELECT * FROM `couriers` WHERE couriers.courier_company='delhivery' AND couriers.id IN (".$orderId.")";
        $delhiveryCourier = DB::select($delhiveryOrderSql);

        $xpressbeeOrderSql = "SELECT * FROM `couriers` WHERE couriers.courier_company='xpressbee' AND couriers.id IN (".$orderId.")";
        $xpressbeecourier = DB::select($xpressbeeOrderSql);

        //
        $reponse = array();
        $reponse1 = array();
        if(!empty($delhiveryCourier))
        {
            $awb_number = '';
            for($z=0;$z<count($delhiveryCourier);$z++)
            {
                if($delhiveryCourier[$z]->awb_number !="")
                {
                    if($z== count($delhiveryCourier)-1)
                    {
                        $awb_number .= $delhiveryCourier[$z]->awb_number;
                    }
                    else
                    {
                        $awb_number .= $delhiveryCourier[$z]->awb_number.',';
                    }
                }

            }
            if($awb_number !="")
            {
                $delhiveryCancelOrderUrl = config('variables.delhiveryCancelOrderUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
                $delhiveryToken = config('variables.delhiveryAPITokenTest');

                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->delhivery_live_api_use == 1){
                        $delhiveryCancelOrderUrl = config('variables.delhiveryCancelOrderUrlLive');
                        $delhiveryToken = config('variables.delhiveryAPITokenLive');
                    }
                }

                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => $delhiveryCancelOrderUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'POST',
                CURLOPT_POSTFIELDS =>'{
                    "waybill":"'.$awb_number.'",
                    "cancellation":"true"
                }',
                CURLOPT_HTTPHEADER => array(
                    'Authorization: Token '.$delhiveryToken,
                    'Content-Type: application/json',
                    'accept: application/json',
                    'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                ));

                $resule = json_decode(curl_exec($curl));

                if(isset($resule->status))
                {
                    $updateSql="update couriers set courier_status=2 where couriers.courier_company='delhivery' AND couriers.id IN (".$orderId.")";
                    $updateData = DB::select($updateSql);

                    $reponse = array(
                        'status' => true,
                        'data' => array(),
                        'message' => "Order cancel successfully"
                    );
                }
                else
                {
                    $reponse = array(
                        'status' => false,
                        'data' => array(),
                        'message' => isset($resule->error)?$resule->error:'Issue in delhivery cancel order API'
                    );
                }
            }
            else
            {
                $reponse1 = array(
                    'status1' => false,
                    'data1' => array(),
                    'message1' => 'Issue in delhivery cancel order API'
                );
            }
        }

        $cancelOrderCount = 0;
        $notCancelOrderCount = 0;
        if(!empty($xpressbeecourier))
        {
            $_GET['type']='token';
            $token = $this->token_generate($_GET['type']);

            if($token !="")
            {

               // $awb_number  = $courierDetails[0]->awb_number;

                $XpressbeeCancelOrderUrl = config('variables.XpressbeeCancelOrderUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->xpressbess_live_api_use == 1)
                        $XpressbeeCancelOrderUrl = config('variables.XpressbeeCancelOrderUrlLive');
                }

                for($z=0;$z<count($xpressbeecourier);$z++)
                {
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $XpressbeeCancelOrderUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                    "awb_number": "'.$xpressbeecourier[$z]->awb_number.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=uou3cla15hbl6mjmp8rfvretn1g0slpv'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    curl_close($curl);
                    // echo "<pre>";print_r($resule);die;

                    if(isset($resule->response))
                    {
                        $updateSql="update couriers set courier_status=2 where order_id=".$xpressbeecourier[$z]->order_id;
                        $updateData = DB::select($updateSql);

                        $cancelOrderCount++;
                    }
                    else
                    {
                        $notCancelOrderCount++;
                    }
                }
            }
            else
            {
                $reponse1 = array(
                    'status1' => false,
                    'data1' => array(),
                    'message1' => "xpress API token not create for cancel order."
                );
            }
        }

        if(empty($reponse1))
        {
            $reponse1 = array(
                'status1' => true,
                'cancelOrderCount' => $cancelOrderCount,
                'notCancelOrderCount' => $notCancelOrderCount,
                'message1' => "Total cancel order =".$cancelOrderCount." and Total not cancel order=".$notCancelOrderCount
            );
        }

        return array_merge($reponse,$reponse1);
    }

    // cron for order stage change
    public function order_status_update_cron()
    {
        $_GET['type']='token';
        $token = '';

        $orderSql="SELECT * FROM `couriers` WHERE courier_status IN(1,3,4,5,6,7,9,10,11,12) AND awb_number IS NOT null";
        $oredrData = DB::select($orderSql);
        // echo "<pre>";print_r($oredrData);die;
        $xpressbee_count_success = 0;
        $xpressbee_count_failure = 0;
        $delivery_count_success = 0;
        $delivery_count_failure = 0;
        for($i=0;$i<count($oredrData);$i++)
        {
            $awb_number = $oredrData[$i]->awb_number;

            if($oredrData[$i]->courier_company == 'xpressbee')
            {
                $token = $this->token_generate($_GET['type']);

                if($token !="")
                {
                    $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlTest');
                    $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if(!empty($SettingData))
                    {
                        // live Url enter here
                        if($SettingData[0]->xpressbess_live_api_use == 1)
                            $xpressbeesTrackOrderUrl = config('variables.xpressbeesTrackOrderUrlLive');
                    }

                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => $xpressbeesTrackOrderUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                    "awb_number": "'.$awb_number.'"
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'Authorization: Bearer '.$token,
                        'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule);die;
                    curl_close($curl);
                    $arrayKey="pending pickup";

                    if($resule->response)
                    {
                        $xpressbee_count_success++;

                        $intransit="in transit";
                        $outfordelivery="out for delivery";

                        if(isset($resule->tracking_data->delivered))
                        {
                            $updateSql="update couriers set courier_status=8 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        else if(isset($resule->tracking_data->$outfordelivery))
                        {
                            $updateSql="update couriers set courier_status=7 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        else if(isset($resule->tracking_data->$intransit))
                        {
                            $updateSql="update couriers set courier_status=5 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        else if(isset($resule->tracking_data->$arrayKey))
                        {
                            $updateSql="update couriers set courier_status=3 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                    }
                    else
                    {
                        $xpressbee_count_failure++;
                    }
                }
                else
                {
                    $xpressbee_count_failure++;
                }
            }
            else if($oredrData[$i]->courier_company == 'delhivery')
            {
                $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->delhivery_live_api_use == 1)
                        $delhiverytrackOrderUrl = config('variables.delhiverytrackOrderUrlLive');
                }

                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => $delhiverytrackOrderUrl.$awb_number,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_POSTFIELDS =>'{"waybill":"'.$awb_number.'","cancellation":"true"}',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'accept: application/json',
                    'Cookie: sessionid=wqeo5kju0ggvvca3eoro052a1gt01kwd'
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
                ));

                $resule = json_decode(curl_exec($curl));
                curl_close($curl);
                // echo $i;echo "<pre>";print_r($resule);die;
                if(!isset($resule->Error) && !empty($resule))
                {
                    $delivery_count_success++;
                    $ReturnedDate = "";
                    $StatusCode = "";
                    $Instructions = "";

                    for($j=0;$j<count($resule->ShipmentData);$j++)
                    {
                        $shipment_stage = $resule->ShipmentData[$j]->Shipment->Status->Status;
                        $ReturnedDate = $resule->ShipmentData[$j]->Shipment->ReturnedDate;
                        $StatusCode = $resule->ShipmentData[$j]->Shipment->Status->StatusCode;
                        $Instructions = $resule->ShipmentData[$j]->Shipment->Status->Instructions;
                    }

                    if($shipment_stage =='In Transit')
                    {
                        if($ReturnedDate != "")
                        {
                            // In Transit
                            $updateSql="update couriers set courier_status=10 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        else
                        {
                            // In Transit
                            $updateSql="update couriers set courier_status=5 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                    }
                    if($shipment_stage =='Pending')
                    {
                        if($ReturnedDate != "")
                        {
                            // reach at destination
                            $updateSql="update couriers set courier_status=11 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        else
                        {
                            // reach at destination
                            $updateSql="update couriers set courier_status=6 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }

                        // sjr add for NDR order status add
                        // $statusArray = array('EOD-74','EOD-15','EOD-104','EOD-43','EOD-86','EOD-11','EOD-16','EOD-69','EOD-6','ST-108');
                        // if(in_array($StatusCode,$statusArray))
                        // {
                            $updateSql="update couriers set ndr_status=1,ndr_reason=concat(ndr_reason,',','$Instructions') where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        // }
                        // sjr end
                    }
                    if($shipment_stage =='Dispatched')
                    {
                        if($ReturnedDate != "")
                        {
                            // Out for delivery
                            $updateSql="update couriers set courier_status=12 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        else
                        {
                            // Out for delivery
                            $updateSql="update couriers set courier_status=7 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                    }
                    if($shipment_stage =='Delivered')
                    {
                        // Delivered
                        $updateSql="update couriers set courier_status=8 where awb_number=".$awb_number;
                        $updateData = DB::select($updateSql);
                    }

                    if($shipment_stage =='RTO')
                    {
                        // Delivered RTO
                        $updateSql="update couriers set courier_status=13 where awb_number=".$awb_number;
                        $updateData = DB::select($updateSql);
                    }

                    // if($shipment_stage =='In Transit')
                    // {
                    //     // In Transit
                    //     $updateSql="update couriers set courier_status=5 where awb_number=".$awb_number;
                    //     $updateData = DB::select($updateSql);
                    // }
                    // if($shipment_stage =='Pending')
                    // {
                    //     // reach at destination
                    //     $updateSql="update couriers set courier_status=6 where awb_number=".$awb_number;
                    //     $updateData = DB::select($updateSql);
                    // }
                    // if($shipment_stage =='Dispatched')
                    // {
                    //     // Out for delivery
                    //     $updateSql="update couriers set courier_status=7 where awb_number=".$awb_number;
                    //     $updateData = DB::select($updateSql);
                    // }
                    // if($shipment_stage =='Delivered')
                    // {
                    //     // Delivered
                    //     $updateSql="update couriers set courier_status=8 where awb_number=".$awb_number;
                    //     $updateData = DB::select($updateSql);
                    // }
                }
                else
                {
                    $delivery_count_failure++;
                }
            }
        }

        $date = date('Y-m-d H:i:s');
        $cronSql = "INSERT INTO `crons` (`xpressbee_count_success`,`xpressbee_count_failure`,`delivery_count_success`,`delivery_count_failure`,`created_at`) VALUES('$xpressbee_count_success','$xpressbee_count_failure','$delivery_count_success','$delivery_count_failure','$date')";

        // echo $cronSql;die;
        $cronInsertData = DB::select($cronSql);
    }

    public function showRateCalculator()
    {
        return view('admin.rate_calculator');
    }

    public function showRateCalculator2(RateCalculatorRequest $request)
    {
        if ($request->isMethod('post')) {
            try {
                // Get validated data
                $validatedData = $request->validated();

                // Prepare data for API calls
                $origin = $validatedData['origin_pincode'];
                $destination = $validatedData['destination_pincode'];
                $weight = $validatedData['weight'];
                // Convert weight to gram if provided in kg
                $weightInGram = $validatedData['weight'] * 1000;

                $length = $validatedData['length'];
                $height = $validatedData['height'];
                $breadth = $validatedData['breadth'];
                $cod_amount = $validatedData['order_value'] ?? '';
                $payment_method = ($validatedData['order_type'] == 'Cod') ? 'COD' : 'Pre-paid';
                $cod = ($validatedData['order_type'] == 'Cod') ? 'yes' : 'no';

                $results = [];
                $messages = [];
                $rates = [];

                // 1. Xpressbee Rate Calculation
                $_GET['type'] = 'token';
                $token = $this->token_generate($_GET['type']);

                if (!empty($token)) {
                    $XpressbeeRateCalculateUrl = config('variables.XpressbeeRateCalculateUrlTest');
                    $SettingData = DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                    if (!empty($SettingData) && $SettingData[0]->xpressbess_live_api_use == 1) {
                        $XpressbeeRateCalculateUrl = config('variables.XpressbeeRateCalculateUrlLive');
                    }

                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $XpressbeeRateCalculateUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => json_encode([
                            'order_type_user' => 'ecom',
                            'origin' => $origin,
                            'destination' => $destination,
                            'weight' => $weight,
                            'length' => $length,
                            'height' => $height,
                            'breadth' => $breadth,
                            'cod_amount' => $cod_amount,
                            'cod' => $cod
                        ]),
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $token,
                            'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $result = json_decode(curl_exec($curl));
                    curl_close($curl);

                    if (isset($result->status) && $result->status) {
                        $results[] = [
                            'name' => 'Xpressbee',
                            'price' => $result->message[0]->total_price ?? 0,
                            'type' => 'xpressbee'
                        ];
                        $messages[] = 'Xpressbee rate calculated successfully';
                    } else {
                        $messages[] = isset($result->message) ? $result->message : 'Error in Xpressbee API';
                    }
                } else {
                    $messages[] = 'Failed to generate Xpressbee token';
                }

                // 2. Delhivery Express Rate Calculation
                $delhiveryRateCalculateUrl = config('variables.delhiveryRateCalculateUrlTest');
                $delhiveryAPIToken = config('variables.delhiveryAPITokenTest');
                $SettingData = DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                if (!empty($SettingData) && $SettingData[0]->delhivery_live_api_use == 1) {
                    $delhiveryRateCalculateUrl = config('variables.delhiveryRateCalculateUrlLive');
                    $delhiveryAPIToken = config('variables.delhiveryAPITokenLive');
                }

                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $delhiveryRateCalculateUrl . $weightInGram . '&o_pin=' . $origin . '&d_pin=' . $destination . '&ss=Delivered&pt=' . $payment_method,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'accept: application/json',
                        'Authorization: Token ' . $delhiveryAPIToken
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                ));

                $result = json_decode(curl_exec($curl));
                curl_close($curl);

                if (isset($result->error)) {
                    $messages[] = $result->error;
                } else if (isset($result[0]->total_amount) && $result[0]->total_amount > 0) {
                    $results[] = [
                        'name' => 'Delhivery Express',
                        'price' => $result[0]->total_amount,
                        'type' => 'delhivery_express'
                    ];
                    $messages[] = 'Delhivery Express rate calculated successfully';
                } else {
                    $messages[] = 'Error in Delhivery Express API';
                }

                // 3. Delhivery Surface Rate Calculation
                $delhiverySurfaceRateCalculateUrl = config('variables.delhiverySARFACERateCalculateUrlTest');
                $delhiveryAPIToken = config('variables.delhiveryAPITokenTest');
                $SettingData = DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");

                if (!empty($SettingData) && $SettingData[0]->delhivery_live_api_use == 1) {
                    $delhiverySurfaceRateCalculateUrl = config('variables.delhiverySARFACERateCalculateUrlLive');
                    $delhiveryAPIToken = config('variables.delhiveryAPITokenLive');
                }

                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $delhiverySurfaceRateCalculateUrl . $weightInGram . '&o_pin=' . $origin . '&d_pin=' . $destination . '&ss=Delivered&pt=' . $payment_method,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'GET',
                    CURLOPT_HTTPHEADER => array(
                        'Content-Type: application/json',
                        'accept: application/json',
                        'Authorization: Token ' . $delhiveryAPIToken
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                ));

                $result = json_decode(curl_exec($curl));
                curl_close($curl);

                if (isset($result->error)) {
                    $messages[] = $result->error;
                } else if (isset($result[0]->total_amount) && $result[0]->total_amount > 0) {
                    $results[] = [
                        'name' => 'Delhivery Surface',
                        'price' => $result[0]->total_amount,
                        'type' => 'delhivery_surface'
                    ];
                    $messages[] = 'Delhivery Surface rate calculated successfully';
                } else {
                    $messages[] = 'Error in Delhivery Surface API';
                }

                // Prepare response
                if (!empty($results)) {
                    $response = [
                        'status' => true,
                        'data' => [
                            'origin' => $origin,
                            'destination' => $destination,
                            'weight' => $weight,
                            'dimensions' => $length . 'x' . $breadth . 'x' . $height . ' cm',
                            'order_type' => $validatedData['order_type'],
                            'cod_amount' => $cod_amount
                        ],
                        'message' => implode(', ', $messages)
                    ];

                    // Add individual price fields for each courier
                    foreach ($results as $rate) {
                        switch ($rate['type']) {
                            case 'xpressbee':
                                $response['data']['xpressbee_price'] = $rate['price'];
                                $response['data']['xpressbee_name'] = $rate['name'];
                                break;
                            case 'delhivery_express':
                                $response['data']['delhivery_express_price'] = $rate['price'];
                                $response['data']['delhivery_express_name'] = $rate['name'];
                                break;
                            case 'delhivery_surface':
                                $response['data']['delhivery_surface_price'] = $rate['price'];
                                $response['data']['delhivery_surface_name'] = $rate['name'];
                                break;
                        }
                    }
                } else {
                    $response = [
                        'status' => false,
                        'data' => [],
                        'message' => implode(', ', $messages)
                    ];
                }

                return response()->json($response);

            } catch (Exception $e) {
                return response()->json([
                    'status' => false,
                    'data' => [],
                    'message' => 'An error occurred while calculating the rate: ' . $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Bulk Xpressbee Order Create (AJAX for each order)
     */
    public function xpressbee_bulk_order_create(Request $request)
    {
        $OrderId = $request->input('order_id');
        $shippingRate = $request->input('shippingrate', 0);
        $companyName = $request->input('company');

        //rate calculate
        if($companyName == 'delhivery'){
            $transport_mode = 'air';
        }else if($transport_mode == 'delhivery_Surface'){
            $companyName = 'surface';
        }else{
            $transport_mode = 'surface';
        }

        $orderData = \App\Models\Courier::withSum('products', 'amount')
        ->where('order_id', $OrderId)
        ->first();

        $shippingRate =  VendorRateHelper::calculateShippingRate(
            $orderData->vendor_id,
            $orderData->weight,
            $orderData->grand_total,
            $orderData->payment_method,
            $transport_mode,
        );
        //rate calculate

        $token = '';
        // Get token for xpressbee (simulate as in token_generate, or adapt as needed)
        if($companyName == 'xpressbee'){
            $data = DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
            $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlTest');
            $SettingData = DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
            if (!empty($SettingData) && $SettingData[0]->xpressbess_live_api_use == 1) {
                $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlLive');
            }
            if (!empty($data)) {
                $payload = json_encode([
                    "email" => $data[0]->user_name ?? '',
                    "password" => $data[0]->password ?? ''
                ]);
                $curl = curl_init();
                curl_setopt_array($curl, array(
                    CURLOPT_URL => $XpressbeeTokenUrl,
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS => $payload,
                    CURLOPT_HTTPHEADER => array(
                        'content-type: application/json',
                        'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                ));
                $resule = json_decode(curl_exec($curl));
                curl_close($curl);
                if (isset($resule->status) && $resule->status && isset($resule->data)) {
                    $token = $resule->data;
                } else {
                    return response()->json([
                        'status' => false,
                        'message' => 'Failed to get Xpressbee token.'
                    ]);
                }
            } else {
                return response()->json([
                    'status' => false,
                    'message' => 'Xpressbee company config not found.'
                ]);
            }
        }
        // Now, duplicate the main logic for a single order (from xpressbee_order_create)
        if ($shippingRate <= 0 && Auth::user()->type == 0) {
            return response()->json([
                'status' => false,
                'message' => 'Please check your rate cart. Shipping rate must be greater than zero.'
            ]);
        }
        if (!$OrderId) {
            return response()->json([
                'status' => false,
                'message' => 'Order ID is required.'
            ]);
        }
        // Compose order data

        if ($companyName == 'delhivery') {
            // Prepare $Data array for Delhivery order create
            $OrderNewData = [
                'xpressbee' => $OrderId.'-test',
                'shippingrate' => $shippingRate
            ];
            $reponse = $this->delhivery_order_create($OrderNewData, 'EXPRESS');
            return response()->json([
                'status' => $reponse['status'] ?? false,
                'message' => $reponse['message'] ?? 'Delhivery order create error.'
            ]);
        } else if ($companyName == 'delhivery_Surface') {
            $OrderNewData = [
                'xpressbee' => $OrderId.'-test',
                'shippingrate' => $shippingRate
            ];
            $reponse = $this->delhivery_order_create($OrderNewData, 'SURFACE');
            return response()->json([
                'status' => $reponse['status'] ?? false,
                'message' => $reponse['message'] ?? 'Delhivery Surface order create error.'
            ]);
        } else {
            if ($token != "" && $OrderId != "") {
                $companyPincode = "395009";
                $OrderIdNum = $OrderId;
                $sql = "SELECT *,SUM(courier_products.amount) as totalamount,courier_shipping_details.first_name as first_name1,courier_shipping_details.phone as phone1
                ,courier_shipping_details.pin_code as pin_code1,courier_shipping_details.city as city1,courier_shipping_details.state as state1,
                courier_shipping_details.address_1 as address_11,courier_shipping_details.address_2 as address_21,vendor.name as user_vendor_name FROM `couriers`
                LEFT JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id
                LEFT JOIN courier_products on courier_products.courier_id=couriers.id
                LEFT JOIN `users` as vendor ON couriers.vendor_id = vendor.id
                WHERE couriers.order_id=$OrderIdNum";

                $product_categories = DB::select($sql);
                $productDetailSql = "SELECT * FROM `couriers` JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderIdNum";
                $productDetails = DB::select($productDetailSql);

                $productStr = "";
                for ($i = 0; $i < count($productDetails); $i++) {
                    $productStr .= '{"product_name": "' . $productDetails[$i]->name . '",';
                    $productStr .= '"product_qty": "' . $productDetails[$i]->qty . '",';
                    $productStr .= '"product_price": "' . $productDetails[$i]->amount . '",';
                    $productStr .= '"product_tax_per": "",';
                    $productStr .= '"product_sku": "' . $productDetails[$i]->sku . '",';
                    $productStr .= '"product_hsn": "" }';
                    if ($i != count($productDetails) - 1) $productStr .= ',';
                }
                if (empty($product_categories)) {
                    return response()->json([
                        'status' => false,
                        'message' => 'Data Not Found'
                    ]);
                } else {
                    $order_id_new = "";
                    if ($product_categories[0]->vendor_order_no != "" && $product_categories[0]->vendor_order_no > 0) {
                        $order_id_new = $product_categories[0]->vendor_order_no;
                    } else {
                        $order_id_new = $product_categories[0]->order_id;
                    }
                    $date = date('Y-m-d');
                    $destination = $product_categories[0]->pin_code;
                    $weight = $product_categories[0]->weight;
                    $length = $product_categories[0]->length;
                    $height = $product_categories[0]->height;
                    $breadth = $product_categories[0]->breadth;
                    $cod_amount = $product_categories[0]->totalamount;
                    $collectable_amount = 0;
                    if ($product_categories[0]->payment_method == 'COD') {
                        $cod = 'COD';
                        $collectable_amount = $product_categories[0]->totalamount;
                    } else {
                        $cod = 'prepaid';
                    }
                    $shipping_charges = $product_categories[0]->shipping_charges;
                    $cod_charges = $product_categories[0]->cod_charges;
                    $discount = $product_categories[0]->discount;
                    $consignee_name = $product_categories[0]->first_name1;
                    $consignee_phone = $product_categories[0]->phone1;
                    $consignee_pincode = $product_categories[0]->pin_code1;
                    $consignee_city = $product_categories[0]->city1;
                    $consignee_state = $product_categories[0]->state1;
                    $consignee_address = $product_categories[0]->address_11 . " " . $product_categories[0]->address_21;
                    $pincodeMiddel = "";
                    if (!empty($productDetails)) {
                        if ($productDetails[0]->courier_type != 'forward') {
                            $pincodeMiddel = $consignee_pincode;
                            $consignee_pincode = $companyPincode;
                            $companyPincode = $pincodeMiddel;
                        }
                    }
                    $requestJson = '{
                        "id": "' . $order_id_new . '",
                        "payment_method": "' . $cod . '",
                        "consigner_name": "GLOBAL NETWORK",
                        "consigner_phone": "8690690690",
                        "consigner_pincode": "' . $companyPincode . '",
                        "consigner_city": "SURAT",
                        "consigner_state": "gujarat",
                        "consigner_address": "Shop",
                        "consigner_gst_number": "24ARRPP0411G1ZZ",
                        "consignee_name": "' . $consignee_name . '",
                        "consignee_phone": "' . $consignee_phone . '",
                        "consignee_pincode": "' . $consignee_pincode . '",
                        "consignee_city": "' . $consignee_city . '",
                        "consignee_state": "' . $consignee_state . '",
                        "consignee_address": "' . preg_replace('/\s+/', ' ', trim($consignee_address)) . '",
                        "consignee_gst_number": "",
                        "products": [' . $productStr . '],
                        "invoice": [
                            {
                                "invoice_number": "' . $order_id_new . '",
                                "invoice_date": "' . $date . '",
                                "ebill_number": "",
                                "ebill_expiry_date": ""
                            }
                        ],
                        "weight": "' . $weight . '",
                        "length": "' . $length . '",
                        "height": "' . $height . '",
                        "breadth": "' . $breadth . '",
                        "courier_id": "10746",
                        "pickup_location": "franchise",
                        "shipping_charges":"' . $shipping_charges . '",
                        "cod_charges":"' . $cod_charges . '",
                        "discount":"' . $discount . '",
                        "order_amount":"' . $cod_amount . '",
                        "collectable_amount":"' . $collectable_amount . '"
                    }';
                    $XpressbeeOrderCreateUrl = config('variables.XpressbeeOrderCreateUrlTest');
                    if (!empty($SettingData)) {
                        if ($SettingData[0]->xpressbess_live_api_use == 1)
                            $XpressbeeOrderCreateUrl = config('variables.XpressbeeOrderCreateUrlLive');
                    }
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => $XpressbeeOrderCreateUrl,
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => $requestJson,
                        CURLOPT_HTTPHEADER => array(
                            'Content-Type: application/json',
                            'Authorization: Bearer ' . $token,
                            'Cookie: ci_session=3v5hlkkrp7ohsqaqrhpchhdts2mgg0ob'
                        ),
                        CURLOPT_SSL_VERIFYHOST => false,
                        CURLOPT_SSL_VERIFYPEER => false,
                    ));
                    $resule = json_decode(curl_exec($curl));
                    // curl_close($curl);
                    if (isset($resule->response) && $resule->response != "") {
                        $updateSql = "update couriers set transport_mode='SURFACE',courier_company='xpressbee',shipping_charges=" . $shippingRate . ",courier_status=1,awb_number='" . $resule->awb_number . "',shipping_id='" . $resule->shipping_id . "',label='" . $resule->label . "' where order_id=" . $OrderIdNum;
                        $updateData = DB::select($updateSql);

                        if(!empty($product_categories)){
                            $user_name = $product_categories[0]->first_name.' '.$product_categories[0]->last_name;
                            $vendor_order_no = isset($product_categories[0]->vendor_order_no) && !empty($product_categories[0]->vendor_order_no) ? $product_categories[0]->vendor_order_no : $resule->awb_number;
                            $vendor_name = isset($product_categories[0]->user_vendor_name) && !empty($product_categories[0]->user_vendor_name) ? $product_categories[0]->user_vendor_name : 'Globalship Network' ;

                            sendMessage($product_categories[0]->phone1, 'order_booked_v1', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);
                        }

                        return response()->json([
                            'status' => true,
                            'message' => 'Order created successfully',
                            'awb_number' => $resule->awb_number ?? null
                        ]);
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => isset($resule->message) ? $resule->message : 'Order creation failed.'
                        ]);
                    }
                }
            }
        }
        return response()->json([
            'status' => false,
            'message' => 'Unknown error.'
        ]);
    }
}
