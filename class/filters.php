<?php
namespace App;
// ServiceFilter.php
class filters {
    public static function filterByPrice($result, $sortOrder) {
        // Convert result to array for sorting
        $services = [];
        while ($row = $result->fetch_assoc()) {
            $services[] = $row;
        }

        // Sort based on price
        if ($sortOrder === 'low') {
            usort($services, function($a, $b) {
                return $a['price'] <=> $b['price'];
            });
        } elseif ($sortOrder === 'high') {
            usort($services, function($a, $b) {
                return $b['price'] <=> $a['price'];
            });
        }

        return $services;
    }
}
?>