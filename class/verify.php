<?php 
namespace App;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['memid'])) {
    $pid = $_SESSION['memid'];
} else {
    echo "User not logged in.";
    exit(); }
    
class verify {
    public function requestcode() {
        if (isset($_POST['requestcode'])) {
            $pid = $_SESSION['memid'];
            database::connect();

            // 1. Check if payment is completed
            $paymentQuery = "SELECT `payementstatues` FROM `providerpayement` WHERE `mem_id` = ?";
            $paymentStmt = database::$con->prepare($paymentQuery);
            $paymentStmt->bind_param('i', $pid);
            $paymentStmt->execute();
            $paymentResult = $paymentStmt->get_result();

            $paymentData = $paymentResult->fetch_assoc();
            if ($paymentData['payementstatues'] !== 'completed'  || $paymentResult->num_rows == 0 ) {
                alerts::printmessege(" Cannot generate verification code.PLease complete payement to generate a code","danger");
            }

            // 2. Check if the user already has a verification code
            $userQuery = "SELECT `verifycode` FROM `prov_verify` WHERE `pid` = ?";
            $userStmt = database::$con->prepare($userQuery);
            $userStmt->bind_param('i', $pid);
            $userStmt->execute();
            $userResult = $userStmt->get_result();

            if ($userResult->num_rows > 0) {
                $userData = $userResult->fetch_assoc();
                if (!empty($userData['verifycode'])) {
                    alerts::printmessege( "Your verification code: " . $userData['verifycode'],"normal");
                }
            }

            

            // 3. If no code exists, INSERT a new record with a generated code
            else{$newCode = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);

            $insertQuery = "INSERT INTO `prov_verify` VALUES (NULL,?, ?)";
            $insertStmt = database::$con->prepare($insertQuery);
            $insertStmt->bind_param('is', $pid, $newCode);
           
       
            
            if ($insertStmt->execute()) {
                alerts::printmessege("Pending Request .. Code will be sent in 10 min","normal") ;
            } else {
               alerts::printmessege("Failed to generate a verification code. Please try again.","danger");
            }}
        }
    }

    public function request() {
        if (isset($_POST['requestcode'])) {
            $pid = $_SESSION['memid'];
            database::connect();

            // 1. Check if payment is completed (must come first)
            $paymentQuery = "SELECT `payementstatues` FROM `providerpayement` WHERE `mem_id` = ?";
            $paymentStmt = database::$con->prepare($paymentQuery);
            $paymentStmt->bind_param('i', $pid);
            $paymentStmt->execute();
            $paymentResult = $paymentStmt->get_result();

            // If no payment record exists or payment isn't completed
            if ($paymentResult->num_rows == 0 || $paymentResult->fetch_assoc()['payementstatues'] !== 'completed') {
                alerts::printmessege("Cannot generate verification code. Please complete payment first.", "danger");
                return; // Stop execution here
            }

            // 2. Check if the user already has a verification code
            $userQuery = "SELECT `verifycode` FROM `prov_verify` WHERE `pid` = ?";
            $userStmt = database::$con->prepare($userQuery);
            $userStmt->bind_param('i', $pid);
            $userStmt->execute();
            $userResult = $userStmt->get_result();

            if ($userResult->num_rows > 0) {
                $userData = $userResult->fetch_assoc();
                if (!empty($userData['verifycode'])) {
                    alerts::printmessege("Your verification code: " . $userData['verifycode'], "normal");
                    return;
                }
            }

            // 3. Only generate new code if payment is complete and no code exists
            $newCode = str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT);
            $insertQuery = "INSERT INTO `prov_verify` (`pid`, `verifycode`) VALUES (?, ?)";
            $insertStmt = database::$con->prepare($insertQuery);
            $insertStmt->bind_param('is', $pid, $newCode);
            
            if ($insertStmt->execute()) {
                alerts::printmessege("Pending Request. Code will be sent in 10 min.", "normal");
            } else {
                alerts::printmessege("Failed to generate verification code. Please try again.", "danger");
            }
        }
    }
}















