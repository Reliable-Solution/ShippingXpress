<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use DB;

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
                        $reponse = array(
                            'status' => true,
                            'data' => array(
                                "toekn" => $resule->data
                            ),
                            'message' => "Token Generated"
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
        abort(403, 'You are not allowed to access this page.');
    }

    public function rate_calculate()
    {
        if (Auth::check()) {           
            try
            {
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
                    "destination":"122006",
                    "weight":"0.5",
                    "length":"10",
                    "height":"10",
                    "breadth":"10",
                    "cod_amount":"1000",
                    "cod":"yes"
                }',
                CURLOPT_HTTPHEADER => array(
                    'Content-Type: application/json',
                    'Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGciOiJIUzUxMiJ9.eyJpYXQiOjE2ODM0NTc2MTIsImp0aSI6ImJDcUpPUEVYWE55MlJhclU0TkxwbEZsYjdzVWNmTmtyWmpTSlppdjFaUGc9IiwibmJmIjoxNjgzNDU3NjEyLCJleHAiOjE2ODM0Njg0MTIsImRhdGEiOnsidXNlcl9pZCI6Ijc1MzUxIiwicGFyZW50X2lkIjoiMCJ9fQ.vpaOp4zdmYfIcsXeCKdQxj9h2Tss_JuXOCOh2Z4TMvI_JEQ6ZMdGu6QB2x_A-HGCpQ3LPVrV3gRhALnro9JfeA',
                    'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                ),
                ));

                $response = curl_exec($curl);

                curl_close($curl);
                echo $response;

                if($resule->status)
                {
                    $reponse = array(
                        'status' => true,
                        'data' => array(
                            "toekn" => $resule->data
                        ),
                        'message' => "Token Generated"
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
                header('Content-Type: application/json; charset=utf-8');
    			echo json_encode($reponse);
                
            }
            catch(Exception $e){
                return back()->with('error',"Setting Data Not Inserted!");
            }            
        }
        abort(403, 'You are not allowed to access this page.');
    }
}
