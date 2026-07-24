<?php

namespace App\Http\Controllers;

use App\Http\Requests\PickUpRequestRequest;
use App\Models\Warehouse;
use App\Models\PickUpRequest;
use App\Models\User;
use Illuminate\Http\Request;
use DataTables;

class PickUpRequestController extends Controller
{
    public function index(Request $request)
    {
        if ($request->ajax()) {
            $query = PickUpRequest::with('user')->latest();
            // Filter by user type - vendors see only their pickup requests
            if (auth()->user()->type == 1) {
                $query->where('user_id', auth()->user()->id);
            }

            // Get date field selection (default to created_at)
            $dateField = $request->get('date_field', 'created_at');

            // Apply date range filters based on selected field
            if ($request->has('from_date') && !empty($request->from_date)) {
                if ($dateField === 'pickup_date') {
                    $query->whereDate('pickup_date', '>=', $request->from_date);
                } else {
                    $query->whereDate('created_at', '>=', $request->from_date);
                }
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                if ($dateField === 'pickup_date') {
                    $query->whereDate('pickup_date', '<=', $request->to_date);
                } else {
                    $query->whereDate('created_at', '<=', $request->to_date);
                }
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('pickup_requests.warehouse_location', 'like', "%{$search}%")
                                ->orWhere('pickup_requests.expected_package', 'like', "%{$search}%")
                                ->orWhere('pickup_requests.pickup_date', 'like', "%{$search}%")
                                ->orWhere('pickup_requests.shipping_company', 'like', "%{$search}%")
                                ->orWhere('pickup_requests.type', 'like', "%{$search}%")
                                ->orWhereHas('user', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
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
                                    case 'user_name':
                                        $query->whereHas('user', function ($q) use ($searchValue) {
                                            $q->where('name', 'like', "%{$searchValue}%");
                                        });
                                        break;
                                    case 'shipping_company':
                                        $query->where('shipping_company', 'like', "%{$searchValue}%");
                                        break;
                                    case 'warehouse_location':
                                        $query->where('warehouse_location', 'like', "%{$searchValue}%");
                                        break;
                                    case 'expected_package':
                                        $query->where('expected_package', 'like', "%{$searchValue}%");
                                        break;
                                    case 'type':
                                        $query->where('type', 'like', "%{$searchValue}%");
                                        break;
                                    case 'status':
                                        $statusMap = ['open' => 'open', 'closed' => 'closed'];
                                        $searchLower = strtolower(trim($searchValue));
                                        $mappedValue = $statusMap[$searchLower] ?? null;
                                        if ($mappedValue !== null) {
                                            $query->where('status', $mappedValue);
                                        } else {
                                            $query->where('status', 'like', "%{$searchValue}%");
                                        }
                                        break;
                                    case 'pickup_date':
                                        $query->whereDate('pickup_date', $searchValue);
                                        break;
                                }
                            }
                        }
                    }
                })
                ->addColumn('user_name', function ($row) {
                    return $row->user ? $row->user->name : '-';
                })
                ->addColumn('pickup_datetime', function ($row) {
                    return '<div>' . date('d M Y', strtotime($row->pickup_date)) . '</div>' .
                           '<small class="text-muted">' . date('h:i A', strtotime($row->pickup_time)) . '</small>';
                })
                ->addColumn('status', function ($row) {
                    return $row->status == 'open' ?
                        '<span class="badge1 bg-warning">Open</span>' :
                        '<span class="badge bg-success">Closed</span>';
                })
                ->addColumn('action', function ($row) {
                    return '<div class="action-buttons d-flex gap-2">
                        <a href="' . route('admin.pickup-requests.edit', $row->id) . '"
                            class="btn-action btn-edit" title="Edit">
                            <i class="bx bx-edit-alt"></i>
                        </a>
                        <form action="' . route('admin.pickup-requests.destroy', $row->id) . '"
                            method="POST"
                            class="d-inline-block">
                            ' . csrf_field() . '
                            ' . method_field('DELETE') . '
                            <button type="submit"
                                    class="btn-action btn-delete" title="Delete"
                                    onclick="return confirm(\'Are you sure you want to delete this pickup request?\')">
                                <i class="bx bx-trash"></i>
                            </button>
                        </form>
                    </div>';
                })
                ->rawColumns(['pickup_datetime', 'status', 'action'])
                ->make(true);
        }

        return view('admin.pickup_requests.index');
    }

    public function create()
    {
        $users = [];
        $warehouses = [];

        if (auth()->user()->type == 0 || auth()->user()->type == 2) { // Admin
            $users = User::where('type', 1)->get(); // Get all vendors
        } else { // Vendor
            $warehouses = Warehouse::where('contact_name', auth()->user()->id)->get();
        }

        return view('admin.pickup_requests.create', compact('users', 'warehouses'));
    }

    public function store(PickUpRequestRequest $request)
    {
        $data = $request->validated();

        if (auth()->user()->type == 0 || auth()->user()->type == 2) { // Admin
            $data['user_id'] = $request->input('user_id');
        } else { // Vendor
            $data['user_id'] = auth()->user()->id;
        }

        $data['shipping_company'] = 'delhivery';
        $pickupRequest = PickUpRequest::create($data);

        // Call Delhivery Pickup API directly
        $this->createDelhiveryPickup($pickupRequest);

        return redirect()->route('admin.pickup-requests.index')
            ->with('success', 'Pickup request created successfully.');
    }

    protected function createDelhiveryPickup($pickupRequest)
    {
        try {
            if ($pickupRequest->type === 'B2B') {
                $delhiveryService = new \App\Services\DelhiveryB2BShipmentService();
            } else {
                $delhiveryService = new \App\Services\DelhiveryShipmentService();
            }

            $pickupData = [
                'pickup_warehouse_name' => $pickupRequest->warehouse_location,
                'pickup_date' => $pickupRequest->pickup_date,
                'pickup_time' => $pickupRequest->pickup_time,
                'package_count' => $pickupRequest->expected_package
            ];
            // dd($pickupData);

            $result = $delhiveryService->createPickupRequest($pickupData);

            \Log::info('Delhivery Pickup Request Response', [
                'pickup_request_id' => $pickupRequest->id,
                'type' => $pickupRequest->type,
                'result' => $result
            ]);

            if (isset($result['status']) && $result['status']) {
                $pickupId = $result['data']['response']['data']['pickup_id'] 
                    ?? $result['data']['data']['pickup_id'] 
                    ?? $result['data']['pickup_id'] 
                    ?? null;
                if ($pickupId) {
                    $pickupRequest->update(['pickup_id' => $pickupId]);
                }
            }

            return $result;
        } catch (\Exception $e) {
            \Log::error('Delhivery Pickup Request Error', [
                'pickup_request_id' => $pickupRequest->id,
                'error' => $e->getMessage()
            ]);
            return ['status' => false, 'message' => $e->getMessage()];
        }
    }

    public function edit($id)
    {
        $pickupRequest = PickUpRequest::findOrFail($id);

        // Vendors can only edit their own requests
        if (auth()->user()->type == 1 && $pickupRequest->user_id != auth()->user()->id) {
            abort(403);
        }

        $users = [];
        $warehouses = [];

        if (auth()->user()->type == 0 || auth()->user()->type == 2) { // Admin
            $users = User::where('type', 1)->get(); // Get all vendors
            $warehouses = Warehouse::where('contact_name', $pickupRequest->user_id)->get(); // Get warehouses for the current pickup request's user
        } else { // Vendor
            $warehouses = Warehouse::where('contact_name', auth()->user()->id)->get();
        }

        return view('admin.pickup_requests.edit', compact('pickupRequest', 'users', 'warehouses'));
    }

    public function update(PickUpRequestRequest $request, $id)
    {
        $pickupRequest = PickUpRequest::findOrFail($id);

        // Vendors can only update their own requests
        if (auth()->user()->type == 1 && $pickupRequest->user_id != auth()->user()->id) {
            abort(403);
        }

        $data = $request->validated();

        if (auth()->user()->type == 0 || auth()->user()->type == 2) { // Admin
            $data['user_id'] = $request->input('user_id');
        }

        $data['shipping_company'] = 'delhivery';
        $pickupRequest->update($data);

        return redirect()->route('admin.pickup-requests.index')
            ->with('success', 'Pickup request updated successfully.');
    }

    public function getWarehousesByUser(Request $request)
    {
        $userId = $request->get('user_id');
        $warehouses = Warehouse::where('contact_name', $userId)->get(['id', 'warehouse_name', 'address', 'city', 'state']);

        return response()->json($warehouses);
    }

    public function destroy($id)
    {
        $pickupRequest = PickUpRequest::findOrFail($id);

        // Vendors can only delete their own requests
        if (auth()->user()->type == 1 && $pickupRequest->user_id != auth()->user()->id) {
            abort(403);
        }

        // Call Delhivery cancel API if applicable and has pickup_id
        if ($pickupRequest->shipping_company === 'delhivery' && $pickupRequest->pickup_id) {
            try {
                if ($pickupRequest->type === 'B2B') {
                    $delhiveryService = new \App\Services\DelhiveryB2BShipmentService();
                } else {
                    $delhiveryService = new \App\Services\DelhiveryShipmentService();
                }
                $result = $delhiveryService->cancelPickupRequest($pickupRequest->pickup_id);
                
                \Log::info('Delhivery Cancel Pickup Request Result', [
                    'pickup_request_id' => $pickupRequest->id,
                    'pickup_id' => $pickupRequest->pickup_id,
                    'result' => $result
                ]);
            } catch (\Exception $e) {
                \Log::error('Delhivery Cancel Pickup Request Error', [
                    'pickup_request_id' => $pickupRequest->id,
                    'error' => $e->getMessage()
                ]);
            }
        }

        $pickupRequest->delete();

        return redirect()->route('admin.pickup-requests.index')
            ->with('success', 'Pickup request deleted successfully.');
    }
}
