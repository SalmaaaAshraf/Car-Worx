<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$b = new \App\provider();
$h = new \App\subscribe();
$h->custauth();
$h->logout();

if (!isset($_SESSION['checkout_appointments']) || empty($_SESSION['checkout_appointments'])) {
    header("Location: gg.php");
    exit();
}

$delivery_fee = 30.00;
$tax = 15.20;
$payment_method = isset($_POST['payment_method']) ? $_POST['payment_method'] : 'cash';

// Get data from session
$appointments = $_SESSION['checkout_appointments'];
$total_price = 0;
foreach ($appointments as $service) {
    $total_price += $service['price'];
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {
 $uid = $_SESSION['customerid'];
  if (!isset($_POST['payment_method'])) {
        \App\alerts::printmessege('Please select a payment method','danger');
    } else {
        $payment_method = $_POST['payment_method'];
        // Rest of your payment processing code...
    }

    if ($payment_method === 'online') {
         // Validate card details are not empty
        if (empty($_POST['card_name']) || empty($_POST['card_number']) || 
            empty($_POST['card_expiry']) || empty($_POST['card_cvv'])) {
            // Redirect back with error message
            \App\alerts::printmessege('Please fill all card details for online payment','danger');
           
        }
        $total_with_fees = $total_price + $delivery_fee + $tax;
        $card_name = $_POST['card_name'];
        $card_number = $_POST['card_number'];
        $card_expiry = $_POST['card_expiry'];
        $card_cvv = $_POST['card_cvv'];
        if (!preg_match('/^[0-9]{12,19}$/', str_replace(' ', '', $card_number))) {
           \App\alerts::printmessege(' Invalid card number','danger');
           haeder('location:checkout.php');
           
        }
        
        elseif (!preg_match('/^[0-9]{3,4}$/', $card_cvv)) {
           \App\alerts::printmessege( 'Invalid CVV','danger');
        }
        
        elseif (!preg_match('/^(0[1-9]|1[0-2])\/?([0-9]{2})$/', $card_expiry)) {
           \App\alerts::printmessege(' Invalid expiry date (MM/YY required)','danger');
            
        }
        
        foreach ($appointments as $service) {
            $status='completed';
            $insert = "INSERT INTO `appo_pay` VALUES (NULL,?,?,?,?,?,?,?,?)";
            $q = $db::$con->prepare($insert);
            $q->bind_param('dsssssis', $total_with_fees, $card_number, $card_name, $card_cvv, $card_expiry, $payment_method, $service['app_id'],$status);
            $check = $q->execute();
            
            if (!$check) {
                \App\alerts::printmessege("Error processing payment",'danger');
                
            }
        }
        
        header('Location: testing.php?donecheck=1');
        exit();
    } else {
        // Cash payment - save only the appointment price without fees
        foreach ($appointments as $service) {
            $status='completed';
            $insert = "INSERT INTO `appo_pay` VALUES (NULL,?,'','','','',?,?,?)";
            $q = $db::$con->prepare($insert);
            $q->bind_param('dsis', $service['price'], $payment_method, $service['app_id'],$status);
            $check = $q->execute();
            
            if (!$check) {
                // Handle error
                \App\alerts::printmessege("Error processing payment",'danger');
               
              
            }
            $update="update appointment set status ='confirmed' where app_id=?";
            $sql=$db::$con->prepare($update);
            $sql->bind_param('i',$service['app_id']);
            $checked = $sql->execute();
            if(!$checked){\App\alerts::printmessege("Error in completeing transaction",'danger');
           
            }
        }
        
        header('Location: testing.php?donecheck=1');
        exit();
    }}

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Checkout | CΛR WORX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/checks.css">
    <style>
        #card-details {
            display: none;
        }

        #card-details.active {
            display: block;
        }
        
        .payment-method.selected {
            border-color: #4CAF50;
            background-color:#d4af37;
        }
    </style>
