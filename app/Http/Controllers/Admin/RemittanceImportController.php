<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Remittance;
use App\Models\Courier;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use League\Csv\Reader;
use PhpOffice\PhpSpreadsheet\IOFactory;

class RemittanceImportController extends Controller
{
    public function show()
    {
        return view('admin.shipments.import');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt,xlsx,xls'
        ]);

        $file = $request->file('file');
        $extension = $file->getClientOriginalExtension();
        
        if (in_array($extension, ['xlsx', 'xls'])) {
            $spreadsheet = IOFactory::load($file->getPathname());
            $worksheet = $spreadsheet->getActiveSheet();
            $records = [];
            foreach ($worksheet->getRowIterator(2) as $row) {
                $cellIterator = $row->getCellIterator();
                $cellIterator->setIterateOnlyExistingCells(false);
                $data = [];
                foreach ($cellIterator as $cell) {
                    $value = $cell->getValue();
                    // Format numeric values as strings
                    if (is_numeric($value)) {
                        // Use number_format to prevent scientific notation
                        $value = number_format($value, 0, '.', '');
                    }
                    $data[] = $value;
                }
                if (!empty(array_filter($data))) {
                    $records[] = [
                        'Order No' => $data[0] ?? '',
                        'AWB' => $data[1] ?? '',
                        'Collectable Amount' => $data[2] ?? '',
                        'Shipping Charge' => $data[3] ?? ''
                    ];
                }
            }
        } else {
            $csv = Reader::createFromPath($file->getPathname());
            $csv->setHeaderOffset(0);
            $records = $csv->getRecords();
        }

        $successCount = 0;
        $errorCount = 0;
        $errors = [];

        foreach ($records as $offset => $record) {
            try {
                // Prepare data for validation
                $data = [
                    'order_no' => $record['Order No'] ?? '',
                    'awb' => $record['AWB'] ?? '',
                    'collectable_amount' => $record['Collectable Amount'] ?? 0,
                    'shipping_charge' => $record['Shipping Charge'] ?? 0,
                    'date' => now()->format('Y-m-d'),
                    'status' => 'pending'
                ];

                // Validate the data
                $validator = Validator::make($data, [
                    'order_no' => 'required',
                    'awb' => 'required',
                    'collectable_amount' => 'required|numeric|min:0',
                    'shipping_charge' => 'nullable|numeric|min:0'
                ]);

                if ($validator->fails()) {
                    $errors[] = [
                        'row' => $offset + 2,
                        'errors' => $validator->errors()->all()
                    ];
                    $errorCount++;
                    continue;
                }

                // Check courier status
                $courier = Courier::where('awb_number', $data['awb'])->first();

                $shippingChargeInput = $record['Shipping Charge'] ?? null;
                $shippingCharge = (is_numeric($shippingChargeInput) && $shippingChargeInput > 0)
                    ? $shippingChargeInput
                    : $courier->shipping_charges;
                
                $data['shipping_charge'] = $shippingCharge;
                
                if (!$courier) {
                    $errors[] = [
                        'row' => $offset + 2,
                        'errors' => ['AWB number not found in couriers table']
                    ];
                    $errorCount++;
                    continue;
                }

                // If courier status is 8, check for duplicate
                if ($courier->courier_status == 8 || $courier->courier_status == 9 || $courier->courier_status == 10 || $courier->courier_status == 11
                || $courier->courier_status == 12 || $courier->courier_status == 13) {
                    $existingRemittance = Remittance::where('awb', $data['awb'])->first();
                    if ($existingRemittance) {
                        $errors[] = [
                            'row' => $offset + 2,
                            'errors' => ['Duplicate entry not allowed for delivered/RTO shipments']
                        ];
                        $errorCount++;
                        continue;
                    }
                }

                // Create the remittance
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