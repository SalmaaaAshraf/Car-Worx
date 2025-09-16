<?php
require '../vendor/autoload.php';
$y = new \App\database();
$y->connect();
$y->check();
$e = new \App\subscribe();
$e->auth();

if (isset($_POST['submitPayment'])) {  // Fixed quote
    $payementmethod = $_POST['paymentMethod'];
    
    if ($payementmethod == 'cash') {
        $status = 'pending';
        $memid = $_SESSION['mem_id'];
        
        $insert = "INSERT INTO `providerpayement` VALUES (NULL,?,'','','','',?)";
        $q = database::$con->prepare($insert);
        $q->bind_param('is', $memid, $status);
        $check = $q->execute();
        
        if ($check) {
            \App\alerts::printmessege("your request is done, we will contact you soon", "normal");
        } else {
            \App\alerts::printmessege("something went wrong try again later", "danger");
        }
    } else {
        $cardNumber = $_POST['cardNumber'] ?? '';
        $cardName = $_POST['cardName'] ?? '';
        $expiryDate = $_POST['expiryDate'] ?? '';
        $cvv = $_POST['cvv'] ?? '';
        
        if (empty($cardName) || empty($cardNumber) || empty($expiryDate) || empty($cvv)) {
            \App\alerts::printmessege("All inputs must be filled to complete payment process", "danger");
        }
        elseif (!preg_match('/^[\d\s]{13,19}$/', str_replace(' ', '', $cardNumber))) {
            \App\alerts::printmessege('Please enter a valid card number','danger');
        }
        elseif (!preg_match('/^\d{2}\/\d{2}$/', $expiryDate)) {
            \App\alerts::printmessege('Please enter expiry date in MM/YY format','danger');
        }
        elseif (!preg_match('/^\d{3}$/', $cvv)) {
            \App\alerts::printmessege('CVV must be exactly 3 digits','danger');
        }
        else {
            $status = 'completed';
            $memid = $_SESSION['mem_id'];
            $inserted = "INSERT INTO `providerpayement` VALUES (NULL,?,?,?,?,?,?)";
            $qq = database::$con->prepare($inserted);
            
            // Changed to 'iissss' since CVV should be string (even though it's numbers)
            $qq->bind_param('iissss', $memid, $cvv, $cardNumber, $cardName, $expiryDate, $status);
            
            $checked = $qq->execute();
            if ($checked) {
                \App\alerts::printmessege('Payment recorded successfully','normal');
            } else {
                \App\alerts::printmessege('Error try again later','danger');
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Payment Setup | Car Worx</title>
    <style>
        @keyframes slideIn {
            from { transform: translateY(-100%); }
            to { transform: translateY(0); }
        }
        
        @keyframes slideOut {
            from { transform: translateY(0); }
            to { transform: translateY(-100%); }
        }
        
        .alert-hidden {
            animation: slideOut 0.3s ease-out;
            animation-fill-mode: forwards;
        }
        
        body {
            font-family: 'Arial', sans-serif;
            background-color: #121212;
            color: #fff;
            margin: 0;
            padding: 0;
        }
        
        .payment-container {
            max-width: 800px;
            margin: 50px auto;
            padding: 20px;
            background-color: #1a1a1a;
            border-radius: 10px;
            box-shadow: 0 0 20px rgba(0, 0, 0, 0.5);
        }
        
        h2, h3, h4 {
            color: #d4af37;
        }
        
        .payment-option {
            background: rgba(30, 30, 30, 0.7);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            cursor: pointer;
            transition: all 0.3s ease;
        }
        
        .payment-option:hover {
            border-color: #d4af37;
            background: rgba(212, 175, 55, 0.05);
        }
        
        .payment-option.selected {
            border: 2px solid #d4af37;
            background: rgba(212, 175, 55, 0.1);
        }
        
        .terms {
            margin-top: 15px;
            padding-top: 15px;
            border-top: 1px solid rgba(212, 175, 55, 0.2);
        }
        
        .terms ul {
            padding-left: 20px;
            color: #ccc;
        }
        
        .terms li {
            margin-bottom: 8px;
        }
        
        .checkbox-container {
            margin-top: 15px;
            display: flex;
            align-items: center;
        }
        
        .checkbox-container input {
            margin-right: 10px;
        }
        
        .payment-method {
            margin-top: 30px;
            background: rgba(15, 15, 15, 0.7);
            border: 1px solid rgba(212, 175, 55, 0.2);
            border-radius: 10px;
            padding: 20px;
        }
        
        .payment-details {
            margin-top: 20px;
            padding: 20px;
            background: rgba(0,0,0,0.3);
            border-radius: 8px;
        }
        
        #onlineDetails {
            display: none;
        }
        
        .info-message {
            text-align: center;
            padding: 20px;
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 8px;
        }
        
        .info-message p {
            color: #fff;
            font-size: 16px;
            margin: 10px 0;
            line-height: 1.5;
        }
        
        .info-message ul {
            list-style: none;
            padding: 0;
            margin: 15px 0;
            text-align: left;
            display: inline-block;
        }
        
        .info-message li {
            color: #fff;
            font-size: 15px;
            margin: 8px 0;
            padding-left: 20px;
            position: relative;
        }
        
        .info-message li:before {
            content: "•";
            color: #d4af37;
            position: absolute;
            left: 0;
        }
        
        .method-option {
            margin: 15px 0;
            display: flex;
            align-items: center;
        }
        
        .method-option input {
            margin-right: 10px;
        }
        
        .form-group {
            margin-bottom: 15px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 5px;
            color: #d4af37;
        }
        
        .form-group input {
            width: 100%;
            padding: 10px;
            background: rgba(0,0,0,0.3);
            border: 1px solid rgba(212, 175, 55, 0.3);
            border-radius: 5px;
            color: #fff;
        }
        
        .submit-btn {
            width: 100%;
            padding: 15px;
            margin-top: 20px;
            background-color: #d4af37;
            color: #1a1a1a;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s;
        }
        
        .submit-btn:hover {
            background-color: #c9a227;
        }
        
        input[type="radio"], input[type="checkbox"] {
            accent-color: #d4af37;
        }
    </style>
</head>
<body>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/providernav.php') ?>;
    <div class="payment-container">
        <h2>Payment Setup</h2>
        
        <form id="paymentForm" method="post" >
            <!-- Payment Type Selection -->
            <div class="payment-option" onclick="selectPaymentType('percentage')">
                <h3>Percentage Per Order</h3>
                <p>Pay 25% of each order value if you are providing carshop products. No fixed monthly fees - 
                    you only pay when you get orders.</p>
                
                <div class="terms">
                    <h4>Terms & Conditions</h4>
                    <ul>
                        <li>5% commission on each completed service order</li>
                        <li>Payments deducted automatically</li>
                        <li>Keep in your mind that prices you will put on the website are commission inclusive</li>
                        <li>if you are providing Road side Assistance you must ensure 24/7 services to customers</li>
                  
                    </ul>
                    <div class="checkbox-container">
                        <input type="checkbox" id="percentageTerms" name="percentageTerms" required>
                        <label for="percentageTerms">I accept the Percentage terms and conditions</label>
                    </div>
                </div>
                <input type="radio" id="percentageOption" name="paymentType" value="percentage" style="display: none;">
            </div>
            
            <!-- Payment Method Selection -->
            <div class="payment-method" id="paymentMethodSection">
                <h3>Select Payment Method</h3>
                
                <div class="method-option">
                    <input type="radio" id="cashMethod" name="paymentMethod" value="cash" onclick="showPaymentDetails('cash')">
                    <label for="cashMethod">Cash Payment (In-Person)</label>
                </div>
                
                <div class="method-option">
                    <input type="radio" id="onlineMethod" name="paymentMethod" value="online" onclick="showPaymentDetails('online')">
                    <label for="onlineMethod">Online Payment</label>
                </div>
                
                <!-- Cash Payment Details -->
                <div class="payment-details" id="cashDetails">
                    <div class="info-message">
                        <p>You have selected Cash Payment.</p>
                        <p>Our team will contact you within 24 hours to arrange the payment details.</p>
                        <p>Please prepare the following documents for the meeting:</p>
                        <ul>
                            <li>Valid ID (Passport or National ID)</li>
                            <li>Business Registration Documents</li>
                            <li>Bank Statement (last 3 months)</li>
                        </ul>
                    </div>
                </div>
                
                <!-- Online Payment Details -->
                <div class="payment-details" id="onlineDetails">
                    <div class="form-group">
                        <label for="cardNumber">Card Number</label>
                        <input type="text" id="cardNumber" name="cardNumber" placeholder="1234 5678 9012 3456">
                    </div>
                    
                    <div class="form-group">
                        <label for="cardName">Cardholder Name</label>
                        <input type="text" id="cardName" name="cardName" placeholder="As it appears on card">
                    </div>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" id="expiryDate" name="expiryDate" placeholder="MM/YY">
                        </div>
                        
                        <div class="form-group">
                            <label for="cvv">CVV</label>
                            <input type="text" id="cvv" name="cvv" placeholder="123" maxlength="3" onkeypress="return event.charCode >= 48 && event.charCode <= 57">
                        </div>
                    </div>
                </div>
            </div>
            
            <button type="submit" class="submit-btn" name="submitPayment">Complete Setup</button>
        </form>
    </div>

    <script>
        // Essential JavaScript functions
        function selectPaymentType(type) {
            if (type === 'percentage') {
                document.getElementById('percentageOption').checked = true;
                document.getElementById('percentageTerms').checked = true;
            }
            togglePaymentMethods();
        }

        function togglePaymentMethods() {
            const percentageTerms = document.getElementById('percentageTerms');
            const paymentMethodSection = document.getElementById('paymentMethodSection');
            
            if (percentageTerms.checked) {
                paymentMethodSection.style.display = 'block';
            } else {
                paymentMethodSection.style.display = 'none';
            }
        }

        function showPaymentDetails(type) {
            if (type === 'cash') {
                document.getElementById('cashDetails').style.display = 'block';
                document.getElementById('onlineDetails').style.display = 'none';
            } else {
                document.getElementById('onlineDetails').style.display = 'block';
                document.getElementById('cashDetails').style.display = 'none';
            }
        }

        // Initialize with cash details shown by default
        document.addEventListener('DOMContentLoaded', function() {
            document.getElementById('cashMethod').checked = true;
            document.getElementById('cashDetails').style.display = 'block';
        });
    </script>
</body>
</html>