<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Passbook;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class VendorPaymentController extends Controller
{
    /**
     * Display the vendor payment form.
     */
    public function index()
    {
        if (Auth::user()->type == 0 || Auth::user()->type == 2) {
            $vendors = User::where('type', 1)->where('status', 1)->orderBy('name', 'asc')->get();
            return view('admin.vendor-payment.index', compact('vendors'));
        }
        abort(403, 'You are not allowed to access this page.');
    }

    /**
     * Store a new vendor payment/wallet adjustment.
     */
    public function store(Request $request)
    {
        if (Auth::user()->type == 0 || Auth::user()->type == 2) {
            $request->validate([
                'user_id' => 'required|exists:users,id',
                'amount' => 'required|numeric|min:0.01',
                'description' => 'required|string|max:255',
            ]);

            try {
                DB::beginTransaction();

                $vendor = User::findOrFail($request->user_id);
                
                // We only allow payments for vendors
                if ($vendor->type != 1) {
                    return back()->with('error', 'Selected user is not a vendor.');
                }

                $amount = floatval($request->amount);
                $oldBalance = floatval($vendor->wallet_balance ?? 0);
                $newBalance = $oldBalance + $amount;

                // Update vendor balance
                $vendor->wallet_balance = $newBalance;
                $vendor->save();

                // Create Passbook entry
                Passbook::create([
                    'user_id' => $vendor->id,
                    'description' => $request->description,
                    'credit' => $amount,
                    'debit' => 0,
                    'balance' => $newBalance,
                ]);

                DB::commit();

                return back()->with('success', "Payment of ₹{$amount} added successfully to {$vendor->name}'s wallet.");

            } catch (\Exception $e) {
                DB::rollBack();
                \Log::error('Vendor Payment Error: ' . $e->getMessage());
                return back()->with('error', 'Something went wrong while processing the payment.');
            }
        }
        abort(403, 'You are not allowed to access this page.');
    }
}
