<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DelhiveryShipmentService
{
    protected $apiUrl;
    protected $token;

    public function __construct()
    {
        // Credentials will be fetched dynamically in each method
    }

    public function createShipment(array $orderData)
    {
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential) {
                return [
                    'status' => false,
                    'message' => 'Delhivery credentials not found in database'
                ];
            }

            if (!$credential->status) {
                return [
                    'status' => false,
                    'message' => 'this courier is not active'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                Log::warning('Delhivery: Token not configured');
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured',
                    'error' => 'Please update courier credentials in database'
                ];
            }

            $payload = $this->prepareShipmentPayload($orderData);
            // dd($payload);
            
            Log::info('Delhivery Shipment Request', [
                'order_id' => $orderData['order_id'] ?? null,
                'url' => $this->apiUrl . '/api/cmu/create.json',
                'payload' => $payload
            ]);
            
            $response = Http::withoutVerifying()
                ->timeout(120)
                ->asForm() // REQUIRED for Delhivery
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->token
                ])
                ->post($this->apiUrl . '/api/cmu/create.json', [
                    'format' => 'json',
                    'data'   => json_encode($payload)
                ]);   
             Log::info('Delhivery Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['success']) && $responseData['success'] == true) {

                Log::info('Delhivery: Shipment created successfully', [
                    'order_id' => $orderData['order_id'] ?? null,
                    'response' => $responseData
                ]);

                return [
                    'status' => true,
                    'data' => $responseData,
                    'message' => 'Shipment created successfully'
                ];
            }
            Log::error('Delhivery: Shipment creation failed', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'error' => $response->json()
            ]);

            return [
                'status' => false,
                'message' => $responseData['rmk'] ?? $responseData['message'] ?? 'Shipment creation failed',
                'error' => $responseData
            ];
        } catch (\Exception $e) {
            Log::error('Delhivery Shipment Error', [
                'order_id' => $orderData['order_id'] ?? null,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    public function createReverseShipment(array $orderData)
    {
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured'
                ];
            }

            $payload = $this->prepareReversePayload($orderData);
            Log::info('Delhivery Reverse Shipment Request', [
                'order_id' => $orderData['order_id'] ?? null,
                'url' => $this->apiUrl . '/api/cmu/create.json',
                'payload' => $payload
            ]);
            
            $response = Http::withoutVerifying()
                ->timeout(120)
                ->asForm()
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->token
                ])
                ->post($this->apiUrl . '/api/cmu/create.json', [
                    'format' => 'json',
                    'data'   => json_encode($payload)
                ]);   
                
            dd([
                'status' => $response->status(),
                'headers' => $response->headers(),
                'body' => $response->body(),
            ]);    

            Log::info('Delhivery Reverse Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['success']) && $responseData['success'] == true) {
                return [
                    'status' => true,
                    'data' => $responseData,
                    'message' => 'Reverse shipment created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $responseData['rmk'] ?? $responseData['message'] ?? 'Reverse shipment creation failed',
                'error' => $responseData
            ];
        } catch (\Exception $e) {
            Log::error('Delhivery Reverse Shipment Error', [
                'order_id' => $orderData['order_id'] ?? null,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    protected function prepareReversePayload(array $orderData)
    {
        $weight = $orderData['weight'] ?? 0;
        $weightStr = ($weight * 1000) . '.0 gm';

        return [
            'shipments' => [
                [
                    'client'         => 'Kailash soni',
                    'return_name'    => $orderData['pickup_warehouse_name'] ?? '',
                    'order'          => $orderData['order_id'] ?? '',
                    'return_country' => 'India',
                    'weight'         => $weightStr,
                    'city'          => $orderData['customer_city'] ?? '',
                    'pin'           => $orderData['customer_pincode'] ?? '',
                    'return_state'   => $orderData['return_state'] ?? '',
                    'products_desc'  => $orderData['product_name'] ?? '',
                    'shipping_mode'  => $orderData['transport_mode'] ?? 'Surface',
                    'state'          => $orderData['customer_state'] ?? '',
                    'quantity'       => (int) ($orderData['product_qty'] ?? 1),
                    'phone'          => $orderData['customer_phone'] ?? '',
                    'add'            => $orderData['customer_address'] ?? '',
                    'payment_mode'   => 'Pickup',
                    'order_date'     => date('d-m-Y'),
                    'seller_gst_tin' => $orderData['seller_gst_tin'] ?? '',
                    'name'           => $orderData['customer_name'] ?? '',
                    'return_add'     => $orderData['pickup_address'] ?? '',
                    // 'total_amount'   => $orderData['total_amount'] ?? 0,
                    'seller_name'    => $orderData['seller_name'] ?? $orderData['vendor_name'] ?? '',
                    'return_city'    => $orderData['return_city'] ?? '',
                    'country'        => 'India',
                    'return_pin'     => $orderData['return_pin'] ?? '',
                    'return_phone'   => $orderData['return_phone'] ?? '',
                ]
            ],
            'pickup_location' => [
                'name' => $orderData['pickup_warehouse_name'] ?? ''
            ]
        ];
    }

    public function createPickupRequest(array $pickupData)
    {
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                Log::warning('Delhivery: Token not configured for pickup');
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured'
                ];
            }

            $payload = $this->preparePickupPayload($pickupData);
            // dd($payload);
            
            Log::info('Delhivery Pickup Request', [
                'url' => $this->apiUrl . '/api/fm/request/new/',
                'payload' => $payload
            ]);
            
            $response = Http::withoutVerifying()->timeout(120)->withHeaders([
                'Authorization' => 'Token ' . $this->token,
                'Content-Type' => 'application/json',
            ])->post($this->apiUrl . '/fm/request/new/', $payload);
        // dd([
        //     'status' => $response->status(),
        //     'headers' => $response->headers(),
        //     'body' => $response->body(),
        // ]);    
            Log::info('Delhivery Pickup Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                Log::info('Delhivery: Pickup request created successfully');
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Pickup request created successfully'
                ];
            }

            Log::error('Delhivery: Pickup request failed', [
                'status' => $response->status(),
                'error' => $response->json()
            ]);

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to create pickup request',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery Pickup Error', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    protected function prepareShipmentPayload(array $orderData)
    {
        $paymentMode = strtoupper($orderData['payment_method']) == 'COD' ? 'COD' : 'Prepaid';
        
        return [
            'shipments' => [
                [
                    'name' => $orderData['customer_name'] ?? '',
                    'add' => $orderData['customer_address'] ?? '',
                    'pin' => $orderData['customer_pincode'] ?? '',
                    'ewbn' => $orderData['eway_no'] ?? '',
                    'city' => $orderData['customer_city'] ?? '',
                    'state' => $orderData['customer_state'] ?? '',
                    'country' => 'India',
                    'phone' => $orderData['customer_phone'] ?? '',
                    'order' => $orderData['order_id'] ?? '',
                    'payment_mode' => $paymentMode,
                    'return_pin' => $orderData['return_pin'] ?? '',
                    'return_city' => $orderData['return_city'] ?? '',
                    'return_phone' => $orderData['return_phone'] ?? '',
                    'return_add' => $orderData['return_address'] ?? '',
                    'return_state' => $orderData['return_state'] ?? '',
                    'return_country' => 'India',
                    'products_desc' => $orderData['product_name'] ?? '',
                    'hsn_code' => '',
                    'cod_amount' => $orderData['cod_amount'] ?? 0,
                    'order_date' => date('Y-m-d H:i:s'),
                    'total_amount' => $orderData['total_amount'] ?? 0,
                    'seller_add' => $orderData['pickup_address'] ?? '',
                    'seller_name' => $orderData['pickup_warehouse_name'] ?? '',
                    'seller_inv' => $orderData['invoice_number'] ?? '',
                    'quantity' => $orderData['product_qty'] ?? 1,
                    'waybill' => $orderData['awb_number'] ?? '',
                    'shipment_width' => $orderData['breadth'] ?? 0,
                    'shipment_height' => $orderData['height'] ?? 0,
                    'weight' => $orderData['weight'] ?? 0,
                    'seller_gst_tin' => $orderData['seller_gst_tin'] ?? '',
                    'shipping_mode' => $orderData['transport_mode'] ?? 'Surface',
                    'address_type' => 'home'
                ]
            ],
            'pickup_location' => [
                'name' => $orderData['pickup_warehouse_name'] ?? ''
            ]
        ];
    }

    protected function preparePickupPayload(array $pickupData)
    {
        return [
            'pickup_location' => $pickupData['pickup_warehouse_name'] ?? '',
            'pickup_time' => $pickupData['pickup_time'] ?? date('H:i'),
            'pickup_date' => $pickupData['pickup_date'] ?? date('Y-m-d'),
            'expected_package_count' => $pickupData['package_count'] ?? 1
        ];
    }

    public function addAddress(array $addressData)
    {
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured'
                ];
            }
            // dd($addressData);
            $payload = [
                    'name' => $addressData['warehouse_name'],
                    'address' => $addressData['address'],
                    'city' => $addressData['city'],
                    'pin' =>$addressData['pin_code'],
                    'phone' => $addressData['phone'],
                    'return_address' => $addressData['address'],
                    'return_pin' => $addressData['pin_code']
            ];
            // dd($payload);
            $response = Http::withoutVerifying()
                ->timeout(120)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->token,
                    'Content-Type' => 'application/json',
                ])->post($this->apiUrl . '/api/backend/clientwarehouse/create/', $payload);
        // dd([
        //     'status' => $response->status(),
        //     'headers' => $response->headers(),
        //     'body' => $response->body(),
        // ]);    
        Log::info('Delhivery Add Address Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Address added successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to add address',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery Add Address Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    public function cancelShipment($awbNumber)
    {
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                Log::warning('Delhivery: Token not configured for cancel');
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured'
                ];
            }

        $response = Http::withoutVerifying()
            ->timeout(120)
            ->withHeaders([
                'Authorization' => 'Token ' . $this->token,
                'Accept' => 'application/json',
                'Content-Type' => 'application/json',
            ])
            ->post($this->apiUrl . '/api/p/edit', [
                'waybill' => $awbNumber,
                'cancellation' => true
            ]);

            Log::info('Delhivery Cancel Shipment Response', [
                'awb_number' => $awbNumber,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Shipment cancelled successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to cancel shipment',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery Cancel Shipment Error', [
                'awb_number' => $awbNumber,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    public function updateShipment(array $updateData)
    {
        // dd($updateData);
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured'
                ];
            }

            Log::info('Delhivery Update Shipment Request', [
                'waybill' => $updateData['waybill'] ?? null,
                'url' => $this->apiUrl . '/api/p/edit',
                'payload' => $updateData
            ]);

            $response = Http::withOptions([
                'verify' => false,
                'curl'   => [
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_SSL_VERIFYHOST => false,
                ]
            ])
            ->timeout(120)
            ->withHeaders([
                'Authorization' => 'Token ' . $this->token,
                'Content-Type'  => 'application/json',
            ])
            ->withBody(
                json_encode($updateData, JSON_PRESERVE_ZERO_FRACTION), // ✅ preserves 500.0 not 500
                'application/json'
            )
            ->post($this->apiUrl . '/api/p/edit');


            Log::info('Delhivery Update Shipment Response', [
                'waybill' => $updateData['waybill'] ?? null,
                'status' => $response->status(),
                'response' => $response->body()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Shipment updated successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to update shipment',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery Update Shipment Error', [
                'waybill' => $updateData['waybill'] ?? null,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }


    public function getTrackingStatus($awbNumber)
    {
        try {
            $credential = CourierCredential::getByCourierName('delhivery');
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery credentials not found'
                ];
            }

            $this->apiUrl = $credential->api_url ?? 'https://track.delhivery.com';
            $this->token = $credential->bearer_token;

            if (!$this->token) {
                Log::warning('Delhivery: Token not configured');
                return [
                    'status' => false,
                    'message' => 'Delhivery token not configured'
                ];
            }

            $response = Http::withoutVerifying()
                ->timeout(120)
                ->withHeaders([
                    'Authorization' => 'Token ' . $this->token,
                    'Content-Type' => 'application/json',
                ])
                ->get($this->apiUrl . '/api/v1/packages/json/', [
                    'waybill' => $awbNumber
                ]);

            // Log::info('Delhivery Tracking Response', [
            //     'awb' => $awbNumber,
            //     'status' => $response->status(),
            //     'response' => $response->json()
            // ]);

            if ($response->successful()) {
                $data = $response->json();

                // Extract shipment data
                $shipmentData = $data['ShipmentData'][0] ?? [];
                $shipment = $shipmentData['Shipment'] ?? [];

                // Get main status
                $delhiveryStatus = $shipment['Status']['Status'] ?? '';

                // Get scans array and sort by latest first
                $scans = $shipment['Scans'] ?? [];
                
                // Sort scans by date (latest first)
                usort($scans, function ($a, $b) {
                    $dateA = strtotime($a['ScanDetail']['StatusDateTime'] ?? '0');
                    $dateB = strtotime($b['ScanDetail']['StatusDateTime'] ?? '0');
                    return $dateB - $dateA;
                });

                // Get latest scan
                $latestScan = !empty($scans) ? $scans[0]['ScanDetail'] ?? [] : [];

                // Extract scan details
                $scanType = $latestScan['ScanType'] ?? '';
                $scanStatus = $latestScan['Scan'] ?? '';
                $statusCode = $latestScan['StatusCode'] ?? '';
                $instructions = $latestScan['Instructions'] ?? '';
                // $statusDateTime = $latestScan['StatusDateTime'] ?? '';

                // Map to courier status
                $courierStatus = $this->mapDelhiveryStatusToCourierStatus(
                    $delhiveryStatus,
                    $scanType,
                    $scanStatus,
                    $statusCode,
                    $instructions
                );

                // Log::info('Delhivery Tracking Mapped', [
                //     'awb' => $awbNumber,
                //     'delhivery_status' => $delhiveryStatus,
                //     'scan_type' => $scanType,
                //     'scan_status' => $scanStatus,
                //     'courier_status' => $courierStatus,
                //     'message' => $instructions
                // ]);

                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'delhivery_status' => $delhiveryStatus,
                    'scan_type' => $scanType,
                    'scan_status' => $scanStatus,
                    'message' => $instructions ?: ($shipment['Status']['StatusType'] ?? 'Tracking updated'),
                    'data' => $data
                ];
            }

            Log::error('Delhivery: Tracking API failed', [
                'awb' => $awbNumber,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to get tracking status',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery Tracking Error', [
                'awb' => $awbNumber,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Map Delhivery status codes to our courier_status codes
     * 
     * Main Status: Manifested, In Transit, Dispatched, Delivered
     * ScanType: UD (Undelivered - normal flow), RT (Return to Origin - after max attempts)
     * Scan: Current scan status (Manifested, In Transit, Dispatched, Delivered, Pending)
     * 
     * Logic:
     * 1. RT ScanType = RTO (Return to Origin) - only when max attempts reached
     * 2. UD ScanType = Normal delivery flow - use Scan status
     * 3. Use Scan status for actual shipment state
     */
    protected function mapDelhiveryStatusToCourierStatus($delhiveryStatus, $scanType = '', $scanStatus = '', $statusCode = '', $instructions = '')
    {
        // Priority 1: Check if RTO (Return to Origin) - RT means actual RTO
        if ($scanType === 'RT') {
            if (stripos($scanStatus, 'Delivered') !== false || stripos($instructions, 'delivered') !== false) {
                return 13; // RTO Delivered
            }
            return 10; // RTO In Transit
        }

        // Priority 2: Check for Pending + specific EOD status codes → NDR (14)
        $ndrStatusCodes = ['EOD-74', 'EOD-15', 'EOD-104', 'EOD-43', 'EOD-86', 'EOD-11', 'EOD-69', 'EOD-6'];

        if ($scanStatus === 'Pending' && in_array($statusCode, $ndrStatusCodes)) {
            return 14; // NDR - Failed delivery attempt with EOD code
        }

        // Priority 3: Use Scan status for normal flow
        $scanStatusMap = [
            'Manifested' => 1,      // Order Booked
            'In Transit' => 5,      // In Transit
            'Dispatched' => 7,      // Out for Delivery
            'Delivered' => 8,       // Delivered
            'Pending' => 14,
            'Not Picked' => 2,      // cancelled
        ];

        if (!empty($scanStatus) && isset($scanStatusMap[$scanStatus])) {
            return $scanStatusMap[$scanStatus];
        }

        // Priority 4: Fallback to main status
        $statusMap = [
            'Manifested' => 1,      // Order Booked
            'In Transit' => 5,      // In Transit
            'Dispatched' => 7,      // Out for Delivery
            'Delivered' => 8,       // Delivered
            'Pending' => 14,        // Pending delivery attempt
            'Not Picked' => 2,      // cancelled
        ];

        return $statusMap[$delhiveryStatus] ?? 0;
    }

    /**
     * Cancel a pickup request in Delhivery B2C (placeholder).
     */
    public function cancelPickupRequest($pickupId)
    {
        return [
            'status' => true,
            'message' => 'Delhivery B2C pickup cancellation is not supported or not implemented by Delhivery B2C API.'
        ];
    }
}