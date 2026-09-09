<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Amazonservice
{
    protected $courierName = 'amazon';
    protected $authToken;

    /**
     * Get a valid access token.
     * Checks database first. If expired or not exists, requests a new one.
     *
     * @return string|null
     */
    public function getValidToken(): ?string
    {
        $credential = CourierCredential::getByCourierName($this->courierName);

        if (!$credential) {
            Log::warning('Amazon: No credentials found in database for courier ' . $this->courierName);
            return null;
        }

        // Check if token exists and is not expired
        if ($credential->hasValidToken()) {
            if (!$credential->status) {
                Log::warning('Amazon: Courier is inactive');
                return null;
            }
            $this->authToken = $credential->bearer_token;
            return $this->authToken;
        }

        // Token expired or does not exist, get new token
        $clientId = $credential->clientId;
        // Use api_secret or api_key as client_secret
        $clientSecret = $credential->api_secret;
        $refreshToken = env('AMAZON_SHIPPING_REFRESH_TOKEN');

        if (empty($clientId) || empty($clientSecret)) {
            Log::error('Amazon: client_id or client_secret is missing from database credentials.');
            return null;
        }

        $authResult = $this->getAuthToken($clientId, $clientSecret, $refreshToken);

        if ($authResult['status'] && !empty($authResult['token'])) {
            // Update token in database with 55 minutes expiry
            $this->updateTokenInDatabase($authResult['token'], 55);
            $this->authToken = $authResult['token'];
            return $this->authToken;
        }

        Log::error('Amazon: Failed to get valid token', [
            'error' => $authResult['message'] ?? 'Unknown error'
        ]);

        return null;
    }

    /**
     * Fetch auth token from Amazon API
     *
     * @param string $clientId
     * @param string $clientSecret
     * @param string|null $refreshToken
     * @return array
     */
    public function getAuthToken(string $clientId, string $clientSecret, ?string $refreshToken = null): array
    {
        try {
            $refreshToken = $refreshToken ?: env('AMAZON_SHIPPING_REFRESH_TOKEN');

            if (empty($refreshToken)) {
                return [
                    'status' => false,
                    'message' => 'AMAZON_SHIPPING_REFRESH_TOKEN is not configured in .env'
                ];
            }

            $response = Http::asForm()
                ->withHeaders([
                    'accept' => 'application/json',
                ])
                ->post('https://api.amazon.com/auth/o2/token', [
                    'grant_type' => 'refresh_token',
                    'refresh_token' => $refreshToken,
                    'client_id' => $clientId,
                    'client_secret' => $clientSecret,
                ]);

            Log::info('Amazon Auth Response', [
                'status' => $response->status(),
                'success' => $response->successful()
            ]);

            if ($response->successful()) {
                $responseData = $response->json();
                $token = $responseData['access_token'] ?? null;

                return [
                    'status' => true,
                    'token' => $token,
                    'data' => $responseData,
                    'message' => 'Authentication successful'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['error_description'] ?? $response->json()['message'] ?? 'Failed to authenticate',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Amazon Auth Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare the shipment payload from Courier order details
     *
     * @param mixed $courier
     * @param float $finalAmount
     * @return array
     */
    public function preparePayload($courier, float $finalAmount): array
    {
        $customerName = substr(($courier->shippingDetail->first_name ?? '') . ' ' . ($courier->shippingDetail->last_name ?? ''), 0, 50) ?: 'Customer';
        $customerAddress = substr(($courier->shippingDetail->address_1 ?? '') . ' ' . ($courier->shippingDetail->address_2 ?? ''), 0, 60) ?: 'Address Line 1';
        $customerState = $courier->shippingDetail->state ?: 'Delhi';
        $customerCity = $courier->shippingDetail->city ?: 'New Delhi';
        $customerPostalCode = $courier->shippingDetail->pin_code ?: '110001';
        $customerEmail = $courier->shippingDetail->email ?? $courier->billingDetail->email ?? 'customer@example.com';
        
        $customerPhone = $courier->shippingDetail->phone ?: '9999999999';
        if (!str_starts_with($customerPhone, '+')) {
            $customerPhone = '+91' . ltrim($customerPhone, '0');
        }

        $warehouseName = substr($courier->warehouse->warehouse_name ?? $courier->warehouse->company_name ?? 'Warehouse', 0, 50);
        $warehouseAddress = substr($courier->warehouse->address ?? 'Address Line 1', 0, 60);
        $warehouseState = $courier->warehouse->state ?? 'Delhi';
        $warehouseCity = $courier->warehouse->city ?? 'New Delhi';
        $warehousePostalCode = $courier->warehouse->zip_code ?? '110001';
        $warehouseEmail = $courier->warehouse->email ?? $courier->vendor->email ?? 'warehouse@example.com';
        
        $warehousePhone = $courier->warehouse->phone ?? $courier->warehouse->contact_number ?? '9999999999';
        if (!str_starts_with($warehousePhone, '+')) {
            $warehousePhone = '+91' . ltrim($warehousePhone, '0');
        }

        $pkgLength = floatval($courier->length ?: 10);
        $pkgWidth = floatval($courier->breadth ?: 10);
        $pkgHeight = floatval($courier->height ?: 10);
        $packageWeight = floatval($courier->weight ?: 500); 
        $packageValue = floatval($finalAmount);
        $orderManualId = $courier->order_id;

        $gstNumber = $courier->vendor->vendorDetails->gst_no ?? $courier->billingDetail->gst_number ?? '24AAAAA1111A1Z1';

        return [
            'shipTo' => [
                'name' => $customerName,
                'addressLine1' => $customerAddress, 
                'stateOrRegion' => $customerState,
                'city' => $customerCity,
                'countryCode' => 'IN',
                'postalCode' => $customerPostalCode,
                'email' => $customerEmail,
                'phoneNumber' => $customerPhone,
            ],
            'shipFrom' => [
                'name' => $warehouseName,
                'addressLine1' => $warehouseAddress, 
                'stateOrRegion' => $warehouseState,
                'city' => $warehouseCity,
                'countryCode' => 'IN',
                'postalCode' => $warehousePostalCode,
                'email' => $warehouseEmail,
                'phoneNumber' => $warehousePhone,
            ],
            'returnTo' => [
                'name' => $warehouseName,
                'addressLine1' => $warehouseAddress, 
                'stateOrRegion' => $warehouseState,
                'city' => $warehouseCity,
                'countryCode' => 'IN',
                'postalCode' => $warehousePostalCode,
                'email' => $warehouseEmail,
                'phoneNumber' => $warehousePhone,
            ],
            'taxDetails' => [
                [
                    'taxType' => 'GST',
                    'taxRegistrationNumber' => $gstNumber
                ]
            ],
            'packages' => [
                [
                    'dimensions' => [
                        'length' => $pkgLength,
                        'width' => $pkgWidth,
                        'height' => $pkgHeight,
                        'unit' => 'CENTIMETER'
                    ],
                    'weight' => [
                        'unit' => 'GRAM',
                        'value' => $packageWeight
                    ],
                    'insuredValue' => [ 
                        'value' => $packageValue,
                        'unit' => 'INR'
                    ],
                    'sellerDisplayName' => $warehouseName,
                    'packageClientReferenceId' => $orderManualId, 
                    'items' => [ 
                        [
                            'itemValue' => [
                                'value' => $packageValue,
                                'unit' => 'INR'
                            ],
                            'description' => substr($courier->products->pluck('name')->implode(', '), 0, 50) ?: 'E-commerce goods',
                            'itemIdentifier' => 'SKU-' . $orderManualId,
                            'quantity' => 1,
                            'weight' => [
                                'unit' => 'GRAM',
                                'value' => $packageWeight
                            ],
                            'isHazmat' => false,
                            'productType' => 'Others',
                            'invoiceDetails' => [
                                'invoiceNumber' => 'INV-' . $orderManualId,
                                'invoiceDate' => $courier->created_at ? $courier->created_at->timezone('UTC')->format("Y-m-d\TH:i:s\Z") : now()->timezone('UTC')->format("Y-m-d\TH:i:s\Z")
                            ]
                        ]
                    ]
                ]
            ],
            'channelDetails' => [
                'channelType' => 'EXTERNAL'
            ],
            'serviceSelection' => [ 
                'serviceId' => [
                    'SWA-IN-OA'
                ]
            ],
            'labelSpecifications' => [ 
                'format' => 'PDF',
                'size' => [
                    'width' => 4,
                    'length' => 6,
                    'unit' => 'INCH'
                ],
                'pageLayout' => 'DEFAULT',
                'needFileJoining' => false,
                'requestedDocumentTypes' => ['LABEL']
            ]
        ];
    }

    /**
     * Create shipment via Amazon Selling Partner API (oneClickShipment)
     *
     * @param array $payload
     * @return array
     */
    public function createShipment(array $payload): array
    {
        try {
            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : env('AMAZON_SHIPPING_BASE_URL', 'https://sellingpartnerapi-eu.amazon.com');
            $url = rtrim($baseUrl, '/') . '/shipping/v2/oneClickShipment';
            // dd($url , $baseUrl , $credential);
            $response = Http::withHeaders([
                'accept' => 'application/json',
                'content-type' => 'application/json',
                'x-amz-access-token' => $token,
            ])->post($url, $payload);

            Log::info('Amazon Create Shipment Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'Shipment created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to create shipment',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Amazon Create Shipment Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Cancel shipment via Amazon Selling Partner API
     *
     * @param string $shipmentId
     * @return array
     */
    public function cancelShipment($shipmentId): array
    {
        try {
            if (!$shipmentId) {
                return [
                    'status' => false,
                    'message' => 'Shipment ID is required for cancellation.'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : env('AMAZON_SHIPPING_BASE_URL', 'https://sellingpartnerapi-eu.amazon.com');
            $url = rtrim($baseUrl, '/') . '/shipping/v2/shipments/' . $shipmentId . '/cancel';

            $response = Http::withHeaders([
                'accept' => 'application/json',
                'x-amz-access-token' => $token,
            ])->put($url);

            Log::info('Amazon Cancel Shipment Response', [
                'shipment_id' => $shipmentId,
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
            Log::error('Amazon Cancel Shipment Error', [
                'shipment_id' => $shipmentId,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get tracking status from Amazon Selling Partner API
     *
     * @param string $awbNumber (trackingId)
     * @return array
     */
    public function getTrackingStatus($awbNumber): array
    {
        try {
            if (!$awbNumber) {
                return [
                    'status' => false,
                    'message' => 'Tracking ID (AWB) is required.'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : env('AMAZON_SHIPPING_BASE_URL', 'https://sellingpartnerapi-eu.amazon.com');
            $url = rtrim($baseUrl, '/') . '/shipping/v2/tracking';

            $response = Http::withHeaders([
                'accept' => 'application/json',
                'x-amz-access-token' => $token,
            ])->get($url, [
                'trackingId' => $awbNumber,
                'carrierId' => 'ATS'
            ]);

            // Log::info('Amazon Tracking Response', [
            //     'tracking_id' => $awbNumber,
            //     'status' => $response->status(),
            //     'response' => $response->json()
            // ]);

            if ($response->successful()) {
                $responseData = $response->json();
                
                $eventHistory = $responseData['payload']['eventHistory'] ?? [];
                
                // Sort eventHistory by eventTime descending (latest first)
                usort($eventHistory, function ($a, $b) {
                    $timeA = strtotime($a['eventTime'] ?? '0');
                    $timeB = strtotime($b['eventTime'] ?? '0');
                    return $timeB - $timeA;
                });

                $latestEvent = !empty($eventHistory) ? $eventHistory[0] : null;
                $eventCode = $latestEvent['eventCode'] ?? null;
                $eventTime = $latestEvent['eventTime'] ?? null;

                $courierStatus = $this->mapAmazonStatusToCourierStatus($eventCode);

                $descriptionMap = [
                    'ReadyForReceive' => 'Package has been created and is ready for pickup at the shippers location.',
                    'PickupDone' => 'Package has been picked up by the service provider.',
                    'Delivered' => 'Package has been delivered.',
                    'Departed' => 'Package has departed from a particular location in carrier network.',
                    'DeliveryAttempted' => 'Delivery was attempted, but was unsuccessful.',
                    'Lost' => 'Package is lost.',
                    'OutForDelivery' => 'Package is out for delivery.',
                    'ArrivedAtCarrierFacility' => 'Package is in transit and has been received at a carrier location.',
                    'Rejected' => 'Package was rejected by the recipient.',
                    'Undeliverable' => 'Package is undeliverable.',
                    'PickupCancelled' => 'Pickup scheduled for the package was cancelled.',
                    'ReturnInitiated' => 'Return label has been generated.',
                    'AvailableForPickup' => 'Package held for recipient pickup.',
                    'RecipientRequestedAlternateDeliveryTiming' => 'Recipient has requested an update to their delivery date.',
                    'PackageReceivedByCarrier' => 'Package has been received at a carrier location.',
                ];

                $statusMessage = $descriptionMap[$eventCode] ?? $eventCode ?? 'Tracking status updated';

                // Log::info('Amazon Tracking Mapped', [
                //     'awb' => $awbNumber,
                //     'event_code' => $eventCode,
                //     'courier_status' => $courierStatus,
                //     'event_time' => $eventTime,
                //     'message' => $statusMessage
                // ]);

                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'amazon_event_code' => $eventCode,
                    'message' => $statusMessage,
                    'event_time' => $eventTime,
                    'data' => $responseData
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to retrieve tracking status',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Amazon Tracking Error', [
                'tracking_id' => $awbNumber,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Map Amazon event code to local courier status
     *
     * @param string|null $eventCode
     * @return int
     */
    protected function mapAmazonStatusToCourierStatus($eventCode): int
    {
        if (empty($eventCode)) {
            return 0;
        }

        $statusMap = [
            'ReadyForReceive' => 1,
            'PickupDone' => 4,
            'Delivered' => 8,
            'Departed' => 5,
            'DeliveryAttempted' => 14,
            'Lost' => 15,
            'OutForDelivery' => 7,
            'ArrivedAtCarrierFacility' => 5,
            'Rejected' => 10,
            'Undeliverable' => 10,
            'PickupCancelled' => 2,
            'ReturnInitiated' => 10,
            'AvailableForPickup' => 14,
            'RecipientRequestedAlternateDeliveryTiming' => 14,
            'PackageReceivedByCarrier' => 5,
        ];

        return $statusMap[$eventCode] ?? 0;
    }

    /**
     * Send NDR feedback via Amazon Selling Partner API
     *
     * @param string $trackingId
     * @param string $ndrAction
     * @param array $ndrRequestData
     * @return array
     */
    public function sendNdrFeedback($trackingId, $ndrAction, array $ndrRequestData = []): array
    {
        try {
            if (!$trackingId) {
                return [
                    'status' => false,
                    'message' => 'Tracking ID (AWB) is required.'
                ];
            }

            $token = $this->getValidToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : env('AMAZON_SHIPPING_BASE_URL', 'https://sellingpartnerapi-eu.amazon.com');
            $url = rtrim($baseUrl, '/') . '/shipping/v2/ndrFeedback';

            $payload = [
                'ndrAction' => $ndrAction,
                'trackingId' => $trackingId
            ];

            if (!empty($ndrRequestData)) {
                $payload['ndrRequestData'] = $ndrRequestData;
            }

            $response = Http::withHeaders([
                'accept' => 'application/json',
                'content-type' => 'application/json',
                'x-amz-access-token' => $token,
            ])->post($url, $payload);

            Log::info('Amazon NDR Feedback Response', [
                'tracking_id' => $trackingId,
                'ndr_action' => $ndrAction,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                return [
                    'status' => true,
                    'data' => $response->json(),
                    'message' => 'NDR feedback sent successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to send NDR feedback',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Amazon NDR Feedback Error', [
                'tracking_id' => $trackingId,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Update token in database
     *
     * @param string $token
     * @param int $expiresInMinutes
     * @return bool
     */
    public function updateTokenInDatabase(string $token, int $expiresInMinutes = 55): bool
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);

            if (!$credential) {
                CourierCredential::create([
                    'courier_name' => $this->courierName,
                    'clientId' => env('AMAZON_SHIPPING_CLIENT_ID'),
                    'api_secret' => env('AMAZON_SHIPPING_CLIENT_SECRET'),
                    'bearer_token' => $token,
                    'token_expiry' => now()->addMinutes($expiresInMinutes),
                    'status' => true,
                ]);
                return true;
            }

            return $credential->updateToken($token, $expiresInMinutes);

        } catch (\Exception $e) {
            Log::error('Amazon: Error updating token in database', [
                'error' => $e->getMessage()
            ]);
            return false;
        }
    }
}
