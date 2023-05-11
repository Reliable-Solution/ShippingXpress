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
                        if($_GET['type'] == 'web')
                        {
                            $rateFind =$this->rate_calculate($resule->data,$_GET['id']);
                            $reponse = $rateFind;                            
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
    
                    curl_close($curl);
    
                    if($resule->status)
                    {
                        $str="                   
                            <div class='form-check col-md-6'>
                                <div style='margin-left:20px;margin-top:20px;'>
                                    <input class='form-check-input' type='radio' value='' id='flexCheckDefault'>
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
}
