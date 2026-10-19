<?php

namespace App\Services;

use App\Models\CourierCredential;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class Shadowfaxservice
{
    protected $courierName = 'shadowfax';
    protected $authToken;

    /**
     * Set courier name
     *
     * @param string $name
     * return void
     */
    public function setCourierName(string $name): void
    {
        $this->courierName = $name;
    }

    /**
     * Get the static bearer token from the database.
     *
     * @return string|null
     */
    public function getBearerToken(): ?string
    {
        $credential = CourierCredential::getByCourierName($this->courierName);

        if (!$credential) {
            Log::warning('Shadowfax: No credentials found in database for courier ' . $this->courierName);
            return null;
        }

        if (!$credential->status) {
            Log::warning('Shadowfax: Courier is inactive');
            return null;
        }

        // Return the static bearer token stored in the database
        $this->authToken = $credential->bearer_token;
        return $this->authToken;
    }

    /**
     * Create shipment via Shadowfax API
     *
     * @param array $orderData
     * @return array
     */
    public function createShipment(array $orderData): array
    {
        try {
            $token = $this->getBearerToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : 'https://dale.shadowfax.in';
            $url = rtrim($baseUrl, '/') . '/api/v3/clients/orders/';

            $payload = $this->preparePayload($orderData);
            // dd($payload);

            Log::info('Shadowfax Create Shipment Payload', [
                'order_id' => $orderData['order_id'] ?? null,
                'payload' => $payload
            ]);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Token ' . $token,
            ])->post($url, $payload);

            Log::info('Shadowfax Create Shipment Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                $resData = $response->json();

                // If response indicates a Failure despite 200 OK status
                $hasDirectFailure = isset($resData['message']) && strcasecmp($resData['message'], 'Failure') === 0;
                $hasNestedFailure = isset($resData['response']['message']) && strcasecmp($resData['response']['message'], 'Failure') === 0;

                if ($hasDirectFailure || $hasNestedFailure) {
                    $errorMessage = 'Failed to create shipment';
                    if ($hasDirectFailure) {
                        $errorMessage = $resData['errors'] ?? $resData['message'];
                    } elseif ($hasNestedFailure) {
                        $errorMessage = $resData['response']['errors'] ?? $resData['response']['message'];
                    }

                    if (is_array($errorMessage)) {
                        $errorMessage = implode(', ', $errorMessage);
                    }
                    return [
                        'status' => false,
                        'message' => $errorMessage,
                        'error' => $resData
                    ];
                }

                return [
                    'status' => true,
                    'data' => $resData,
                    'message' => 'Shipment created successfully'
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to create shipment',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Shadowfax Create Shipment Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Prepare payload for Shadowfax API
     *
     * @param array $orderData
     * @return array
     */
    protected function preparePayload(array $orderData): array
    {
        $productDetails = [];
        $products = $orderData['products'] ?? [];
        foreach ($products as $prod) {
            $productDetails[] = [
                'hsn_code' => $prod['hsn_code'] ?? '',
                'invoice_no' => 'INV-' . $orderData['order_id'],
                'sku_name' => $prod['name'] ?? '',
                'sku_id' => $prod['sku'] ?? $prod['name'] ?? '',
                'category' => $prod['category'] ?? 'General',
                'price' => (float)($prod['amount'] ?? 0),
                'seller_details' => [
                    'seller_name' => $orderData['vendor_name'] ?? '',
                    'seller_address' => $orderData['vendor_address'] ?? '',
                    'seller_state' => $orderData['vendor_state'] ?? '',
                    'gstin_number' => $orderData['vendor_gst_number'] ?? ''
                ],
                'taxes' => [
                    'cgst' => 0,
                    'sgst' => 0,
                    'igst' => 0,
                    'total_tax' => 0
                ],
                'additional_details' => [
                    'requires_extra_care' => 'False',
                    'type_extra_care' => 'None',
                    'quantity' => (int)($prod['qty'] ?? 1)
                ]
            ];
        }

        // If no products were passed, create a default one to avoid empty array
        if (empty($productDetails)) {
            $productDetails[] = [
                'hsn_code' => '',
                'invoice_no' => 'INV-' . $orderData['order_id'],
                'sku_name' => $orderData['product_name'] ?? 'Product',
                'sku_id' => $orderData['product_sku'] ?? 'SKU',
                'category' => 'General',
                'price' => (float)($orderData['total_amount'] ?? 0),
                'seller_details' => [
                    'seller_name' => $orderData['vendor_name'] ?? '',
                    'seller_address' => $orderData['vendor_address'] ?? '',
                    'seller_state' => $orderData['vendor_state'] ?? '',
                    'gstin_number' => $orderData['vendor_gst_number'] ?? ''
                ],
                'taxes' => [
                    'cgst' => 0,
                    'sgst' => 0,
                    'igst' => 0,
                    'total_tax' => 0
                ],
                'additional_details' => [
                    'requires_extra_care' => 'False',
                    'type_extra_care' => 'None',
                    'quantity' => (int)($orderData['product_qty'] ?? 1)
                ]
            ];
        }

        return [
            'order_type' => 'marketplace',
            'order_details' => [
                'client_order_id' => (string)$orderData['order_id'],
                'actual_weight' => (int)(($orderData['weight'] ?? 0.5) * 1000), // weight in grams
                'volumetric_weight' => (int)($orderData['volumetric_weight'] ?? 100),
                'product_value' => (float)($orderData['total_amount'] ?? 0),
                'payment_mode' => ($orderData['payment_method'] ?? 'Prepaid') == 'COD' ? 'COD' : 'Prepaid',
                'cod_amount' => ($orderData['payment_method'] ?? 'Prepaid') == 'COD' ? (string)($orderData['cod_amt'] ?? 0) : '0',
                'promised_delivery_date' => !empty($orderData['expected_tat']) 
                    ? $orderData['expected_tat']->format('Y-m-d\TH:i:s.000\Z') 
                    : date('Y-m-d\TH:i:s.000\Z', strtotime('+3 days')),
                'total_amount' => (float)($orderData['total_amount'] ?? 0),
                'eway_bill' => $orderData['eway_number'] ?? '',
                'gstin_number' => $orderData['vendor_gst_number'] ?? '',
                'order_service' => 'regular'
            ],
            'customer_details' => [
                'name' => $orderData['customer_name'] ?? '',
                'contact' => $orderData['customer_phone'] ?? '',
                'address_line_1' => $orderData['customer_address_1'] ?? '',
                'address_line_2' => $orderData['customer_address_2'] ?? '',
                'city' => $orderData['customer_city'] ?? '',
                'state' => $orderData['customer_state'] ?? '',
                'pincode' => (int)($orderData['customer_pincode'] ?? 0),
                'alternate_contact' => $orderData['customer_alternate_phone'] ?: ($orderData['customer_phone'] ?? ''),
                'latitude' => '',
                'longitude' => '',
                'location_type' => 'residential'
            ],
            'pickup_details' => [
                'name' => $orderData['pickup_warehouse_name'] ?? '',
                'contact' => $orderData['pickup_phone'] ?? '',
                'address_line_1' => $orderData['pickup_address'] ?? '',
                'address_line_2' => '',
                'city' => $orderData['pickup_city'] ?? '',
                'state' => $orderData['pickup_state'] ?? '',
                'pincode' => (int)($orderData['pickup_pin'] ?? 0),
                'latitude' => '',
                'longitude' => '',
                'unique_code' => $orderData['pickup_warehouse_name'] ?? 'warehousecode01'
            ],
            'rto_details' => [
                'name' => $orderData['return_contact_name'] ?: ($orderData['vendor_name'] ?? ''),
                'contact' => $orderData['return_phone'] ?: ($orderData['vendor_phone'] ?? ''),
                'address_line_1' => $orderData['return_address'] ?: ($orderData['vendor_address'] ?? ''),
                'address_line_2' => '',
                'city' => $orderData['return_city'] ?: ($orderData['vendor_city'] ?? ''),
                'state' => $orderData['return_state'] ?: ($orderData['vendor_state'] ?? ''),
                'pincode' => (int)($orderData['return_pin'] ?: ($orderData['vendor_zip_code'] ?? 0)),
                'unique_code' => $orderData['pickup_warehouse_name'] ?? 'testwarehouse01'
            ],
            'product_details' => $productDetails
        ];
    }

    /**
     * Cancel shipment via Shadowfax API
     *
     * @param string $awbNumber
     * @return array
     */
    public function cancelShipment(string $awbNumber): array
    {
        try {
            $token = $this->getBearerToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : 'https://dale.shadowfax.in';
            $url = rtrim($baseUrl, '/') . '/api/v3/clients/orders/cancel/';

            $payload = [
                'request_id' => $awbNumber,
                'cancel_remarks' => 'Request cancelled by customer'
            ];

            Log::info('Shadowfax Cancel Shipment Request', [
                'awb_number' => $awbNumber,
                'url' => $url,
                'payload' => $payload
            ]);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Authorization' => 'Token ' . $token,
            ])->post($url, $payload);

            Log::info('Shadowfax Cancel Shipment Response', [
                'status' => $response->status(),
                'response' => $response->json()
            ]);

            if ($response->successful()) {
                $resData = $response->json();
                if (isset($resData['responseCode']) && $resData['responseCode'] == 200) {
                    return [
                        'status' => true,
                        'message' => $resData['responseMsg'] ?? 'Request is cancelled successfully'
                    ];
                }

                return [
                    'status' => false,
                    'message' => $resData['responseMsg'] ?? 'Failed to cancel shipment',
                    'error' => $resData
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['responseMsg'] ?? 'Failed to cancel shipment',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Shadowfax Cancel Shipment Error', [
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Get tracking status from Shadowfax API
     *
     * @param string $awbNumber
     * @return array
     */
    public function getTrackingStatus(string $awbNumber): array
    {
        try {
            if (!$awbNumber) {
                return [
                    'status' => false,
                    'message' => 'AWB number is required.'
                ];
            }

            $token = $this->getBearerToken();
            if (!$token) {
                return [
                    'status' => false,
                    'message' => 'Failed to obtain a valid access token.'
                ];
            }

            $credential = CourierCredential::getByCourierName($this->courierName);
            $baseUrl = ($credential && $credential->api_url) ? $credential->api_url : 'https://dale.shadowfax.in';
            $url = rtrim($baseUrl, '/') . '/api/v4/clients/orders/' . $awbNumber . '/track/';

            // Log::info('Shadowfax Tracking Request', [
            //     'awb_number' => $awbNumber,
            //     'url' => $url
            // ]);

            $response = Http::withHeaders([
                'Authorization' => 'Token ' . $token,
                'Accept' => 'application/json',
            ])->get($url);

            // Log::info('Shadowfax Tracking Response', [
            //     'awb_number' => $awbNumber,
            //     'status' => $response->status(),
            //     'response' => $response->json()
            // ]);

             if ($response->successful()) {
                $resData = $response->json();
                
                $trackingDetails = $resData['tracking_details'] ?? [];
                
                if (!empty($trackingDetails)) {
                    $latestEvent = end($trackingDetails);
                    $statusId = $latestEvent['status_id'] ?? null;
                    $statusDisplay = $latestEvent['status'] ?? $statusId ?? 'Status Updated';
                } else {
                    $statusId = $resData['status'] ?? $resData['status_code'] ?? null;
                    $statusDisplay = $resData['status_display'] ?? $statusId ?? 'Status Updated';
                }

                $courierStatus = $this->mapShadowfaxStatusToCourierStatus($statusId);
                if ($courierStatus === 0 && !empty($resData)) {
                    $courierStatus = 1; // Order Booked / Ready to Ship
                }

                return [
                    'status' => true,
                    'courier_status' => $courierStatus,
                    'message' => $statusDisplay ?: 'Order Booked',
                    'data' => $resData
                ];
            }

            return [
                'status' => false,
                'message' => $response->json()['message'] ?? 'Failed to retrieve tracking status',
                'error' => $response->json()
            ];

        } catch (\Exception $e) {
            Log::error('Shadowfax Tracking Error', [
                'awb_number' => $awbNumber,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Exception: ' . $e->getMessage()
            ];
        }
    }

    /**
     * Map Shadowfax status_id to local courier status
     *
     * @param string|null $statusId
     * @return int
     */
    protected function mapShadowfaxStatusToCourierStatus(?string $statusId): int
    {
        if (empty($statusId)) {
            return 0;
        }

        $statusId = strtolower(trim($statusId));

        $statusMap = [
            // Pending Pickup / Booked
            'new' => 1,
            'assigned_for_seller_pickup' => 3,
            'ofp' => 3,
            
            // Cancelled
            'cancelled' => 2,
            'cancel' => 2,
            'pickup_cancelled' => 2,
            'cancelled_by_customer' => 2,
            'cancelled_by_seller' => 2,

            // Picked up
            'picked' => 4,
            'picked_up' => 4,
            'pickup_done' => 4,

            // In Transit
            'recd_at_fwd_hub' => 5,
            'item_manifested' => 5,
            'bag_in_transit' => 5,
            'bag_received' => 5,
            'bag_received_at_via' => 5,
            'recd_at_fwd_dc' => 5,
            'assigned_for_delivery' => 5,
            'pincode_updated' => 5,
            'item_misrouted' => 5,
            'in_transit' => 5,
            'transit' => 5,
            'departed' => 5,
            'arrived' => 5,

            // Out For Delivery
            'ofd' => 7,
            'out_for_delivery' => 7,

            // Delivered
            'delivered' => 8,
            'delivered_to_customer' => 8,

            // RTO / RTO Initiated
            'rts' => 9,
            'return_to_seller_initiated' => 9,
            'rto' => 9,
            'rto_initiated' => 9,

            // RTO In Transit
            'recd_at_rev_hub' => 10,
            'in_transit_return' => 10,
            'recd_at_dc_rts' => 10,
            'rts_ofd' => 10,
            'rts_in_process' => 10,
            'rto_in_transit' => 10,
            'rto_transit' => 10,

            // RTO Delivered
            'rts_d' => 13,
            'rts_delivered' => 13,
            'returned_to_seller' => 13,
            'rto_delivered' => 13,

            // Action Required / NDR / Undelivered / Delay / On Hold
            'rts_nd' => 14,
            'undelivered' => 14,
            'delivery_attempted' => 14,
            'action_required' => 14,
            'ndr' => 14,
            'cid' => 14,
            'seller_initiated_delay' => 14,
            'seller_not_contactable' => 14,
            'nc' => 14,
            'pickup_not_attempted' => 14,
            'na' => 14,
            'on_hold' => 14,
            'pickup_on_hold' => 14,
            'reopen_ndr' => 14,

            // Lost
            'lost' => 15,
        ];

        return $statusMap[$statusId] ?? 0;
    }
}
