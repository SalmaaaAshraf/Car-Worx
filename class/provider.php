<?php 
namespace App;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}



class provider {
    public function price() {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $_SESSION['brand'] = $_POST['brand'] ?? '';
            $_SESSION['model'] = $_POST['model'] ?? '';
            $_SESSION['prices'] = $_POST['prices'] ?? [];
        }

        if (isset($_POST['prices'])) {
            $brand = $_SESSION['brand'];
            $model = $_SESSION['model'];
            $memid = $_SESSION['memid'];

            database::connect();
            database::check();

            $insertSQL = "INSERT INTO `services` VALUES (NULL,?,?,?,?)";
            $insertStmt = database::$con->prepare($insertSQL);

            $inserttSQL = "INSERT INTO `providerservices` VALUES (NULL,?,?,?,?)";
            $inserttStmt = database::$con->prepare($inserttSQL);
            $duplicateFound = false;

            foreach ($_POST['prices'] as $services => $items) {
                foreach ($items as $item => $price) {
                    if (!empty($price)) {
                        
                        $checkSQL = "SELECT COUNT(*) FROM `services` WHERE `service_type` = ? AND `service_name` = ? AND `provider_id` = ?";
                        $checkStmt = database::$con->prepare($checkSQL);
                        $checkStmt->bind_param("ssi", $services, $item, $memid);
                        $checkStmt->execute();
                        $checkStmt->bind_result($exists);
                        $checkStmt->fetch();
                        $checkStmt->close();

                        if ($exists == 0) {
                           
                            $insertStmt->bind_param("ssdi", $services, $item, $price, $memid);
                            $insertStmt->execute();

                            $sid = database::$con->insert_id;
                            $_SESSION['sid'] = $sid;

                            
                            $inserttStmt->bind_param("iiss", $sid, $memid, $brand, $model);
                            $inserttStmt->execute();
                        }else {
                            $duplicateFound = true;
                        }
                    }
                }
            }

            
            unset($_SESSION['brand']);
            unset($_SESSION['model']);
            unset($_SESSION['prices']);
            unset($_SESSION['sid']);

            if ($duplicateFound) {
                $_SESSION['alert_message'] = "Some services were already inserted before .";
            }
            $_SESSION['success_message'] = "Service prices saved successfully!";

            
            header("Location: prov_profile.php");
            exit();
        }
    }
    

    public function checkpay() {
       
        if (!isset($_SESSION['memid'])) {
            header('location: login2.php'); 
            exit();
        }
    
        $memid = $_SESSION['memid']; 
        database::connect();
    
        
        $q = "SELECT `payementstatues` FROM `providerpayement` WHERE `mem_id` = ? ";
        $stmt = database::$con->prepare($q);
        $stmt->bind_param('i', $memid); 
        $stmt->execute();
        $result = $stmt->get_result();
    
        if ($result->num_rows > 0) {
            $row = $result->fetch_assoc();
            if ($row['payementstatues'] === 'completed') {
                header('location: price.php'); 
            } else {
                header('location: payement.php'); 
            }
        } else {
            header('location: payement.php'); 
        }
        exit(); 
    }
    public function pay(){
        if(!isset($_POST['submitbtn'])){
            return false;
        }
        if (!isset($_POST['paymentMethod']) ) {
        \App\alerts::printmessege('Payment method not supported yet', 'danger');
        return false;
    }
    $paymentMethod=$_POST['paymentMethod'];
    if($paymentMethod== 'online'){
            $cardNumber = $_POST['cardNumber'] ?? '';
            $cardName = $_POST['cardName'] ?? '';
            $expiryDate = $_POST['expiryDate'] ?? '';
            $cvv = $_POST['cvv'] ?? '';
                if (empty($cardNumber) || empty($cardName) || empty($expiryDate) || empty($cvv)) {
            \App\alerts::printmessege('All card details are required for online payment', 'danger');
            return false;
        }
          
           
            
            // Get member ID from session
             // Added default value
            
           try{// Prepare the insert statement
            $mem_id = $_SESSION['memid'] ?? 0;
            $statues='completed';
            $insert = "INSERT INTO `providerpayement` VALUES (NULL,?,?,?,?,?,?)";
            $q = database::$con->prepare($insert);
            
            // Bind parameters - make sure the types match your database schema
            $q->bind_param('iiisis', $mem_id, $cvv, $cardNumber, $cardName, 
                          $expiryDate, $statues);
            
            // Execute the query
            $check = $q->execute();
            
            if ($check){
                return true;
                // Success - redirect after processing
                alerts::printmessege('Payment recorded successfully!','normal');
                header('Location: verifycode.php');
                exit();
            } else {
                // Failure - show error
                alerts::printmessege('Payment Failed: ' . database::$con->error, 'danger');
                return false;
            }
        }catch (Exception $e) {
        \App\alerts::printmessege('Payment Error: ' . $e->getMessage(), 'danger');
        return false;
    }
}    elseif ($paymentMethod === 'cash') {
        // Handle cash payment
        \App\alerts::printmessege('Cash payment selected. Our admin will contact you soon.', 'normal');
        return true;
    }
    else {
        \App\alerts::printmessege('Unsupported payment method', 'danger');
        return false;
    }
}
    public static function schedule(){
       if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])){
    $selected_day = $_POST['selected_day'];
    $selected_time = $_POST['selected_time'];
    $sid=$_GET['sid'] ;
     $provider_id = $_GET['provider_id'] ?? 0;
    $customer_id=$_SESSION['customerid'];
   
    database::connect();
    
    // Check if slot is available
    $stmt =("SELECT app_id FROM appointment
                         WHERE pid = ? AND app_day = ? AND app_time = ? 
                         AND status IN ('pending', 'confirmed')");
     $q=database::$con->prepare($stmt);
     $q->bind_param('iss',$provider_id,$selected_day,$selected_time);
    $q->execute();
    $q->store_result();
    
    
    
    if ($q->num_rows > 0) {
       alerts::printmessege("This time slot is already booked!","danger");}
    else{
        database::connect();
        $statues="confirmed";
        // Book the appointment
        $insertt ="INSERT INTO appointment VALUES (NULL,?, ?, ?, ?, ?,?)";
         $qq=database::$con->prepare($insertt);
     $qq->bind_param('ssiiis',$selected_day,$selected_time,$provider_id,$sid,$customer_id,$statues);
     $qq->execute();
    if($qq){
        alerts::printmessege("Appointment booked successfully!","normal");
       header('Location: bookcheckout.php?sid='.$sid.'&pid='.$provider_id);
                exit();}
    


}

// Get provider's working days
$work_days = [];
database::connect();
$stmted = ("SELECT workingdays FROM prov_workdays WHERE provider_id = ?");
$qd= database::$con->prepare($stmted);
 $qd->bind_param('i',$provider_id);
$qd->execute();
if ($qd->execute()) {
    $result = $qd->get_result();
    while ($row = $result->fetch_assoc()) {
        $work_days[] = $row['workingdays'];
    }
} else {
    // Handle query error
    alerts::printmessege('error',"danger");}

// Get booked slots for this provider
$booked_slots = [];
$stmt = ("SELECT app_day, app_time FROM appointment
                     WHERE pid = ? AND status IN ('pending', 'confirmed')");
$g=database::$con->prepare($stmt);
 $g->bind_param('i',$provider_id);
if ($g->execute()) {
    $result = $g->get_result(); // Get the result set
    
    while ($row = $result->fetch_assoc()) { // Use fetch_assoc on the result
        $booked_slots[$row['app_day']][] = $row['app_time'];
    }
    
    $result->free(); // Free the result set
} else {
    // Handle query error
    alerts::printmessege('error', "danger");
}}}






}


    
