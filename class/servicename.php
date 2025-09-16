<?php 
namespace App;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['memid'])) {
    $memid = $_SESSION['memid'];
} else {
    echo "User not logged in.";
    exit(); }

class servicename {
    public function choosee(){
        if (isset($_GET['servicetype=tireservices']))
        {
            $whereConditions = [];
            if (!empty($selectedBrand) && !empty($selectedModel)) {
                $whereConditions[] = "carbrand = '" . \App\database::$con->real_escape_string($selectedBrand) . "' 
                         AND carmodel = '" . \App\database::$con->real_escape_string($selectedModel) . "'
                         AND service_type = 'Tire Service'";}

    }
        elseif(isset($_GET['servicetype=oilservices'])){
             $whereConditions = [];
            if (!empty($selectedBrand) && !empty($selectedModel)) {
                $whereConditions[] = "carbrand = '" . \App\database::$con->real_escape_string($selectedBrand) . "' 
                         AND carmodel = '" . \App\database::$con->real_escape_string($selectedModel) . "'
                         AND service_type = 'Oil Change'";}

        }


    }
    public static function chooose(){
        
// Initialize variables
$whereConditions = [];
$selectedService = isset($_GET['servicetype']) ? $_GET['servicetype'] : '';

// Add service type condition based on selection
if ($selectedService === 'tireservices') {
    $whereConditions[] = "service_type = 'Tire Service'";
} elseif ($selectedService === 'oilservices') {
    $whereConditions[] = "service_type = 'Oil Change'";
}

// Add brand and model conditions if they're set
if (!empty($selectedBrand) && !empty($selectedModel)) {
    $whereConditions[] = "carbrand = '" . \App\database::$con->real_escape_string($selectedBrand) . "'";
    $whereConditions[] = "carmodel = '" . \App\database::$con->real_escape_string($selectedModel) . "'";
}

// Build the WHERE clause
$whereClause = '';
if (!empty($whereConditions)) {
    $whereClause = 'WHERE ' . implode(' AND ', $whereConditions);
}

// Use this in your query
$query = "SELECT * FROM your_services_table $whereClause";
// Execute query and display results...

    }



}



?>