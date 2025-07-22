<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\VendorRateCart;
use App\Models\RateCart;
use App\Models\Courier;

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

    // Add other vendor-related methods as needed
} 