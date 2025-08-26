<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorRateCart;
use App\Models\VendorRateCartAssignment;
use App\Models\RateCart;
use App\Models\Courier;
use App\Models\User;

class VendorController extends Controller
{
    /**
     * Assign a rate cart to a vendor.
     */
    public function assignRateCart(Request $request, $vendorId)
    {
        $request->validate([
            'rate_cart_id' => 'required|exists:rate_carts,id',
        ]);

        $vendor = Courier::findOrFail($vendorId);
        $rateCartId = $request->input('rate_cart_id');
        $isCustom = $request->input('is_custom', false);

        // Update or create vendor's rate cart assignment
        VendorRateCart::updateOrCreate(
            ['vendor_id' => $vendor->id],
            [
                'rate_cart_id' => $rateCartId,
                'is_custom' => $isCustom,
            ]
        );

        return redirect()->back()->with('success', 'Rate cart assigned to vendor successfully.');
    }

    /**
     * Show vendor rate cart details.
     */
    public function showRateCart($id)
    {
        $vendor = User::findOrFail($id);
        $vendorRateCarts = VendorRateCart::where('vendor_id', $id)->get();
        $vendorRateCartAssignment = VendorRateCartAssignment::where('vendor_id', $id)->first();
        
        // Check if it's an AJAX request (for modal)
        if (request()->ajax()) {
            return view('admin.setting.vendor_rate_cart_modal', compact('vendor', 'vendorRateCarts', 'vendorRateCartAssignment'));
        }
        
        // Return full page view for direct access
        return view('admin.setting.vendor_rate_cart', compact('vendor', 'vendorRateCarts', 'vendorRateCartAssignment'));
    }

    /**
     * Show vendor's own rate cart (for vendor login).
     */
    public function myRateCart()
    {
        $userType = auth()->user()->type;
        $userId = auth()->id();
        
        // Check if user is a vendor
        if ($userType != 1) {
            return redirect()->back()->with('error', 'Access denied. Only vendors can view their rate cart.');
        }
        
        $vendor = auth()->user();
        $vendorRateCarts = VendorRateCart::where('vendor_id', $userId)->get();
        $vendorRateCartAssignment = VendorRateCartAssignment::where('vendor_id', $userId)->first();
        
        return view('admin.setting.vendor_my_rate_cart', compact('vendor', 'vendorRateCarts', 'vendorRateCartAssignment'));
    }
} 