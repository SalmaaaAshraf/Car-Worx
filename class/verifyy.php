<?php 
namespace App;
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (isset($_SESSION['memid'])) {
    $pid = $_SESSION['memid'];
} else {
    echo "User not logged in.";
    exit();
}

class verifyy {
    public function requestcodee() {
        if (isset($_POST['requestcode'])) {
            $pid = $_SESSION['memid'];
            database::connect();

            // 1. Check if payment is completed
            $paymentQuery = "SELECT `payementstatues` FROM `providerpayement` WHERE `mem_id` = ?";
            $paymentStmt = database::$con->prepare($paymentQuery);
            $paymentStmt->bind_param('i', $pid);
            $paymentStmt->execute();
            $paymentResult = $paymentStmt->get_result();

            if ($paymentResult->num_rows == 0 || $paymentResult->fetch_assoc()['payementstatues'] !== 'completed') {
                alerts::printmessege("Cannot generate verification code. Please complete payment first.", "danger");
                return;
            }

            // 2. Check if request already exists
            $requestQuery = "SELECT `status`, `verifycode` FROM `prov_verify` WHERE `pid` = ?";
            $requestStmt = database::$con->prepare($requestQuery);
            $requestStmt->bind_param('i', $pid);
            $requestStmt->execute();
            $requestResult = $requestStmt->get_result();

            if ($requestResult->num_rows > 0) {
                $requestData = $requestResult->fetch_assoc();
                if ($requestData['status'] == 'approved') {
                    alerts::printmessege("Your verification code: " . $requestData['verifycode'], "normal");
                } else {
                    alerts::printmessege("Your request is " . $requestData['status'] . ". Please wait for admin approval.", "warning");
                }
                return;
            }

            // 3. Create new request
            $insertQuery = "INSERT INTO `prov_verify` (`pid`, `status`) VALUES (?, 'pending')";
            $insertStmt = database::$con->prepare($insertQuery);
            $insertStmt->bind_param('i', $pid);
            
            if ($insertStmt->execute()) {
                alerts::printmessege("Verification code request submitted. Admin will review your request.", "success");
            } else {
                alerts::printmessege("Failed to submit request. Please try again.", "danger");
            }
        }
    }
}