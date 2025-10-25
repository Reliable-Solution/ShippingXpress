<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorPaymentRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendorPaymentRequestController extends Controller
{
    public function index()
    {
        $vendorId = Auth::user()->id;
        $RemittedPendingTill = DB::select("
            SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS RemittedPendingTill
            FROM couriers
            JOIN courier_products ON courier_products.courier_id = couriers.id
            JOIN remittances ON remittances.awb = couriers.awb_number
            WHERE couriers.payment_method = 'COD'
            AND couriers.is_deleted = 0
            AND (remittances.status IS NULL OR remittances.status = 'pending')
            AND vendor_id = $vendorId
        ");
        $totalDue = $RemittedPendingTill[0]->RemittedPendingTill ?? 0;
        $requests = VendorPaymentRequest::where('vendor_id', $vendorId)->orderBy('id', 'desc')->get();
        return view('admin.vendor_payment_requests.index', compact('totalDue', 'requests'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);
        $vendorId = Auth::user()->id;
        $RemittedPendingTill = DB::select("
            SELECT (SUM(courier_products.amount) - SUM(remittances.shipping_charge)) AS RemittedPendingTill
            FROM couriers
            JOIN courier_products ON courier_products.courier_id = couriers.id
            JOIN remittances ON remittances.awb = couriers.awb_number
            WHERE couriers.payment_method = 'COD'
            AND couriers.is_deleted = 0
            AND (remittances.status IS NULL OR remittances.status = 'pending')
            AND vendor_id = $vendorId
        ");
        $totalDue = $RemittedPendingTill[0]->RemittedPendingTill ?? 0;

        if ($request->amount > $totalDue) {
            return back()->with('error', 'Requested amount exceeds your total due.');
        }

        VendorPaymentRequest::create([
            'vendor_id' => $vendorId,
            'amount' => $request->amount,
        ]);
        return back()->with('success', 'Payment request submitted.');
    }

    public function update(Request $request, $id)
    {
        $req = VendorPaymentRequest::findOrFail($id);
        $req->status = $request->status;
        $req->remarks = $request->remarks;
        $req->save();
        return back()->with('success', 'Request updated.');
    }

    public function adminList(Request $request)
    {
        if (Auth::user()->type != 0) {
            abort(403, 'Unauthorized action.');
        }
        $status = $request->get('status');
        $query = VendorPaymentRequest::with('vendor');
        if ($status) {
            $query->where('status', $status);
        }
        $requests = $query->orderBy('created_at', 'desc')->get();

        $pendingCount = VendorPaymentRequest::where('status', 'pending')->count();
        $doneCount = VendorPaymentRequest::where('status', 'approved')->count();
        $rejectedCount = VendorPaymentRequest::where('status', 'rejected')->count();

        return view('admin.vendor_payment_requests.admin_list', compact('requests', 'pendingCount', 'doneCount', 'rejectedCount', 'status'));
    }

    public function adminApprove(Request $request, $id)
    {
        $req = VendorPaymentRequest::findOrFail($id);
        $req->status = $request->status;
        $req->remarks = $request->remarks;
        $req->pay_amount = $request->amount;
        $req->transaction_no = $request->transaction_no;

        if ($request->hasFile('proof_image')) {
            $path = $request->file('proof_image')->store('payment_proofs', 'public');
            $req->proof_image = $path;
        }

        $req->save();
        return back()->with('success', 'Request updated.');
    }

    public function vendorAjaxList(Request $request)
    {
        $vendorId = \Auth::user()->id;
        $requests = VendorPaymentRequest::where('vendor_id', $vendorId)
            ->orderBy('id', 'desc');

        return datatables()->of($requests)
            ->addColumn('status_badge', function($row) {
                if ($row->status == 'pending') return '<span class="badge bg-warning">Pending</span>';
                if ($row->status == 'approved') return '<span class="badge bg-success">Approved</span>';
                return '<span class="badge bg-danger">Rejected</span>';
            })
            ->addColumn('proof', function($row) {
                if ($row->proof_image) {
                    return '<a href="'.asset('storage/'.$row->proof_image).'" target="_blank" class="btn btn-sm btn-outline-info">View</a>';
                }
                return '<span class="text-muted">Not uploaded</span>';
            })
            ->editColumn('created_at', function($row) {
                return \Carbon\Carbon::parse($row->created_at)->format('d M Y, h:i A');
            })
            ->rawColumns(['status_badge', 'proof'])
            ->make(true);
    }
}