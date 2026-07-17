<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\services;
use DataTables;

class WarehouseController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = Warehouse::with('user');

            // Filter by user type - vendors see only their warehouses
            if (auth()->user()->type == 1) {
                $query->where('contact_name', auth()->user()->id);
            }

            // Apply date range filters
            if ($request->has('from_date') && !empty($request->from_date)) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('warehouses.warehouse_name', 'like', "%{$search}%")
                                ->orWhere('warehouses.address', 'like', "%{$search}%")
                                ->orWhere('warehouses.city', 'like', "%{$search}%")
                                ->orWhere('warehouses.state', 'like', "%{$search}%")
                                ->orWhere('warehouses.zip_code', 'like', "%{$search}%")
                                ->orWhere('warehouses.contact_number', 'like', "%{$search}%")
                                ->orWhereHas('user', function ($q2) use ($search) {
                                    $q2->where('client_code', 'like', "%{$search}%")
                                        ->orWhere('company', 'like', "%{$search}%")
                                        ->orWhere('name', 'like', "%{$search}%");
                                });
                        });
                    }

                    $columns = $request->input('columns');
                    if (is_array($columns)) {
                        foreach ($columns as $column) {
                            $searchValue = $column['search']['value'] ?? null;
                            if ($searchValue && $searchValue !== '') {
                                $colName = $column['name'] ?? null;
                                switch ($colName) {
                                    case 'client_code':
                                        $query->whereHas('user', function ($q) use ($searchValue) {
                                            $q->where('client_code', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'CompanyName':
                                        $query->where('CompanyName', 'like', "%{$searchValue}%");
                                        break;
                                    case 'warehouse_name':
                                        $query->where('warehouse_name', 'like', "%{$searchValue}%");
                                        break;
                                    case 'address':
                                        $query->where('address', 'like', "%{$searchValue}%");
                                        break;
                                    case 'contact':
                                        $query->where(function ($q) use ($searchValue) {
                                            $q->whereHas('user', function ($q2) use ($searchValue) {
                                                $q2->where('name', 'like', "%{$searchValue}%");
                                            })->orWhere('contact_number', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'location':
                                        $query->where(function ($q) use ($searchValue) {
                                            $q->where('city', 'like', "%{$searchValue}%")
                                                ->orWhere('state', 'like', "%{$searchValue}%")
                                                ->orWhere('country', 'like', "%{$searchValue}%")
                                                ->orWhere('zip_code', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'status':
                                        $statusMap = ['active' => 1, 'inactive' => 0];
                                        $searchLower = strtolower(trim($searchValue));
                                        $mappedValue = $statusMap[$searchLower] ?? null;
                                        if ($mappedValue !== null) {
                                            $query->where('status', $mappedValue);
                                        } else {
                                            // Fallback for partial status search or numeric values
                                            $query->where('status', 'like', "%{$searchValue}%");
                                        }
                                        break;
                                    case 'type':
                                        $query->where('type', 'like', "%{$searchValue}%");
                                        break;
                                }
                            }
                        }
                    }
                })
                ->addColumn('status', function ($row) {
                    return $row->status ?
                        '<span class="badge bg-success">Active</span>' :
                        '<span class="badge1 bg-warning">INACTIVE</span>';
                })
                ->addColumn('type', function ($row) {
                    return $row->type ? strtoupper($row->type) : '';
                })
                ->addColumn('is_default', function ($row) {
                    return $row->is_default ?
                        '<span class="badge bg-primary">Default</span>' :
                        '<span class="badge bg-light text-dark">No</span>';
                })
                ->addColumn('client_code', function ($row) {
                    return $row->user ? $row->user->client_code : '';
                })
                
                ->addColumn('contact', function ($row) {
                    $contact = '';
                    if ($row->user) {
                        $contact .= '<div>' . $row->user->name . '</div>';
                    }
                    if ($row->contact_number) {
                        $contact .= '<small class="text-muted">' . $row->contact_number . '</small>';
                    }
                    return $contact;
                })
                ->addColumn('location', function ($row) {
                    return '<div>' . $row->city . ', ' . $row->state . '</div>' .
                           '<small class="text-muted">' . $row->country . ' - ' . $row->zip_code . '</small>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="action-buttons d-flex gap-2">
                        <a href="' . route('admin.warehouses.edit', $row->id) . '" class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit-alt"></i>
                        </a>
                        <form action="' . route('admin.warehouses.destroy', $row->id) . '" method="POST" class="d-inline-block">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit" class="btn-action btn-delete" title="Delete" onclick="return confirm(\'Are you sure you want to delete this warehouse?\')">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                    </div>';
                })


                ->rawColumns(['status', 'is_default', 'contact', 'location', 'action'])
                ->make(true);
        }

        return view('admin.warehouses.index');
    }

    public function create()
    {
        return view('admin.warehouses.create');
    }

    public function store(WarehouseRequest $request)
    {
        $data = $request->validated();

        // Handle file upload
        if ($request->hasFile('label_logo')) {
            $file = $request->file('label_logo');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $data['label_logo'] = 'img/' . $filename;
        }

        // Handle label_settings JSON
        $data['label_settings'] = $request->input('label_settings', []);

        DB::beginTransaction();
        try {
            // If this warehouse is set as default, unset others
            if (isset($data['is_default']) && $data['is_default']) {
                Warehouse::where('is_default', true)->update(['is_default' => false]);
            }

            $warehouse = Warehouse::create($data);

             // Call logistics APIs (Ekart and Delhivery)
             $apiResults = $this->addLogisticsAddress($warehouse);
             
             $redirect = redirect()->route('admin.warehouses.index');

             if ($warehouse->type === 'B2B') {
                 $b2bSuccess = $apiResults['delhivery_b2b']['status'] ?? false;
                 $b2bMsg = $apiResults['delhivery_b2b']['message'] ?? 'Unknown error';

                 if (!$b2bSuccess) {
                     DB::rollBack();
                     if (isset($data['label_logo']) && file_exists(public_path($data['label_logo']))) {
                         unlink(public_path($data['label_logo']));
                     }
                     return redirect()->back()
                         ->withInput()
                         ->with('error', "Delhivery B2B registration failed: {$b2bMsg}");
                 }

                 DB::commit();
                 return $redirect->with('success', "Delhivery B2B: " . ($b2bMsg ?: "Warehouse registered successfully."));

             } else {
                 $ekartSuccess = $apiResults['ekart']['status'] ?? false;
                 $delhiverySuccess = $apiResults['delhivery']['status'] ?? false;

                 $ekartMsg = $apiResults['ekart']['message'] ?? 'Unknown error';
                 $delhiveryMsg = $apiResults['delhivery']['message'] ?? 'Unknown error';

                 // If BOTH fail, rollback the warehouse creation entirely
                 if (!$ekartSuccess && !$delhiverySuccess) {
                     DB::rollBack();
                     // Delete logo if created
                     if (isset($data['label_logo']) && file_exists(public_path($data['label_logo']))) {
                         unlink(public_path($data['label_logo']));
                     }
                     return redirect()->back()
                         ->withInput()
                         ->with('error', "Logistics registration failed on both providers:\n- Ekart: {$ekartMsg}\n- Delhivery B2C: {$delhiveryMsg}");
                 }

                 DB::commit();

                 // Prepare success and error alerts
                 $successMsgs = [];
                 $errorMsgs = [];

                 if ($ekartSuccess) {
                     $successMsgs[] = "Ekart: " . ($ekartMsg ?: "Warehouse registered successfully.");
                 } else {
                     $errorMsgs[] = "Ekart: " . ($ekartMsg ?: "Registration failed.");
                 }

                 if ($delhiverySuccess) {
                     $successMsgs[] = "Delhivery B2C: " . ($delhiveryMsg ?: "Warehouse registered successfully.");
                 } else {
                     $errorMsgs[] = "Delhivery B2C: " . ($delhiveryMsg ?: "Registration failed.");
                 }

                 if (!empty($successMsgs)) {
                     $redirect = $redirect->with('success', implode(' | ', $successMsgs));
                 }
                 if (!empty($errorMsgs)) {
                     $redirect = $redirect->with('error', implode(' | ', $errorMsgs));
                 }

                 return $redirect;
             }
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Warehouse Store Error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error creating warehouse: ' . $e->getMessage());
        }
    }

    public function edit($id)
    {
        $warehouse = Warehouse::findOrFail($id);
        return view('admin.warehouses.edit', compact('warehouse'));
    }

    public function update(WarehouseRequest $request, $id)
    {
        $warehouse = Warehouse::findOrFail($id);
        $data = $request->validated();

        // Handle file upload
        $oldLogo = $warehouse->label_logo;
        $newLogo = null;
        if ($request->hasFile('label_logo')) {
            $file = $request->file('label_logo');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $newLogo = 'img/' . $filename;
            $data['label_logo'] = $newLogo;
        }

        // Handle label_settings JSON
        $data['label_settings'] = $request->input('label_settings', []);

        DB::beginTransaction();
        try {
            // If this warehouse is set as default, unset others
            if (isset($data['is_default']) && $data['is_default'] && !$warehouse->is_default) {
                Warehouse::where('is_default', true)->update(['is_default' => false]);
            }

            $warehouse->update($data);

            // If success, delete old logo if new one was uploaded
            if ($newLogo && $oldLogo && file_exists(public_path($oldLogo))) {
                unlink(public_path($oldLogo));
            }

            DB::commit();
            return redirect()->route('admin.warehouses.index')
                ->with('success', 'Warehouse updated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            // Delete new logo if it was uploaded
            if ($newLogo && file_exists(public_path($newLogo))) {
                unlink(public_path($newLogo));
            }
            Log::error('Warehouse Update Error: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Error updating warehouse: ' . $e->getMessage());
        }
    }

    public function destroy($id)
    {
        $warehouse = Warehouse::findOrFail($id);

        // Delete logo file
        if ($warehouse->label_logo && file_exists(public_path($warehouse->label_logo))) {
            unlink(public_path($warehouse->label_logo));
        }

        $warehouse->delete();

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Warehouse deleted successfully.');
    }

    protected function addLogisticsAddress($warehouse)
    {
        try {
            $addressData = [
                'warehouse_name' => $warehouse->warehouse_name,
                'name' => $warehouse->warehouse_name,
                'address' => $warehouse->address,
                'city' => $warehouse->city,
                'state' => $warehouse->state,
                'pin_code' => $warehouse->zip_code,
                'phone' => $warehouse->contact_number,
                'phone_number' => $warehouse->contact_number,
                'contact_name' => $warehouse->user->name ?? $warehouse->contact_name,
                'contact_person' => $warehouse->user->name ?? $warehouse->contact_name,
            ];

            if ($warehouse->type === 'B2B') {
                // Delhivery B2B API call
                $delhiveryB2bResult = null;
                try {
                    $b2bService = new \App\Services\DelhiveryB2BShipmentService();
                    $delhiveryB2bResult = $b2bService->addaddress($addressData);
                } catch (\Exception $e) {
                    Log::error('Delhivery B2B Add Address Error: ' . $e->getMessage());
                    $delhiveryB2bResult = ['status' => false, 'message' => $e->getMessage()];
                }

                Log::info('Logistics B2B Add Address Response', [
                    'warehouse_id' => $warehouse->id,
                    'delhivery_b2b_result' => $delhiveryB2bResult
                ]);

                return [
                    'delhivery_b2b' => $delhiveryB2bResult
                ];
            } else {
                // 1. Ekart API call
                $ekartResult = null;
                try {
                    $ekartService = new \App\Services\EkartShipmentService();
                    $ekartService->setCourierName('ekart');
                    $ekartResult = $ekartService->addAddress($addressData);
                } catch (\Exception $e) {
                    Log::error('Ekart Add Address Error: ' . $e->getMessage());
                    $ekartResult = ['status' => false, 'message' => $e->getMessage()];
                }

                // 2. Delhivery B2C API call
                $delhiveryResult = null;
                try {
                    $delhiveryService = new \App\Services\DelhiveryShipmentService();
                    $delhiveryResult = $delhiveryService->addAddress($addressData);
                } catch (\Exception $e) {
                    Log::error('Delhivery Add Address Error: ' . $e->getMessage());
                    $delhiveryResult = ['status' => false, 'message' => $e->getMessage()];
                }

                Log::info('Logistics B2C Add Address Responses', [
                    'warehouse_id' => $warehouse->id,
                    'ekart_result' => $ekartResult,
                    'delhivery_result' => $delhiveryResult
                ]);

                return [
                    'ekart' => $ekartResult,
                    'delhivery' => $delhiveryResult
                ];
            }
        } catch (\Exception $e) {
            Log::error('Logistics Add Address General Error', [
                'warehouse_id' => $warehouse->id,
                'error' => $e->getMessage()
            ]);
            return [
                'ekart' => ['status' => false, 'message' => $e->getMessage()],
                'delhivery' => ['status' => false, 'message' => $e->getMessage()],
                'delhivery_b2b' => ['status' => false, 'message' => $e->getMessage()]
            ];
        }
    }
}
