<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class EkartShipmentService
{
    protected $apiUrl;
    protected $apiKey;
    protected $apiSecret;
    protected $clientId;
    protected $authToken;
    protected $courierName = 'ekart'; // Default courier name

    public function __construct()
    {
        $this->apiUrl = config('services.ekart.api_url');
        $this->apiKey = config('services.ekart.api_key');
        $this->apiSecret = config('services.ekart.api_secret');
        $this->clientId = config('services.ekart.client_id');
    }

    /**
     * Set courier name dynamically (e.g., 'Ekart', 'Delhivery', etc.)
     * 
     * @param string $courierName
     * @return self
     */
    public function setCourierName(string $courierName): self
    {
        $this->courierName = $courierName;
        return $this;
    }

    /**
     * Get current courier name
     * 
     * @return string
     */
    public function getCourierName(): string
    {
        return $this->courierName;
    }

    /**
     * Get authentication token from Ekart API
     * 
     * @param string $username - Raw username
     * @param string $password - Raw password
     * @param string|null $clientId - Client ID (optional, uses config if not provided)
     * @return array
     */
    public function getAuthToken(string $username, string $password, string $clientId , string $apiurl)
    {
        try {
            // dd($username, $password , $clientId);
            // $clientId = $clientId ;
            
            $response = Http::withOptions([
                'verify' => false
            ])->withHeaders([
                'Content-Type' => 'application/json',
            ])->post($apiurl . '/integrations/v2/auth/token/' . $clientId, [
                'username' => $username,
                'password' => $password,
            ]);           
            Log::info('Ekart Auth Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $this->authToken = $responseData['token'] ?? $responseData['access_token'] ?? null;
                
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
            Log::error('Ekart Auth Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Set authentication token manually
     * 
     * @param string $token
     * @return void
     */
    public function setAuthToken(string $token)
    {
        $this->authToken = $token;
    }

    /**
     * Get current authentication token
     * 
     * @return string|null
     */
    public function getCurrentToken()
    {
        return $this->authToken;
    }

    /**
     * Get or refresh token from database
     * Checks if token is valid and not expired, otherwise fetches new token
     * 
     * @return string|null
     */
    public function getValidToken(): ?string
    {
        $credential = CourierCredential::getByCourierName($this->courierName);
        
        if (!$credential) {
            Log::warning('Ekart: No credentials found in database');
            return null;
        }

        // Check if token exists and is not expired
        if ($credential->hasValidToken()) {
            if (!$credential->status) {
                Log::warning('Ekart: Courier is inactive');
                return null;
            }
            $this->authToken = $credential->bearer_token;
            return $this->authToken;
        }

        // Token expired or not exists, get new token
        $username = $credential->username; 
        $password = $credential->password; 
        $clientId = $credential->clientId; 
        $apiurl = $credential->api_url;

        $authResult = $this->getAuthToken($username, $password, $clientId,$apiurl);
        
        if ($authResult['status'] && !empty($authResult['token'])) {
            // Update token in database
            $this->updateTokenInDatabase($authResult['token'], $authResult['expires_in'] ?? 60);
            $this->authToken = $authResult['token'];
            return $this->authToken;
        }

        Log::error('Ekart: Failed to get valid token', [
            'error' => $authResult['message'] ?? 'Unknown error'
        ]);
        
        return null;
    }

    /**
     * Update token in database
     * 
     * @param string $token
     * @param int $expiresInMinutes
     * @return bool
     */
    public function updateTokenInDatabase(string $token, int $expiresInMinutes = 60): bool
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            
            if (!$credential) {
                // Create new credential entry if doesn't exist
                $credential = CourierCredential::create([
                    'courier_name' => $this->courierName,
                    'api_url' => $this->apiUrl,
                    'api_key' => config('services.ekart.username'),
                    'api_secret' => config('services.ekart.password'),
                    'bearer_token' => $token,
                    'token_expiry' => now()->addMinutes($expiresInMinutes),
                    'status' => true,
                ]);
                
                Log::info('Ekart: Created new credential entry with token');
                return true;
            }

            // Update existing credential
            $result = $credential->updateToken($token, $expiresInMinutes);
            
            Log::info('Ekart: Updated token in database', [
                'expires_at' => now()->addMinutes($expiresInMinutes)
            ]);
            
            return $result;

        } catch (\Exception $e) {
            Log::error('Ekart: Error updating token in database', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }

    /**
     * Check if token is expired
     * 
     * @return bool
     */
    public function isTokenExpired(): bool
    {
        $credential = CourierCredential::getByCourierName($this->courierName);
        
        if (!$credential) {
            return true;
        }

        return $credential->isTokenExpired();
    }

    /**
     * Force refresh token from API and update database
     * 
     * @return array
     */
    public function refreshToken(): array
    {
        $credential = CourierCredential::getByCourierName($this->courierName);
        
        if (!$credential) {
            return [
                'status' => false,
                'message' => 'No credentials found in database'
            ];
        }

        $username = $credential->api_key;
        $password = $credential->api_secret;
        $clientId = $credential->api_url;

        $authResult = $this->getAuthToken($username, $password, $clientId);
        
        if ($authResult['status']) {
            $this->updateTokenInDatabase($authResult['token'], $authResult['expires_in'] ?? 60);
        }
        
        return $authResult;
    }

    /**
     * Create shipment in Ekart logistics portal
     * 
     * @param array $orderData - Order data from database
     * @return array
     */
    public function createShipment(array $orderData)
    {
        try {
            // Get valid token (checks expiry and refreshes if needed)
            $apiurl = "https://app.elite.ekartlogistics.in";
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Ekart credentials not found in database',
                    'error' => 'Please check courier credentials in database'
                ];
            }

            $token = $this->getValidToken();

            $payload = $this->preparePayload($orderData);
            // dd($payload);
            
            $response = Http::withOptions([
                'verify' => false
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->put($apiurl . '/api/v1/package/create', $payload);

            Log::info('Ekart Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

        $responseData = $response->json();

        if ($response->successful() && isset($responseData['status']) && $responseData['status'] === true) {

            return [
                'status' => true,
                'data' => $responseData,
                'message' => $responseData['remark'] ?? 'Shipment created successfully'
            ];
        }

        return [
            'status' => false,
            'message' => $responseData['remark'] ?? $responseData['message'] ?? 'Failed to create shipment',
            'error' => $responseData
        ];
        } catch (\Exception $e) {
            Log::error('Ekart Shipment Error', [
                'order_id' => $orderData['order_id'] ?? null,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create reverse shipment in Ekart logistics portal
     * 
     * @param array $orderData - Order data from database
     * @return array
     */
    public function createReverseShipment(array $orderData)
    {
        try {
            $apiurl = "https://app.elite.ekartlogistics.in";
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Ekart credentials not found in database',
                    'error' => 'Please check courier credentials in database'
                ];
            }

            $token = $this->getValidToken();

            $payload = $this->prepareReversePayload($orderData);
            // dd($payload);
            
            $response = Http::withOptions([
                'verify' => false
            ])->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->put($apiurl . '/api/v1/package/create', $payload);

            Log::info('Ekart Reverse Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['status']) && $responseData['status'] === true) {
                return [
                    'status' => true,
                    'data' => $responseData,
                    'message' => $responseData['remark'] ?? 'Reverse shipment created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $responseData['remark'] ?? $responseData['message'] ?? 'Failed to create reverse shipment',
                'error' => $responseData
            ];
        } catch (\Exception $e) {
            Log::error('Ekart Reverse Shipment Error', [
                'order_id' => $orderData['order_id'] ?? null,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare payload for Ekart Reverse Shipment API
     * 
     * @param array $orderData
     * @return array
     */
    protected function prepareReversePayload(array $orderData)
    {
        // Get base payload from preparePayload
        $payload = $this->preparePayload($orderData);

        // Add Reverse specific fields
        $payload['obd_shipment'] = false;
        $payload['return_reason'] = $orderData['return_reason'] ?? '';
        
        // Add QC details
        $productImages = [];
        if (!empty($orderData['product_images']) && is_array($orderData['product_images'])) {
            foreach ($orderData['product_images'] as $imagePath) {
                if (!empty($imagePath)) {
                    // Convert to absolute URL if it's a relative path
                    if (!filter_var($imagePath, FILTER_VALIDATE_URL)) {
                        $productImages[] = url($imagePath);
                    } else {
                        $productImages[] = $imagePath;
                    }
                }
            }
        }

        $payload['qc_details'] = [
                         // ✅ cast to object
                'product_name'   => $orderData['product_name'] ?? '',
                'product_sku'    => $orderData['product_sku']  ?? '',
                'product_desc'   => $orderData['product_name'] ?? '',
                'product_images' => $productImages
                    
        ];

        return $payload;
    }

    /**
     * Prepare payload for Ekart API
     * Uses actual data from database instead of hardcoded defaults
     * 
     * @param array $orderData
     * @return array
     */
    protected function preparePayload(array $orderData)
    {
        // Default warehouse data if not available from database
        $defaultPickup = [
            'address' => 'Warehouse Address',
            'city' => 'Surat',
            'state' => 'Gujarat',
            'country' => 'India',
            'name' => 'Warehouse Manager',
            'phone' => '9876543210',
            'pin' => '395009'
        ];

        // Use warehouse data from database if available
        $pickupAddress = $orderData['pickup_location']['address'] ?? $orderData['pickup_address'] ?? $defaultPickup['address'];
        $pickupCity = $orderData['pickup_location']['city'] ?? $orderData['pickup_city'] ?? $defaultPickup['city'];
        $pickupState = $orderData['pickup_location']['state'] ?? $orderData['pickup_state'] ?? $defaultPickup['state'];
        $pickupPin = $orderData['pickup_location']['pin'] ?? $orderData['pickup_pin'] ?? $defaultPickup['pin'];
        $pickupPhone = $orderData['pickup_location']['phone'] ?? $orderData['pickup_phone'] ?? $defaultPickup['phone'];
        $pickupContactName = $orderData['pickup_location']['name'] ?? $orderData['pickup_warehouse_name'] ?? $defaultPickup['name'];

        // Use return location from database or default to pickup location
        $returnAddress = $orderData['return_location']['address'] ?? $orderData['return_address'] ?? $pickupAddress;
        $returnCity = $orderData['return_location']['city'] ?? $orderData['return_city'] ?? $pickupCity;
        $returnState = $orderData['return_location']['state'] ?? $orderData['return_state'] ?? $pickupState;
        $returnPin = $orderData['return_location']['pin'] ?? $orderData['return_pin'] ?? $pickupPin;
        $returnPhone = $orderData['return_location']['phone'] ?? $orderData['return_phone'] ?? $pickupPhone;
        $returnContactName = $orderData['return_location']['name'] ?? $orderData['return_contact_name'] ?? $pickupContactName; 

        // Determine payment mode for Ekart
        $paymentMode = match($orderData['payment_method']) {
            'reverse' => 'Pickup',   // ✅ Reverse → Pickup
            default   => $orderData['payment_method'] // ✅ Prepaid/COD → unchanged
        };
        // Customer name from shipping details
        $customerName = $orderData['customer_name'] ?? $orderData['billing_name'] ?? '';
        
        // Customer phone - use alternate if available
        $customerPhone = $orderData['customer_phone'] ?? '';
        $alternatePhone = !empty($orderData['customer_alternate_phone']) ? $orderData['customer_alternate_phone'] : $customerPhone;

        return [
            // Seller Information (from vendor/users table)
            'seller_name' => $orderData['seller_name'] ?? $orderData['vendor_name'] ?? 'Default Seller',
            'seller_address' => $orderData['vendor_address'] ?? $pickupAddress,
            'seller_gst_tin' => $orderData['seller_gst_tin'] ?? $orderData['vendor_gst_number'] ?? '',
            
            // Order & Invoice Details (from couriers table)
            'order_number' => $orderData['order_id'] ?? '',
            'invoice_number' => $orderData['invoice_number'] ?? 'INV-' . ($orderData['order_id'] ?? ''),
            'invoice_date' => $orderData['invoice_date'] ?? date('d-m-Y'),
            
            // Consignee/Customer Information (from courier_shipping_details table)
            'consignee_name' => $customerName,
            'consignee_alternate_phone' => $alternatePhone,
            'products_desc' => $orderData['product_name'] ?? '',
            
            // Payment & Financial Details
            'payment_mode' => $paymentMode,
            'category_of_goods' => $orderData['category_of_goods'] ?? 'General',
            'total_amount' => $orderData['total_amount'] ?? $orderData['product_amount'] ?? 0,
            'tax_value' => $orderData['tax_value'] ?? 0,
            'taxable_amount' => $orderData['taxable_amount'] ?? 0,
            'commodity_value' =>  (string) $orderData['commodity_value'] ?? 0,
            'cod_amount' => $orderData['cod_amount'] ?? 0,
            
            // Product Details (from courier_products table)
            'quantity' => (int) $orderData['product_qty'] ?? 1,
            
            // Package Dimensions & Weight (from couriers table)
            'weight' => $orderData['weight'] ?? 0,
            'length' => $orderData['length'] ?? 0,
            'height' => $orderData['height'] ?? 0,
            'width' => $orderData['breadth'] ?? 0,
            
            // Return reason
            'return_reason' => $orderData['return_reason'] ?? '',
            
            // Consignee GST Amount
            'consignee_gst_amount' => $orderData['consignee_gst_amount'] ?? 0,
            
            // Drop Location (Consignee Address - from courier_shipping_details table)
            'drop_location' => [
                'location_type' => 'Home',
                'address' => $orderData['customer_address'] ?? $orderData['billing_address'] ?? '',
                'city' => $orderData['customer_city'] ?? $orderData['billing_city'] ?? '',
                'state' => $orderData['customer_state'] ?? $orderData['billing_state'] ?? '',
                'country' => 'India',
                'name' => $customerName,
                'phone' => (int) $customerPhone,
                'pin' => (int) $orderData['customer_pincode'] ?? $orderData['billing_pincode'] ?? ''
            ],
            
            // Pickup Location (from warehouses table)
            'pickup_location' => [
                'location_type' => 'Office',
                'address' => $pickupAddress,
                'city' => $pickupCity,
                'state' => $pickupState,
                'country' => 'India',
                'name' => $pickupContactName,
                'phone' =>  (int) $pickupPhone,
                'pin' =>  (int) $pickupPin
            ],
            
            // Return Location (from warehouses table or same as pickup)
            'return_location' => [
                'location_type' => 'Office',
                'address' => $returnAddress,
                'city' => $returnCity,
                'state' => $returnState,
                'country' => 'India',
                'name' => $returnContactName,
                'phone' =>  (int) $returnPhone,
                'pin' => (int) $returnPin
            ]
        ];
    }

    public function addAddress(array $addressData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Ekart credentials not found in database'
                ];
            }

            $token = $this->getValidToken();

            $payload = [
                'alias' => $addressData['warehouse_name'],
                'address_line1' => $addressData['address'],
                'city' => $addressData['city'],
                'state' => $addressData['state'],
                'country' => 'India',
                'name' => $addressData['contact_name'],
                'phone' => (int) $addressData['phone'],
                'pincode' => (int) $addressData['pin_code']
            ];
            // dd($payload);

            $response = Http::withOptions(['verify' => false])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ])->post($apiurl . '/api/v2/address', $payload);

            Log::info('Ekart Add Address Response', [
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
            Log::error('Ekart Add Address Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    public function cancelShipment($awbNumber, $orderId)
    {
        try {
            $token = $this->getValidToken();
            $apiurl = "https://app.elite.ekartlogistics.in";
            
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to get valid authentication token'
                ];
            }

            $response = Http::withOptions(['verify' => false])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ])->delete($apiurl . '/api/v1/package/cancel?tracking_id=' . $awbNumber);

            Log::info('Ekart Cancel Shipment Response', [
                'awb_number' => $awbNumber,
                'order_id' => $orderId,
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
            Log::error('Ekart Cancel Shipment Error', [
                'awb_number' => $awbNumber,
                'order_id' => $orderId,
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
            $token = $this->getValidToken();
            $apiurl = "https://app.elite.ekartlogistics.in";
            
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to get valid authentication token'
                ];
            }

            $response = Http::withOptions(['verify' => false])
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                    'Content-Type' => 'application/json',
                ])->get($apiurl . '/data/v1/elite/track/' . $awbNumber);
            // dd($response->json());

            Log::info('Ekart Tracking Response', [
                'awb' => $awbNumber,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {

                $data = $response->json();

                $shipment = reset($data); // Ekart shipment object

                $history = $shipment['history'] ?? [];

                usort($history, function ($a, $b) {
                    return strtotime($b['event_date']) - strtotime($a['event_date']);
                });

                $latestEvent = !empty($history) ? $history[0] : [];

                $ekartStatus = $latestEvent['status'] ?? '';

                $courierStatus = $this->mapEkartStatusToCourierStatus($ekartStatus);
                // dd($courierStatus);
                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'ekart_status' => $ekartStatus,
                    'message' => $latestEvent['public_description'] ?? 'Tracking updated',
                    'data' => $data
                ];
            }
            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to get tracking status',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Ekart Tracking Error', [
                'awb' => $awbNumber,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Map Ekart status codes to our courier_status codes
     * Ekart Status Codes (string-based):
     * shipment_created = Order Booked
     * pickup_scheduled = Ready for Pickup
     * out_for_pickup = Picked Up
     * pickup_complete = Picked Up
     * in_transit = In Transit
     * out_for_delivery = Out for Delivery
     * deliverey = Delivered
     * rto_in_transit = RTO In Transit
     * rto_completed = RTO Delivered
     * rto_received = RTO Delivered
     */
    protected function mapEkartStatusToCourierStatus($ekartStatus)
    {
        $statusMap = [
            'shipment_created' => 1,      // Order Booked
            'pickup_scheduled' => 3,      // Ready for Pickup
            'out_for_pickup' => 4,        // Picked Up
            'pickup_complete' => 4,       // Picked Up
            'in_transit' => 5,            // In Transit
            'out_for_delivery' => 7,      // Out for Delivery
            'deliverey' => 8,             // Delivered
            'rto_in_transit' => 10,       // RTO In Transit
            'rto_completed' => 13,        // RTO Delivered
            'rto_received' => 13,         // RTO Delivered
            'pickup_cancelled' => 2,

            // NDR Status
            'undelivered_due_to_request_for_reschedule' => 14,
            'undelivered_due_to_customer_unavailability' => 14,
            'undelivered_due_to_rejection_by_customer' => 14,
            'unsuccessful_delivery_attempt_due_to_serviceability_issues' => 14,
        ];

        return $statusMap[$ekartStatus] ?? 0;
    }
}
