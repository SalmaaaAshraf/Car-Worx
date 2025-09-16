<?php
namespace App;
class filter {
    /**
     * Filters services based on multiple criteria
     * 
     * @param array $services The services to filter
     * @param array $filters The filter criteria (location, category, priceSort)
     * @return array Filtered and sorted services
     */
    public static function filterServices($services, $filters) {
        $filtered = $services;
        
        // 1. Filter by location if specified
        if (!empty($filters['location'])) {
            $filtered = array_filter($filtered, function($service) use ($filters) {
                // Case-insensitive partial match for location
                return stripos($service['centerlocation'], $filters['location']) !== false;
            });
        }
        
        // 2. Filter by categories if specified
        if (!empty($filters['category'])) {
            $filtered = array_filter($filtered, function($service) use ($filters) {
                // Remove spaces to match checkbox values
                $serviceName = str_replace(' ', '', $service['service_name']);
                return in_array($serviceName, $filters['category']);
            });
        }
        
        // 3. Sort by price if specified
        if (!empty($filters['priceSort'])) {
            usort($filtered, function($a, $b) use ($filters) {
                if ($filters['priceSort'] === 'low') {
                    return $a['price'] <=> $b['price']; // Ascending
                } else {
                    return $b['price'] <=> $a['price']; // Descending
                }
            });
        }
        
        return $filtered;
    }
    
    /**
     * Gets unique service categories from services
     * 
     * @param array $services The services array
     * @return array Unique category names
     */
    public static function getUniqueCategories($services) {
        return array_unique(array_column($services, 'service_name'));
    }
}
?>