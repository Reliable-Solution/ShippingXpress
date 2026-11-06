<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorPaymentRequest;
use App\Models\Courier;
use App\Models\RechargeHistory;
use App\Models\Passbook;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Razorpay\Api\Api;
use App\Helpers\NotificationHelper;

class VendorPaymentRequestController extends Controller
{
    public function index()
    {
        $vendorId = Auth::user()->id;
        
        // Calculated based on specific user instruction
        $codBalance = Courier::where('vendor_id', $vendorId)
            ->where('payment_method', 'COD')
            ->where('courier_status', 8)
            ->where('remittances_status', 'Pending')
            ->where('is_deleted', 0)
            ->selectRaw('SUM(cod_amt - cod_utilize) as available_balance')
            ->first()->available_balance ?? 0;
        // dd($codBalance);
        // Original logic for backward compatibility/reference if needed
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
        return view('admin.vendor_payment_requests.index', compact('totalDue', 'requests', 'codBalance'));
    }

    /**
     * Initiate Razorpay Payment
     */
    public function initiateRazorpay(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);

        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));
        $user = Auth::user();
        
        $orderData = [
            'receipt'         => 'rcpt_' . time(),
            'amount'          => $request->amount * 100, // in paise
            'currency'        => 'INR',
            'payment_capture' => 1 // auto capture
        ];

        try {
            $razorpayOrder = $api->order->create($orderData);
            return response()->json([
                'id' => $razorpayOrder['id'],
                'amount' => $orderData['amount'],
                'key' => env('RAZORPAY_KEY'),
                'user' => [
                    'name' => $user->name,
                    'email' => $user->email,
                    'contact' => $user->mobile,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Verify Razorpay Payment and Update Wallet
     */
    public function verifyRazorpay(Request $request)
    {
        $api = new Api(env('RAZORPAY_KEY'), env('RAZORPAY_SECRET'));

        try {
            $attributes = [
                'razorpay_order_id' => $request->razorpay_order_id,
                'razorpay_payment_id' => $request->razorpay_payment_id,
                'razorpay_signature' => $request->razorpay_signature
            ];

            $api->utility->verifyPaymentSignature($attributes);

            DB::beginTransaction();
            $user = Auth::user();
            $user->wallet_balance += $request->total_amount;
            $user->save();

            // Record Recharge History
            RechargeHistory::create([
                'user_id' => $user->id,
                'date' => now(),
                'transaction_type' => 'Wallet Recharge',
                'amount' => $request->total_amount,
                'order_id' => $request->razorpay_order_id,
                'txn_no' => $request->razorpay_payment_id,
                'payment_mode' => 'Online',
                'payment_company' => 'Razorpay',
                'payment_status' => 'success',
                'notes' => 'Razorpay recharge' . ($request->cod_util > 0 ? " (incl. ₹{$request->cod_util} COD utilisation)" : "")
            ]);

            // Create Passbook Entry
            Passbook::create([
                'user_id' => $user->id,
                'description' => 'Online Wallet Recharge via Razorpay',
                'credit' => $request->total_amount,
                'debit' => 0,
                'balance' => $user->wallet_balance,
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            // Handle COD Utilisation Sequential Deduction
            if ($request->cod_util > 0) {
                $remaining = $request->cod_util;
                $couriers = Courier::where('vendor_id', $user->id)
                    ->where('payment_method', 'COD')
                    ->where('courier_status', 8)
                    ->where('remittances_status', 'Pending')
                    ->where('is_deleted', 0)
                    ->orderBy('created_at', 'asc')
                    ->get();

                foreach ($couriers as $courier) {
                    if ($remaining <= 0) break;
                    
                    $availableFromThis = $courier->cod_amt - $courier->cod_utilize;
                    
                    if ($availableFromThis > 0) {
                        $utilFromThis = min($remaining, $availableFromThis);
                        $courier->cod_utilize += $utilFromThis;
                        $remaining -= $utilFromThis;
                        $courier->save();
                    }
                }
            }
            
            // Notify User about successful recharge
            NotificationHelper::send(
                $user->id,
                'Wallet Recharged',
                "Your wallet has been recharged with ₹" . number_format($request->total_amount, 2),
                'wallet',
                route('admin.reports.rechargeHistory')
            );

            DB::commit();
            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['status' => 'error', 'message' => $e->getMessage()], 400);
        }
    }

    /**
     * Utilize COD Balance for Wallet Recharge
     */
    public function utilizeCod(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
        ]);
        // dd($request->all());
        $vendorId = Auth::user()->id;
        // dd($vendorId);
        $codBalance = Courier::where('vendor_id', $vendorId)
            ->where('payment_method', 'COD')
            ->where('courier_status', 8)
            ->where('remittances_status', 'Pending')
            ->where('is_deleted', 0)
            ->selectRaw('SUM(cod_amt - cod_utilize) as available_balance')
            ->first()->available_balance ?? 0;

        if ($request->amount > $codBalance) {
            return back()->with('error', 'Insufficient COD balance.');
        }

        // Sequential Deduction Logic
        DB::beginTransaction();
        try {
            $user = Auth::user();
            $user->wallet_balance += $request->amount;
            $user->save();

            $remaining = $request->amount;
            $couriers = Courier::where('vendor_id', $vendorId)
                ->where('payment_method', 'COD')
                ->where('courier_status', 8)
                ->where('remittances_status', 'Pending')
                ->where('is_deleted', 0)
                ->orderBy('created_at', 'asc')
                ->get();

            foreach ($couriers as $courier) {
                if ($remaining <= 0) break;
                
                $availableFromThis = $courier->cod_amt - $courier->cod_utilize;
                
                if ($availableFromThis > 0) {
                    $utilFromThis = min($remaining, $availableFromThis);
                    $courier->cod_utilize += $utilFromThis;
                    $remaining -= $utilFromThis;
                    $courier->save();
                }
            }

            // Record Recharge History
            RechargeHistory::create([
                'user_id' => $user->id,
                'date' => now(),
                'transaction_type' => 'Wallet Recharge',
                'amount' => $request->amount,
                'payment_mode' => 'COD Balance',
                'payment_status' => 'pending',
                'notes' => 'Recharged using COD balance utilisation',
                'created_at' => now(),
                'updated_at' => now(),
            ]);

            $New_walletBalance = $user->wallet_balance + $request->amount;
            //RE ord passbook
            Passbook::create([
                'user_id' => $user->id,
                'description' => 'Recharged using COD balance utilisation',
                'credit' => $request->amount,
                'debit' => 0,
                'balance' => $New_walletBalance,
                'created_at' => now(),
                'updated_at' => now(),
            ]);


            // Notify User about successful recharge
            NotificationHelper::send(
                $user->id,
                'Wallet Recharged',
                "Your wallet has been recharged with ₹" . number_format($request->amount, 2),
                'wallet',
                route('admin.reports.rechargeHistory')
            );

            DB::commit();
            return back()->with('success', 'Wallet recharged using COD balance.');
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Failed to utilize COD balance.');
        }
    }

}