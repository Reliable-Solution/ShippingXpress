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
    public static function determineZone($originCity, $originState, $destCity, $destState, $originPincode = null, $destPincode = null)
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

        $isRegional = false;
        if ($originPincode && $destPincode) {
            $originCoords = self::getPincodeCoordinates($originPincode);
            $destCoords = self::getPincodeCoordinates($destPincode);
            if ($originCoords && $destCoords) {
                $distance = self::getRoadDistance(
                    $originCoords['lon'], $originCoords['lat'],
                    $destCoords['lon'], $destCoords['lat']
                );
                if ($distance !== null && $distance <= 500) {
                    $isRegional = true;
                }
            }
        }

        // 1. Within City
        if ($originCity === $destCity && $originCity !== '') {
            $zone = 'within_city';
        }
        // 2. Within State
        elseif ($originState === $destState && $originState !== '') {
            $zone = 'within_state';
        }
        // 3. Regional (Limit is 500km)
        elseif ($isRegional) {
            $zone = 'regional';
        }
        // 4. Metro to Metro
        elseif (in_array($originCity, $metroCities) && in_array($destCity, $metroCities)) {
            $zone = 'metro';
        }
        // 5. North East & JK
        elseif (in_array($destState, $neStates)) {
            $zone = 'ne_jk';
        }
        // 6. Rest of India (ROI)
        else {
            $zone = 'roi';
        }

        \Log::info('Zone Determined:', [
            'origin' => "$originCity, $originState",
            'dest' => "$destCity, $destState",
            'origin_pincode' => $originPincode,
            'dest_pincode' => $destPincode,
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

    /**
     * Fetch latitude and longitude for a pincode using geocode.maps.co API.
     * Filter results to only keep India.
     * 
     * @param string $pincode
     * @return array|null ['lat' => float, 'lon' => float]
     */
    public static function getPincodeCoordinates($pincode)
    {
        if (empty($pincode)) {
            return null;
        }

        return cache()->remember('coords_' . $pincode, 2592000, function () use ($pincode) {
            try {
                $apiKey = '6a54800c73a93053372108enka83929';
                $response = \Illuminate\Support\Facades\Http::timeout(3)->get("https://geocode.maps.co/search", [
                    'q' => $pincode,
                    'api_key' => $apiKey
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    if (is_array($data)) {
                        foreach ($data as $item) {
                            $countryCode = strtolower($item['address']['country_code'] ?? '');
                            $country = strtolower($item['address']['country'] ?? '');
                            if ($countryCode === 'in' || $country === 'india') {
                                return [
                                    'lat' => $item['lat'] ?? null,
                                    'lon' => $item['lon'] ?? null
                                ];
                            }
                        }
                        // Fallback to first item if India filter didn't match but we got results
                        if (!empty($data)) {
                            return [
                                'lat' => $data[0]['lat'] ?? null,
                                'lon' => $data[0]['lon'] ?? null
                            ];
                        }
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Failed to fetch coordinates for pincode $pincode: " . $e->getMessage());
            }

            return null;
        });
    }

    /**
     * Fetch road distance in kilometers between two coordinates using OpenRouteService.
     * 
     * @param float $originLon
     * @param float $originLat
     * @param float $destLon
     * @param float $destLat
     * @return float|null Distance in kilometers
     */
    public static function getRoadDistance($originLon, $originLat, $destLon, $destLat)
    {
        $cacheKey = 'road_dist_' . md5($originLon . '_' . $originLat . '_' . $destLon . '_' . $destLat);
        return cache()->remember($cacheKey, 2592000, function () use ($originLon, $originLat, $destLon, $destLat) {
            try {
                $apiKey = 'eyJvcmciOiI1YjNjZTM1OTc4NTExMTAwMDFjZjYyNDgiLCJpZCI6IjhjZWRiZTY3NTgxODQwY2I5YjdkODU2OWQxNTE3NDlmIiwiaCI6Im11cm11cjY0In0=';
                $response = \Illuminate\Support\Facades\Http::timeout(3)->withHeaders([
                    'Content-Type' => 'application/json; charset=utf-8',
                    'Accept' => 'application/json, application/geo+json, application/gpx+xml, img/png; charset=utf-8',
                    'Authorization' => $apiKey
                ])->post('https://api.openrouteservice.org/v2/directions/driving-car/json', [
                    'coordinates' => [
                        [(float)$originLon, (float)$originLat],
                        [(float)$destLon, (float)$destLat]
                    ]
                ]);

                if ($response->successful()) {
                    $data = $response->json();
                    $distanceInMeters = $data['routes'][0]['summary']['distance'] ?? null;
                    if ($distanceInMeters !== null) {
                        return (float)$distanceInMeters / 1000; // Convert meters to km
                    }
                }
            } catch (\Exception $e) {
                \Log::error("Failed to fetch road distance: " . $e->getMessage());
            }

            return null;
        });
    }
}
