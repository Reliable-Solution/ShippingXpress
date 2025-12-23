<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Auth;
use Illuminate\Support\Facades\DB;
use App\Models\TrackingHistory;

class DemoCron extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'demo:cron';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $this->order_status_update_cron();
    }

    public function order_status_update_cron()
    {
        $_GET['type']='token';
        $token = '';

        $orderSql = "SELECT couriers.*, courier_billing_details.*,vendor.name as user_vendor_name, vendor.mobile_no as user_vendor_mobile, vendor.send_whatsapp_message_enable FROM `couriers` LEFT JOIN `users` as vendor ON couriers.vendor_id = vendor.id
        LEFT JOIN `courier_billing_details` ON couriers.id = courier_billing_details.courier_id 
        WHERE couriers.courier_status IN (1, 3, 4, 5, 6, 7, 9, 10, 11, 12, 14) AND couriers.awb_number IS NOT NULL";
        $oredrData = DB::select($orderSql);
        // echo "<pre>";print_r($oredrData);die;
        $xpressbee_count_success = 0;
        $xpressbee_count_failure = 0;
        $delivery_count_success = 0;
        $delivery_count_failure = 0;

        $token = $this->token_generate($_GET['type']);

        for($i=0;$i<count($oredrData);$i++)
        {
            $awb_number = $oredrData[$i]->awb_number;
            $order_id = $oredrData[$i]->order_id;
            $user_name = $oredrData[$i]->first_name.' '.$oredrData[$i]->last_name;
            $vendor_order_no = isset($oredrData[$i]->vendor_order_no) && !empty($oredrData[$i]->vendor_order_no) ? $oredrData[$i]->vendor_order_no : $oredrData[$i]->awb_number;
            // $vendor_name = isset($oredrData[$i]->user_vendor_name) && !empty($oredrData[$i]->user_vendor_name) ? 'Globalship Network (vendor: '.$oredrData[$i]->user_vendor_name.')' : 'Globalship Network' ;
            $vendor_name = isset($oredrData[$i]->user_vendor_name) && !empty($oredrData[$i]->user_vendor_name) ? $oredrData[$i]->user_vendor_name : 'Globalship Network' ;
            $vendor_mobile = isset($oredrData[$i]->user_vendor_mobile) && !empty($oredrData[$i]->user_vendor_mobile) ? $oredrData[$i]->user_vendor_mobile : '' ;

            if($oredrData[$i]->courier_company == 'xpressbee')
            {
                if($token == "")
                {
                    $token = $this->token_generate($_GET['type']);
                }

                if($token != "")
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
                    curl_close($curl);
                    $arrayKey="pending pickup";

                    if (!empty($resule) && isset($resule->response))
                    {
                        // tracking history store to database
                        TrackingHistory::updateOrCreate(
                            ['awb_no' => $awb_number],
                            ['courier_company' => 'xpressbee', 'tracking_response' => json_encode($resule)]
                        );
                        // tracking history store to database

                        $xpressbee_count_success++;

                        $intransit="in transit";
                        $outfordelivery="out for delivery";
                        $rtoInTransit="rto in transit";
                        $rtoDelivered="rto delivered";
                        $exception="exception";

                        $trackingKeys = array_keys((array)$resule->tracking_data);
                        $firstStatusKey = $trackingKeys[0];

                        // Convert event_time (timestamp) to date format yyyy-mm-dd
                        $eventTime = $resule->tracking_data->$firstStatusKey[0]->event_time ?? null;
                        if ($eventTime) {
                            $eventDate = date('Y-m-d', $eventTime);
                        } else {
                            $eventDate = date('Y-m-d');
                        }

                        // if(isset($resule->tracking_data->$rtoDelivered))
                        if($firstStatusKey == 'rto delivered')
                        {
                            // sendMessage($oredrData[$i]->phone, '', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]))
                            $updateSql="update couriers set courier_status=13 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        // else if(isset($resule->tracking_data->$rtoInTransit))
                        else if($firstStatusKey == 'rto in transit')
                        {
                            // sendMessage($oredrData[$i]->phone, '', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]))
                            $updateSql="update couriers set courier_status=10 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        // else if(isset($resule->tracking_data->$exception))
                        else if($firstStatusKey == 'exception')
                        {
                            $updateSql="update couriers set courier_status=14 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        // else if(isset($resule->tracking_data->delivered))
                        else if($firstStatusKey == 'delivered')
                        {
                            // \Log::info('vendor mo =: '.$vendor_mobile.' for send_whatsapp_message_enable: '.$oredrData[$i]->send_whatsapp_message_enable);
                            // $oredrData[$i]->phone = '7043644754';
                            if($oredrData[$i]->send_whatsapp_message_enable == 1){
                                sendMessage($oredrData[$i]->phone, 'delivered_new', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);

                                if($vendor_mobile != '')
                                {
                                    // $vendor_mobile = '7043644754';
                                    sendMessage($vendor_mobile, 'delivered_new', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);
                                }
                            }

                            $updateSql="update couriers set courier_status=8,courier_status_date='".$eventDate."' where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        // else if(isset($resule->tracking_data->$outfordelivery))
                        else if($firstStatusKey == 'out for delivery')
                        {
                            $updateSql="update couriers set courier_status=7 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        // else if(isset($resule->tracking_data->$intransit))
                        else if($firstStatusKey == 'in transit')
                        {
                            $updateSql="update couriers set courier_status=5 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                        // else if(isset($resule->tracking_data->$arrayKey))
                        else if($firstStatusKey == 'pending pickup')
                        {
                            // sendMessage($oredrData[$i]->phone, 'delivered_new', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);
                            $updateSql="update couriers set courier_status=3 where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
                    }
                    else
                    {
                        $xpressbee_count_failure++;
                    }
                }
                else{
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
                // echo $i;echo "<pre>";print_r($resule);
                if(!isset($resule->Error) && !empty($resule))
                {
                    // tracking history store to database
                    TrackingHistory::updateOrCreate(
                        ['awb_no' => $awb_number],
                        ['courier_company' => 'delhivery', 'tracking_response' => json_encode($resule)]
                    );
                    // tracking history store to database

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
                        $StatusType = $resule->ShipmentData[$j]->Shipment->Status->StatusType;
                        // Convert StatusDateTime to yyyy-mm-dd format, fallback to today if not set
                        $statusDateTime = $resule->ShipmentData[$j]->Shipment->Status->StatusDateTime ?? null;
                        if ($statusDateTime) {
                            $eventDate = date('Y-m-d', strtotime($statusDateTime));
                        } else {
                            $eventDate = date('Y-m-d');
                        }
                    }

                    if($shipment_stage =='In Transit')
                    {
                        if($StatusType == 'RT')
                        {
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
                        $statusArray = array('EOD-74','EOD-15','EOD-104','EOD-43','EOD-86','EOD-11','EOD-16','EOD-69','EOD-6','ST-108');
                        if(in_array($StatusCode,$statusArray))
                        {
                            $updateSql="update couriers set courier_status=14,ndr_status=1,ndr_reason=concat(ndr_reason,',','$Instructions') where awb_number=".$awb_number;
                            $updateData = DB::select($updateSql);
                        }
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
                        // \Log::info('vendor mo =: '.$vendor_mobile.' for send_whatsapp_message_enable: '.$oredrData[$i]->send_whatsapp_message_enable);
                        // $oredrData[$i]->phone = '7043644754';

                        if($oredrData[$i]->send_whatsapp_message_enable == 1){
                            sendMessage($oredrData[$i]->phone, 'delivered_new', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);

                            if($vendor_mobile != '')
                            {
                                // $vendor_mobile = '7043644754';
                                sendMessage($vendor_mobile, 'delivered_new', [$user_name,$vendor_order_no,$vendor_name,$vendor_order_no]);
                            }
                        }

                        $updateSql="update couriers set courier_status=8,courier_status_date='".$eventDate."' where awb_number=".$awb_number;
                        $updateData = DB::select($updateSql);
                    }
                    if($shipment_stage =='RTO')
                    {
                        // Delivered RTO
                        $updateSql="update couriers set courier_status=13 where awb_number=".$awb_number;
                        $updateData = DB::select($updateSql);
                    }
                    if($shipment_stage =='LOST')
                    {
                        // Delivered RTO
                        $updateSql="update couriers set courier_status=15 where awb_number=".$awb_number;
                        $updateData = DB::select($updateSql);
                    }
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

    public function token_generate()
    {        
        // if (Auth::check()) {           
            try
            {
                $data=DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
                // echo config('variables.description');die;
                $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlTest');
                $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
                
                if(!empty($SettingData))
                {
                    // live Url enter here
                    if($SettingData[0]->xpressbess_live_api_use == 1)
                        $XpressbeeTokenUrl=config('variables.XpressbeeTokenUrlLive');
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
                    CURLOPT_POSTFIELDS =>$payload,
                    CURLOPT_HTTPHEADER => array(
                        'content-type: application/json',
                        'Cookie: ci_session=g8trdq9d53t1m4g1eqdgmip6id5fsm7a'
                    ),
                    CURLOPT_SSL_VERIFYHOST => false,
                    CURLOPT_SSL_VERIFYPEER => false,
                    ));

                    $resule = json_decode(curl_exec($curl));
                    // \Log::info('token generate =:', is_object($resule) || is_array($resule) ? (array) $resule : ['error' => 'Invalid response format']);
                    curl_close($curl);
                    $type=isset($_GET['type'])?$_GET['type']:'';
                    if($resule->status)
                    {
                        
                        
                        if($type == 'web')
                        {
                            $newResult=array();
                            $rateFind =$this->rate_calculate($resule->data,$_GET['id']);
                            $rateFindNew = $this->rate_calculate_delhivery_api($_GET['id']);
                            $rateFindNew2 = $this->rate_calculate_surface_delhivery_api($_GET['id']);
                            
                            $sql="SELECT *,SUM(courier_products.amount) as totalamount FROM `couriers` JOIN courier_shipping_details ON courier_shipping_details.courier_id=couriers.id JOIN courier_products on courier_products.courier_id=couriers.id WHERE couriers.order_id=".$_GET['id'];
                            $product_categories = DB::select($sql);
                            
                            $shipping_charges = 0;
                            if(!empty($product_categories))
                            {
                                $shipping_charges=$product_categories[0]->shipping_charges;
                            }
                            
                            if($rateFind['status'] && $rateFindNew['status'] && $rateFindNew2['status'])
                            {
                                $newResult['shipping_charges']=$shipping_charges;
                                $newResult['status']=1;
                                $newResult['status']=$rateFind['message'].' , '.$rateFindNew['message'].' , '.$rateFindNew2['message'];
                                $newResult['data']['name']=$rateFind['data']['name'].','.$rateFindNew['data']['name'].','.$rateFindNew2['data']['name'];
                                $newResult['data']['price']=$rateFind['data']['price'].','.$rateFindNew['data']['price'].','.$rateFindNew2['data']['price'];
                                $newResult['data']['html']=$rateFind['data']['html'].$rateFindNew['data']['html'].$rateFindNew2['data']['html'];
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
                            else if($rateFindNew2['status'])
                            {
                                $newResult['shipping_charges']=$shipping_charges;
                                $newResult['status']=1;
                                $newResult['status']=$rateFindNew2['message'];
                                $newResult['data']['name']=$rateFindNew2['data']['name'];
                                $newResult['data']['price']=$rateFindNew2['data']['price'];
                                $newResult['data']['html']=$rateFindNew2['data']['html'];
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
                        if($type == 'token')
                        {
                            return '';
                        }
                        else{
                            $reponse = array(
                                'status' => false,
                                'data' => array(),
                                'message' => $resule->message   
                            );
                        }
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
        // }
    }
}