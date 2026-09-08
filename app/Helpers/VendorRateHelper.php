<?php

namespace App\Helpers;

use App\Models\VendorRateCart;
use App\Models\VendorRateCartAssignment;
use App\Models\RateCart;
use App\Models\RateCartItems;
use App\Helpers\ShippingZoneHelper;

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
    public static function calculateShippingRate($vendorId, $weightInGrams, $price = 0, $courierType = 'prepaid', $shippingType = 'surface', $originPincode = null, $destPincode = null, $warehouseId = null, $companyName = null, &$codChargeAmountOut = null, $preCalculatedZone = null)
    {
        $weight = $weightInGrams / 1000;
        $rateItem = null;
        $codChargeAmount = 0; 
        $baseRate = 0;
        // dd($weight, $price, $courierType, $shippingType, $originPincode, $destPincode, $warehouseId, $companyName, $preCalculatedZone);
        // Use pre-calculated zone if available, otherwise determine it
        // Get origin pincode from warehouse if not provided
        if (!$originPincode && isset($warehouseId)) {
            $warehouse = \App\Models\Warehouse::find($warehouseId);
            if ($warehouse) {
                $originPincode = $warehouse->zip_code ?? $warehouse->pin_code ?? null;
            }
        }

        // Use pre-calculated zone if available, otherwise determine it
        $zone = $preCalculatedZone ?? 'roi';
        if (!$preCalculatedZone && $originPincode && $destPincode) {

            // Determine zone if pincodes are provided
            if ($originPincode && $destPincode) {
                $originResponse = getCityState($originPincode);
                $destResponse = getCityState($destPincode); 

                $originData = is_array($originResponse) ? $originResponse : (is_object($originResponse) && method_exists($originResponse, 'getData') ? $originResponse->getData(true) : []);
                $destData = is_array($destResponse) ? $destResponse : (is_object($destResponse) && method_exists($destResponse, 'getData') ? $destResponse->getData(true) : []);
                if (!empty($originData) && !empty($destData)) {
                    $zone = ShippingZoneHelper::determineZone(
                        $originData['city'] ?? '', $originData['state'] ?? '',
                        $destData['city'] ?? '', $destData['state'] ?? '',
                        $originPincode, $destPincode
                    );
                    // dd($zone);
                }
            }
        }

        // dd($zone);
        $rateCart = null;
        if ($vendorId === null) {
            $rateCart = RateCart::where('status', 1)->first();
        } else {
            $vendorRateCarts = VendorRateCart::with('vendor')->where('vendor_id', $vendorId)->get();
            // dd($vendorRateCarts);
            if ($vendorRateCarts->count() > 0) {
                // OLD System (Column-based)
                $rateItemModel = $vendorRateCarts->where('weight', '>=', $weight)->sortBy('weight')->first();
                if ($rateItemModel) {
                    $codCharge = $rateItemModel->cod_charge ?? 0;
                    $codPercent = $rateItemModel->cod_percent ?? 0;
                    $codAmount = $rateItemModel->vendor->cod_amount ?? 0;

                    if (strtolower($shippingType) === 'air' || strtolower($shippingType) === 'express') {
                        $baseRate = (float)$rateItemModel->air_rate ?? 0;
                    } else {
                        $baseRate = (float)$rateItemModel->surface_rate ?? 0;
                    }
                    
                    $finalRate = $baseRate;
                    $upperType = strtoupper($courierType);
                    if ($upperType === 'COD' && $price > 2000) {
                        $codChargeAmount = ($price <= $codAmount) ? $codCharge : ($codCharge + (($price - $codAmount) * $codPercent / 100));
                        $finalRate += $codChargeAmount;
                        if ($codChargeAmountOut !== null) $codChargeAmountOut = $codChargeAmount;
                    }
                    return (float)$finalRate;
                }
            } else {
                // NEW System (JSON-based)
                $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
                if ($assignment && !$assignment->is_custom) {
                    $rateCart = RateCart::find($assignment->rate_cart_id);
                } else {
                    $rateCart = RateCart::where('status', 0)->first() ?? RateCart::where('status', 1)->first();
                }
            }
        }

        // 2. Find the specific company item in the Rate Cart
        if ($rateCart) {
            if ($companyName) {
                $searchCompany = strtolower($companyName);
                if (str_contains($searchCompany, 'ekart')) $searchCompany = 'Ekart Logistics';
                if (str_contains($searchCompany, 'xpressbees')) $searchCompany = 'Xpressbees';
                if (str_contains($searchCompany, 'delhivery b2b')) $searchCompany = 'Delhivery B2B';
                else if (str_contains($searchCompany, 'delhivery air')) $searchCompany = 'Delhivery Air';
                else if (str_contains($searchCompany, 'delhivery')) $searchCompany = 'Delhivery Surface';
                if (str_contains($searchCompany, 'dtdc air')) $searchCompany = 'DTDC AIR';
                else if (str_contains($searchCompany, 'dtdc')) $searchCompany = 'DTDC Surface';
                else if (str_contains($searchCompany, 'amazon')) $searchCompany = 'Amazon Shipping';
                else if (str_contains($searchCompany, 'shadowfax')) $searchCompany = 'Shadowfax';

                $rateItem = $rateCart->items()
                    ->where('company_name', 'LIKE', "%$searchCompany%")
                    ->first();
                // dd($rateItem);
                if (!$rateItem) $rateItem = $rateCart->items()->first();
            } else {
                $rateItem = $rateCart->items()->first();
            }

            if ($rateItem && $rateItem->rate_details) {
                // Total shipping (base + extra slabs)
                $shippingRate = self::calculateFinalRate($rateItem->rate_details, $weight, $zone);
                
                // NEW COD Calculation Logic
                $upperType = strtoupper($courierType);
                if ($upperType === 'COD' && $price > 2000) {
                    // Try to find the correct weight slab for COD charges
                    $details = $rateItem->rate_details;
                    uksort($details, function($a, $b) {
                        return (float)$a <=> (float)$b;
                    });
                    
                    $codChargeStr = '0|0';
                    foreach ($details as $slabWeight => $rates) {
                        if ((float)$weight <= (float)$slabWeight) {
                            $codChargeStr = $rates['cod_charges'] ?? '0|0';
                            break;
                        }
                    }
                    if ($codChargeStr == '0|0') {
                        $lastSlab = end($details);
                        $codChargeStr = $lastSlab['cod_charges'] ?? '0|0';
                    }

                    // Parse fixed|percent%
                    $parts = explode('|', $codChargeStr);
                    $fixedCharge = (float)preg_replace('/[^0-9.]/', '', $parts[0] ?? 0);
                    $percentPart = $parts[1] ?? '0';
                    $percentCharge = (float)preg_replace('/[^0-9.]/', '', $percentPart);
                    $percentAmount = ($price * $percentCharge) / 100;

                    // Take maximum of fixed and percent
                    $codChargeAmount = max($fixedCharge, $percentAmount);
                    $shippingRate += $codChargeAmount;
                    
                    \Log::info("Advanced COD Calculation", [
                        'format' => $codChargeStr,
                        'fixed' => $fixedCharge,
                        'percent' => $percentCharge,
                        'percent_amount' => $percentAmount,
                        'chosen_cod' => $codChargeAmount
                    ]);
                    
                    if ($codChargeAmountOut !== null) {
                        $codChargeAmountOut = $codChargeAmount;
                    }
                }

                // dd($shippingRate, $codChargeAmount);
                \Log::info("Final Shipping Rate Result", [
                    'total' => $shippingRate,
                    'cod' => $codChargeAmount
                ]);
                return (float)$shippingRate;
            }
        }

        \Log::error("Shipping Calculation Failed: Could not identify Rate Item.");
        return 0.0;
    }


    /**
     * Helper to calculate the final rate using Base + Incremental logic.
     * Logic: 20|10 means 20 is base price for the first slab (e.g. 0.5kg), 
     * and 10 is the extra charge for every additional slab.
     */
    private static function calculateFinalRate($rateDetails, $weight, $zone)
    {
        if (empty($rateDetails)) return 0;

        // Ensure keys are sorted numerically
        uksort($rateDetails, function($a, $b) {
            return (float)$a <=> (float)$b;
        });

        // 1. Find the first slab that is >= the actual weight
        foreach ($rateDetails as $slabWeight => $rates) {
            if ((float)$weight <= (float)$slabWeight) {
                $rateValue = $rates[$zone] ?? $rates['roi'] ?? '0|0';
                $parts = explode('|', $rateValue);
                return (float)($parts[0] ?? 0);
            }
        }

        // 2. If weight is beyond all slabs, use the last slab as base and add incremental
        $lastSlabWeight = (float) array_key_last($rateDetails);
        $lastSlabRates = end($rateDetails);
        
        $rateValue = $lastSlabRates[$zone] ?? $lastSlabRates['roi'] ?? '0|0';
        $parts = explode('|', $rateValue);
        $basePrice = (float)($parts[0] ?? 0);
        $extraCharge = (float)($parts[1] ?? 0);

        // Calculate extra charges for additional weight
        $extraWeight = $weight - $lastSlabWeight;
        
        // Use the first slab's weight as the unit for incremental calculation (standard practice)
        // HOWEVER, if the first slab is 1kg, many couriers still use 0.5kg increments
        reset($rateDetails);
        $firstSlabWeight = (float) key($rateDetails);
        
        $incrementalWeight = $firstSlabWeight;
        if ($incrementalWeight == 1.0) {
            $incrementalWeight = 0.5;
        }
        
        if ($incrementalWeight <= 0) $incrementalWeight = 0.5; // Fallback to avoid division by zero
        
        $numExtraSlabs = ceil($extraWeight / $incrementalWeight);
        
        return $basePrice + ($numExtraSlabs * $extraCharge);
    }

    /**
     * Helper to retrieve the raw rate string from JSON details based on zone. (Not used anymore but kept for reference)
     */
    private static function getRateFromDetails($rateDetails, $weight, $zone)
    {
        if (empty($rateDetails)) return 0;

        uksort($rateDetails, function($a, $b) {
            return (float)$a <=> (float)$b;
        });

        foreach ($rateDetails as $slabWeight => $rates) {
            if ((float)$weight <= (float)$slabWeight) {
                $rateValue = $rates[$zone] ?? $rates['roi'] ?? 0;
                if (is_string($rateValue) && str_contains($rateValue, '|')) {
                    $rateValue = explode('|', $rateValue)[0];
                }
                return (float)$rateValue;
            }
        }

        $lastSlab = end($rateDetails);
        $rateValue = $lastSlab[$zone] ?? $lastSlab['roi'] ?? 0;
        if (is_string($rateValue) && str_contains($rateValue, '|')) {
            $rateValue = explode('|', $rateValue)[0];
        }
        return (float)$rateValue;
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
        $weight = $weightInGrams / 1000;

        // First check if vendor has custom rate cart
        $vendorRateCarts = VendorRateCart::where('vendor_id', $vendorId)->get();

        if ($vendorRateCarts->count() > 0) {
            // Find the appropriate rate based on weight (using standard weight column)
            return $vendorRateCarts->where('weight', '>=', $weight)->sortBy('weight')->first();
        }

        // Check if vendor has assigned rate cart
        $assignment = VendorRateCartAssignment::where('vendor_id', $vendorId)->first();
        if ($assignment && !$assignment->is_custom) {
            $rateCart = RateCart::find($assignment->rate_cart_id);
            if ($rateCart) {
                // Return the first item (company), as this method usually expects a model or null
                return $rateCart->items()->first();
            }
        }

        // Use default rate cart (fallback to first active)
        $defaultRateCart = RateCart::where('status', 1)->first();
        if ($defaultRateCart) {
            return $defaultRateCart->items()->first();
        }

        return null;
    }
}
