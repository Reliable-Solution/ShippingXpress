<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DelhiveryB2BShipmentService
{
    protected $courierName = 'delhiveryB2B';

    /**
     * Get a valid bearer token for Delhivery B2B (LTL) API.
     * If the token is missing or expired, it will hit the login API to refresh it.
     *
     * @return string|null
     */
    public function getValidToken(): ?string
    {
        $credential = CourierCredential::getByCourierName($this->courierName);

        if (!$credential) {
            Log::error('Delhivery B2B: Credentials not found in database.');
            return null;
        }

        // Return cached token if still valid
        if ($credential->hasValidToken()) {
            return $credential->bearer_token;
        }

        // Token is expired or not present, hit the login API
        return $this->login($credential);
    }

    /**
     * Authenticate and retrieve a new Bearer Token from Delhivery B2B.
     *
     * @param CourierCredential $credential
     * @return string|null
     */
    protected function login(CourierCredential $credential): ?string
    {
        if (empty($credential->username) || empty($credential->password) || empty($credential->api_url)) {
            Log::error('Delhivery B2B Login: Missing username, password, or API URL in credentials.');
            return null;
        }

        $loginUrl = rtrim($credential->api_url, '/') . '/ums/login';
        $payload = [
            'username' => $credential->username,
            'password' => $credential->password,
        ];

        try {
            Log::info('Delhivery B2B: Attempting login', ['url' => $loginUrl, 'username' => $credential->username]);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
            ])->withoutVerifying()
              ->post($loginUrl, $payload);

            if ($response->successful()) {
                $data = $response->json();
                
                // Extract token from standard fields
                $token = $data['token'] ?? $data['data']['token'] ?? $data['data']['jwt'] ?? $data['access_token'] ?? null;
                    
                if ($token) {
                    // Delhivery LTL tokens are typically valid for 24 hours (1440 minutes)
                    $credential->updateToken($token, 1440);
                    Log::info('Delhivery B2B Login: Token retrieved and saved successfully.');
                    return $token;
                }

                Log::error('Delhivery B2B Login: Token not found in successful response payload.', ['response' => $data]);
                return null;
            }

            Log::error('Delhivery B2B Login: API request failed.', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);
            return null;

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Login Exception: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString()
            ]);
            return null;
        }
    }

    /**
     * Create/Add warehouse in Delhivery B2B.
     *
     * @param array $warehouseData
     * @return array
     */
    public function addaddress(array $warehouseData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery B2B credentials not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/client-warehouse/create/';
            
            $payload = [
                'pin_code' => $warehouseData['pin_code'] ?? '',
                'city' => $warehouseData['city'] ?? '',
                'state' => $warehouseData['state'] ?? '',
                'country' => $warehouseData['country'] ?? 'India',
                'address_details' => [
                    'address' => $warehouseData['address'] ?? '',
                    'contact_person' => $warehouseData['contact_person'] ?? $warehouseData['name'] ?? '',
                    'phone_number' => $warehouseData['phone_number'] ?? $warehouseData['phone'] ?? ''
                ],
                'name' => $warehouseData['name'] ?? '',
                'ret_address' => [
                    'pin' => $warehouseData['return_pin'] ?? $warehouseData['pin_code'] ?? '',
                    'address' => $warehouseData['return_address'] ?? $warehouseData['address'] ?? ''
                ]
            ];

            Log::info('Delhivery B2B Add Warehouse Payload', [
                'payload' => $payload
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->withoutVerifying()
              ->post($apiUrl, $payload);

            Log::info('Delhivery B2B Add Warehouse Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Warehouse added successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to add warehouse',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Add Warehouse Error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error adding warehouse: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update warehouse/address in Delhivery B2B.
     *
     * @param array $addressData
     * @return array
     */
    public function updateaddress(array $addressData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery B2B credentials not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/client-warehouses/update';
            
            $payload = [
                'cl_warehouse_name' => $addressData['cl_warehouse_name'] ?? $addressData['warehouse_name'] ?? $addressData['name'] ?? '',
                'update_dict' => [
                    'city' => $addressData['city'] ?? '',
                    'state' => $addressData['state'] ?? '',
                    'country' => $addressData['country'] ?? 'India',
                    'address_details' => [
                        'address' => $addressData['address'] ?? '',
                        'contact_person' => $addressData['contact_person'] ?? $addressData['name'] ?? '',
                        'phone_number' => $addressData['phone_number'] ?? $addressData['phone'] ?? '',
                        'email' => $addressData['email'] ?? '',
                        'company' => $addressData['company'] ?? $addressData['company_name'] ?? ''
                    ]
                ]
            ];

            Log::info('Delhivery B2B Update Warehouse Payload', [
                'payload' => $payload
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->withoutVerifying()
              ->patch($apiUrl, $payload);

            Log::info('Delhivery B2B Update Warehouse Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Warehouse updated successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to update warehouse',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Update Warehouse Error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error updating warehouse: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cancel a shipment in Delhivery B2B.
     *
     * @param string $lrn - LRN number of the shipment to cancel
     * @return array
     */
    public function cancelShipment($lrn)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery B2B credentials not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/lrn/cancel/' . $lrn;

            Log::info('Delhivery B2B Cancel Shipment Request', [
                'lrn' => $lrn,
                'url' => $apiUrl
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withoutVerifying()
              ->delete($apiUrl);

            Log::info('Delhivery B2B Cancel Shipment Response', [
                'lrn' => $lrn,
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
            Log::error('Delhivery B2B Cancel Shipment Error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error cancelling shipment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Track a shipment in Delhivery B2B.
     *
     * @param string $lrn - LRN number of the shipment to track
     * @return array
     */
    public function getTrackingStatus($lrn)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery B2B credentials not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/lrn/track';

            Log::info('Delhivery B2B Track Shipment Request', [
                'lrn' => $lrn,
                'url' => $apiUrl
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withoutVerifying()
              ->get($apiUrl, [
                  'lrnum' => $lrn
              ]);

            Log::info('Delhivery B2B Track Shipment Response', [
                'lrn' => $lrn,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                $data = $response->json();
                
                $delhiveryStatus = $data['data']['status'] ?? '';
                $wbns = $data['data']['wbns'] ?? [];
                
                // Get status and scan_remark from the latest wbn item (usually first)
                $latestWbn = !empty($wbns) ? $wbns[0] : [];
                $wbnStatus = $latestWbn['status'] ?? $delhiveryStatus;
                $scanRemark = $latestWbn['scan_remark'] ?? '';
                
                // Map to courier status
                $courierStatus = $this->mapDelhiveryStatusToCourierStatus($wbnStatus, $scanRemark);
                
                // Log::info('Delhivery B2B Tracking Mapped', [
                //     'lrn' => $lrn,
                //     'delhivery_status' => $delhiveryStatus,
                //     'wbn_status' => $wbnStatus,
                //     'scan_remark' => $scanRemark,
                //     'courier_status' => $courierStatus
                // ]);

                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'delhivery_status' => $delhiveryStatus,
                    'scan_status' => $scanRemark,
                    'message' => $scanRemark ?: $wbnStatus,
                    'data' => $data
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to track shipment',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Track Shipment Error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error tracking shipment: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Map Delhivery B2B status codes to our courier_status codes
     */
    protected function mapDelhiveryStatusToCourierStatus($status, $scanRemark = '')
    {
        $status = strtoupper(trim($status));
        $scanRemark = strtolower(trim($scanRemark));

        if ($status === 'MANIFESTED') {
            if ($scanRemark === 'seller cancelled the order') {
                return 2;
            }
            return 1;
        }

        $statusMap = [
            'PICKED_UP' => 3,
            'LEFT_ORIGIN' => 4,
            'REACH_DESTINATION' => 5,
            'UNDEL_REATTEMPT' => 7,
            'OFD' => 7,
            'DELIVERED' => 8,
            'RETURNED_INTRANSIT' => 10,
            'RETURN_DELIVERED' => 13,
            'LOST' => 15,
        ];

        return $statusMap[$status] ?? 1;
    }

    /**
     * Create a pickup request in Delhivery B2B.
     *
     * @param array $pickupData
     * @return array
     */
    public function createPickupRequest(array $pickupData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery B2B credentials not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/pickup_requests';

            $startTime = $pickupData['start_time'] ?? $pickupData['pickup_time'] ?? date('H:i:s');
            if (strlen($startTime) === 5 && strpos($startTime, ':') !== false) {
                $startTime .= ':00';
            } else {
                $timeUnix = strtotime($startTime);
                if ($timeUnix !== false) {
                    $startTime = date('H:i:s', $timeUnix);
                }
            }

            $payload = [
                'client_warehouse' => $pickupData['client_warehouse'] ?? $pickupData['warehouse_name'] ?? $pickupData['pickup_warehouse_name'] ?? '',
                'pickup_date' => $pickupData['pickup_date'] ?? date('Y-m-d'),
                'start_time' => $startTime,
                'expected_package_count' => (int) ($pickupData['expected_package_count'] ?? $pickupData['package_count'] ?? 1)
            ];

            Log::info('Delhivery B2B Create Pickup Request Payload', [
                'payload' => $payload
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Content-Type' => 'application/json',
            ])->withoutVerifying()
              ->post($apiUrl, $payload);

            Log::info('Delhivery B2B Create Pickup Request Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Pickup request created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to create pickup request',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Create Pickup Request Error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error creating pickup request: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Create shipment (manifest) in Delhivery B2B.
     *
     * @param array $orderData
     * @return array
     */
    public function createShipment(array $orderData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'Delhivery B2B credentials not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/manifest';

            $payload = $this->prepareShipmentPayload($orderData);
            // dd($payload);

            Log::info('Delhivery B2B Create Shipment Request', [
                'order_id' => $orderData['order_id'] ?? null,
                'url' => $apiUrl,
                'payload' => $payload
            ]);

            $postData = [
                [
                    'name' => 'lrn',
                    'contents' => $payload['lrn'] ?? ''
                ],
                [
                    'name' => 'pickup_location_name',
                    'contents' => $payload['pickup_location_name'] ?? ''
                ],
                [
                    'name' => 'payment_mode',
                    'contents' => $payload['payment_mode'] ?? 'prepaid'
                ],
                [
                    'name' => 'weight',
                    'contents' => (string)($payload['weight'] ?? 0)
                ],
                [
                    'name' => 'dropoff_location',
                    'contents' => json_encode($payload['dropoff_location'] ?? [])
                ],
                [
                    'name' => 'return_address',
                    'contents' => json_encode($payload['return_address'] ?? [])
                ],
                [
                    'name' => 'invoices',
                    'contents' => json_encode($payload['invoices'] ?? [])
                ],
                [
                    'name' => 'dimensions',
                    'contents' => json_encode($payload['dimensions'] ?? [])
                ],
                [
                    'name' => 'shipment_details',
                    'contents' => str_replace(
                        [':false', ':true', ':null', ': false', ': true', ': null'],
                        [':False', ':True', ':None', ': False', ': True', ': None'],
                        json_encode(array_values($payload['shipment_details'] ?? []))
                    )
                ],
                [
                    'name' => 'doc_file',
                    'contents' => !empty($payload['doc_file_path']) && file_exists($payload['doc_file_path']) 
                        ? fopen($payload['doc_file_path'], 'r') 
                        : '',
                    'filename' => !empty($payload['doc_file_path']) 
                        ? basename($payload['doc_file_path']) 
                        : 'document.pdf'
                ],
                [
                    'name' => 'doc_data',
                    'contents' => str_replace(
                        [':false', ':true', ':null', ': false', ': true', ': null'],
                        [':False', ':True', ':None', ': False', ': True', ': None'],
                        json_encode($payload['doc_data'] ?? [])
                    )
                ],
                [
                    'name' => 'freight_mode',
                    'contents' => $payload['freight_mode'] ?? 'fop'
                ],
                [
                    'name' => 'fm_pickup',
                    'contents' => ($payload['fm_pickup'] ?? true) ? 'True' : 'False'
                ],
                [
                    'name' => 'rov_insurance',
                    'contents' => ($payload['rov_insurance'] ?? true) ? 'True' : 'False'
                ],
                [
                    'name' => 'billing_address',
                    'contents' => str_replace(
                        [':false', ':true', ':null', ': false', ': true', ': null'],
                        [':False', ':True', ':None', ': False', ': True', ': None'],
                        json_encode($payload['billing_address'] ?? [])
                    )
                ]
            ];

            if (($payload['payment_mode'] ?? '') === 'cod') {
                $postData[] = [
                    'name' => 'cod_amount',
                    'contents' => (string)($payload['cod_amount'] ?? 0)
                ];
            }

            $response = Http::withoutVerifying()
                ->timeout(120)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $token,
                ])
                ->asMultipart()
                ->post($apiUrl, $postData);

            Log::info('Delhivery B2B Create Shipment Response', [
                'order_id' => $orderData['order_id'] ?? null,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful()) {
                $jobId = $responseData['data']['job_id'] ?? $responseData['job_id'] ?? null;
                $lrnum = null;
                $waybills = [];
                $jobResponseData = null;

                if ($jobId) {
                    $maxRetries = 5;
                    $getApiUrl = rtrim($credential->api_url, '/') . '/manifest';
                    for ($i = 0; $i < $maxRetries; $i++) {
                        sleep(2);
                        try {
                            $jobResponse = Http::withoutVerifying()
                                ->withHeaders([
                                    'Authorization' => 'Bearer ' . $token,
                                ])
                                ->get($getApiUrl, [
                                        'job_id' => $jobId
                                ]);

                            Log::info('Delhivery B2B Poll Job Response', [
                                'job_id' => $jobId,
                                'status' => $jobResponse->status(),
                                'response' => $jobResponse->json()
                            ]);

                            if ($jobResponse->successful()) {
                                $jobResponseData = $jobResponse->json();
                                $jobStatus = $jobResponseData['data']['status'] ?? '';
                                if ($jobStatus === 'Complete') {
                                    $lrnum = $jobResponseData['data']['lrnum'] ?? null;
                                    $waybills = $jobResponseData['data']['waybills'] ?? [];
                                    break;
                                }
                            }
                        } catch (\Exception $e) {
                            Log::error('Delhivery B2B Poll Job Exception: ' . $e->getMessage());
                        }
                    }
                }

                return [
                    'status' => true,
                    'job_id' => $jobId,
                    'lrnum' => $lrnum,
                    'waybills' => $waybills,
                    'data' => $jobResponseData ?? $responseData,
                    'message' => 'Shipment created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $responseData['message'] ?? 'Shipment creation failed',
                'error' => $responseData
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Create Shipment Error', [
                'order_id' => $orderData['order_id'] ?? null,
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
     * Prepare Delhivery B2B shipment payload.
     *
     * @param array $orderData
     * @return array
     */
    protected function prepareShipmentPayload(array $orderData): array
    {
        return [
            'lrn' => $orderData['lrn'] ?? '',
            'pickup_location_name' => $orderData['pickup_warehouse_name'] ?? '',
            'payment_mode' => strtolower($orderData['payment_method'] ?? 'prepaid'),
            'cod_amount' => $orderData['payment_method'] == 'COD' ? ($orderData['cod_amt'] ?? 0) : 0,
            'weight' => $orderData['weight'] ?? 0.5,
            'dropoff_location' => [
                'consignee_name' => $orderData['customer_name'] ?? '',
                'address' => $orderData['customer_address'] ?? '',
                'city' => $orderData['customer_city'] ?? '',
                'state' => $orderData['customer_state'] ?? '',
                'zip' => $orderData['customer_pincode'] ?? '',
                'phone' => $orderData['customer_phone'] ?? '',
                'email' => $orderData['customer_email'] ?? ''
            ],
            'return_address' => [
                'name' => $orderData['pickup_contact_name'] ?? $orderData['pickup_warehouse_name'] ?? '',
                'address' => $orderData['return_address'] ?? '',
                'city' => $orderData['return_city'] ?? '',
                'state' => $orderData['return_state'] ?? '',
                'zip' => (int)($orderData['return_pin'] ?? 0),
                'phone' => (int)($orderData['return_phone'] ?? 0)
            ],
            'invoices' => [
                [
                    'ewaybill' => $orderData['eway_no'] ?? '',
                    'inv_num' => $orderData['inv_num'] ?? '',
                    'inv_amt' => (float)($orderData['inv_amt'] ?? 0),
                    'inv_qr_code' => ''
                ]
            ],
            'dimensions' => [
                [
                    'box_count' => (int)($orderData['box_count'] ?? 1),
                    'length' => (float)($orderData['length'] ?? 10),
                    'width' => (float)($orderData['breadth'] ?? 10),
                    'height' => (float)($orderData['height'] ?? 10)
                ]
            ],
            'shipment_details' => [
                [
                    'order_id' => $orderData['order_id'] ?? '',
                    'box_count' => (int)($orderData['box_count'] ?? 1),
                    'description' => $orderData['description'] ?? '',
                    'weight' => (float)(($orderData['weight'] ?? 0.5) * 1000),
                    'waybills' => !empty($orderData['waybills']) ? (is_array($orderData['waybills']) ? $orderData['waybills'] : explode(',', $orderData['waybills'])) : [],
                    'master' => false
                ]
            ],
            'doc_file_path' => $orderData['doc_file_path'] ?? '',
            'doc_file' => $orderData['doc_file'] ?? '',
            'doc_data' => [
                [
                    'doc_type' => 'INVOICE_COPY',
                    'doc_meta' => [
                        'invoice_num' => [
                            $orderData['inv_num'] ?? ''
                        ]
                    ]
                ]
            ],
            'freight_mode' => $orderData['freight_mode'] ?? 'fop',
            'fm_pickup' => $orderData['fm_pickup'] ?? true,
            'rov_insurance' => $orderData['rov_insurance'] ?? true,
            'billing_address' => [
                'name' => $orderData['billing_name'] ?? '',
                'company' => $orderData['billing_company'] ?? '',
                'consignor' => $orderData['billing_consignor'] ?? '',
                'address' => $orderData['billing_address'] ?? '',
                'city' => $orderData['billing_city'] ?? '',
                'state' => $orderData['billing_state'] ?? '',
                'pin' => $orderData['billing_pin'] ?? '',
                'phone' => $orderData['billing_phone'] ?? '',
                'gst_number' => $orderData['billing_gst_number'] ?? 'UR'
            ]
        ];
    }

    /**
     * Download POD/document in Delhivery B2B.
     *
     * @param string $lrn - LRN number
     * @return array
     */
    public function downloadPOD($lrn)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => 'Delhivery B2B credentials not active or not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/document/download';

            Log::info('Delhivery B2B Download POD Request', [
                'lrn' => $lrn,
                'url' => $apiUrl
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withoutVerifying()
              ->get($apiUrl, [
                  'lrn' => $lrn
              ]);

            if ($response->successful()) {
                $resData = $response->json();
                $files = $resData['data']['files'] ?? [];
                
                $podUrl = null;
                foreach ($files as $file) {
                    if (($file['doc_type'] ?? '') === 'LM_POD') {
                        $podUrl = $file['url'] ?? null;
                        break;
                    }
                }

                if ($podUrl) {
                    $fileResponse = Http::withoutVerifying()
                        ->timeout(60)
                        ->get($podUrl);

                    if ($fileResponse->successful()) {
                        return [
                            'status' => true,
                            'data' => $fileResponse->body(),
                            'content_type' => $fileResponse->header('Content-Type') ?: 'application/pdf',
                        ];
                    }

                    return [
                        'status' => false,
                        'message' => 'Failed to download B2B POD file from URL: ' . $podUrl
                    ];
                }

                return [
                    'status' => false,
                    'message' => 'LM_POD document type not found in response files'
                ];
            }

            return [
                'status' => false,
                'message' => 'Failed to download B2B POD: ' . $response->status(),
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Download POD Exception: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cancel a pickup request in Delhivery B2B.
     *
     * @param string $pickupId - The B2B pickup ID to cancel
     * @return array
     */
    public function cancelPickupRequest($pickupId)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => 'Delhivery B2B credentials not active or not found'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid B2B authorization token'
                ];
            }

            $apiUrl = rtrim($credential->api_url, '/') . '/pickup_requests/' . $pickupId;

            Log::info('Delhivery B2B Cancel Pickup Request', [
                'pickup_id' => $pickupId,
                'url' => $apiUrl
            ]);

            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $token,
            ])->withoutVerifying()
              ->delete($apiUrl);

            Log::info('Delhivery B2B Cancel Pickup Response', [
                'pickup_id' => $pickupId,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Pickup request cancelled successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to cancel pickup request',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Delhivery B2B Cancel Pickup Error: ' . $e->getMessage());
            return [
                'status' => false,
                'message' => 'Error: ' . $e->getMessage()
            ];
        }
    }
}
