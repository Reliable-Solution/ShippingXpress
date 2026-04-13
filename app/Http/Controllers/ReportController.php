<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Exports\OrderReportExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;



class ReportController extends Controller
{
    public function orderReport(Request $request)
    {
        if ($request->ajax()) {
            $query = $this->getOrderReportQuery($request);
            return datatables()->of($query)
                ->addIndexColumn()
                ->filterColumn('seller_details', function ($query, $keyword) {
                    $query->whereHas('vendor', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%")
                            ->orWhere('mobile_no', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('order_details', function ($query, $keyword) {
                    $query->where('order_id', 'like', "%{$keyword}%")
                        ->orWhere('awb_number', 'like', "%{$keyword}%")
                        ->orWhere('courier_company', 'like', "%{$keyword}%");
                })
                ->filterColumn('customer_details', function ($query, $keyword) {
                    $query->whereHas('shippingDetail', function ($q) use ($keyword) {
                        $q->where('first_name', 'like', "%{$keyword}%")
                            ->orWhere('last_name', 'like', "%{$keyword}%")
                            ->orWhere('phone', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('address', function ($query, $keyword) {
                    $query->whereHas('shippingDetail', function ($q) use ($keyword) {
                        $q->where('address_1', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('city', function ($query, $keyword) {
                    $query->whereHas('shippingDetail', function ($q) use ($keyword) {
                        $q->where('city', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('state', function ($query, $keyword) {
                    $query->whereHas('shippingDetail', function ($q) use ($keyword) {
                        $q->where('state', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('pincode', function ($query, $keyword) {
                    $query->whereHas('shippingDetail', function ($q) use ($keyword) {
                        $q->where('pin_code', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('created_at', function ($query, $keyword) {
                    $query->whereDate('created_at', $keyword);
                })
                ->filterColumn('package_details', function ($query, $keyword) {
                    $query->whereHas('products', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                            ->orWhere('sku', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('payment', function ($query, $keyword) {
                    $query->where('payment_method', 'like', "%{$keyword}%");
                })
                ->filterColumn('warehouse_name', function ($query, $keyword) {
                    $query->whereHas('warehouse', function ($q) use ($keyword) {
                        $q->where('warehouse_name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('courier_status', function ($query, $keyword) {
                    $statusLabels = $this->getCourierStatuses();
                    $matchingIds = [];
                    foreach ($statusLabels as $id => $label) {
                        if (stripos($label, $keyword) !== false) {
                            $matchingIds[] = $id;
                        }
                    }
                    if (!empty($matchingIds)) {
                        $query->whereIn('courier_status', $matchingIds);
                    } else if (is_numeric($keyword)) {
                        $query->where('courier_status', $keyword);
                    } else {
                        // Force no results if keyword doesn't match anything
                        $query->whereRaw('1=0');
                    }
                })
                ->addColumn('seller_details', function ($row) {
                    return '<strong>Name:</strong> ' . ($row->vendor->name ?? 'N/A') . '<br>' .
                           '<strong>Email:</strong> ' . ($row->vendor->email ?? 'N/A') . '<br>' .
                           '<strong>Phone:</strong> ' . ($row->vendor->mobile_no ?? 'N/A');
                })
                ->addColumn('order_details', function ($row) {
                    return '<strong>Order ID:</strong> ' . $row->order_id . '<br>' .
                           '<strong>Courier:</strong> ' . $row->courier_company . '<br>' .
                           '<strong>AWB:</strong> ' . ($row->awb_number ?? 'N/A');
                })
                ->addColumn('customer_details', function ($row) {
                    $firstName = $row->shippingDetail->first_name ?? '';
                    $lastName = $row->shippingDetail->last_name ?? '';
                    $fullName = trim($firstName . ' ' . $lastName) ?: 'N/A';
                    return '<strong>Name:</strong> ' . $fullName . '<br>' .
                           '<strong>Phone:</strong> ' . ($row->shippingDetail->phone ?? 'N/A');
                })
                ->addColumn('address', function ($row) {
                    return $row->shippingDetail->address_1 ?? 'N/A';
                })
                ->addColumn('city', function ($row) {
                    return $row->shippingDetail->city ?? 'N/A';
                })
                ->addColumn('state', function ($row) {
                    return $row->shippingDetail->state ?? 'N/A';
                })
                ->addColumn('country', function ($row) {
                    return 'India'; // Default country
                })
                ->addColumn('pincode', function ($row) {
                    return $row->shippingDetail->pin_code ?? 'N/A';
                })
                ->addColumn('package_details', function ($row) {
                    return '<strong>Total Products:</strong> ' . ($row->products_count ?? 0);
                })
                ->addColumn('payment', function ($row) {
                    return '<strong>Method:</strong> ' . $row->payment_method . '<br>' .
                           '<strong>Amount:</strong> ₹' . number_format($row->products_sum_amount ?? 0, 2);
                })
                ->addColumn('warehouse_name' , function ($row){
                    return $row->warehouse->warehouse_name ?? 'N/A';
                })
                ->addColumn('courier_status', function ($row) {
                    $statusLabels = $this->getCourierStatuses();
                    $badgeClass = $row->courier_status == 8 ? 'success' : ($row->courier_status == 2 ? 'danger' : 'warning');
                    return '<span class="badge bg-' . $badgeClass . '">' . ($statusLabels[$row->courier_status] ?? 'Unknown') . '</span>';
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at->format('d-m-Y H:i:s');
                })
                ->rawColumns(['seller_details', 'order_details', 'customer_details', 'package_details', 'payment', 'courier_status'])
                ->make(true);
        }
        
        return view('admin.reports.order-report');
    }

    public function exportOrderReport(Request $request)
    {
        ini_set('memory_limit', '1024M'); // Increase memory limit for large reports
        set_time_limit(300); // Increase execution time to 5 minutes
        
        $format = $request->get('format', 'excel');
        $query = $this->getOrderReportQuery($request);
        $orders = $query->get();

        if ($format === 'pdf') {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.order_report_pdf', compact('orders'))
                ->setPaper('a4', 'landscape')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled'      => true,
                    'defaultFont'          => 'DejaVu Sans',
                ]);

            return $pdf->download('order-report-' . date('Ymd-His') . '.pdf');
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\OrderReportExport($query),
            'order-report-' . date('Ymd-His') . '.xlsx'
        );
    }

    private function getOrderReportQuery(Request $request)
    {
        $user = auth()->user();
        
        $query = \App\Models\Courier::query()
            ->select([
                'id', 'order_id', 'courier_company', 'awb_number', 
                'vendor_id', 'warehouse_id', 'courier_status', 
                'payment_method', 'courier_category', 'created_at', 'updated_at'
            ])
            ->with([
                'shippingDetail:id,courier_id,first_name,last_name,phone,address_1,city,state,pin_code',
                'warehouse:id,warehouse_name',
                'vendor:id,name,email,mobile_no',
                'products:id,courier_id,amount'
            ])
            ->withSum('products', 'amount')
            ->withCount('products')
            ->orderBy('created_at', 'desc');
        
        if ($user->type == 1) {
            $query->where('vendor_id', $user->id);
        }
        
        if ($request->filled('vendor_id')) {
            $query->where('vendor_id', $request->vendor_id);
        }
        
        if ($request->filled('from_date') && $request->filled('to_date')) {
            $query->whereBetween('created_at', [
                $request->from_date . ' 00:00:00',
                $request->to_date . ' 23:59:59'
            ]);
        }
        
        if ($request->filled('courier_status')) {
            $query->where('courier_status', $request->courier_status);
        }
        
        if ($request->filled('payment_method')) {
            $query->where('payment_method', $request->payment_method);
        }
        
        if ($request->filled('courier_category')) {
            $query->where('courier_category', $request->courier_category);
        }
        
        if ($request->filled('courier_company')) {
            $query->where('courier_company', $request->courier_company);
        }

        if ($request->filled('limit') && is_numeric($request->limit)) {
            $query->limit((int)$request->limit);
        }

        return $query;
    }

    public function passbook(Request $request)
    {
        $user = auth()->user();
        
        // If vendor, redirect to their own passbook
        if ($user->type == 1) {
            return redirect()->route('admin.reports.passbook.vendor', $user->id);
        }
        
        // Admin access
        if ($user->type != 0) {
            abort(403, 'Access denied.');
        }
        
        if ($request->ajax()) {
            $query = \App\Models\User::where('type', 1)
                ->select('id', 'name', 'email', 'wallet_balance');
            
            if ($request->filled('vendor_id')) {
                $query->where('id', $request->vendor_id);
            }
            
            return datatables()->of($query)
                ->addIndexColumn()
                ->filterColumn('name', function ($query, $keyword) {
                    $query->where('name', 'like', "%{$keyword}%");
                })
                ->filterColumn('email', function ($query, $keyword) {
                    $query->where('email', 'like', "%{$keyword}%");
                })
                ->filterColumn('wallet_balance_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('wallet_balance', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('wallet_balance', 'like', "%{$keyword}%");
                    }
                })
                ->addColumn('wallet_balance_formatted', function ($row) {
                    return '₹' . number_format($row->wallet_balance, 2);
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . route('admin.reports.passbook.vendor', $row->id) . '" class="btn btn-sm btn-sucess">Passbook</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        $allVendorData = \App\Models\User::where('type', 1)->orderBy('name')->get(['id', 'name']);
        return view('admin.reports.passbook', compact('allVendorData'));
    }

    public function vendorPassbook(Request $request, $vendorId)
    {
        $user = auth()->user();
        
        // Allow admin (type 0) to view any vendor's passbook
        // Allow vendor (type 1) to view only their own passbook
        if ($user->type == 1 && $user->id != $vendorId) {
            abort(403, 'Access denied.');
        }
        
        if ($user->type != 0 && $user->type != 1) {
            abort(403, 'Access denied.');
        }
        
        $vendor = \App\Models\User::where('type', 1)->findOrFail($vendorId);

        if ($request->ajax()) {
            $query = \App\Models\Passbook::where('user_id', $vendorId)
                ->with(['courier'])
                ->orderBy('created_at', 'desc');

            if ($request->filled('from_date') && $request->filled('to_date')) {
                $query->whereBetween('created_at', [
                    $request->from_date . ' 00:00:00',
                    $request->to_date . ' 23:59:59'
                ]);
            }
            
            return datatables()->of($query)
                ->addIndexColumn()
                ->filterColumn('created_at', function ($query, $keyword) {
                    $query->whereDate('created_at', $keyword);
                })
                ->filterColumn('billing_details', function ($query, $keyword) {
                    $query->whereHas('courier', function ($q) use ($keyword) {
                        $q->where('order_id', 'like', "%{$keyword}%")
                            ->orWhere('awb_number', 'like', "%{$keyword}%")
                            ->orWhere('courier_company', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('description', function ($query, $keyword) {
                    $query->where('description', 'like', "%{$keyword}%");
                })
                ->filterColumn('credit_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('credit', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('credit', 'like', "%{$keyword}%");
                    }
                })
                ->filterColumn('debit_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('debit', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('debit', 'like', "%{$keyword}%");
                    }
                })
                ->filterColumn('balance_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('balance', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('balance', 'like', "%{$keyword}%");
                    }
                })
                ->addColumn('created_at', function ($row) {
                    return $row->created_at ? $row->created_at->format('d-m-Y H:i:s') : 'N/A';
                })
                ->addColumn('billing_details', function ($row) {
                    if ($row->courier) {
                        return '<strong>Order ID:</strong> ' . $row->courier->order_id . '<br>' .
                               '<strong>Courier:</strong> ' . ($row->courier->courier_company ?? 'N/A') . '<br>' .
                               '<strong>AWB:</strong> ' . ($row->courier->awb_number ?? 'N/A');
                    }
                    return 'N/A';
                })
                ->addColumn('description', function ($row) {
                    return $row->description ?? 'N/A';
                })
                ->addColumn('credit_formatted', function ($row) {
                    return '₹' . number_format($row->credit ?? 0, 2);
                })
                ->addColumn('debit_formatted', function ($row) {
                    return '₹' . number_format($row->debit ?? 0, 2);
                })
                ->addColumn('balance_formatted', function ($row) {
                    return '₹' . number_format($row->balance ?? 0, 2);
                })
                ->rawColumns(['billing_details'])
                ->make(true);
        }
        
        return view('admin.reports.vendor-passbook', compact('vendor'));
    }

    public function myPassbook(Request $request)
    {
        $user = auth()->user();
        
        // Only vendors can access this route
        if ($user->type != 1) {
            abort(403, 'Access denied.');
        }
        
        // Redirect to vendor passbook with their own ID
        return redirect()->route('admin.reports.passbook.vendor', $user->id);
    }

    public function rechargeHistory(Request $request)
    {
        $user = auth()->user();
        
        if (!in_array($user->type, [0, 1, 2])) {
            abort(403, 'Access denied.');
        }
        
        if ($request->ajax()) {
            $query = \App\Models\RechargeHistory::with('user')
                ->orderBy('created_at', 'desc');
            // dd($user);
            if ($user->type == 1) {
                $query->where('user_id', $user->id);
            } else {
                $query->whereHas('user', function ($q) { 
                    $q->where('type', 1);
                });
            }
            
            if ($request->filled('vendor_id')) {
                $query->where('user_id', $request->vendor_id);
            }

            if ($request->filled('payment_mode')) {
                $query->where('payment_mode', $request->payment_mode);
            }

            if ($request->filled('payment_status')) {
                $query->where('payment_status', $request->payment_status);
            }

            if ($request->filled('from_date') && $request->filled('to_date')) {
                $query->whereBetween('date', [
                    $request->from_date . ' 00:00:00',
                    $request->to_date   . ' 23:59:59',
                ]);
            } elseif ($request->filled('from_date')) {
                $query->whereDate('date', '>=', $request->from_date);
            }

            if ($request->filled('to_date')) {
                $query->whereDate('date', '<=', $request->to_date);
            }            
            return datatables()->of($query)
                ->addIndexColumn()
                ->filterColumn('vendor_name', function ($query, $keyword) {
                    $query->whereHas('user', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('date_formatted', function ($query, $keyword) {
                    $query->whereDate('date', $keyword);
                })
                ->filterColumn('amount_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('amount', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('amount', 'like', "%{$keyword}%");
                    }
                })
                ->filterColumn('transaction_type', function ($query, $keyword) {
                    $query->where('transaction_type', 'like', "%{$keyword}%");
                })
                ->filterColumn('payment_mode', function ($query, $keyword) {
                    $query->where('payment_mode', 'like', "%{$keyword}%");
                })
                ->filterColumn('payment_company', function ($query, $keyword) {
                    $query->where('payment_company', 'like', "%{$keyword}%");
                })
                ->filterColumn('payment_status_badge', function ($query, $keyword) {
                    $query->where('payment_status', 'like', "%{$keyword}%");
                })
                ->addColumn('vendor_name', function ($row) {
                    return $row->user->name ?? 'N/A';
                })
                ->addColumn('date_formatted', function ($row) {
                    return $row->date ? $row->date->format('d-m-Y H:i') : 'N/A';
                })
                ->addColumn('transaction_type' , function ($row){
                    return $row->transaction_type ?? 'N/A';
                })
                ->addColumn('amount_formatted', function ($row) {
                    return '₹' . number_format($row->amount ?? 0, 2);
                })
                ->addColumn('payment_mode' , function ($row){
                    return $row->payment_mode ?? 'N/A';
                })
                ->addColumn('payment_company' , function ($row){
                    return $row->payment_company ?? 'N/A';
                })
                ->addColumn('payment_status_badge', function ($row) {
                    $statusMap = [
                        'success' => 'success1',
                        'pending' => 'info',
                        'failed' => 'danger',
                        'cancelled' => 'secondary'
                    ];
                    $badgeClass = $statusMap[$row->payment_status] ?? 'info';
                    return '<span class="badge2 bg-' . $badgeClass . '">' . ucfirst($row->payment_status ?? 'Unknown') . '</span>';
                })
                ->addColumn('notes' , function ($row){
                    return $row->notes ?? 'N/A';
                })
                ->addColumn('action', function ($row) {
                    return '<button type="button" class="btn btn-sm btn-primary approve-btn" data-id="' . $row->id . '" data-status="' . $row->payment_status . '" data-notes="' . ($row->notes ?? '') . '">
                                <i class="bx bx-check me-1"></i>Approve Request
                            </button>';
                })
                ->rawColumns(['payment_status_badge', 'action'])
                ->make(true);
        }
        
        $vendors = [];
        if (in_array($user->type, [0, 2])) {
            $vendors = \App\Models\User::where('type', 1)->select('id', 'name')->orderBy('name')->get();
        }

        return view('admin.reports.recharge-history', compact('vendors'));
    }

    public function updateRechargeStatus(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'payment_status' => 'required|in:pending,success,failed,cancelled',
            'notes' => 'nullable|string|max:500'
        ]);

        try {
            $rechargeHistory = \App\Models\RechargeHistory::findOrFail($request->id);
            
            $rechargeHistory->update([
                'payment_status' => $request->payment_status,
                'notes' => $request->notes
            ]);

            return response()->json([
                'status' => true,
                'message' => 'Recharge status updated successfully!'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Failed to update recharge status. Please try again.'
            ], 500);
        }
    }

    public function paymentReport(Request $request)
    {
        $user = auth()->user();
        
        if (!in_array($user->type, [0, 1, 2])) {
            abort(403, 'Access denied.');
        }
        
        if ($request->ajax()) {
            $query = \App\Models\Courier::with('vendor:id,name,email,mobile_no')
                ->orderBy('created_at', 'desc');
            
            // Vendor can only see their own data
            if ($user->type == 1) {
                $query->where('vendor_id', $user->id);
            }
            
            // Apply filters
            if ($request->filled('vendor_id')) {
                $query->where('vendor_id', $request->vendor_id);
            }
            
            if ($request->filled('courier_company')) {
                $query->where('courier_company', $request->courier_company);
            }
            
            if ($request->filled('from_date') && $request->filled('to_date')) {
                $dateColumn = $request->date_type == 'delivery_date' ? 'courier_status_date' : 'created_at';
                $query->whereBetween($dateColumn, [
                    $request->from_date . ' 00:00:00',
                    $request->to_date . ' 23:59:59'
                ]);
            }
            
            return datatables()->of($query)
                ->addIndexColumn()
                ->filterColumn('seller_details', function ($query, $keyword) {
                    $query->whereHas('vendor', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%")
                          ->orWhere('email', 'like', "%{$keyword}%")
                          ->orWhere('mobile_no', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('order_details', function ($query, $keyword) {
                    $query->where('order_id', 'like', "%{$keyword}%")
                          ->orWhere('awb_number', 'like', "%{$keyword}%")
                          ->orWhere('courier_company', 'like', "%{$keyword}%");
                })
                ->filterColumn('order_date', function ($query, $keyword) {
                    $query->whereDate('created_at', $keyword);
                })
                ->filterColumn('delivery_date', function ($query, $keyword) {
                    $query->where('courier_status', 8)
                          ->whereDate('courier_status_date', $keyword);
                })
                ->filterColumn('shipping_charges_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('shipping_charges', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('shipping_charges', 'like', "%{$keyword}%");
                    }
                })
                ->addColumn('seller_details', function ($row) {
                    return '<strong>Name:</strong> ' . ($row->vendor->name ?? 'N/A') . '<br>' .
                           '<strong>Email:</strong> ' . ($row->vendor->email ?? 'N/A') . '<br>' .
                           '<strong>Phone:</strong> ' . ($row->vendor->mobile_no ?? 'N/A');
                })
                ->addColumn('order_details', function ($row) {
                    return '<strong>Order ID:</strong> ' . ($row->order_id ?? 'N/A') . '<br>' .
                           '<strong>Courier:</strong> ' . ($row->courier_company ?? 'N/A') . '<br>' .
                           '<strong>AWB:</strong> ' . ($row->awb_number ?? 'N/A');
                })
                ->addColumn('courier_company', function ($row) {
                    return $row->courier_company ?? 'N/A';
                })
                ->addColumn('order_date', function ($row) {
                    return $row->created_at ? $row->created_at->format('d-m-Y H:i') : 'N/A';
                })
                ->addColumn('delivery_date', function ($row) {
                    if ($row->courier_status == 8 && $row->courier_status_date) {
                        return \Carbon\Carbon::parse($row->courier_status_date)->format('d-m-Y H:i');
                    }
                    return 'N/A';
                })
                ->addColumn('shipping_charges_formatted', function ($row) {
                    return '₹' . number_format($row->shipping_charges ?? 0, 2);
                })
                ->rawColumns(['seller_details', 'order_details'])
                ->make(true);
        }
        
        // Get vendors list for filter dropdown (admin/staff only)
        $vendors = [];
        if (in_array($user->type, [0, 2])) {
            $vendors = \App\Models\User::where('type', 1)->select('id', 'name')->orderBy('name')->get();
        }
        
        return view('admin.reports.payment-report', compact('vendors'));
    }

    public function billingInvoice(Request $request)
    {
        $user = auth()->user();
        
        if (!in_array($user->type, [0,1,2])) {
            abort(403, 'Access denied.');
        }

        // Generate invoices for previous month (if not already generated)
        $this->generateMonthlyInvoices();

        if ($request->ajax()) {
            $query = \App\Models\Invoice::with('user:id,name,email,mobile_no,state')
                ->orderBy('created_at', 'desc');

            if ($user->type == 1) {
                $query->where('user_id', $user->id);
            }
            else {
                $query->whereHas('user', function ($q) {
                    $q->where('type', 1);
                });
            }

            if ($request->filled('vendor_id')) {
                $query->where('user_id', $request->vendor_id);
            }

            if ($request->filled('invoice_period')) {
                $query->where('invoice_period', $request->invoice_period);
            }

            if ($request->filled('from_date') && $request->filled('to_date')) {
                $query->whereBetween('invoice_date', [
                    $request->from_date . ' 00:00:00',
                    $request->to_date . ' 23:59:59'
                ]);
            }

            return datatables()->of($query)
                ->addIndexColumn()
                ->filterColumn('vendor_name', function ($query, $keyword) {
                    $query->whereHas('user', function ($q) use ($keyword) {
                        $q->where('name', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('vendor_email', function ($query, $keyword) {
                    $query->whereHas('user', function ($q) use ($keyword) {
                        $q->where('email', 'like', "%{$keyword}%");
                    });
                })
                ->filterColumn('invoice_number', function ($query, $keyword) {
                    $query->where('invoice_number', 'like', "%{$keyword}%");
                })
                ->filterColumn('invoice_state', function ($query, $keyword) {
                    $query->where('invoice_state', 'like', "%{$keyword}%");
                })
                ->filterColumn('invoice_date_formatted', function ($query, $keyword) {
                    $query->whereDate('invoice_date', $keyword);
                })
                ->filterColumn('invoice_period', function ($query, $keyword) {
                    $query->where('invoice_period', 'like', "%{$keyword}%");
                })
                ->filterColumn('invoice_amount_formatted', function ($query, $keyword) {
                    $keyword = trim(str_replace(['₹', ',', ' '], '', $keyword));
                    if ($keyword !== '' && is_numeric($keyword)) {
                        $query->where('invoice_amount', '=', $keyword);
                    } else if ($keyword !== '') {
                        $query->where('invoice_amount', 'like', "%{$keyword}%");
                    }
                })
                ->addColumn('vendor_name', function ($row) {
                    return $row->user->name ?? 'N/A';
                })
                ->addColumn('vendor_email', function ($row) {
                    return $row->user->email ?? 'N/A';
                })
                ->addColumn('invoice_number', function ($row) {
                    return $row->invoice_number ?? 'N/A';
                })
                ->addColumn('invoice_state', function ($row) {
                    return $row->invoice_state ?? 'N/A';
                })
                ->addColumn('invoice_date_formatted', function ($row) {
                    return $row->invoice_date ? $row->invoice_date->format('d-m-Y') : 'N/A';
                })
                ->addColumn('invoice_period', function ($row) {
                    return $row->invoice_period ?? 'N/A';
                })
                ->addColumn('invoice_amount_formatted', function ($row) {
                    return '₹' . number_format($row->invoice_amount ?? 0, 2);
                })
                ->addColumn('action', function ($row) {
                    return '
                        <a href="' .  route('admin.reports.invoice.pdf', $row->id) . '" 
                        class="btn btn-sm btn-danger" target="_blank">
                            <i class="bx bxs-file-pdf me-1"></i>PDF
                        </a>
                        <a href="' . route('admin.reports.invoice.excel', $row->id) . '" 
                        class="btn btn-sm btn-success">
                            <i class="bx bxs-file me-1"></i>Excel
                        </a>                    ';
                })
                ->rawColumns(['action'])
                ->make(true);
        }

        $vendors = \App\Models\User::where('type', 1)->select('id', 'name')->orderBy('name')->get();
        
        return view('admin.reports.billing-invoice', compact('vendors'));
    }

    /**
     * Generate monthly invoices for all vendors for the previous month.
     */
    private function generateMonthlyInvoices()
    {
        $now = \Carbon\Carbon::now();
        $lastMonth = $now->copy()->subMonth();
        $lastMonthStart = $lastMonth->copy()->startOfMonth();
        $lastMonthEnd = $lastMonth->copy()->endOfMonth()->endOfDay();
        
        $invoicePeriod = $lastMonth->format('F Y');
        
        $invoiceDate = $now->copy()->startOfMonth()->toDateString();
        
        // Financial year calculation
        // FY starts in April. If current month >= April, FY = currentYear-nextYear
        // If current month < April, FY = prevYear-currentYear
        $fyStartYear = $lastMonth->month >= 4 ? $lastMonth->year : $lastMonth->year - 1;
        $fyEndYear = $fyStartYear + 1;
        $financialYear = $fyStartYear . '-' . $fyEndYear;
        
        // Get all vendors (type = 1)
        $vendors = \App\Models\User::where('type', 1)->get();
        // dd($vendors);
        
        foreach ($vendors as $vendor) {
            // Check if invoice already exists for this vendor and period
            $existingInvoice = \App\Models\Invoice::where('user_id', $vendor->id)
                ->where('invoice_period', $invoicePeriod)
                ->first();
            
            if ($existingInvoice) {
                continue; // Skip if already generated
            }
            
            // Calculate total shipping charges for previous month
            $totalShippingCharges = \App\Models\Courier::where('vendor_id', $vendor->id)
                ->whereBetween('created_at', [$lastMonthStart, $lastMonthEnd])
                ->sum('shipping_charges');
            
            // Only create invoice if there are charges
            if ($totalShippingCharges > 0) {
                // Generate invoice number: FY/sequential (e.g. 2025-2026/01)
                $lastInvoice = \App\Models\Invoice::where('invoice_number', 'like', $financialYear . '/%')
                    ->orderByRaw("CAST(SUBSTRING_INDEX(invoice_number, '/', -1) AS UNSIGNED) DESC")
                    ->first();
                
                $nextNumber = 1;
                if ($lastInvoice) {
                    $parts = explode('/', $lastInvoice->invoice_number);
                    $nextNumber = (int) end($parts) + 1;
                }
                
                $invoiceNumber = $financialYear . '/' . str_pad($nextNumber, 2, '0', STR_PAD_LEFT);
                
                \App\Models\Invoice::create([
                    'user_id' => $vendor->id,
                    'invoice_number' => $invoiceNumber,
                    'invoice_state' => $vendor->state ?? 'N/A',
                    'invoice_date' => $invoiceDate,
                    'invoice_period' => $invoicePeriod,
                    'invoice_amount' => $totalShippingCharges,
                ]);
            }
        }
    }

    public function invoicePdf($id)
    {
        $user = auth()->user();
        $invoice = \App\Models\Invoice::with('user')->findOrFail($id);
    
        if ($user->type == 1 && $invoice->user_id != $user->id) {
            abort(403, 'Access denied.');
        }

        if (!in_array($user->type, [0, 1, 2])) {
            abort(403, 'Access denied.');
        }
    
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('admin.reports.invoice_pdf', compact('invoice'))
            ->setPaper('a4', 'portrait')
            ->setOptions([
                'isHtml5ParserEnabled' => true,
                'isRemoteEnabled'      => true,   // needed to load logo image
                'defaultFont'          => 'DejaVu Sans',
                'dpi'                  => 150,
            ]);
    
        $filename = 'invoice-' . str_replace(['/', '\\'], '-', $invoice->invoice_number) . '.pdf';

        return $pdf->download($filename);    
    }

    public function invoiceExcel($id)
    {
        $user = auth()->user();
        $invoice = \App\Models\Invoice::with('user')->findOrFail($id);

        if ($user->type == 1 && $invoice->user_id != $user->id) {
            abort(403, 'Access denied.');
        }
    
        if (!in_array($user->type, [0, 1, 2])) {
            abort(403, 'Access denied.');
        }
    
        $filename = 'invoice-' . str_replace(['/', '\\'], '-', $invoice->invoice_number) . '.xlsx';
    
        return \Maatwebsite\Excel\Facades\Excel::download(
            new \App\Exports\InvoiceExport($invoice),
            $filename
        );
    }

    // Filter options helpers
    private function getVendors()
    {
        return \App\Models\User::whereIn('type', [1])
            ->select('id', 'name')
            ->orderBy('name')
            ->get();
    }

    private function getCourierStatuses()
    {
        return [
            1 => 'Shipment Created',
            2 => 'Cancelled',
            5 => 'In Transit',
            7 => 'Out for Delivery',
            8 => 'Delivered',
            9 => 'RTO',
            10 => 'RTO In Transit',
            13 => 'RTO Delivered',
            14 => 'NDR',
        ];
    }

    public function getFilterOptions(Request $request)
    {
        if ($request->ajax()) {
            $type = $request->get('type');
            switch ($type) {
                case 'vendors':
                    return response()->json($this->getVendors());
                case 'payment_methods':
                    return response()->json(\App\Models\Courier::distinct()->pluck('payment_method')->filter());
                case 'courier_categories':
                    return response()->json(\App\Models\Courier::distinct()->pluck('courier_category')->filter());
                case 'courier_companies':
                    return response()->json(['Xpressbees', 'DTDC', 'Delhivery', 'Ekart']);
                case 'courier_statuses':
                default:
                    return response()->json($this->getCourierStatuses());
            }
        }
        return response()->json([], 400);
    }

    
}
