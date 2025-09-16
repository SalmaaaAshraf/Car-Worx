<?php
require "../vendor/autoload.php";
$db = new \App\database();
$b = new \App\provider();
$provider_id =  $_GET['pid'] ?? null;
$service_id =  $_GET['sid'] ?? null;
        if ($service_id){
            $db::connect();
            $selectst="SELECT * FROM `services` WHERE sid = ? AND provider_id=?";
            $q=$db::$con->prepare($selectst);
             $q->bind_param('ii',$service_id,$provider_id);
            $q->execute();
            $result=$q->get_result();
            $row = $result->fetch_assoc();
           


        }
    
    
    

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
       
    </style>
</head>
<body>
  <div id="navbar"></div>
    <div class="container">
        <div class="header">
            <h1>Service Checkout</h1>
        </div>
        
        <form method="post">
        <div class="checkout-container">
            <div class="checkout-section">
                <h2 class="section-title">Service Details</h2>
                
                <div class="location-options">
                    <input type="hidden" name="providershop" id="providershop-input" value="1">
                    <input type="hidden" name="customerhome" id="customerhome-input" value="0">
                    
                    <div class="location-option selected" id="location-shop">
                        <i class="fas fa-warehouse"></i>
                        <h4>At Our Shop</h4>
                        <p>Professional service center</p>
                    </div>
                    <div class="location-option" id="location-home">
                        <i class="fas fa-home"></i>
                        <h4>At Your Home</h4>
                        <p>Service to your doorstep</p>
                    </div>
                </div>
                
                <div class="payment-details" id="home-details">
                    <div class="form-group">
                        <label for="address">Address</label>
                        <input type="text" id="address" name="address" placeholder="Your address">
                    </div>
                    <div class="form-group">
                        <label for="city">City</label>
                        <input type="text" id="city" name="city" placeholder="Your city">
                    </div>
                </div>
                
                
                
                <div class="cart-items">
                    
                    <?php if (isset($row)):?>
                    <div class="cart-item">
                        <div class="cart-item-title"><?= htmlspecialchars($row['service_name']) ?></div>
                        <div class="cart-item-price">$<?= $row['price'] ?></div>
                    </div>
                     <?php endif; ?>
                </div>
                
                <div class="summary">
                    <div class="summary-row">
                        <span>Subtotal</span>
                        <span>$<?= $row['price'] ?></span>
                    </div>
                    <div class="summary-row" id="mobile-fee-row" >
                        <span>Delivery Fee</span>
                        <span>$30.00</span>
                    </div>
                    <div class="summary-row">
                        <span>Tax</span>
                        <span>$15.20</span>
                    </div>
                    <div class="summary-row total">
                        <span>Total</span>
                        <span id="total-amount">$<?= $row['price'] + 15.20 + 30.00, 2 ?></span>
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
                        <input type="text" id="card-name" name="card_name" placeholder="John Smith">
                    </div>
                    <div class="form-group">
                        <label for="card-number">Card Number</label>
                        <input type="text" id="card-number" name="card_number" placeholder="1234 5678 9012 3456">
                    </div>
                    <div class="row">
                        <div class="form-group">
                            <label for="card-expiry">Expiry Date</label>
                            <input type="text" id="card-expiry" name="card_expiry" placeholder="MM/YY">
                        </div>
                        <div class="form-group">
                            <label for="card-cvv">CVV</label>
                            <input type="text" id="card-cvv" name="card_cvv" placeholder="123">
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
        // Location selection
        const locationShop = document.getElementById('location-shop');
        const locationHome = document.getElementById('location-home');
        const providershopInput = document.getElementById('providershop-input');
        const customerhomeInput = document.getElementById('customerhome-input');
        const homeDetails = document.getElementById('home-details');
        const mobileFeeRow = document.getElementById('mobile-fee-row');
        const totalAmount = document.getElementById('total-amount');
        
        locationShop.addEventListener('click', function() {
            locationShop.classList.add('selected');
            locationHome.classList.remove('selected');
            homeDetails.classList.remove('active');
            mobileFeeRow.style.display = 'none';
            providershopInput.value = '1';
            customerhomeInput.value = '0';
            updateTotal(0);
        });
        
        locationHome.addEventListener('click', function() {
            locationHome.classList.add('selected');
            locationShop.classList.remove('selected');
            homeDetails.classList.add('active');
            mobileFeeRow.style.display = 'flex';
            providershopInput.value = '0';
            customerhomeInput.value = '1';
            updateTotal(30);
        });
        
        // Payment method selection
        const cashOption = document.getElementById('cash-option');
        const onlineOption = document.getElementById('online-option');
        const paymentMethodInput = document.getElementById('payment-method-input');
        const cardDetails = document.getElementById('card-details');
        
        cashOption.addEventListener('click', function() {
            cashOption.classList.add('selected');
            onlineOption.classList.remove('selected');
            cardDetails.classList.remove('active');
            paymentMethodInput.value = 'cash';
        });
        
        onlineOption.addEventListener('click', function() {
            onlineOption.classList.add('selected');
            cashOption.classList.remove('selected');
            cardDetails.classList.add('active');
            paymentMethodInput.value = 'online';
        });
        
        // Helper function to update total
        function updateTotal(deliveryFee) {
            const subtotal = <?= $row['price'] ?>;
            const tax = 15.20;
            const total = subtotal + deliveryFee + tax;
            totalAmount.textContent = '$' + total.toFixed(2);
        }
    </script>
</body>
</html>