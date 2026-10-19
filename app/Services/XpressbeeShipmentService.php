<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class XpressbeeShipmentService
{
    protected $apiUrl;
    protected $apiKey;
    protected $apiSecret;
    protected $clientId;
    protected $authToken;
    protected $courierName = 'xpressbees';

    public function __construct()
    {
        $this->apiUrl = config('services.xpressbee.api_url');
        $this->apiKey = config('services.xpressbee.api_key');
        $this->apiSecret = config('services.xpressbee.api_secret');
        $this->clientId = config('services.xpressbee.client_id');
    }

    public function setCourierName(string $courierName): self
    {
        $this->courierName = $courierName;
        return $this;
    }

    public function getCourierName(): string
    {
        return $this->courierName;
    }

    public function getAuthToken(string $email, string $password, string $apiurl)
    {
        try {
            $response = Http::withOptions([
                'verify' => false
            ])->post($apiurl . '/api/users/login', [
                'email' => $email,
                'password' => $password,
            ]);

            Log::info('Xpressbee Auth Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $this->authToken = $responseData['data'] ?? null;
                
                return [
                    'status' => true,
                    'token' => $this->authToken,
                    'data' => $responseData,
                    'message' => 'Authentication successful'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to authenticate',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Xpressbee Auth Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    public function setAuthToken(string $token)
    {
        $this->authToken = $token;
    }

    public function getCurrentToken()
    {
        return $this->authToken;
    }

    public function getValidToken(): ?string
    {
        $credential = CourierCredential::getByCourierName($this->courierName);
        
        if (!$credential) {
            Log::warning('Xpressbee: No credentials found in database');
            return null;
        }

        if ($credential->hasValidToken()) {
            if (!$credential->status) {
                Log::warning('Xpressbee: Courier is inactive');
                return null;
            }
            $this->authToken = $credential->bearer_token;
            return $this->authToken;
        }
    
        $email = $credential->username; 
        $password = $credential->password; 
        $apiurl = $credential->api_url;

        $authResult = $this->getAuthToken($email, $password, $apiurl);
        
        if ($authResult['status'] && !empty($authResult['token'])) {
            $this->updateTokenInDatabase($authResult['token'], $authResult['expires_in'] ?? 60);
            $this->authToken = $authResult['token'];
            return $this->authToken;
        }

        Log::error('Xpressbee: Failed to get valid token', [
            'error' => $authResult['message'] ?? 'Unknown error'
        ]);
        
        return null;
    }

    public function updateTokenInDatabase(string $token, int $expiresInMinutes = 60): bool
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            
            if (!$credential) {
                $credential = CourierCredential::create([
                    'courier_name' => $this->courierName,
                    'api_url' => $this->apiUrl,
                    'api_key' => config('services.xpressbee.email'),
                    'api_secret' => config('services.xpressbee.password'),
                    'bearer_token' => $token,
                    'token_expiry' => now()->addMinutes($expiresInMinutes),
                    'status' => true,
                ]);
                
                Log::info('Xpressbee: Created new credential entry with token');
                return true;
            }

            $result = $credential->updateToken($token, $expiresInMinutes);
            
            Log::info('Xpressbee: Updated token in database', [
                'expires_at' => now()->addMinutes($expiresInMinutes)
            ]);
            
            return $result;

        } catch (\Exception $e) {
            Log::error('Xpressbee: Error updating token in database', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    public function isTokenExpired(): bool
    {
        $credential = CourierCredential::getByCourierName($this->courierName);
        
        if (!$credential) {
            return true;
        }

        return $credential->isTokenExpired();
    }

    public function refreshToken(): array
    {
        $credential = CourierCredential::getByCourierName($this->courierName);
        
        if (!$credential) {
            return [
                'status' => false,
                'message' => 'No credentials found in database'
            ];
        }

        $email = $credential->api_key;
        $password = $credential->api_secret;
        $apiurl = $credential->api_url;

        $authResult = $this->getAuthToken($email, $password, $apiurl);
        
        if ($authResult['status']) {
            $this->updateTokenInDatabase($authResult['token'], $authResult['expires_in'] ?? 60);
        }
        
        return $authResult;
    }

    public function createShipment(array $orderData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Xpressbee credentials not found in database',
                    'error' => 'Please check courier credentials in database'
                ];
            }

            $apiurl = $credential->api_url ?? 'https://shipment.xpressbees.com';
            $token = $this->getValidToken();

            $payload = $this->preparePayload($orderData);
            // dd($payload);
            
            $response = Http::timeout(120)->withOptions([
                'verify' => false,
                'connect_timeout' => 30,
                'timeout' => 120
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post($apiurl . '/api/shipments2', $payload);

            Log::info('Xpressbee Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

        $responseData = $response->json();

        if ($response->successful() && isset($responseData['status']) && $responseData['status'] === true) {

            return [
                'status' => true,
                'data' => $responseData,
                'message' => 'Shipment created successfully'
            ];
        }

        return [
            'status' => false,
            'message' => $responseData['message'] ?? 'Failed to create shipment',
            'error' => $responseData
        ];

        } catch (\Exception $e) {
            Log::error('Xpressbee Shipment Error', [
                'order_id' => $orderData['order_id'] ?? null,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    protected function preparePayload(array $orderData)
    {
        $defaultPickup = [
            'warehouse_name' => 'Default Warehouse',
            'name' => 'Warehouse Manager',
            'address' => 'Warehouse Address',
            'address_2' => '',
            'city' => 'Surat',
            'state' => 'Gujarat',
            'pincode' => '395009',
            'phone' => '9876543210'
        ];

        $pickupWarehouseName = $orderData['pickup_warehouse_name'] ?? $defaultPickup['warehouse_name'];
        $pickupContactName = $orderData['pickup_contact_name'] ?? $defaultPickup['name'];
        $pickupAddress = $orderData['pickup_address'] ?? $defaultPickup['address'];
        $pickupAddress2 = $orderData['pickup_address_2'] ?? $defaultPickup['address_2'];
        $pickupCity = $orderData['pickup_city'] ?? $defaultPickup['city'];
        $pickupState = $orderData['pickup_state'] ?? $defaultPickup['state'];
        $pickupPincode = $orderData['pickup_pin'] ?? $defaultPickup['pincode'];
        $pickupPhone = $orderData['pickup_phone'] ?? $defaultPickup['phone'];

        $returnWarehouseName = $orderData['return_warehouse_name'] ?? $pickupWarehouseName;
        $returnContactName = $orderData['return_contact_name'] ?? $pickupContactName;
        $returnAddress = $orderData['return_address'] ?? $pickupAddress;
        $returnAddress2 = $orderData['return_address_2'] ?? $pickupAddress2;
        $returnCity = $orderData['return_city'] ?? $pickupCity;
        $returnState = $orderData['return_state'] ?? $pickupState;
        $returnPincode = $orderData['return_pin'] ?? $pickupPincode;
        $returnPhone = $orderData['return_phone'] ?? $pickupPhone;

        $paymentType = strtolower($orderData['payment_method']) == 'cod' ? 'cod' : 'prepaid';
        $customerName = $orderData['customer_name'] ?? $orderData['billing_name'] ?? '';
        $customerPhone = $orderData['customer_phone'] ?? '';
        $customerAddress = $orderData['customer_address_1'] ?? $orderData['customer_address'] ?? '';
        $customerAddress2 = $orderData['customer_address_2'] ?? '';

        $orderItems = [];
        if (isset($orderData['products']) && is_array($orderData['products'])) {
            foreach ($orderData['products'] as $product) {
                $orderItems[] = [
                    'name' => $product['name'] ?? '',
                    'qty' => (string)($product['qty'] ?? 1),
                    'price' => (string)($product['amount'] ?? 0),
                    'sku' => $product['sku'] ?? ''
                ];
            }
        } else {
            $orderItems[] = [
                'name' => $orderData['product_name'] ?? '',
                'qty' => (string)($orderData['product_qty'] ?? 1),
                'price' => (string)($orderData['product_amount'] ?? 0),
                'sku' => $orderData['product_sku'] ?? ''
            ];
        }

        $orderAmountVal = (float)($orderData['total_amount'] ?? $orderData['product_amount'] ?? 0);
        $collectableVal = $paymentType === 'cod' ? (float)($orderData['cod_amount'] ?? 0) : 0;

        // Ensure order_amount is never less than collectable_amount (Xpressbees API requirement: collectable_amount <= order_amount)
        if ($collectableVal > $orderAmountVal) {
            $orderAmountVal = $collectableVal;
        }

        return [
            'order_number' => $orderData['order_id'] ?? '',
            'unique_order_number' => 'no',
            'shipping_charges' => (int)($orderData['shipping_charges'] ?? 0),
            'discount' => (int)($orderData['discount'] ?? 0),
            'cod_charges' => (int)($orderData['cod_charges'] ?? 0),
            'payment_type' => $paymentType,
            'order_amount' => round($orderAmountVal, 2),
            'package_weight' => (int)($orderData['weight'] ?? 0),
            'package_length' => (int)($orderData['length'] ?? 0),
            'package_breadth' => (int)($orderData['breadth'] ?? 0),
            'package_height' => (int)($orderData['height'] ?? 0),
            'request_auto_pickup' => 'yes',
            'consignee' => [
                'name' => $customerName,
                'address' => $customerAddress,
                'city' => $orderData['customer_city'] ?? '',
                'state' => $orderData['customer_state'] ?? '',
                'pincode' => $orderData['customer_pincode'] ?? '',
                'phone' => $customerPhone
            ],
            'pickup' => [
                'warehouse_name' => $pickupWarehouseName,
                'name' => $pickupContactName,
                'address' => $pickupAddress,
                'city' => $pickupCity,
                'state' => $pickupState,
                'pincode' => $pickupPincode,
                'phone' => $pickupPhone
            ],
            'is_rto_different' => 'no',
            'rto' => [
                'warehouse_name' => $returnWarehouseName,
                'name' => $returnContactName,
                'address' => $returnAddress,
                'city' => $returnCity,
                'state' => $returnState,
                'pincode' => $returnPincode,
                'phone' => $returnPhone
            ],
            'order_items' => $orderItems,
            'courier_id' => '',
            'collectable_amount' => (string)round($collectableVal, 2)
        ];
    }

    public function cancelShipment($awbNumber, $orderId)
    {
        // dd($awbNumber, $orderId);
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Xpressbee credentials not found in database',
                    'error' => 'Please check courier credentials in database'
                ];
            }

            $token = $this->getValidToken();
            $apiurl = $credential->api_url ?? 'https://shipment.xpressbees.com';
            $response = Http::withOptions(['verify' => false])
                ->timeout(120)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json'
                ])
                ->post($apiurl . '/api/shipments2/cancel', [
                    'awb' => $awbNumber
                ]);
            Log::info('Xpressbee Cancel Shipment Response', ['awb_number' => $awbNumber, 'order_id' => $orderId, 'status' => $response->status()]);

            if ($response->successful()) {
                return ['status' => true, 'data' => $response->json(), 'message' => 'Shipment cancelled successfully'];
            }

            return ['status' => false, 'message' => $response->json()['message'] ?? 'Failed to cancel shipment'];

        } catch (\Exception $e) {
            Log::error('Xpressbee Cancel Shipment Error', ['awb_number' => $awbNumber, 'error' => $e->getMessage()]);
            return ['status' => false, 'message' => 'Exception: ' . $e->getMessage()];
        }
    }


    public function getTrackingStatus($awbNumber)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            $apiurl = $credential->api_url ?? 'https://shipment.xpressbees.com';
            $token = $this->getValidToken();
            
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to get valid authentication token'
                ];
            }

            $response = Http::timeout(120)->withOptions([
                'verify' => false,
                'connect_timeout' => 30,
                'timeout' => 120
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->get($apiurl . '/api/shipments2/track/' . $awbNumber);

            // Log::info('Xpressbee Tracking Response', [
            //     'awb' => $awbNumber,
            //     'status' => $response->status(),
            //     'response' => $response->json()
            // ]);

            if ($response->successful()) {
                $data = $response->json();

                // Get history array
                $history = $data['data']['history'] ?? [];
                
                // Sort history by event_time (latest first)
                usort($history, function ($a, $b) {
                    $timeA = strtotime($a['event_time'] ?? '0');
                    $timeB = strtotime($b['event_time'] ?? '0');
                    return $timeB - $timeA;
                });

                // Get latest event
                $latestEvent = !empty($history) ? $history[0] : null;

                // Extract event details
                $statusCode = $latestEvent['status_code'] ?? $data['data']['status'] ?? $data['status'] ?? null;
                $statusMessage = $latestEvent['message'] ?? $data['data']['message'] ?? $data['message'] ?? null;
                $eventTime = $latestEvent['event_time'] ?? null;
                $eventDescription = $latestEvent['description'] ?? null;

                // Map to courier status
                $courierStatus = $this->mapXpressbeeStatusToCourierStatus($statusCode);
                // If history is empty but tracking was found for the shipment, default to Order Booked (1)
                if ($courierStatus === 0 && !empty($data['data'])) {
                    $courierStatus = 1;
                }

                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'xpressbee_status_code' => $statusCode,
                    'message' => $statusMessage ?: $eventDescription ?: 'Order Booked',
                    'event_time' => $eventTime,
                    'data' => $data
                ];
            }           

            // Log::error('Xpressbee: Tracking API failed', [
            //     'awb' => $awbNumber,
            //     'status' => $response->status(),
            //     'response' => $response->json()
            // ]);

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to get tracking status',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Xpressbee Tracking Error', [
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
     * Map Xpressbees status codes to our courier_status codes
     * Xpressbees Status Codes:
     * "Pending Pickup" -> Ready for Pickup
     * "In Transit" -> In Transit
     * "Exception" -> Exception/Issue
     * "Out For Delivery" -> Out for Delivery
     * "Delivered" -> Delivered
     * "RTO" -> RTO Initiated
     * "RTO In Transit" -> RTO In Transit
     * "RTO Delivered" -> RTO Delivered
     */
    protected function mapXpressbeeStatusToCourierStatus($statusCode)
    {
        $statusMap = [

            'PP' => 1,      // Pending Pickup

            'IT' => 5,      // In Transit

            'FD' => 7,     // Out For Delivery

            'DL' => 8,      // Delivered

            'RT' => 9,      // Ready for Pickup / Manifest Received

            'RT-IT' => 10,  // RTO In Transit

            'RT-DL' => 13,  // RTO Delivered
            
            'EX' => 14,     // Exception / NDR

        ];

        return $statusMap[$statusCode] ?? 0;
    }

    public function createReverseShipment(array $orderData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Xpressbee credentials not found in database',
                    'error' => 'Please check courier credentials in database'
                ];
            }

            $apiurl = $credential->api_url ?? 'https://shipment.xpressbees.com';
            $token = $this->getValidToken();

            $payload = $this->prepareReversePayload($orderData);
            // dd($payload);
            
            $response = Http::timeout(120)->withOptions([
                'verify' => false,
                'connect_timeout' => 30,
                'timeout' => 120
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->post($apiurl . '/api/reverseshipments', $payload);

            Log::info('Xpressbee Reverse Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === true) {
                return [
                    'status' => true,
                    'data' => $responseData,
                    'message' => 'Reverse shipment created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $responseData['message'] ?? 'Failed to create reverse shipment',
                'error' => $responseData
            ];

        } catch (\Exception $e) {
            Log::error('Xpressbee Reverse Shipment Error', [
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
        $consignee = [
            'name' => $orderData['customer_name'] ?? '',
            'address' => $orderData['customer_address_1'] ?? '',
            'address_2' => $orderData['customer_address_2'] ?? '',
            'city' => $orderData['customer_city'] ?? '',
            'state' => $orderData['customer_state'] ?? '',
            'pincode' => $orderData['customer_pincode'] ?? '',
            'phone' => $orderData['customer_phone'] ?? '',
            'alternate_phone' => $orderData['shipping_Alternative_phoneno'] ?? ''
        ];

        $pickup = [
            'warehouse_name' => $orderData['pickup_warehouse_name'] ?? '',
            'name' => $orderData['pickup_contact_name'] ?? '',
            'address' => $orderData['pickup_address'] ?? '',
            'address_2' => $orderData['pickup_address_2'] ?? '',
            'city' => $orderData['pickup_city'] ?? '',
            'state' => $orderData['pickup_state'] ?? '',
            'pincode' => $orderData['pickup_pin'] ?? '',
            'phone' => $orderData['pickup_phone'] ?? ''
        ];

        return [
            'order_id' => $orderData['order_id'] ?? '',
            'request_auto_pickup' => 'yes',
            'consignee' => $consignee,
            'pickup' => $pickup,
            'categories' =>  'Home',
            'product_name' => $orderData['product_name'] ?? '',
            'product_qty' => (string)($orderData['product_qty'] ?? 1),
            'product_amount' => (string)($orderData['product_amount'] ?? 0),
            'package_weight' => (int)($orderData['weight'] ?? 0),
            'package_length' => (string)($orderData['length'] ?? 0),
            'package_breadth' => (string)($orderData['breadth'] ?? 0),
            'package_height' => (string)($orderData['height'] ?? 0),
            'qccheck' => (string)($orderData['qccheck'] ?? "1"),
            'uploadedimage' => url($orderData['uploadedimage'] ?? ''),
            'uploadedimage_2' => url($orderData['uploadedimage2'] ?? ''),
            'uploadedimage_3' => url($orderData['uploadedimage3'] ?? ''),
            'uploadedimage_4' => url($orderData['uploadedimage4'] ?? ''),
            'product_usage' => strtoupper($orderData['product_usage'] ?? '') == 'YES' ? '1' : '0',
            'product_damage' => strtoupper($orderData['product_damage'] ?? '') == 'YES' ? '1' : '0',
            'brandname' => strtoupper($orderData['product_brand'] ?? '') == 'YES' ? '1' : '0',
            'productsize' => strtoupper($orderData['product_size'] ?? '') == 'YES' ? '1' : '0',
            'productcolor' => strtoupper($orderData['product_color'] ?? '') == 'YES' ? '1' : '0',
        ];
    }
}