</head>
<body>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
  <div id="navbar"></div>
    <div class="container">
        <div class="header">
            <h1>Service Checkout</h1>
        </div>
        
        <form method="post">
        <div class="checkout-container">
            <div class="checkout-section">
                <h2 class="section-title">Service Details</h2>
                
                <div class="cart-items">
                    <?php foreach ($appointments as $service): ?>
                    <div class="cart-item">
                        <div class="cart-item-title"><?= htmlspecialchars($service['service_name']) ?></div>
                        <div class="cart-item-price">EGP<?= number_format($service['price'], 2) ?></div>
                    </div>
                    <div class="cart-item">
                        <div class="cart-item-title"><?= htmlspecialchars($service['app_location']) ?></div>
                        <div class="cart-item-title"><?= htmlspecialchars($service['app_date']) ?></div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <div class="summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$<?= number_format($total_price, 2) ?></span>
                    </div>
                    <div class="summary-row" id="delivery-fee-row" style="display:none;">
                        <span>Delivery Fee</span>
                        <span>$<?= number_format($delivery_fee, 2) ?></span>
                    </div>
                    <div class="summary-row" id="tax-row" style="display:none;">
                        <span>Tax</span>
                        <span>$<?= number_format($tax, 2) ?></span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total-amount">$<?= number_format($total_price, 2) ?></span>
                    </div>
                </div>
            </div>
            
            <div class="checkout-section">
                <h2 class="section-title">Payment Method</h2>
                
                <div class="payment-options">
                    <input type="hidden" name="payment_method" id="payment-method-input" value="cash">
                    
                    <div class="payment-method selected" id="cash-option">
                        <i class="fa-solid fa-money-bill-wave"></i>
                        <div>
                            <h3>Cash at Store</h3>
                            <p>Pay when you arrive</p>
                        </div>
                    </div>
                    
                    <div class="payment-method" id="online-option">
                        <i class="fa-brands fa-cc-visa"></i>
                        <div>
                            <h3>Pay Online</h3>
                            <p>Secure payment now</p>
                        </div>
                    </div>
                </div>
                
                <div class="payment-details" id="card-details">
                    <div class="form-group">
                        <label for="card-name">Name on Card</label>
                        <input type="text" id="card-name" name="card_name" placeholder="John Smith" >
                    </div>
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456" >
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="card-expiry">Expiry Date</label>
                            <input type="text" id="card-expiry" name="card_expiry" placeholder="MM/YY" >
                        </div>
                        <div class="form-group">
                            <label for="card-cvv">CVV</label>
                            <input type="text" id="card-cvv" name="card_cvv" placeholder="123" >
                        </div>
                    </div>
                </div>
                
                <button type="submit" class="checkout-btn" id="confirm-btn" name="complete">
                    COMPLETE BOOKING
                </button>
            </div>
        </div>
        </form>
    </div>

    <script>
        // Payment method selection
        const cashOption = document.getElementById('cash-option');
        const onlineOption = document.getElementById('online-option');
        const paymentMethodInput = document.getElementById('payment-method-input');
        const cardDetails = document.getElementById('card-details');
        const deliveryFeeRow = document.getElementById('delivery-fee-row');
        const taxRow = document.getElementById('tax-row');
        const totalAmount = document.getElementById('total-amount');
        
        // Calculate total with fees
        const basePrice = <?= $total_price ?>;
        const deliveryFee = <?= $delivery_fee ?>;
        const taxAmount = <?= $tax ?>;
        
        function updateTotal() {
            if (paymentMethodInput.value === 'online') {
                const totalWithFees = basePrice + deliveryFee + taxAmount;
                totalAmount.textContent = '$' + totalWithFees.toFixed(2);
                deliveryFeeRow.style.display = 'flex';
                taxRow.style.display = 'flex';
            } else {
                totalAmount.textContent = '$' + basePrice.toFixed(2);
                deliveryFeeRow.style.display = 'none';
                taxRow.style.display = 'none';
            }
        }
        
        cashOption.addEventListener('click', function() {
            cashOption.classList.add('selected');
            onlineOption.classList.remove('selected');
            cardDetails.classList.remove('active');
            paymentMethodInput.value = 'cash';
            updateTotal();
        });
        
        onlineOption.addEventListener('click', function() {
            onlineOption.classList.add('selected');
            cashOption.classList.remove('selected');
            cardDetails.classList.add('active');
            paymentMethodInput.value = 'online';
            updateTotal();
        });
    </script>
</body>
</html>