<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DTDCShipmentService
{
    protected $courierName = 'dtdc';

    /**
     * Get valid token directly from database for DTDC
     * (DTDC often uses a permanent token provided by them)
     * 
     * @return string|null
     */
    public function getValidToken(): ?string
    {
        $credential = CourierCredential::getByCourierName($this->courierName);

        if (!$credential || empty($credential->bearer_token)) {
            Log::warning('DTDC: No bearer token found in database for ' . $this->courierName);
            return null;
        }

        return $credential->bearer_token;
    }

    /**
     * Create shipment in DTDC logistics portal
     * 
     * @param array $orderData - Order data from database
     * @return array
     */
    public function createShipment(array $orderData)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'DTDC credentials not found in database',
                    'error' => 'Please check courier credentials in database'
                ];
            }

            $token = $this->getValidToken();
            $apiUrl = $credential->api_url ?? 'https://dtdcapi.shipsy.io';
            $payload = $this->preparePayload($orderData, $credential);
            // dd($payload);

            // Log the payload for debugging (remove in production if sensitive)
            Log::info('DTDC Shipment Payload', [
                'order_id' => $orderData['order_id'],
                'payload' => $payload
            ]);
            $response = Http::withHeaders([
                'api-key' => $token,
                'Content-Type' => 'application/json',
            ])->withoutVerifying()
                ->post($apiUrl . '/api/customer/integration/consignment/softdata', $payload);

            Log::info('DTDC Shipment Response', [
                'order_id' => $orderData['order_id'],
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful() && isset($responseData['data'][0])) {
                $firstItem = $responseData['data'][0];

                // Check inner success field
                if (isset($firstItem['success']) && ($firstItem['success'] === true || $firstItem['success'] === 'true')) {
                    // Extract AWB - Usually reference_number or waybill in Shipsy/DTDC
                    $awb = $firstItem['reference_number'] ?? $firstItem['waybill'] ?? $firstItem['awb'] ?? null;

                    return [
                        'status' => true,
                        'data' => $responseData,
                        'awb' => $awb,
                        'message' => $firstItem['message'] ?? 'Shipment created successfully'
                    ];
                } else {
                    // Shipment failed at courier level even with HTTP 200
                    return [
                        'status' => false,
                        'message' => $firstItem['message'] ?? 'Failed to create shipment (Courier Error)',
                        'error' => $responseData
                    ];
                }
            }

            return [
                'status' => false,
                'message' => $responseData['message'] ?? 'Failed to create shipment (API Error)',
                'error' => $responseData
            ];
        } catch (\Exception $e) {
            Log::error('DTDC Shipment Error', [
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
     * Prepare payload for DTDC API based on provided structure
     * 
     * @param array $orderData
     * @param $credential
     * @return array
     */
    protected function preparePayload(array $orderData, $credential)
    {
        // Category/Commodity mapping
        $commodityId = "78";

        // Service type mapping
        $transportMode = strtolower($orderData['transport_mode'] ?? '');
        if ($transportMode === 'air' || $transportMode === 'express') {
            $serviceTypeId = "B2C PRIORITY"; // B2C Priority (Air/Express)
        } elseif ($transportMode === 'surface') {
            $serviceTypeId = "B2C SMART EXPRESS"; // B2C Smart Express
        } else {
            $serviceTypeId = "B2C SMART EXPRESS"; // B2C Smart Express (default)
        }

        // Current date formatted for DTDC
        $invoiceDate = !empty($orderData['invoice_date']) ? date('d M Y', strtotime($orderData['invoice_date'])) : date('d M Y');

        // ✅ COD / Prepaid logic
        $isCod = strtolower($orderData['payment_method'] ?? '') === 'cod';
        $codAmount          = $isCod ? (string)($orderData['cod_amount'] ?? '0') : '0';
        $codFavorOf         = ''; // always blank for cash mode
        $codCollectionMode  = $isCod ? 'cash' : '';

        $piecesDetail = [];
        if (isset($orderData['products']) && is_array($orderData['products'])) {
            foreach ($orderData['products'] as $product) {
                $piecesDetail[] = [
                    "description"    => $product['name'] ?? "Products",
                    "declared_value" => (string)($product['amount'] ?? "0"),
                    "weight"         => (string)(($orderData['weight'] ?? 0) / count($orderData['products'])),
                    "height"         => (string)($orderData['height'] ?? "0"),
                    "length"         => (string)($orderData['length'] ?? "0"),
                    "width"          => (string)($orderData['breadth'] ?? "0")
                ];
            }
        } else {
            $piecesDetail[] = [
                "description"    => $orderData['product_name'] ?? "Products",
                "declared_value" => (string)($orderData['total_amount'] ?? "0"),
                "weight"         => (string)($orderData['weight'] ?? "0"),
                "height"         => (string)($orderData['height'] ?? "0"),
                "length"         => (string)($orderData['length'] ?? "0"),
                "width"          => (string)($orderData['breadth'] ?? "0")
            ];
        }

        return [
            "consignments" => [
                [
                    "customer_code"             => "GL10700",
                    "reference_number"          => "",
                    "service_type_id"           => $serviceTypeId,
                    "eway_bill"                   => $orderData['eway_no'] ?? '',
                    "load_type"                 => "NON-DOCUMENT",
                    "description"               => $orderData['product_name'] ?? "Shipment",
                    "cod_amount"                => $codAmount,           // ✅ 0 if prepaid
                    "cod_favor_of"              => $codFavorOf,          // ✅ always blank for cash
                    "cod_collection_mode"       => $codCollectionMode,   // ✅ blank if prepaid
                    "num_pieces"                => (string)($orderData['product_qty'] ?? "1"),
                    "dimension_unit"            => "cm",
                    "length"                    => (string)($orderData['length'] ?? "0"),
                    "width"                     => (string)($orderData['breadth'] ?? "0"),
                    "height"                    => (string)($orderData['height'] ?? "0"),
                    "weight_unit"               => "kg",
                    "weight"                    => (string)($orderData['weight'] ?? "0"),
                    "declared_value"            => (string)($orderData['total_amount'] ?? "0"),
                    "invoice_number"            => $orderData['invoice_number'] ?? "INV-" . ($orderData['order_id'] ?? ""),
                    "invoice_date"              => $invoiceDate,
                    "customer_reference_number" => $orderData['order_id'] ?? "",
                    "commodity_id"              => $commodityId,
                    "consignment_type"          => $orderData['consignment_type'] ?? "Forward",

                    "origin_details" => [
                        "name"            => $orderData['pickup_contact_name'] ?? "",
                        "phone"           => $orderData['pickup_phone'] ?? "",
                        "alternate_phone" => "",
                        "address_line_1"  => substr($orderData['pickup_address'] ?? "", 0, 100),
                        "address_line_2"  => substr($orderData['pickup_address'] ?? "", 100, 100),
                        "pincode"         => trim($orderData['pickup_pin'] ?? ""),
                        "city"            => $orderData['pickup_city'] ?? "",
                        "state"           => $orderData['pickup_state'] ?? ""
                    ],

                    "destination_details" => [
                        "name"            => $orderData['customer_name'] ?? "",
                        "phone"           => $orderData['customer_phone'] ?? "",
                        "alternate_phone" => "",
                        "address_line_1"  => substr($orderData['customer_address'] ?? "", 0, 100),
                        "address_line_2"  => substr($orderData['customer_address'] ?? "", 100, 100),
                        "pincode"         => trim($orderData['customer_pincode'] ?? ""),
                        "city"            => $orderData['customer_city'] ?? "",
                        "state"           => $orderData['customer_state'] ?? ""
                    ],

                    "return_details" => [
                        "name"            => $orderData['return_contact_name'] ?? $orderData['pickup_contact_name'] ?? "",
                        "phone"           => $orderData['return_phone'] ?? $orderData['pickup_phone'] ?? "",
                        "alternate_phone" => "",
                        "address_line_1"  => substr($orderData['return_address'] ?? $orderData['pickup_address'] ?? "", 0, 100),
                        "address_line_2"  => substr($orderData['return_address'] ?? $orderData['pickup_address'] ?? "", 100, 100),
                        "pincode"         => trim($orderData['return_pin'] ?? $orderData['pickup_pin'] ?? ""),
                        "city"            => $orderData['return_city'] ?? $orderData['pickup_city'] ?? "",
                        "state"           => $orderData['return_state'] ?? $orderData['pickup_state'] ?? "",
                        "Country"         => "India",
                        "email"           => $orderData['vendor_email'] ?? ""
                    ],

                    "exceptional_return_details" => [
                        "name"            => $orderData['return_contact_name'] ?? $orderData['pickup_contact_name'] ?? "",
                        "phone"           => $orderData['return_phone'] ?? $orderData['pickup_phone'] ?? "",
                        "alternate_phone" => "",
                        "address_line_1"  => substr($orderData['return_address'] ?? $orderData['pickup_address'] ?? "", 0, 100),
                        "address_line_2"  => substr($orderData['return_address'] ?? $orderData['pickup_address'] ?? "", 100, 100),
                        "pincode"         => trim($orderData['return_pin'] ?? $orderData['pickup_pin'] ?? ""),
                        "city"            => $orderData['return_city'] ?? $orderData['pickup_city'] ?? "",
                        "state"           => $orderData['return_state'] ?? $orderData['pickup_state'] ?? "",
                        "Country"         => "India",
                        "email"           => $orderData['vendor_email'] ?? ""
                    ],

                    "pieces_detail" => $piecesDetail
                ]
            ]
        ];
    }
    /**
     * Cancel DTDC shipment via API
     * 
     * @param string $awbNumber
     * @param string|int $orderId
     * @return array
     */
    public function cancelShipment($awbNumber, $orderId)
    {
        try {
            $credential = CourierCredential::getByCourierName($this->courierName);
            if (!$credential || !$credential->status) {
                return [
                    'status' => false,
                    'message' => $credential ? 'this courier is not active' : 'DTDC credentials not found in database'
                ];
            }

            $token = $this->getValidToken();
            $apiUrl = $credential->api_url ?? 'https://dtdcapi.shipsy.io';
            $customerCode = $credential->username ?? 'GL10700';

            if (empty($awbNumber)) {
                return [
                    'status' => false,
                    'message' => 'DTDC: AWB number is required for cancellation.'
                ];
            }

            $payload = [
                "AWBNo" => [$awbNumber],
                "customerCode" => $customerCode
            ];

            Log::info('DTDC Cancel Shipment Payload', [
                'order_id' => $orderId,
                'awb' => $awbNumber,
                'payload' => $payload
            ]);

            $response = Http::withHeaders([
                'api-key' => $token,
                'Content-Type' => 'application/json',
            ])->withoutVerifying()
                ->post($apiUrl . '/api/customer/integration/consignment/cancel', $payload);

            Log::info('DTDC Cancel Shipment Response', [
                'order_id' => $orderId,
                'awb' => $awbNumber,
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            $responseData = $response->json();

            if ($response->successful()) {
                return [
                    'status' => true,
                    'message' => $responseData['message'] ?? 'DTDC Shipment cancelled successfully',
                    'data' => $responseData
                ];
            }

            return [
                'status' => false,
                'message' => $responseData['message'] ?? 'Failed to cancel DTDC shipment',
                'error' => $responseData
            ];
        } catch (\Exception $e) {
            Log::error('DTDC Cancel Shipment Error', [
                'order_id' => $orderId,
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
     * Placeholder for tracking logic
     */
    public function getTrackingStatus($awbNumber)
    {
        try {
        $credential = CourierCredential::getByCourierName($this->courierName);
        $token = $this->getValidToken();
        $apiUrl = $credential->api_url ?? 'https://dtdcapi.shipsy.io';

        // Build URL with query param
        $url = $apiUrl . '/api/customer/integration/consignment/track?reference_number=' . $awbNumber;

        Log::info('DTDC Tracking Payload', [
            'awb' => $awbNumber,
            'url' => $url
        ]);
        // dd($url);
        $response = Http::withHeaders([
                'api-key' => $token,
                'Content-Type' => 'application/json',
            ])
            ->withoutVerifying()
            ->get($url);

            // Log::info('DTDC Tracking Response', [
            //     'awb' => $awbNumber,
            //     'status' => $response->status(),
            //     'response' => $response->json()
            // ]);

            $responseData = $response->json();

            if ($response->successful() && !empty($responseData)) {

                $shipment = $responseData; // مستقیم assign (no data[0])

                // Get events
                $events = $shipment['events'] ?? [];

                $latestEvent = [];

                if (!empty($events)) {
                    usort($events, function ($a, $b) {
                        return ($b['event_time'] ?? 0) <=> ($a['event_time'] ?? 0);
                    });

                    $latestEvent = $events[0];
                }

                // Debug
                // dd($latestEvent);

                // Extract values
                $dtdcStatus = $latestEvent['type'] ?? $shipment['status'] ?? '';
                $eventType = $latestEvent['type'] ?? '';
                $customerUpdate = $latestEvent['customer_update'] ?? '';

                // Mapping
                $courierStatus = $this->mapDTDCStatusToCourierStatus($dtdcStatus, $eventType, $customerUpdate);

                // Log::info('DTDC Tracking Mapped', [
                //     'awb' => $awbNumber,
                //     'dtdc_status' => $dtdcStatus,
                //     'eventType' => $eventType,
                //     'customerUpdate' => $customerUpdate,
                //     'mapped_status' => $courierStatus
                // ]);

                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'dtdc_status' => $dtdcStatus,
                    'message' => $customerUpdate ?? 'Tracking updated',
                    'data' => $responseData
                ];
            }
            return [
                'status' => false,
                'message' => $responseData['message'] ?? 'Failed to track DTDC shipment',
                'error' => $responseData
            ];
        } catch (\Exception $e) {
            Log::error('DTDC Tracking Error', [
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
     * Map DTDC status strings to our internal courier_status codes
     * 
     * @param string $status
     * @param string $type
     * @param string $customerUpdate
     * @return int
     */
    protected function mapDTDCStatusToCourierStatus($status, $type = '', $customerUpdate = '')
    {
        $status = strtolower(trim($status));
        $type = strtolower(trim($type));
        $customerUpdate = strtolower(trim($customerUpdate));

        // ✅ Special Condition for RTO Delivered
        // if type is "attempted" and customer_update is "Undelivered", map to 13
        if ($type === 'attempted' && $customerUpdate === 'undelivered') {
            return 13; // RTO Delivered
        }

        $statusMap = [
            'softdata_upload'    => 1,  // Order Booked
            'pickup_awaited'      => 4,  // Picked Up / Awaited (Ready for pickup)
            'pickup_scheduled'    => 4,  // Picked Up
            'pickup_accepted'     => 4,  // Picked Up
            'pickup_completed'    => 4,  // Picked Up / Completed
            'booked_at_hub'       => 5,  // In Transit
            'intransittohub'      => 5,  // In Transit
            'reachedathub'        => 5,  // In Transit
            'accept'              => 7,  // Out for Delivery (Accepted by rider/branch)
            'delivered'           => 8,  // Delivered
            'attempted'           => 14, // NDR / Attempted
            'cancelled'           => 2,  // Cancelled
            'return_to_branch'    => 9,  // RTO In Transit
            'rtb_manifested'      => 10, // RTO Manifested
        ];

        return $statusMap[$status] ?? 0;
    }
}
