<?php

namespace App\Http\Controllers;

use App\Models\Courier;
use App\Models\TrackingHistory;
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
                    $service = new \App\Services\DelhiveryShipmentService();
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
}
