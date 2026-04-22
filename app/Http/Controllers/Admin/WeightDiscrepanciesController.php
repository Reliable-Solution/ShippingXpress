<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\WeightDiscrepancies;
use App\Models\User;
use App\Models\Courier;
use App\Models\Passbook;
use DataTables;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class WeightDiscrepanciesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        if ($request->ajax()) {

            // ✅ AWB Search Mode — fetch from couriers table
            if ($request->filled('awb_number')) {

                $query = Courier::with(['vendor'])
                    ->leftJoin('weight_discrepancies', 'couriers.awb_number', '=', 'weight_discrepancies.awb_number')
                    ->whereNull('weight_discrepancies.awb_number') // Exclude already-ticketed
                    ->where('couriers.awb_number', 'LIKE', '%' . $request->awb_number . '%');
                
                if (Auth::user()->type == 1) {
                    $query->where('couriers.vendor_id', Auth::id());
                }

                $query->select('couriers.*');

                return DataTables::of($query)
                    ->addIndexColumn()
                    ->filter(function ($query) use ($request) {
                        if ($search = $request->input('search.value')) {
                            $query->where(function ($q) use ($search) {
                                $q->where('couriers.awb_number', 'like', "%{$search}%")
                                    ->orWhere('couriers.courier_company', 'like', "%{$search}%")
                                    ->orWhereHas('vendor', function ($q2) use ($search) {
                                        $q2->where('name', 'like', "%{$search}%");
                                    });
                            });
                        }
                    })
                    ->addColumn('status_updated_on', function ($row) {
                        return $row->created_at ? $row->created_at->format('d M Y H:i:s') : 'N/A';
                    })
                    ->addColumn('user_name', function ($row) {
                        return $row->vendor ? $row->vendor->name : 'N/A';
                    })
                    ->addColumn('shipping_details', function ($row) {
                        $company = ucfirst($row->courier_company);
                        $awb     = $row->awb_number;
                        $statusMap = [
                            0 => 'New', 1 => 'Ready to Ship', 2 => 'Cancelled',
                            3 => 'Pending Pickup', 4 => 'Pending Pickup',
                            5 => 'In Transit', 6 => 'In Transit',
                            7 => 'Out for Delivery', 8 => 'Delivered',
                            9 => 'RTO', 10 => 'RTO', 11 => 'RTO', 12 => 'RTO',
                            13 => 'RTO', 14 => 'RTO', 15 => 'Lost',
                            16 => 'Damaged', 17 => 'RTO Damaged',
                        ];
                        $status = $statusMap[$row->courier_status] ?? 'Unknown';
                        return "<div>{$company}</div>
                                <div class='text-muted small'>AWB: <strong>{$awb}</strong></div>
                                <div class='text-muted small'>Status: <span class='text-lowercase'>{$status}</span></div>";
                    })
                    ->addColumn('applied_weight', function ($row) {
                        $deadWeight = round($row->weight / 1000, 2);
                        $volWeight  = $row->vol_weight ?? round($row->volumetric_weight / 1000, 2);
                        $dim        = "({$row->length}x{$row->breadth}x{$row->height} cm)";
                        return "<div><strong>{$deadWeight} kg</strong></div>
                                <div class='text-muted small'>Dead Weight: {$deadWeight} Kg</div>
                                <div class='text-muted small'>Volumetric Weight: {$volWeight} Kg<br>{$dim}</div>";
                    })
                    // ✅ AWB Search Mode columns — these 3 are empty, user will fill on ticket raise
                    ->addColumn('charged_weight_display', fn($row) => '')

                    ->addColumn('excess_weight_charges_display', fn($row) => '')

                    ->addColumn('product_images', fn($row) => '')

                    ->addColumn('status_badge', fn($row) => '<span class="badge bg-label-warning">Pending</span>')
                    ->addColumn('action', function ($row) {
                        return "<button class='btn btn-sm btn-primary raise-ticket-btn'
                                    data-courier-id='{$row->id}'
                                    data-awb='{$row->awb_number}'
                                    data-user_id='{$row->vendor_id}'>
                                    Raise Ticket
                                </button>";
                    })
                    ->rawColumns(['shipping_details', 'applied_weight', 'excess_weight_charges_display', 'product_images', 'status_badge', 'action'])
                    ->make(true);
            }

            // ✅ Default Mode — fetch from weight_discrepancies table
            $query = WeightDiscrepancies::with(['vendor', 'courier'])
                ->latest('weight_discrepancies.created_at')
                ->leftJoin('couriers', 'weight_discrepancies.awb_number', '=', 'couriers.awb_number')
                ->select('weight_discrepancies.*', 'couriers.weight as c_weight', 'couriers.courier_company as c_company', 'couriers.courier_status as c_status', 'couriers.vol_weight as c_vol_weight', 'couriers.volumetric_weight as c_volumetric_weight', 'couriers.length as c_length', 'couriers.breadth as c_breadth', 'couriers.height as c_height');

            // Date Filters
            if ($request->filled('from_date')) {
                $query->whereDate('weight_discrepancies.created_at', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->whereDate('weight_discrepancies.created_at', '<=', $request->to_date);
            }

            if (Auth::user()->type == 1) {
                $query->where('weight_discrepancies.user_id', Auth::id());
            } elseif ($request->filled('vendor_id') && $request->vendor_id != 'all') {
                $query->where('weight_discrepancies.user_id', $request->vendor_id);
            }

            // Status Filter
            if ($request->filled('status') && $request->status != 'all') {
                $query->where('weight_discrepancies.status', $request->status);
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filter(function ($query) use ($request) {
                    if ($search = $request->input('search.value')) {
                        $query->where(function ($q) use ($search) {
                            $q->where('weight_discrepancies.awb_number', 'like', "%{$search}%")
                                ->orWhere('weight_discrepancies.chargeable_weight', 'like', "%{$search}%")
                                ->orWhere('weight_discrepancies.excess_weight', 'like', "%{$search}%")
                                ->orWhere('weight_discrepancies.excess_charge', 'like', "%{$search}%")
                                ->orWhere('couriers.courier_company', 'like', "%{$search}%")
                                ->orWhereHas('vendor', function ($q2) use ($search) {
                                    $q2->where('name', 'like', "%{$search}%");
                                });
                        });
                    }
                })
                ->addColumn('status_updated_on', function ($row) {
                    return $row->created_at ? $row->created_at->format('d M Y H:i:s') : 'N/A';
                })
                ->addColumn('user_name', function ($row) {
                    return $row->vendor ? $row->vendor->name : 'N/A';
                })
                ->addColumn('shipping_details', function ($row) {
                    $statusMap = [
                        0 => 'New', 1 => 'Ready to Ship', 2 => 'Cancelled',
                        3 => 'Pending Pickup', 4 => 'Pending Pickup',
                        5 => 'In Transit', 6 => 'In Transit',
                        7 => 'Out for Delivery', 8 => 'Delivered',
                        9 => 'RTO', 10 => 'RTO', 11 => 'RTO', 12 => 'RTO',
                        13 => 'RTO', 14 => 'RTO', 15 => 'Lost',
                        16 => 'Damaged', 17 => 'RTO Damaged',
                    ];
                    
                    $company = $row->courier ? $row->courier->courier_company : ($row->c_company ?? 'Unknown');
                    $status_code = $row->courier ? $row->courier->courier_status : ($row->c_status ?? 0);
                    $status = $statusMap[$status_code] ?? 'Unknown';
                    
                    return "<div>" . ucfirst($company) . "</div>
                            <div class='text-muted small'>AWB: <strong>{$row->awb_number}</strong></div>
                            <div class='text-muted small'>Status: <span class='text-lowercase'>{$status}</span></div>";
                })
                ->addColumn('applied_weight', function ($row) {
                    $weight = $row->courier ? $row->courier->weight : ($row->c_weight ?? 0);
                    $vol_weight = $row->courier ? $row->courier->vol_weight : ($row->c_vol_weight ?? null);
                    if (!$vol_weight) {
                        $vol_weight = $row->courier ? round(($row->courier->volumetric_weight ?? 0) / 1000, 2) : round(($row->c_volumetric_weight ?? 0) / 1000, 2);
                    }
                    
                    $deadWeight = round($weight / 1000, 2);
                    $volWeight  = round($vol_weight, 2);
                    
                    $l = $row->courier ? $row->courier->length : ($row->c_length ?? 0);
                    $b = $row->courier ? $row->courier->breadth : ($row->c_breadth ?? 0);
                    $h = $row->courier ? $row->courier->height : ($row->c_height ?? 0);
                    $dim = "({$l}x{$b}x{$h} cm)";

                    return "<div><strong>{$deadWeight} kg</strong></div>
                            <div class='text-muted small'>Dead Weight: {$deadWeight} Kg</div>
                            <div class='text-muted small'>Volumetric Weight: {$volWeight} Kg<br>{$dim}</div>";
                })
                ->addColumn('charged_weight_display', function ($row) {
                    return $row->chargeable_weight . ' kg';
                })
                ->addColumn('excess_weight_charges_display', function ($row) {
                    return "<div class='text-muted small'>Excess Weight:<br>
                                <span class='text-danger'>{$row->excess_weight} Kg</span>
                            </div>
                            <div class='text-muted small'>Excess Charges:<br>
                                <span class='text-danger'>{$row->excess_charge}</span>
                            </div>";
                })
                ->addColumn('product_images', function ($row) {
                    if (!$row->product_images || !is_array($row->product_images)) return 'No images';
                    $html = '<div class="d-flex gap-1">';
                    foreach ($row->product_images as $img) {
                        $url = asset($img);
                        $html .= "<a href='{$url}' target='_blank'><img src='{$url}' width='40' height='40' class='rounded border shadow-sm'></a>";
                    }
                    $html .= '</div>';
                    return $html;
                })
                ->addColumn('status_badge', function ($row) {
                    return match((int)$row->status) {
                        0 => '<span class="badge bg-info">New</span>',
                        1 => '<span class="badge bg-success">Accepted</span>',
                        2 => '<span class="badge1 bg-warning">Rejected</span>',
                        default => 'N/A',
                    };
                })
                ->filterColumn('charged_weight_display', function ($query, $keyword) {
                    $keyword = trim(str_replace(['kg', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('chargeable_weight', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('chargeable_weight', 'like', "%{$keyword}%");
                    }
                })
                ->addColumn('action', function ($row) {
                    $html = '<div class="dropdown">';
                    $html .= '<button type="button" class="btn btn-sm btn-icon border dropdown-toggle hide-arrow" data-bs-toggle="dropdown" data-bs-boundary="viewport"><i class="bx bx-dots-vertical-rounded"></i></button>';
                    $html .= '<div class="dropdown-menu dropdown-menu-end">';
                    
                    // Always show View
                    $html .= '<a class="dropdown-item" href="javascript:void(0)" onclick="viewDiscrepancy('.$row->id.')"><i class="bx bx-show me-1"></i> View</a>';
                    
                    // Vendor-specific actions
                    if (Auth::user()->type == 1 && $row->status == 0) {
                        $html .= '<a class="dropdown-item text-success" href="javascript:void(0)" onclick="updateStatus('.$row->id.', 1)"><i class="bx bx-check me-1"></i> Accept</a>';
                        $html .= '<a class="dropdown-item text-danger" href="javascript:void(0)" onclick="openRemarkModal('.$row->id.')"><i class="bx bx-message-square-detail me-1"></i> Dispute/Remark</a>';
                    }
                    
                    // Admin actions if needed
                    if (Auth::user()->type == 0 && $row->status == 0) {
                         // Admin can keep it as is or add more actions
                    }
                    
                    $html .= '</div></div>';
                    return $html;
                })
                ->rawColumns(['shipping_details', 'applied_weight', 'excess_weight_charges_display', 'product_images', 'status_badge', 'action'])
                ->make(true);
        }

        $vendors = User::where('type', 1)->get();
        return view('admin.weight-discrepancies.index', compact('vendors'));
    }  
    public function create()
    {
        $users = User::all();
        $couriers = Courier::all();
        return view('admin.weight-discrepancies.create', compact('users', 'couriers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'awb_number' => 'required',
            'chargeable_weight' => 'required|numeric',
            'excess_weight' => 'required|numeric',
            'excess_charge' => 'required|numeric',
            'product_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->except('product_images');
        $data['status'] = 0; // Default to Pending/New

        if ($request->hasFile('product_images')) {
            $images = [];
            foreach ($request->file('product_images') as $image) {
                $imageName = time() . '_' . uniqid() . '.' . $image->extension();
                $image->move(public_path('img'), $imageName);
                $images[] = 'img/' . $imageName;
            }
            $data['product_images'] = $images;
        }

        WeightDiscrepancies::create($data);

        return response()->json(['success' => true, 'message' => 'Weight discrepancy ticket raised successfully.']);
    }

    public function getRateCard(Request $request)
    {
        $vendorId = $request->vendor_id;
        $weight = $request->weight; // e.g., 0.5
        
        $assignment = \App\Models\VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
        if (!$assignment) {
            return response()->json(['success' => false, 'message' => 'No rate card assigned to this vendor.']);
        }
        
        $rateCart = \App\Models\RateCart::with('items')->find($assignment->rate_cart_id);
        if (!$rateCart) {
            return response()->json(['success' => false, 'message' => 'Rate card not found.']);
        }
        
        $allWeights = [];
        foreach ($rateCart->items as $item) {
            if ($item->rate_details) {
                $allWeights = array_merge($allWeights, array_keys($item->rate_details));
            }
        }
        $allWeights = array_unique($allWeights);
        sort($allWeights, SORT_NUMERIC);
        
        $comparisonData = [];
        foreach ($rateCart->items as $item) {
            if (isset($item->rate_details[$weight])) {
                 $comparisonData[] = [
                     'company_name' => $item->company_name,
                     'weight' => $weight,
                     'rates' => $item->rate_details[$weight]
                 ];
            }
        }
        
        return response()->json([
            'success' => true,
            'weights' => $allWeights,
            'comparisonData' => $comparisonData
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $discrepancy = WeightDiscrepancies::with(['user', 'courier'])->findOrFail($id);
        return response()->json($discrepancy);
    }

    /**
     * Update the status of the specified resource.
     */
    public function updateStatus(Request $request, string $id)
    {
        $request->validate([
            'status' => 'required|integer',
            'remark' => 'nullable|string',
            'remark_images.*' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        try {
            DB::beginTransaction();

            $discrepancy = WeightDiscrepancies::findOrFail($id);
            $oldStatus = (int)$discrepancy->status;
            $newStatus = (int)$request->status;

            // ✅ Deduct charges from wallet if newly accepted
            if ($newStatus == 1 && $oldStatus != 1) {
                $vendor = User::findOrFail($discrepancy->user_id);
                $charge = floatval($discrepancy->excess_charge);
                
                $oldBalance = floatval($vendor->wallet_balance ?? 0);
                $newBalance = $oldBalance - $charge;

                // Update vendor balance
                $vendor->wallet_balance = $newBalance;
                $vendor->save();

                // Create Passbook entry
                Passbook::create([
                    'user_id' => $vendor->id,
                    'description' => "Weight Discrepancy Charges for AWB: " . $discrepancy->awb_number,
                    'credit' => 0,
                    'debit' => $charge,
                    'balance' => $newBalance,
                ]);
            }

            $data = [
                'status' => $newStatus,
                'remark' => $request->remark ?? $discrepancy->remark,
            ];

            if ($request->hasFile('remark_images')) {
                $images = is_array($discrepancy->remark_images) ? $discrepancy->remark_images : [];
                foreach ($request->file('remark_images') as $image) {
                    $imageName = time() . '_' . uniqid() . '.' . $image->extension();
                    $image->move(public_path('img'), $imageName);
                    $images[] = 'img/' . $imageName;
                }
                $data['remark_images'] = $images;
            }

            $discrepancy->update($data);

            DB::commit();
            return response()->json(['success' => true, 'message' => 'Status updated successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Weight Discrepancy Action Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Something went wrong: ' . $e->getMessage()], 500);
        }
    }
}
