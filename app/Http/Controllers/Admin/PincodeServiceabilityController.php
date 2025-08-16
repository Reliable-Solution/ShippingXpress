<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PincodeServiceabilityController extends Controller
{
    public function index()
    {
        return view('admin.pincode_serviceability.index');
    }

    public function checkXpressbeesServiceability(Request $request)
    {
        try {
            $request->validate([
                'pincode' => 'required|digits:6'
            ]);

            $pincode = $request->pincode;
            // $config = config('variables');

            // Get Xpressbees API credentials from config
            $data=DB::select("SELECT * FROM `courier_companies` WHERE name='xpressbees'");
            $payload = json_encode([
                "email" => $data[0]->user_name ?? '',
                "password" => $data[0]->password ?? ''
            ]);

            $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlTest');
            $SettingData=DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
            if (!empty($SettingData) && $SettingData[0]->xpressbess_live_api_use == 1) {
                $XpressbeeTokenUrl = config('variables.XpressbeeTokenUrlLive');
            }

            // ==============================
            // STEP 1: Get Authentication Token
            // ==============================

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
                    'Content-Type: application/json'
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
            ));

            $tokenResponse = curl_exec($curl);
            if (curl_errno($curl)) {
                throw new \Exception(curl_error($curl));
            }

            curl_close($curl);

            $tokenData = json_decode($tokenResponse, true);
            $token = $tokenData['data'] ?? null;

            if (!$token) {
                return response()->json([
                    'success' => false,
                    'message' => 'Failed to get authentication token'
                ], 400);
            }

            // ==============================
            // STEP 2: Check Pincode Serviceability
            // ==============================
            $serviceabilityUrl = "https://ship.xpressbees.com/api/franchise/pincodes/" . $pincode;

            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $serviceabilityUrl,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    "Authorization: Bearer {$token}",
                    "Content-Type: application/json"
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
            ));

            $serviceabilityResponse = curl_exec($curl);

            if (curl_errno($curl)) {
                throw new \Exception(curl_error($curl));
            }

            curl_close($curl);

            $data = json_decode($serviceabilityResponse, true);
            return response()->json([
                'success' => true,
                'data' => [
                    'pincode'     => $pincode,
                    'serviceable' => $data['data']['serviceable'] ?? false,
                    'services'    => $data['data']['services'] ?? [],
                    'message'     => ($data['data']['serviceable'] ?? false) ? 'Pincode is serviceable' : 'Pincode is not serviceable'
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Xpressbees serviceability check failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while checking serviceability'
            ], 500);
        }
    }


    public function checkDelhiveryServiceability(Request $request)
    {
        try {
            $request->validate([
                'pincode' => 'required|digits:6'
            ]);

            $pincode = $request->pincode;
            // $config = config('variables');

            // Get Delhivery API token from config
            $delhiveryRateCalculateUrl = config('variables.delhiveryPincodeServiceabilityUrlTest');
            $delhiveryAPIToken = config('variables.delhiveryAPITokenTest');
            $SettingData = DB::select("SELECT * FROM `general_settings` ORDER BY id DESC LIMIT 1");
            
            if (!empty($SettingData) && $SettingData[0]->delhivery_live_api_use == 1) {
                $delhiveryRateCalculateUrl = config('variables.delhiveryPincodeServiceabilityUrlLive');
                $delhiveryAPIToken = config('variables.delhiveryAPITokenLive');
            }

            // Initialize cURL
            $curl = curl_init();
            curl_setopt_array($curl, array(
                CURLOPT_URL => $delhiveryRateCalculateUrl . '?filter_codes=' . $pincode,
                CURLOPT_RETURNTRANSFER => true,
                CURLOPT_ENCODING => '',
                CURLOPT_MAXREDIRS => 10,
                CURLOPT_TIMEOUT => 0,
                CURLOPT_FOLLOWLOCATION => true,
                CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                CURLOPT_CUSTOMREQUEST => 'GET',
                CURLOPT_HTTPHEADER => array(
                    "Authorization: Token {$delhiveryAPIToken}",
                    "Content-Type: application/json"
                ),
                CURLOPT_SSL_VERIFYHOST => false,
                CURLOPT_SSL_VERIFYPEER => false,
            ));

            $response = curl_exec($curl);

            if (curl_errno($curl)) {
                throw new \Exception(curl_error($curl));
            }

            curl_close($curl);

            $data = json_decode($response, true);

            // Default values
            $isServiceable = false;
            $services = [];
            $city = '';
            $state = '';

            if (isset($data['delivery_codes']) && !empty($data['delivery_codes'])) {
                $isServiceable = true;
                $city = $data['delivery_codes'][0]['postal_code']['city'] ?? '';
                $state = $data['delivery_codes'][0]['postal_code']['state'] ?? '';

                // Extract available services
                if (isset($data['delivery_codes'][0]['postal_code']['pre_paid'])) {
                    if ($data['delivery_codes'][0]['postal_code']['cod'] ?? false) $services[] = 'COD';
                    if ($data['delivery_codes'][0]['postal_code']['pre_paid'] ?? false) $services[] = 'Prepaid';
                    if ($data['delivery_codes'][0]['postal_code']['pickup'] ?? false) $services[] = 'Reverse Pickup';
                    if ($data['delivery_codes'][0]['postal_code']['repl'] ?? false) $services[] = 'Replacement';
                }
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'pincode'   => $pincode,
                    'serviceable' => $isServiceable,
                    'city'      => $city,
                    'state'     => $state,
                    'services'  => $services,
                    'message'   => $isServiceable ? 'Pincode is serviceable' : 'Pincode is not serviceable'
                ]
            ]);

        } catch (\Exception $e) {
            Log::error('Delhivery serviceability check failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while checking serviceability'
            ], 500);
        }
    }


    public function exportServiceabilityFile(Request $request)
    {
        try {
            $request->validate([
                'pincodes' => 'required|array',
                'pincodes.*' => 'required|digits:6'
            ]);

            $pincodes = $request->pincodes;
            $results = [];

            foreach ($pincodes as $pincode) {
                // Check both services
                $xpressbeesResult = $this->checkXpressbeesServiceability(new Request(['pincode' => $pincode]));
                $delhiveryResult = $this->checkDelhiveryServiceability(new Request(['pincode' => $pincode]));

                $results[] = [
                    'pincode' => $pincode,
                    'xpressbees_serviceable' => $xpressbeesResult->getData()->success ? $xpressbeesResult->getData()->data->serviceable : 'N/A',
                    'xpressbees_services' => $xpressbeesResult->getData()->success ? implode(', ', $xpressbeesResult->getData()->data->services) : 'N/A',
                    'delhivery_serviceable' => $delhiveryResult->getData()->success ? $delhiveryResult->getData()->data->serviceable : 'N/A',
                    'delhivery_services' => $delhiveryResult->getData()->success ? implode(', ', $delhiveryResult->getData()->data->services) : 'N/A',
                    'city' => $delhiveryResult->getData()->success ? $delhiveryResult->getData()->data->city : 'N/A',
                    'state' => $delhiveryResult->getData()->success ? $delhiveryResult->getData()->data->state : 'N/A'
                ];
            }

            // Generate CSV
            $filename = 'pincode_serviceability_' . date('Y-m-d_H-i-s') . '.csv';
            $headers = [
                'Content-Type' => 'text/csv',
                'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            ];

            $callback = function() use ($results) {
                $file = fopen('php://output', 'w');
                fputcsv($file, ['Pincode', 'Xpressbees Serviceable', 'Xpressbees Services', 'Delhivery Serviceable', 'Delhivery Services', 'City', 'State']);
                
                foreach ($results as $result) {
                    fputcsv($file, [
                        $result['pincode'],
                        $result['xpressbees_serviceable'],
                        $result['xpressbees_services'],
                        $result['delhivery_serviceable'],
                        $result['delhivery_services'],
                        $result['city'],
                        $result['state']
                    ]);
                }
                
                fclose($file);
            };

            return response()->stream($callback, 200, $headers);

        } catch (\Exception $e) {
            Log::error('Export serviceability failed: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'An error occurred while exporting data'
            ], 500);
        }
    }
}
