<?php

namespace App\Helpers;

use App\Models\VendorRateCart;
use App\Models\VendorRateCartAssignment;
use App\Models\RateCart;
use App\Models\RateCartItem;

class VendorRateHelper
{
    /**
     * Get vendor rates based on custom logic
     * If vendor has custom rate cart, return custom rates
     * Otherwise, return assigned rate cart rates or default rates
     */
    public static function getVendorRates($vendorId)
    {
        // First check if vendor has custom rate cart
        $vendorRateCarts = VendorRateCart::where('vendor_id', $vendorId)->get();
        
        if ($vendorRateCarts->count() > 0) {
            // Return custom rates for this vendor
            return $vendorRateCarts;
        }
        
        // Check if vendor has assigned rate cart
        $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
        if ($assignment && !$assignment->is_custom) {
            $rateCart = RateCart::find($assignment->rate_cart_id);
            if ($rateCart) {
                return $rateCart->items;
            }
        }
        
        // Return default/general rates if no rate cart assigned
        $defaultRateCart = RateCart::where('type', 'regular')->first();
        return $defaultRateCart ? $defaultRateCart->items : collect();
    }

    /**
     * Get vendor rate cart for shipment calculation
     */
    public static function getVendorRateCart($vendorId)
    {
        // First check if vendor has custom rate cart
        $vendorRateCarts = VendorRateCart::where('vendor_id', $vendorId)->get();
        
        if ($vendorRateCarts->count() > 0) {
            // Return custom rate cart data
            return $vendorRateCarts;
        }
        
        // Check if vendor has assigned rate cart
        $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
        if ($assignment && !$assignment->is_custom) {
            return RateCart::find($assignment->rate_cart_id);
        }
        
        // Return default rate cart if no rate cart assigned
        return RateCart::where('type', 'regular')->first();
    }

    /**
     * Calculate shipping rate for a vendor based on weight
     */
    public static function calculateShippingRate($vendorId, $weight)
    {
        // First check if vendor has custom rate cart
        $vendorRateCarts = VendorRateCart::where('vendor_id', $vendorId)->get();
        
        if ($vendorRateCarts->count() > 0) {
            // Find the appropriate rate based on weight
            $rateItem = $vendorRateCarts->where('weight', '>=', $weight)->sortBy('weight')->first();
            return $rateItem;
        }
        
        // Check if vendor has assigned rate cart
        $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
        if ($assignment && !$assignment->is_custom) {
            $rateCart = RateCart::find($assignment->rate_cart_id);
            if ($rateCart) {
                return $rateCart->items->where('weight', '>=', $weight)->sortBy('weight')->first();
            }
        }
        
        // Use default rate cart
        $defaultRateCart = RateCart::where('type', 'regular')->first();
        if ($defaultRateCart) {
            return $defaultRateCart->items->where('weight', '>=', $weight)->sortBy('weight')->first();
        }
        
        return null;
    }

    /**
     * Check if vendor has custom rate cart
     */
    public static function hasCustomRateCart($vendorId)
    {
        return VendorRateCart::where('vendor_id', $vendorId)->count() > 0;
    }

    /**
     * Get vendor rate by weight in grams
     * @param int $vendorId
     * @param float $weightInGrams
     * @return mixed
     */
    public static function getVendorRateByWeight($vendorId, $weightInGrams)
    {
        // First check if vendor has custom rate cart
        $vendorRateCarts = VendorRateCart::where('vendor_id', $vendorId)->get();
        
        if ($vendorRateCarts->count() > 0) {
            // Find the appropriate rate based on weight in grams
            $rateItem = $vendorRateCarts->where('weight', '>=', $weightInGrams)->sortBy('weight')->first();
            return $rateItem;
        }
        
        // Check if vendor has assigned rate cart
        $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
        if ($assignment && !$assignment->is_custom) {
            $rateCart = RateCart::find($assignment->rate_cart_id);
            if ($rateCart) {
                return $rateCart->items->where('weight', '>=', $weightInGrams)->sortBy('weight')->first();
            }
        }
        
        // Use default rate cart
        $defaultRateCart = RateCart::where('type', 'regular')->first();
        if ($defaultRateCart) {
            return $defaultRateCart->items->where('weight', '>=', $weightInGrams)->sortBy('weight')->first();
        }
        
        return null;
    }
} 