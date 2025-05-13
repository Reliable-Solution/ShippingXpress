<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
// use Illuminate\Support\Facades\DB;

class GetNdrList extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'get:ndr-list';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->get_ndr_record();
    }

    public function get_ndr_record()
    {
        $_GET['type']='token';
        $token = '';


        $token = $this->token_generate($_GET['type']);

        if($token == "")
        {
            $token = $this->token_generate($_GET['type']);
        }

        if($token != "")
        {
            $xpressbeesTrackOrderUrl = config('variables.xpressbeesNDRUrlTest');
            $SettingData=\DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
            
            if(!empty($SettingData))
            {
                // live Url enter here
                if($SettingData[0]->xpressbess_live_api_use == 1)
                    $xpressbeesTrackOrderUrl = config('variables.xpressbeesNDRUrlLive');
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
            CURLOPT_CUSTOMREQUEST => 'GET',
            CURLOPT_HTTPHEADER => array(
                'Content-Type: application/json',
                'Authorization: Bearer '.$token,
                'Cookie: ci_session=r9bkb0bajag11v6agkmrhofscp9v29f0'
            ),
            CURLOPT_SSL_VERIFYHOST => false,
            CURLOPT_SSL_VERIFYPEER => false,
            ));

            $result = json_decode(curl_exec($curl));
            curl_close($curl);

            \Log::info('NDR List Response:', is_object($result) || is_array($result) ? (array) $result : ['error' => 'Invalid response format']);

            if ($result && $result->status && !empty($result->data)) {
                foreach ($result->data as $item) {
                    $ndrData = $item;

                    $awbNumber = $ndrData->awb_number ?? null;
                    $ndrDate   = $ndrData->event_date ?? null;
                    $ndrReason = $ndrData->courier_remarks ?? null;
                    $attempts  = $ndrData->total_attempts ?? null;
            
                    // Update the courier record
                    \DB::table('couriers')
                        ->where('awb_number', $awbNumber)
                        ->update([
                            'courier_status' => 14,
                            'ndr_status'     => 1,
                            'ndr_date'       => $ndrDate,
                            'ndr_reason'     => $ndrReason,
                            // 'ndr_type'       => NULL,
                            // 'ndr_request_id' => null,
                            'ndr_count'      => $attempts,
                        ]);
                }
            }
        }
    }

    public function token_generate()
    {        
        // if (Auth::check()) {           
            try
            {
                $data=\DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
                $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlTest');
                $SettingData=\DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
                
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
                        if($type == 'token')
                        {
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
