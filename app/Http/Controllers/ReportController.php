<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\support\facades\Log;

class ReportController extends Controller
{
    public function orderReport(Request $request)
    {
        if ($request->ajax()) {
            // Debug: Log incoming request parameters
            // Log::info('OrderReport filters received:', $request->all());
            // Get current user
            $user = auth()->user();
            
            // Initialize query builder for courier orders
            $query = \App\Models\Courier::query()
                ->with([
                    'shippingDetail:id,courier_id,first_name,last_name,phone,address_1,city,state,pin_code',
                    'warehouse:id,warehouse_name,contact_name,contact_number',
                    'vendor:id,name,email,mobile_no',
                    'products:id,courier_id,amount'
                ]);
            
            // Apply filtering based on user type
            // Type 0 and 2: Show all orders (Admin and Staff)
            // Type 1: Show only user's own orders (Vendor)
            if ($user->type == 1) {
                $query->where('vendor_id', $user->id);
            }
            
            // Apply custom filters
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
            
            return datatables()->of($query)
                ->addIndexColumn()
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
                    return '<strong>Total Products:</strong> ' . $row->products->count();
                })
                ->addColumn('payment', function ($row) {
                    return '<strong>Method:</strong> ' . $row->payment_method . '<br>' .
                           '<strong>Amount:</strong> ₹' . number_format($row->products->sum('amount'), 2);
                })
                ->addColumn('warehouse_name' , function ($row){
                    return $row->warehouse->warehouse_name ?? 'N/A';
                })
                ->addColumn('courier_status', function ($row) {
                    $statusLabels = [
                        1 => 'Shippment Created',
                        2 => 'Cancelled',
                        5 => 'In Transit',
                        7 => 'Out for Delivery',
                        8 => 'Delivered',
                        9 => 'RTO',
                        10 => 'RTO In Transit',
                        13 => 'RTO Delivered',
                        14 => 'NDR',

                    ];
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
            
            return datatables()->of($query)
                ->addIndexColumn()
                ->addColumn('wallet_balance_formatted', function ($row) {
                    return '₹' . number_format($row->wallet_balance, 2);
                })
                ->addColumn('action', function ($row) {
                    return '<a href="' . route('admin.reports.passbook.vendor', $row->id) . '" class="btn btn-sm btn-sucess">Passbook</a>';
                })
                ->rawColumns(['action'])
                ->make(true);
        }
        
        return view('admin.reports.passbook');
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
            
            return datatables()->of($query)
                ->addIndexColumn()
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
    public function rechargeHistory()
    {
        // Recharge History functionality will be implemented here
    }

    public function paymentReport()
    {
        // Payment Report functionality will be implemented here
    }

    public function billingInvoice()
    {
        // Billing Invoice functionality will be implemented here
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
