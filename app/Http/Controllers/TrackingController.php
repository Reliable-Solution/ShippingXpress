<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\TrackingHistory;
use App\Models\User;
use App\Models\Passbook;
use App\Models\RateCart;
use App\Models\VendorRateCartAssignment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class TrackingController extends Controller
{
    public function getTrackingStatus(Request $request)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id'
        ]);

        $courier = Courier::findOrFail($request->courier_id);

        if (!$courier->awb_number) {
            return response()->json([
                'status' => false,
                'message' => 'AWB number not found'
            ], 400);
        }

        // If order is cancelled (status = 2), do not call courier tracking API; return current cancelled status directly
        if ((int)$courier->courier_status === 2) {
            return response()->json([
                'status' => true,
                'courier_status' => 2,
                'message' => 'Order is Cancelled',
                'tracking_data' => null
            ]);
        }

        $trackingResult = $this->fetchTrackingFromAPI($courier);

        return response()->json($trackingResult);
    }

    public function getTrackingHistory(Request $request)
    {
        $request->validate([
            'courier_id' => 'required|exists:couriers,id'
        ]);

        $history = TrackingHistory::where('courier_id', $request->courier_id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json([
            'status' => true,
            'data' => $history
        ]);
    }

    protected function fetchTrackingFromAPI($courier)
    {
        $courierCompany = strtolower($courier->courier_company);
        $awbNumber = $courier->awb_number;

        $trackingResult = null;

        try {
            switch ($courierCompany) {
                case 'ekart':
                    // dd('here');
                    $service = new \App\Services\EkartShipmentService();
                    $service->setCourierName('ekart');
                    $trackingResult = $service->getTrackingStatus($awbNumber);
                    break;

                case 'xpressbees':
                    $service = new \App\Services\XpressbeeShipmentService();
                    $service->setCourierName('xpressbees');
                    $trackingResult = $service->getTrackingStatus($awbNumber);
                    break;

                case 'delhivery':
                    if ($courier->courier_category === 'B2B') {
                        $service = new \App\Services\DelhiveryB2BShipmentService();
                        $trackingResult = $service->getTrackingStatus($courier->lrnum ?? $awbNumber);
                    } else {
                        $service = new \App\Services\DelhiveryShipmentService();
                        $trackingResult = $service->getTrackingStatus($awbNumber);
                    }
                    break;

                case 'dtdc':
                    $service = new \App\Services\DTDCShipmentService();
                    $trackingResult = $service->getTrackingStatus($awbNumber);
                    break;

                case 'amazon':
                    $service = new \App\Services\Amazonservice();
                    $trackingResult = $service->getTrackingStatus($awbNumber);
                    break;

                case 'shadowfax':
                    $service = new \App\Services\Shadowfaxservice();
                    $trackingResult = $service->getTrackingStatus($awbNumber);
                    break;

                default:
                    return [
                        'status' => false,
                        'message' => 'Unknown courier company'
                    ];
            }

            if (!$trackingResult['status']) {
                return $trackingResult;
            }

            $newStatus = $trackingResult['courier_status'] ?? $courier->courier_status;
            // dd($newStatus);

            // Update if status changed
            if ($newStatus != $courier->courier_status) {
                $oldStatus = $courier->courier_status;
                // dd($oldStatus , $newStatus);

                TrackingHistory::create([
                    'courier_id' => $courier->id,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus,
                    'status_message' => $trackingResult['message'],
                    'tracking_data' => json_encode($trackingResult['data'] ?? [])
                ]);
                // dd($trackingResult);
                $updateData = [
                    'courier_status' => $newStatus,
                    'courier_status_date' => now()
                ];

                // If status becomes 14 and NDR not requested yet
                if ($newStatus == 14 && $oldStatus != 14) {
                    $updateData['ndr_status'] = 1;

                    Log::info('NDR Reopened for Shipment', [
                        'courier_id' => $courier->id,
                        'awb' => $awbNumber
                    ]);
                }

                // RTO Wallet Logic (Status 9, 10)
                if (in_array($newStatus, [9, 10]) && !in_array($oldStatus, [9, 10])) {
                    $vendorId = $courier->vendor_id;
                    $companyName = $courier->courier_company;

                    // Map company name as per VendorRateHelper logic
                    $searchCompany = strtolower($companyName);
                    if (str_contains($searchCompany, 'ekart')) $searchCompany = 'Ekart Logistics';
                    if (str_contains($searchCompany, 'xpressbees')) $searchCompany = 'Xpressbees';
                    if (str_contains($searchCompany, 'delhivery b2b')) $searchCompany = 'Delhivery B2B';
                    else if (str_contains($searchCompany, 'delhivery air')) $searchCompany = 'Delhivery Air';
                    else if (str_contains($searchCompany, 'delhivery')) $searchCompany = 'Delhivery Surface';
                    if (str_contains($searchCompany, 'dtdc air')) $searchCompany = 'DTDC AIR';
                    else if (str_contains($searchCompany, 'dtdc')) $searchCompany = 'DTDC Surface';

                    // Get the vendor's assigned rate cart or fallback to default
                    $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
                    $rateCart = null;
                    if ($assignment && !$assignment->is_custom) {
                        $rateCart = RateCart::find($assignment->rate_cart_id);
                    } else {
                        $rateCart = RateCart::where('status', 1)->first();
                    }

                    if ($rateCart) {
                        $rateItem = $rateCart->items()
                            ->where('company_name', 'LIKE', "%$searchCompany%")
                            ->first();

                        if ($rateItem) {
                            $vendor = User::find($vendorId);
                            if ($vendor) {
                                $paymentMethod = strtoupper($courier->payment_method);
                                $codDisabled = $rateItem->cod_disabled;
                                $rtoDisabled = $rateItem->rto_disabled;
                                $shippingAmount = floatval($courier->shipping_charges);
                                $codAmount = floatval($courier->cod_charges);

                                // 1. Handle COD Refund (If COD and disabled=1)
                                if ($paymentMethod === 'COD' && $codDisabled == 1 && $codAmount > 0) {
                                    $vendor->wallet_balance += $codAmount;
                                    $vendor->save();

                                    Passbook::create([
                                        'user_id' => $vendor->id,
                                        'description' => "RTO COD Refund (Order ID: {$courier->order_id})",
                                        'credit' => $codAmount,
                                        'debit' => 0,
                                        'balance' => $vendor->wallet_balance,
                                        'courier_id' => $courier->id,
                                    ]);

                                    Log::info('RTO COD Refund processed during tracking', [
                                        'order_id' => $courier->id,
                                        'amount' => $codAmount
                                    ]);
                                }

                                // 2. Handle RTO Deduction (If rto_disabled=1)
                                if ($rtoDisabled == 1 && $shippingAmount > 0) {
                                    $vendor->wallet_balance -= $shippingAmount;
                                    $vendor->save();

                                    Passbook::create([
                                        'user_id' => $vendor->id,
                                        'description' => "RTO Charge (Order ID: {$courier->order_id})",
                                        'credit' => 0,
                                        'debit' => $shippingAmount,
                                        'balance' => $vendor->wallet_balance,
                                        'courier_id' => $courier->id,
                                    ]);

                                    Log::info('RTO Charge processed during tracking', [
                                        'order_id' => $courier->id,
                                        'amount' => $shippingAmount
                                    ]);
                                }
                            }
                        }
                    }
                }

                $courier->update($updateData);

                Log::info('Courier status updated via manual tracking', [
                    'courier_id' => $courier->id,
                    'awb' => $awbNumber,
                    'old_status' => $oldStatus,
                    'new_status' => $newStatus
                ]);
            }

            return [
                'status' => true,
                'courier_status' => $newStatus,
                'message' => $trackingResult['message'],
                'data' => $trackingResult['data'] ?? []
            ];
        } catch (\Exception $e) {
            Log::error('Manual tracking error', [
                'courier_id' => $courier->id,
                'error' => $e->getMessage()
            ]);

            return [
                'status' => false,
                'message' => 'Error fetching tracking: ' . $e->getMessage()
            ];
        }
    }
    public function trackOrder()
    {
        return view('admin.orders.track_courier_new');
    }

    public function trackOrderAjax(Request $request)
    {
        $awbNumber = $request->awb_number;
        if (!$awbNumber) {
            return response()->json(['status' => false, 'message' => 'Please provide an AWB number.']);
        }

        $courier = Courier::where('awb_number', $awbNumber)
            ->orWhere('vendor_order_no', $awbNumber)
            ->first();

        if (!$courier) {
            return response()->json(['status' => false, 'message' => 'No record found for this AWB number.']);
        }

        $histories = TrackingHistory::where('courier_id', $courier->id)
            ->orderBy('created_at', 'desc')
            ->get();

        $html = view('admin.orders.tracking_timeline', [
            'histories' => $histories,
            'courier' => $courier,
            'controller' => $this
        ])->render();

        return response()->json([
            'status' => true,
            'data' => [
                'trackingDetail' => $html
            ]
        ]);
    }

    public function getStatusName($code)
    {
        $statuses = [
            0 => 'New Order',
            1 => 'Ready to Ship',
            2 => 'Cancelled',
            3 => 'Pickup Scheduled',
            4 => 'Pickup Done',
            5 => 'In Transit',
            6 => 'Reached Destination',
            7 => 'Out for Delivery',
            8 => 'Delivered',
            9 => 'RTO Initiated',
            10 => 'RTO In Transit',
            11 => 'RTO Reached Origin',
            12 => 'RTO Out for Delivery',
            13 => 'RTO Delivered',
            14 => 'NDR',
            15 => 'Lost'
        ];

        return $statuses[$code] ?? 'Unknown Status (' . $code . ')';
    }
}
