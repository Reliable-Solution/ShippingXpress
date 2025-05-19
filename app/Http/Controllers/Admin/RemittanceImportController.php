<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Remittance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;

class RemittanceImportController extends Controller
{
    public function show()
    {
        return view('admin.shipments.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt'
        ]);

        $csv = Reader::createFromPath($request->file('file')->getPathname());
        $csv->setHeaderOffset(0);

        $records = $csv->getRecords();
        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($records as $offset => $record) {
            try {
                // Prepare data for validation
                $data = [
                    'shipment_id' => $record['Shipment ID'] ?? '',
                    'shipment_date' => isset($record['Shipment Date']) && !empty($record['Shipment Date'])
                        ? date('Y-m-d', strtotime($record['Shipment Date']))
                        : '',
                    'order_id' => $record['Order ID'] ?? '',
                    'order_no' => $record['Order No'] ?? '',
                    'carrier_name' => $record['Carrier Name'] ?? '',
                    'awb' => $record['AWB'] ?? '',
                    'collectable_amount' => $record['Collectable Amount'] ?? 0,
                    'order_amount' => $record['Order Amount'] ?? 0,
                    'delivery_date' => isset($record['Delivery Date']) && !empty($record['Delivery Date'])
                        ? date('Y-m-d', strtotime($record['Delivery Date']))
                        : null,
                    'rto_amount' => $record['RTO amount'] ?? 0,
                    'date' => now()->format('Y-m-d'),
                    'status' => 'pending'
                ];

                // Validate the data
                $validator = Validator::make($data, Remittance::rules());

                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $offset + 2,
                        'errors' => $validator->errors()->all()
                    ];
                    $errorCount++;
                    continue;
                }

                // Check for duplicate AWB on the same date
                $existingShipment = Remittance::where('awb', $data['awb'])
                    ->where('date', $data['date'])
                    ->first();

                if ($existingShipment) {
                    $errors[] = [
                        'row' => $offset + 2,
                        'errors' => ['Duplicate AWB number found for the same date']
                    ];
                    $errorCount++;
                    continue;
                }

                // Create the shipment
                Remittance::create($data);
                $successCount++;

            } catch (\Exception $e) {
                $errors[] = [
                    'row' => $offset + 2,
                    'errors' => [$e->getMessage()]
                ];
                $errorCount++;
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Import completed. Successfully imported: $successCount records. Failed: $errorCount records.",
            'errors' => $errors
        ]);
    }
} 