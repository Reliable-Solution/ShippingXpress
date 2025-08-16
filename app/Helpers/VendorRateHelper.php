<?php

namespace App\Helpers;

use App\Models\VendorRateCart;
use App\Models\RateCart;

class VendorRateHelper
{
    /**
     * Get vendor rates based on custom logic
     * If vendor has custom rate cart, return custom rates
     * Otherwise, return general rate cart rates
     */
    public static function getVendorRates($vendorId)
    {
        $vendorRateCart = VendorRateCart::where('vendor_id', $vendorId)->first();
        
        if (!$vendorRateCart) {
            // Return default/general rates if no rate cart assigned
            $defaultRateCart = RateCart::where('type', 'regular')->first();
            return $defaultRateCart ? $defaultRateCart->items : collect();
        }
        
        if ($vendorRateCart->is_custom) {
            // Return custom rates for this vendor
            return $vendorRateCart->rateCart->items;
        } else {
            // Return general rate cart rates
            return $vendorRateCart->rateCart->items;
        }
    }

    /**
     * Get vendor rate cart for shipment calculation
     */
    public static function getVendorRateCart($vendorId)
    {
        $vendorRateCart = VendorRateCart::where('vendor_id', $vendorId)->first();
        
        if (!$vendorRateCart) {
            // Return default rate cart if no rate cart assigned
            return RateCart::where('type', 'regular')->first();
        }
        
        return $vendorRateCart->rateCart;
    }

    /**
     * Calculate shipping rate for a vendor based on weight
     */
    public static function calculateShippingRate($vendorId, $weight)
    {
        $rateItems = self::getVendorRates($vendorId);
        
        // Find the appropriate rate based on weight
        $applicableRate = $rateItems->where('weight', '>=', $weight)->sortBy('weight')->first();
        
        if (!$applicableRate) {
            // If no rate found, get the highest weight rate
            $applicableRate = $rateItems->sortByDesc('weight')->first();
        }
        
        return $applicableRate;
    }

    /**
     * Check if vendor has custom rate cart
     */
    public static function hasCustomRateCart($vendorId)
    {
        $vendorRateCart = VendorRateCart::where('vendor_id', $vendorId)->first();
        return $vendorRateCart && $vendorRateCart->is_custom;
    }
} 