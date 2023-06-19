<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
// use DB;

class XpressbeeController extends Controller
{
    public function token_generate()
    {        
        if (Auth::check()) {           
            try
            {
                $data=DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
                //echo "<pre>";print_r($data);die;
                if(!empty($data))
                {
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://ship.xpressbees.com/api/users/franchise_login',
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_ENCODING => '',
                    CURLOPT_MAXREDIRS => 10,
                    CURLOPT_TIMEOUT => 0,
                    CURLOPT_FOLLOWLOCATION => true,
                    CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                    CURLOPT_CUSTOMREQUEST => 'POST',
                    CURLOPT_POSTFIELDS =>'{
                        "email": "'.$data[0]->user_name.'",
                        "password": '.$data[0]->password.'
                    }',
                    CURLOPT_HTTPHEADER => array(
                        'content-type: application/json',
                        'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                    ),
                    ));

                    $resule = json_decode(curl_exec($curl));

                    curl_close($curl);
                    if($resule->status)
                    {
                        $type=isset($_GET['type'])?$_GET['type']:'';
                        
                        if($type == 'web')
                        {
                            $newResult=array();
                            $rateFind =$this->rate_calculate($resule->data,$_GET['id']);
                            $rateFindNew = $this->rate_calculate_delhivery_api($_GET['id']); 
                            
                            $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=".$_GET['id'];
                            $product_categories = DB::select($sql);
                            
                            $shipping_charges = 0;
                            if(!empty($product_categories))
                            {
                                $shipping_charges=$product_categories[0]->shipping_charges;
                            }
                            
                            if($rateFind['status'] && $rateFindNew['status'])
                            {
                                $newResult['shipping_charges']=$shipping_charges;
                                $newResult['status']=1;
                                $newResult['status']=$rateFind['message'].' , '.$rateFindNew['message'];
                                $newResult['data']['name']=$rateFind['data']['name'].','.$rateFindNew['data']['name'];
                                $newResult['data']['price']=$rateFind['data']['price'].','.$rateFindNew['data']['price'];
                                $newResult['data']['html']=$rateFind['data']['html'].$rateFindNew['data']['html'];
                            }
                            else if($rateFind['status'])
                            {
                                $newResult['shipping_charges']=$shipping_charges;
                                $newResult['status']=1;
                                $newResult['status']=$rateFind['message'];
                                $newResult['data']['name']=$rateFind['data']['name'];
                                $newResult['data']['price']=$rateFind['data']['price'];
                                $newResult['data']['html']=$rateFind['data']['html'];
                            }
                            else if($rateFindNew['status'])
                            {
                                $newResult['shipping_charges']=$shipping_charges;
                                $newResult['status']=1;
                                $newResult['status']=$rateFindNew['message'];
                                $newResult['data']['name']=$rateFindNew['data']['name'];
                                $newResult['data']['price']=$rateFindNew['data']['price'];
                                $newResult['data']['html']=$rateFindNew['data']['html'];
                            }
                            else
                            {
                                $rateFind['shipping_charges']=$shipping_charges;
                                $newResult = $rateFind;
                            }

                            // echo "<pre>";print_r($rateFind);print_r($rateFindNew);die;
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
                    CURLOPT_URL => 'https://ship.xpressbees.com/api/franchise/shipments/calculate_pricing',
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
                    ));
    
                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule);die;
                    curl_close($curl);
    
                    if($resule->status)
                    {
                        $str="                   
                            <div class='form-check col-md-6'>
                                <div style='margin-left:20px;margin-top:20px;'>
                                    <input type='hidden' value='".$token."' name='xpressbee_token'>
                                    <input class='form-check-input' type='radio' value='".$OrderId."-xpressbee' id='flexCheckDefault' name='xpressbee'>
                                    <label class='form-check-label' for='flexCheckDefault'>
                                    Xpressbee (₹ ".$resule->message[0]->total_price.")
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
                            'message' => $resule->message   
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


        if($token != "" && $OrderId != "")
        {
            $newvalue= explode('-',$_POST['xpressbee']);
            // echo "<pre>";print_r($newvalue);die;
            if($newvalue[1] == 'delhivery')
            {
                $reponse = array(
                    'status' => false,
                    'data' => array(),
                    'message' => "Delhivery Order Create API Implement Is Pending."
                );
            }
            else
            {
                $OrderId = $newvalue[0];
                $sql="SELECT *,SUM(courier_products.amount) as totalamount,courier_shipping_details.first_name as first_name1,courier_shipping_details.phone as phone1
                ,courier_shipping_details.pin_code as pin_code1,courier_shipping_details.city as city1,courier_shipping_details.state as state1,
                courier_shipping_details.address_1 as address_11,courier_shipping_details.address_1 as address_21 FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=$OrderId";
                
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

                    $request="";
                    $request='{
                        "id": "'.$OrderId.'",
                        "payment_method": "'.$cod.'",
                        "consigner_name": "GLOBAL NETWORK",
                        "consigner_phone": "8690690690",
                        "consigner_pincode": "395009",
                        "consigner_city": "SURAT",
                        "consigner_state": "gujarat",
                        "consigner_address": "Shop",
                        "consigner_gst_number": "24ARRPP0411G1ZZ", 
                        "consignee_name": "'.$consignee_name.'",
                        "consignee_phone": "'.$consignee_phone.'",
                        "consignee_pincode": "'.$consignee_pincode.'",
                        "consignee_city": "'.$consignee_city.'",
                        "consignee_state": "'.$consignee_state.'",
                        "consignee_address": "'.$consignee_address.'",
                        "consignee_gst_number": "",
                        "products": ['.$productStr.'],
                        "invoice": [
                            {
                                "invoice_number": "'.$OrderId.'",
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
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://ship.xpressbees.com/api/franchise/shipments',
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
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // curl_close($curl);
                    // echo "<pre>";print_r($resule);die;
                    if(isset($resule->response) && $resule->response !="")
                    {
                        if($_POST['shippingrate'] =="" || $_POST['shippingrate'] < 0)
                            $_POST['shippingrate']=0;

                        $updateSql="update couriers set courier_company='xpressbee',shipping_charges=".$_POST['shippingrate'].",courier_status=1,awb_number='".$resule->awb_number."',shipping_id='".$resule->shipping_id."',label='".$resule->label."' where order_id=".$OrderId;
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

    public function xpressbee_cancel_order()
    {
        $_GET['type']='token';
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

                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://ship.xpressbees.com/api/franchise/shipments/cancel_shipment',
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

                $curl = curl_init();

                curl_setopt_array($curl, array(
                CURLOPT_URL => 'https://ship.xpressbees.com/api/franchise/shipments/pickup',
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

    public function xpressbee_track_order()
    {
        if (Auth::check() && Auth::user()->hasRole('Admin')) {            
            return view('admin.orders.track_courier');
        }
        abort(403, 'You are not allowed to access this page.'); 
    }

    public function xpressbee_track_order_ajax()
    {
        $_GET['type']='token';
        $token = '';
        $token = $this->token_generate($_GET['type']);
        
        $awb_number = isset($_POST['awb_number'])?$_POST['awb_number']:'';

        if($awb_number !="" && $token !="")
        {
            $curl = curl_init();

            curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://ship.xpressbees.com/api/franchise/shipments/track_shipment',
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
            ));

            $resule = json_decode(curl_exec($curl));
            curl_close($curl);
            $arrayKey="pending pickup";
            //  print_r($resule->tracking_data->$h);die;
            // echo "<pre>";print_r($resule);
            if($resule->response)
            {
                $str ="<h3>Tracking History</h3>";
                $str .= '<div class="timeline">';                
                
                $ii = count($resule->tracking_data->$arrayKey)-1;
                // echo $ii;die;
                while($ii>=0)
                {
                  $str .='<div class="time-label">';
                  $str .='<span class="bg-red" style="background-color: #ffb369 !important;" style="background-color: #ffb369 !important;">'.date("d M. Y h:i:s A",$resule->tracking_data->$arrayKey[$ii]->event_time).'</span>';
                  $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                  $str .='<div class="timeline-item">';
                  $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$arrayKey[$ii]->ship_status.'</h3>';
                  $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$arrayKey[$ii]->status.'</h3>';
                  $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$arrayKey[$ii]->ship_status.'</h3>';
                  $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$arrayKey[$ii]->message.'</h3>';
                  $str .='</div></div>';
                  $ii--;
                }
                $intransit="in transit";
                if(isset($resule->tracking_data->$intransit))
                {
                    $jj=count($resule->tracking_data->$intransit)-1;
                    while($jj>=0)
                    {
                        $str .='<div class="time-label">';
                        $str .='<span class="bg-red" style="background-color: #ffb369 !important;">In-Transit '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$jj]->event_time).'</span>';
                        $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                        $str .='<div class="timeline-item">';
                        $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$jj]->ship_status.'</h3>';
                        $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$jj]->status.'</h3>';
                        $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$intransit[$jj]->ship_status.'</h3>';
                        $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$jj]->message.'</h3>';
                        $str .='</div></div>';
                        $jj--;
                    }
                }
                $outfordelivery="out for delivery";
                if(isset($resule->tracking_data->$outfordelivery))
                {
                    $cc=count($resule->tracking_data->$outfordelivery)-1;
                    while($cc>=0)
                    {
                      $str .='<div class="time-label">';
                      $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Out For Delivery '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$cc]->event_time).'</span>';
                      $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                      $str .='<div class="timeline-item">';
                      $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$cc]->ship_status.'</h3>';
                      $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$cc]->status.'</h3>';
                      $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$intransit[$cc]->ship_status.'</h3>';
                      $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$cc]->message.'</h3>';
                      $str .='</div></div>';
                      $cc--;
                    }
                }
                if(isset($resule->tracking_data->delivered))
                {
                    $dd=count($resule->tracking_data->delivered)-1;
                    while($dd>=0)
                    {
                      $str .='<div class="time-label">';
                      $str .='<span class="bg-red" style="background-color: #ffb369 !important;">Delivered '.date("d M. Y h:i:s A",$resule->tracking_data->$intransit[$dd]->event_time).'</span>';
                      $str .='</div><div><i class="fas fa fa-truck bg-blue"></i>';
                      $str .='<div class="timeline-item">';
                      $str .='<h3 class="timeline-header">STAGE : '.$resule->tracking_data->$intransit[$dd]->ship_status.'</h3>';
                      $str .='<h3 class="timeline-header">STATUS : '.$resule->tracking_data->$intransit[$dd]->status.'</h3>';
                      $str .='<h3 class="timeline-header">SHIP STATUS : '.$resule->tracking_data->$intransit[$dd]->ship_status.'</h3>';
                      $str .='<h3 class="timeline-header">MESSAGE : '.$resule->tracking_data->$intransit[$dd]->message.'</h3>';
                      $str .='</div></div>';
                      $dd--;
                    }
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
                'message' => "Please Add Awb No."
            );
        }
        return $reponse;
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

                    // 
                    $curl = curl_init();

                    curl_setopt_array($curl, array(
                    CURLOPT_URL => 'https://track.delhivery.com/api/kinko/v1/invoice/charges/.json?md=E&cgm='.$weight.'&o_pin=395003&d_pin='.$destination.'&ss=Delivered',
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
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // echo "<pre>";print_r($resule[0]->total_amount);die;
                    curl_close($curl);
                    // 
    
                    if(isset($resule[0]->total_amount) && $resule[0]->total_amount >0)
                    {
                        $str="                   
                            <div class='form-check col-md-6'>
                                <div style='margin-left:20px;margin-top:20px;'>
                                    <input class='form-check-input' type='radio' value='".$OrderId."-delhivery' id='flexCheckdelhivery' name='xpressbee'>
                                    <label class='form-check-label' for='flexCheckdelhivery'>
                                    Delhivery (₹ ".$resule[0]->total_amount.")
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
}
