<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CreditNote;
use App\Models\User;
use App\Models\Passbook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use DataTables;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\CreditNoteExport;
use Barryvdh\DomPDF\Facade\Pdf;

class CreditNoteController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $userType = Auth::user()->type;

        if ($request->ajax()) {
            $query = CreditNote::with('user:id,name,company,state')->latest();

            // If vendor, show only their credit notes
            if ($userType == 1) {
                $query->where('user_id', Auth::id());
            }

            return DataTables::of($query)
                ->addIndexColumn()
                ->addColumn('user_name', function ($row) {
                    return $row->user->name ?? 'N/A';
                })
                ->addColumn('user_company', function ($row) {
                    return $row->user->company ?? 'N/A';
                })
                ->addColumn('created_date', function ($row) {
                    return $row->created_at->format('d-m-Y H:i');
                })
            ->addColumn('action', function ($row) {
                $userType = Auth::user()->type;
                $actions = '<div style="display:flex; align-items:center; gap:6px;">';

                // Edit & Delete — only for type 0 (Admin) and type 2
                if (in_array($userType, [0, 2])) {
                    $editUrl = route('admin.credit-notes.edit', $row->id);

                    $actions .= '<a href="' . $editUrl . '" class="btn-action btn-edit" title="Edit" style="padding:5px 8px;">';
                    $actions .= '<i class="bx bx-edit-alt"></i></a>';

                    $actions .= '<button onclick="deleteCreditNote(' . $row->id . ')" class="btn-action btn-delete" title="Delete" style="padding:5px 8px;">';
                    $actions .= '<i class="bx bx-trash"></i></button>';
                }

                // PDF & Excel — visible to all user types
                $pdfUrl   = route('admin.credit-notes.exportPdf', $row->id);
                $excelUrl = route('admin.credit-notes.exportExcel') . '?credit_note_id=' . $row->id;

                $actions .= '<a href="' . $pdfUrl . '" class="btn-action btn-delete d-none d-lg-table-cell" title="Download PDF" style="padding:5px 8px;">';
                $actions .= '<i class="fa fa-file-pdf"></i></a>';

                $actions .= '<a href="' . $excelUrl . '" class="btn-action btn-view d-none d-lg-table-cell" title="Download Excel" style="padding:5px 8px;">';
                $actions .= '<i class="bx bx-spreadsheet"></i></a>';

                $actions .= '</div>';

                return $actions;
            })                
            ->rawColumns(['action'])
                ->make(true);
        }

        return view('admin.credit-notes.index');
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Only admin can create
        if (Auth::user()->type != 0) {
            abort(403, 'Unauthorized');
        }

        $vendors = User::where('type', 1)->select('id', 'name', 'company', 'state')->get();
        return view('admin.credit-notes.create', compact('vendors'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Only admin can create
        if (Auth::user()->type != 0) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'awb_numbers' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        // Get vendor details
        $vendor = User::find($request->user_id);
        $amount = floatval($request->amount);
        
        // Check if vendor state is Gujarat
        $isGujarat = strtolower(trim($vendor->state ?? '')) === 'gujarat';
        
        if ($isGujarat) {
            // CGST + SGST (9% each)
            $cgst = round($amount * 9 / 100, 2);
            $sgst = round($amount * 9 / 100, 2);
            $igst = 0.00;
        } else {
            // IGST (18%)
            $cgst = 0.00;
            $sgst = 0.00;
            $igst = round($amount * 18 / 100, 2);
        }
        
        $netAmount = round($amount + $cgst + $sgst + $igst, 2);

        // Clean and format AWB numbers
        $awbNumbers = str_replace(' ', '', $request->awb_numbers);

        CreditNote::create([
            'user_id' => $request->user_id,
            'awb_number' => $awbNumbers,
            'amount' => $amount,
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'net_amount' => $netAmount,
        ]);

        // Update user wallet balance
        $user = User::find($request->user_id);
        $currentBalance = $user->wallet_balance ?? 0;
        $newBalance = $currentBalance + $netAmount;
        $user->update(['wallet_balance' => $newBalance]);

        // Create passbook entry
        Passbook::create([
            'user_id' => $request->user_id,
            'description' => 'Amount added by Credit Note',
            'credit' => $netAmount,
            'debit' => 0,
            'balance' => $newBalance,
        ]);


        return redirect()->route('admin.credit-notes.index')
            ->with('success', 'Credit Note created successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $creditNote = CreditNote::with('user')->findOrFail($id);
        
        // Check permissions
        if (Auth::user()->type == 1 && $creditNote->user_id != Auth::id()) {
            abort(403, 'Unauthorized');
        }

        return view('admin.credit-notes.show', compact('creditNote'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        // Only admin can edit
        if (Auth::user()->type != 0) {
            abort(403, 'Unauthorized');
        }

        $creditNote = CreditNote::with('user')->findOrFail($id);
        $vendors = User::where('type', 1)->select('id', 'name', 'company', 'state')->get();
        
        return view('admin.credit-notes.edit', compact('creditNote', 'vendors'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Only admin can update
        if (Auth::user()->type != 0) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'user_id' => 'required|exists:users,id',
            'awb_numbers' => 'required|string',
            'amount' => 'required|numeric|min:0',
        ]);

        $creditNote = CreditNote::findOrFail($id);
        $oldNetAmount = $creditNote->net_amount;
        
        // Get vendor details
        $vendor = User::find($request->user_id);
        $amount = floatval($request->amount);
        
        // Check if vendor state is Gujarat
        $isGujarat = strtolower(trim($vendor->state ?? '')) === 'gujarat';
        
        if ($isGujarat) {
            // CGST + SGST (9% each)
            $cgst = round($amount * 9 / 100, 2);
            $sgst = round($amount * 9 / 100, 2);
            $igst = 0.00;
        } else {
            // IGST (18%)
            $cgst = 0.00;
            $sgst = 0.00;
            $igst = round($amount * 18 / 100, 2);
        }
        
        $netAmount = round($amount + $cgst + $sgst + $igst, 2);

        // Clean and format AWB numbers
        $awbNumbers = str_replace(' ', '', $request->awb_numbers);

        $creditNote->update([
            'user_id' => $request->user_id,
            'awb_number' => $awbNumbers,
            'amount' => $amount,
            'cgst' => $cgst,
            'sgst' => $sgst,
            'igst' => $igst,
            'net_amount' => $netAmount,
        ]);

        // If net amount changed, update wallet and create passbook entry
        if ($oldNetAmount != $netAmount) {
            $difference = $netAmount - $oldNetAmount;
            
            // Update user wallet balance
            $user = User::find($request->user_id);
            $currentBalance = $user->wallet_balance ?? 0;
            $newBalance = $currentBalance + $difference;
            $user->update(['wallet_balance' => $newBalance]);
            
            // Create passbook entry
            if ($difference > 0) {
                Passbook::create([
                    'user_id' => $request->user_id,
                    'description' => 'Amount added by Credit Note',
                    'credit' => $difference,
                    'debit' => 0,
                    'balance' => $newBalance,
                ]);
            } else {
                Passbook::create([
                    'user_id' => $request->user_id,
                    'description' => 'Amount deducted by Credit Note',
                    'credit' => 0,
                    'debit' => abs($difference),
                    'balance' => $newBalance,
                ]);
            }
        }

        return redirect()->route('admin.credit-notes.index')
            ->with('success', 'Credit Note updated successfully');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        // Only admin can delete
        if (Auth::user()->type != 0) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
        }

        try {
            $creditNote = CreditNote::findOrFail($id);
            $creditNote->delete();

            return response()->json(['success' => true, 'message' => 'Credit Note deleted successfully']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error deleting credit note']);
        }
    }

    /**
     * Search vendors for dropdown
     */
    public function searchVendors(Request $request)
    {
        $search = $request->get('q', '');
        
        $vendors = User::where('type', 1)
            ->where(function($query) use ($search) {
                if ($search) {
                    $query->where('name', 'LIKE', "%{$search}%")
                          ->orWhere('company', 'LIKE', "%{$search}%");
                }
            })
            ->select('id', 'name', 'company', 'state')
            ->limit(10)
            ->get();

        return response()->json($vendors);
    }

    /**
     * Export credit notes to Excel
     */
    public function exportExcel(Request $request)
    {
        $userType = Auth::user()->type;
        
        $query = CreditNote::with('user:id,name,company,state');
        
        // If vendor, show only their credit notes
        if ($userType == 1) {
            $query->where('user_id', Auth::id());
        }
        
        // Check if single credit note export
        if ($request->filled('credit_note_id')) {
            $creditNote = $query->where('id', $request->credit_note_id)->first();
            if (!$creditNote) {
                return redirect()->back()->with('error', 'Credit note not found.');
            }
            $creditNotes = collect([$creditNote]);
            $filename = 'credit-note-' . str_pad($creditNote->id, 6, '0', STR_PAD_LEFT) . '-' . date('Ymd-His') . '.xlsx';
        } else {
            // Apply filters if provided for bulk export
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }
            if ($request->filled('vendor_id')) {
                $query->where('user_id', $request->vendor_id);
            }
            
            $creditNotes = $query->orderBy('created_at', 'desc')->get();
            $filename = 'credit-notes-' . date('Ymd-His') . '.xlsx';
        }
        
        return Excel::download(
            new CreditNoteExport($creditNotes),
            $filename
        );
    }

    /**
     * Export credit note as PDF invoice
     */
    public function exportPdf(Request $request, $id = null)
    {
        if ($id) {
            // Single credit note PDF
            $creditNote = CreditNote::with('user')->findOrFail($id);
            
            // Check permissions
            if (Auth::user()->type == 1 && $creditNote->user_id != Auth::id()) {
                abort(403, 'Unauthorized');
            }
            
            // Read the logo file and encode it as a data URI
            $generalSetting = \App\Models\GeneralSetting::first();
            $logoFile = ($generalSetting && $generalSetting->company_logo) ? 'img/' . $generalSetting->company_logo : 'img/logo-dark.png';
            $logoPath = public_path($logoFile);
            if (!file_exists($logoPath)) {
                $logoPath = public_path('img/logo-dark.png');
            }
            $logoDataUri = null;
            if (file_exists($logoPath)) {
                $logoData = file_get_contents($logoPath);
                $logoBase64 = base64_encode($logoData);
                $logoMime = mime_content_type($logoPath);
                $logoDataUri = 'data:' . $logoMime . ';base64,' . $logoBase64;
            }
            
            $pdf = PDF::loadView('admin.credit-notes.invoice_pdf', compact('creditNote', 'logoDataUri'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'DejaVu Sans',
                ]);
            
            return $pdf->download('credit-note-' . str_pad($creditNote->id, 6, '0', STR_PAD_LEFT) . '.pdf');
        } else {
            // Multiple credit notes PDF (bulk export)
            $userType = Auth::user()->type;
            
            $query = CreditNote::with('user');
            
            // If vendor, show only their credit notes
            if ($userType == 1) {
                $query->where('user_id', Auth::id());
            }
            
            // Apply filters if provided
            if ($request->filled('from_date')) {
                $query->whereDate('created_at', '>=', $request->from_date);
            }
            if ($request->filled('to_date')) {
                $query->whereDate('created_at', '<=', $request->to_date);
            }
            if ($request->filled('vendor_id')) {
                $query->where('user_id', $request->vendor_id);
            }
            
            $creditNotes = $query->orderBy('created_at', 'desc')->get();
            
            if ($creditNotes->isEmpty()) {
                return redirect()->back()->with('error', 'No credit notes found to export.');
            }
            
            // Read the logo file and encode it as a data URI
            $generalSetting = \App\Models\GeneralSetting::first();
            $logoFile = ($generalSetting && $generalSetting->company_logo) ? 'img/' . $generalSetting->company_logo : 'img/logo-dark.png';
            $logoPath = public_path($logoFile);
            if (!file_exists($logoPath)) {
                $logoPath = public_path('img/logo-dark.png');
            }
            $logoDataUri = null;
            if (file_exists($logoPath)) {
                $logoData = file_get_contents($logoPath);
                $logoBase64 = base64_encode($logoData);
                $logoMime = mime_content_type($logoPath);
                $logoDataUri = 'data:' . $logoMime . ';base64,' . $logoBase64;
            }
            
            $pdf = PDF::loadView('admin.credit-notes.bulk_invoice_pdf', compact('creditNotes', 'logoDataUri'))
                ->setPaper('a4', 'portrait')
                ->setOptions([
                    'isHtml5ParserEnabled' => true,
                    'isRemoteEnabled' => true,
                    'defaultFont' => 'DejaVu Sans',
                ]);
            
            return $pdf->download('credit-notes-bulk-' . date('Ymd-His') . '.pdf');
        }
    }

    /**
     * Get details of Courier Order by AWB number
     */
    public function getAwbDetails(Request $request)
    {
        $awb = trim($request->input('awb'));
        if (empty($awb)) {
            return response()->json(['status' => false, 'message' => 'AWB number is required']);
        }

        $courier = \App\Models\Courier::where('awb_number', $awb)
            ->with(['vendor', 'products'])
            ->first();

        if (!$courier) {
            return response()->json(['status' => false, 'message' => 'AWB not found']);
        }

        $vendorName = $courier->vendor ? ($courier->vendor->name . ($courier->vendor->company ? ' (' . $courier->vendor->company . ')' : '')) : 'N/A';
        $vendorId = $courier->vendor_id;
        $vendorState = $courier->vendor->state ?? '';

        // Product details string
        $products = [];
        foreach ($courier->products as $product) {
            $products[] = ($product->name ?? 'Product') . ' (Qty: ' . ($product->qty ?? 1) . ', Price: ₹' . ($product->amount ?? 0) . ', SKU: ' . ($product->sku ?? '-') . ')';
        }
        $productDetails = implode(', ', $products);

        $shippingCharges = floatval($courier->shipping_charges);
        $grandTotal = floatval($courier->products->sum(function ($p) {
            return ($p->qty ?? 1) * ($p->amount ?? 0);
        }));
        if ($courier->payment_method == 'COD' && $courier->cod_amt > 0) {
            $grandTotal = floatval($courier->cod_amt);
        }

        return response()->json([
            'status' => true,
            'vendor_id' => $vendorId,
            'vendor_name' => $vendorName,
            'vendor_state' => $vendorState,
            'product_details' => $productDetails,
            'shipping_charges' => $shippingCharges,
            'grand_total' => $grandTotal,
            'suggested_amount' => $shippingCharges > 0 ? $shippingCharges : $grandTotal
        ]);
    }
}