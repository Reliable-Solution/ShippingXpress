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
     * Calculate shipping rate for a vendor based on weight, price and courier type
     * @param int|null $vendorId
     * @param float $weightInGrams
     * @param float $price
     * @param string $courierType (COD or prepaid)
     * @param string $shippingType (surface or air)
     * @return float
     */
    public static function calculateShippingRate($vendorId, $weightInGrams, $price = 0, $courierType = 'prepaid', $shippingType = 'surface')
    {
        $weight = $weightInGrams / 1000;
        $rateItem = null;
        $codCharge = 0;
        $codPercent = 0;
        $codAmount = 0;
        $baseRate = 0;
        
        // If vendor_id is null, use default rate cart
        if ($vendorId === null) {
            $defaultRateCart = RateCart::where('default', 1)->first();
            if ($defaultRateCart) {
                $rateItem = $defaultRateCart->items->where('weight', '>=', $weight)->sortBy('weight')->first();
                if ($rateItem) {
                    $codCharge = $rateItem->cod_charge ?? 0;
                    $codPercent = $rateItem->cod_percent ?? 0;
                    $codAmount = $defaultRateCart->cod_amount ?? 0;
                    
                    // Get base rate based on shipping type
                    if (strtolower($shippingType) === 'air') {
                        $baseRate = $rateItem->air_rate ?? 0;
                    } else {
                        $baseRate = $rateItem->surface_rate ?? 0;
                    }
                }
            }
        } else {
            // First check if vendor has custom rate cart
            $vendorRateCarts = VendorRateCart::with('vendor')->where('vendor_id', $vendorId)->get();
            if ($vendorRateCarts->count() > 0) {
                // Find the appropriate rate based on weight
                $rateItem = $vendorRateCarts->where('weight', '>=', $weight)->sortBy('weight')->first();
                if ($rateItem) {
                    $codCharge = $rateItem->cod_charge ?? 0;
                    $codPercent = $rateItem->cod_percent ?? 0;
                    $codAmount = $rateItem->vendor->cod_amount ?? 0;
                    
                    // Get base rate based on shipping type
                    if (strtolower($shippingType) === 'air') {
                        $baseRate = $rateItem->air_rate ?? 0;
                    } else {
                        $baseRate = $rateItem->surface_rate ?? 0;
                    }
                }
            } else {
                // Check if vendor has assigned rate cart
                $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
                if ($assignment && !$assignment->is_custom) {
                    $rateCart = RateCart::find($assignment->rate_cart_id);
                    if ($rateCart) {
                        $rateItem = $rateCart->items->where('weight', '>=', $weight)->sortBy('weight')->first();
                        if ($rateItem) {
                            $codCharge = $rateItem->cod_charge ?? 0;
                            $codPercent = $rateItem->cod_percent ?? 0;
                            $codAmount = $rateCart->cod_amount ?? 0;
                            
                            // Get base rate based on shipping type
                            if (strtolower($shippingType) === 'air') {
                                $baseRate = $rateItem->air_rate ?? 0;
                            } else {
                                $baseRate = $rateItem->surface_rate ?? 0;
                            }
                        }
                    }
                } else {
                    // Use default rate cart
                    $defaultRateCart = RateCart::where('default', 1)->first();
                    if ($defaultRateCart) {
                        $rateItem = $defaultRateCart->items->where('weight', '>=', $weight)->sortBy('weight')->first();
                        if ($rateItem) {
                            $codCharge = $rateItem->cod_charge ?? 0;
                            $codPercent = $rateItem->cod_percent ?? 0;
                            $codAmount = $defaultRateCart->cod_amount ?? 0;
                            
                            // Get base rate based on shipping type
                            if (strtolower($shippingType) === 'air') {
                                $baseRate = $rateItem->air_rate ?? 0;
                            } else {
                                $baseRate = $rateItem->surface_rate ?? 0;
                            }
                        }
                    }
                }
            }
        }
        
        if (!$rateItem) {
            return 0;
        }
        
        $totalRate = $baseRate;
        
        // Calculate COD charges if courier type is COD
        if (strtoupper($courierType) === 'COD') {
            $codChargeAmount = 0;
            
            // Check if order amount is less than or equal to COD Amount
            if ($price <= $codAmount) {
                // Fixed COD charge only
                $codChargeAmount = $codCharge;
            } else {
                // Fixed COD charge + percentage on amount exceeding COD Amount
                $excessAmount = $price - $codAmount;
                $percentageCharge = ($excessAmount * $codPercent) / 100;
                $codChargeAmount = $codCharge + $percentageCharge;
            }
            
            $totalRate += $codChargeAmount;
        }
        
        return $totalRate;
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