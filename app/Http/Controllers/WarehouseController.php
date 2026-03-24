<?php

namespace App\Http\Controllers;

use App\Http\Requests\WarehouseRequest;
use App\Models\Warehouse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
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

                ->addColumn('status', function ($row) {
                    return $row->status ?
                        '<span class="badge bg-success">Active</span>' :
                        '<span class="badge1 bg-warning">INACTIVE</span>';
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

                    return '
                        <form action="' . route('admin.warehouses.destroy', $row->id) . '"
                            method="POST"
                            style="display:inline-block;">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit"
                                    class="btn-action btn-delete" title="Delete"
                                    onclick="return confirm(\'Are you sure you want to delete this warehouse?\')">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                    ';
                })
                        // <a href="' . route('admin.warehouses.edit', $row->id) . '"
                        // class="btn-action btn-edit" title="Edit">
                        //     <i class="bx bx-edit-alt "></i>
                        // </a>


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

        // If this warehouse is set as default, unset others
        if ($data['is_default']) {
            Warehouse::where('is_default', true)->update(['is_default' => false]);
        }

        $warehouse = Warehouse::create($data);

        // Call logistics API based on selected logistics partner
        if (!empty($warehouse->logisticsName)) {
            $this->addLogisticsAddress($warehouse);
        }

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Warehouse created successfully.');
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
        if ($request->hasFile('label_logo')) {
            // Delete old logo
            if ($warehouse->label_logo && file_exists(public_path($warehouse->label_logo))) {
                unlink(public_path($warehouse->label_logo));
            }
            $file = $request->file('label_logo');
            $filename = $file->getClientOriginalName();
            $file->move(public_path('img'), $filename);
            $data['label_logo'] = 'img/' . $filename;
        }

        // Handle label_settings JSON
        $data['label_settings'] = $request->input('label_settings', []);

        // If this warehouse is set as default, unset others
        if ($data['is_default'] && !$warehouse->is_default) {
            Warehouse::where('is_default', true)->update(['is_default' => false]);
        }

        $warehouse->update($data);
        // dd($warehouse->logisticsName);
        // Call logistics API if logistics partner is selected
        if (!empty($warehouse->logisticsName)) {
            $this->addLogisticsAddress($warehouse);
        }

        return redirect()->route('admin.warehouses.index')
            ->with('success', 'Warehouse updated successfully.');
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
            $logisticsName = strtolower($warehouse->logisticsName);
            $addressData = [
                'warehouse_name' => $warehouse->warehouse_name,
                'address' => $warehouse->address,
                'city' => $warehouse->city,
                'state' => $warehouse->state,
                'pin_code' => $warehouse->zip_code,
                'phone' => $warehouse->contact_number,
                'contact_name' => $warehouse->user->name ?? $warehouse->contact_name,
            ];

            $result = null;
            // dd($logisticsName);
            switch ($logisticsName) {
                case 'ekart':
                    $service = new \App\Services\EkartShipmentService();
                    $service->setCourierName('ekart');
                    $result = $service->addAddress($addressData);
                    break;

                case 'xpressbees':
                    $service = new \App\Services\XpressbeeShipmentService();
                    $service->setCourierName('xpressbees');
                    if (method_exists($service, 'addAddress')) {
                        $result = $service->addAddress($addressData);
                    }
                    break;

                case 'delhivery':
                    $service = new \App\Services\DelhiveryShipmentService();
                    $result = $service->addAddress($addressData);
                    break;

                case 'dtdc':
                    // DTDC implementation when available
                    Log::info('DTDC: Address API not implemented yet');
                    $result = ['status' => true, 'message' => 'DTDC address API not implemented'];
                    break;

                default:
                    Log::warning('Unknown logistics partner: ' . $logisticsName);
                    return ['status' => false, 'message' => 'Unknown logistics partner'];
            }

            Log::info('Logistics Add Address Response', [
                'logistics' => $logisticsName,
                'warehouse_id' => $warehouse->id,
                'result' => $result
            ]);

            return $result;
        } catch (\Exception $e) {
            Log::error('Logistics Add Address Error', [
                'logistics' => $warehouse->logisticsName,
                'warehouse_id' => $warehouse->id,
                'error' => $e->getMessage()
            ]);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }
}
