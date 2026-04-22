<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\CodPayout;
use App\Models\User;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CodPayoutExport;
use App\Models\Courier;

class CodPayoutController extends Controller
{
    /**
     * Display a listing of the COD Payouts.
     */
    public function index(Request $request)
    {
        $userType = Auth::user()->type;

        if ($request->ajax()) {
            $query = CodPayout::with('user')->latest();

            // Filter by vendor if user is vendor (type 1)
            if ($userType == 1) {
                $query->where('user_id', Auth::id());
            } elseif ($request->has('vendor_id') && !empty($request->vendor_id)) {
                $query->where('user_id', $request->vendor_id);
            }

            // Date filters
            if ($request->has('from_date') && !empty($request->from_date)) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            if ($request->has('to_date') && !empty($request->to_date)) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }

            // Courier Company Filter
            if ($request->has('courier_company') && !empty($request->courier_company)) {
                $courierCompany = $request->courier_company;
                $query->whereExists(function ($q) use ($courierCompany) {
                    $q->select(DB::raw(1))
                        ->from('couriers')
                        ->whereRaw("FIND_IN_SET(couriers.id, cod_payout.couriers_ids)")
                        ->where('courier_company', $courierCompany);
                });
            }

            // Handle sorting
            if ($request->has('order')) {
                $orderColumnIndex = $request->input('order.0.column');
                $orderDirection = $request->input('order.0.dir');

                // Map DataTables column index to database columns
                $columns = [
                    1 => 'user_id',
                    2 => 'created_at',
                    7 => 'net_amount',
                    8 => 'status',
                ];

                $column = $columns[$orderColumnIndex] ?? 'created_at';
                $direction = in_array($orderDirection, ['asc', 'desc']) ? $orderDirection : 'desc';
                
                $query->orderBy($column, $direction);
            } else {
                $query->latest();
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->filterColumn('seller_details', function ($query, $keyword) {
                    $query->whereHas('user', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%")
                            ->orWhere('mobile_no', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('created_at', function ($query, $keyword) {
                    $query->whereDate('cod_payout.created_at', $keyword);
                })
                ->filterColumn('status', function ($query, $keyword) {
                    $query->where('status', 'like', "%{$keyword}%");
                })
                ->filterColumn('reference_no_col', function ($query, $keyword) {
                    $query->where('reference_no', 'like', "%{$keyword}%");
                })
                ->filterColumn('payment_date', function ($query, $keyword) {
                    $query->whereDate('payment_no', $keyword);
                })
                ->filterColumn('amount', function ($query, $keyword) {
                    $query->where('amount', 'like', "%{$keyword}%");
                })
                ->filterColumn('net_amount', function ($query, $keyword) {
                    $query->where('net_amount', 'like', "%{$keyword}%");
                })
                ->filterColumn('cod_charges', function ($query, $keyword) {
                    $query->where('cod_charges', 'like', "%{$keyword}%");
                })
                ->filterColumn('gst_amount', function ($query, $keyword) {
                    $query->where('gst_amt', 'like', "%{$keyword}%");
                })
                ->filterColumn('transfer_to_wallet', function ($query, $keyword) {
                    $query->where('cod_balance_transfer_to_wallet', 'like', "%{$keyword}%");
                })
                ->addColumn('seller_details', function ($row) {
                    $name = $row->user->name ?? 'N/A';
                    $email = $row->user->email ?? 'N/A';
                    $mobile = $row->user->mobile_no ?? '';
                    return "<b>{$name}</b><br/><small>{$email}</small><br/><small>{$mobile}</small>";
                })
                ->addColumn('note', function ($row) {
                    return $row->note ?? 'N/A';
                })
                ->addColumn('reference_no', function ($row) {
                    return $row->reference_no ?? 'N/A';
                })
                ->addColumn('payment_on', function ($row) {
                    return $row->payment_no ?? 'N/A';
                })
            ->editColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('Y-m-d') : 'N/A';
                })
                ->editColumn('status', function ($row) {
                    if ($row->status == 'paid') {
                        $class = 'badge bg-success';
                    } else {
                        $class = 'badge1 bg-warning';
                    }
                    return '<span class="' . $class . '">' . ucfirst($row->status) . '</span>';
                })   
             ->addColumn('action', function ($row) {
                    $btn = '';
                    if ($row->status == 'unpaid' && (Auth::user()->type == 0 || Auth::user()->type == 2)) {
                        $btn .= '<button type="button" onclick="payNow(' . $row->id . ')" class="btn btn-primary btn-sm me-1" style="margin-bottom: 5px;">Pay Now</button>';
                    }
                    $btn .= '<a href="' . route('admin.cod-payout.download', $row->id) . '" class="btn btn-outline-info btn-sm"><i class="bx bx-download"></i> Download</a>';
                    return $btn;
                })
                ->rawColumns(['seller_details', 'status', 'action'])
                ->make(true);
        }

        $allVendorData = [];
        if ($userType == 0 || $userType == 2) {
            $allVendorData = User::where('type', 1)->orderBy('name')->get(['id', 'name']);
        }

        $courierCompanies = Courier::whereNotNull('courier_company')
            ->distinct()
            ->pluck('courier_company');

        return view('admin.cod-payout.index', compact('allVendorData', 'courierCompanies'));
    }

    /**
     * Update payout status to paid.
     */
    public function updateStatus(Request $request)
    {
        $id = $request->id;
        $payout = CodPayout::find($id);

        if (!$payout) {
            return response()->json(['status' => false, 'message' => 'Payout not found.']);
        }

        if ($payout->status == 'paid') {
            return response()->json(['status' => false, 'message' => 'Payout already processed.']);
        }

        try {
            DB::beginTransaction();

            $payout->update([
                'status' => 'paid',
                'reference_no' => $request->reference_no,
                'payment_no' => $request->payment_no,
                'note' => $request->note ?? $payout->note
            ]);

            // // Synchronize couriers table
            // if (!empty($payout->couriers_ids)) {
            //     $orderIds = explode(',', $payout->couriers_ids);
            //     Courier::whereIn('id', $orderIds)->update([
            //         'remittances_status' => 'Paid',
            //         'remittances_payment_date' => $request->payment_no // This is the date from the modal
            //     ]);
            // }

            DB::commit();
            return response()->json(['status' => true, 'message' => 'Payout marked as Paid successfully.']);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => false, 'message' => 'Error processing payout: ' . $e->getMessage()]);
        }
    }

    /**
     * Download payout receipt (Placeholder/Basic implementation).
     */
    public function download($id)
    {
        $payout = CodPayout::find($id);

        if (!$payout) {
            return redirect()->back()->with('error', 'Payout not found.');
        }

        if (empty($payout->couriers_ids)) {
            return redirect()->back()->with('error', 'No orders found for this payout.');
        }

        $orderIds = explode(',', $payout->couriers_ids);
        $couriers = Courier::with('products')->whereIn('id', $orderIds)->get();

        return Excel::download(new CodPayoutExport($couriers), 'payout_orders_' . $payout->id . '.xlsx');
    }
}
