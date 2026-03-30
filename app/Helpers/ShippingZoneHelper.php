<?php

namespace App\Helpers;

class ShippingZoneHelper
{
    /**
     * Determine the shipping zone based on origin and destination city/state.
     * 
     * @param string $originCity
     * @param string $originState
     * @param string $destCity
     * @param string $destState
     * @return string
     */
    public static function determineZone($originCity, $originState, $destCity, $destState)
    {
        // Metro Cities list (as requested by user + common standard)
        $metroCities = ['chennai', 'delhi', 'bengaluru', 'mumbai', 'hyderabad', 'kolkata', 'pune', 'ahmedabad', 'bangalore'];
        
        // North East and Jammu & Kashmir states
        $neStates = [
            'arunachal pradesh', 'assam', 'manipur', 'meghalaya', 
            'mizoram', 'nagaland', 'tripura', 'sikkim', 
            'jammu & kashmir', 'jammu and kashmir', 'ladakh'
        ];

        $originCity = strtolower(trim($originCity));
        $destCity = strtolower(trim($destCity));
        $originState = strtolower(trim($originState));
        $destState = strtolower(trim($destState));

        // 1. Within City
        if ($originCity === $destCity && $originCity !== '') {
            $zone = 'within_city';
        }
        // 2. Within State
        elseif ($originState === $destState && $originState !== '') {
            $zone = 'within_state';
        }
        // 3. Metro to Metro
        elseif (in_array($originCity, $metroCities) && in_array($destCity, $metroCities)) {
            $zone = 'metro';
        }
        // 4. North East & JK
        elseif (in_array($destState, $neStates)) {
            $zone = 'ne_jk';
        }
        // 5. Rest of India (ROI)
        else {
            $zone = 'roi';
        }

        \Log::info('Zone Determined:', [
            'origin' => "$originCity, $originState",
            'dest' => "$destCity, $destState",
            'zone' => $zone
        ]);

        return $zone;
    }

    /**
     * Fetch city/state for a pincode using the internal helper or external API.
     * This mimics the helper.php function but returns as an array.
     */
    public static function getCityState($pincode)
    {
        // In a real implementation, we would call the helper or a service.
        // For now, we assume this logic exists or will be called from outside.
        return getCityState($pincode);
    }
}
