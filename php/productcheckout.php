<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();

$h = new \App\subscribe();
$h->custauth();
$h->logout();

// Check if there are products to checkout
if (!isset($_SESSION['selected_products']) || empty($_SESSION['selected_products'])) {
    header("Location: mixedcart.php");
    exit();
}

// Get products from session
$products = $_SESSION['selected_products'];
$total_price = 0;

foreach ($products as $product) {
    $total_price += $product['price'] * $product['quantity'];
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['complete'])) {
    $payment_method = $_POST['payment_method'];
    $uid = $_SESSION['customerid'];
    $location = $_POST['location']; // Get location from form
    
    if ($payment_method === 'online') {
        $card_name = $_POST['card_name'];
        $card_number = $_POST['card_number'];
        $card_expiry = $_POST['card_expiry'];
        $card_cvv = $_POST['card_cvv'];
        
        // Insert payment record
        $insert = "INSERT INTO `payement` VALUES (NULL,?,?,?,?,?,?,?)";
        $q = $db::$con->prepare($insert);
        $q->bind_param('sisissi', $total_price, $card_number, $card_name, $card_cvv, $card_expiry, $payment_method, $uid);
        
        if ($q->execute()) {
            // Insert order and order items
            $order_insert = "INSERT INTO `orders` (amount, uid, payementmethod, location) VALUES (?, ?, ?, ?)";
            $order_stmt = $db::$con->prepare($order_insert);
            $order_stmt->bind_param('isss', $total_price, $uid, $payment_method, $location);
            $order_stmt->execute();
            $order_id = $db::$con->insert_id;
            
            foreach ($products as $product) {
                $item_insert = "INSERT INTO `order_items` (order_id, product_id, quantity, price, provider_id) 
                               VALUES (?, ?, ?, ?, ?)";
                $item_stmt = $db::$con->prepare($item_insert);
                $item_stmt->bind_param('iiiii', $order_id, $product['productid'], $product['quantity'], 
                                       $product['price'], $product['pid']);
                $item_stmt->execute();
                
                // Update product quantity in inventory
                $update_qty = "UPDATE product SET quantity = quantity - ? WHERE productid = ?";
                $update_stmt = $db::$con->prepare($update_qty);
                $update_stmt->bind_param('ii', $product['quantity'], $product['productid']);
                $update_stmt->execute();
            }
            
            // Clear cart and redirect
            unset($_SESSION['selected_products']);
            unset($_SESSION['product_cart']);
            header('Location: testing.php?order_id='.$order_id);
            exit();
        }
    } elseif($payment_method === 'cash') {
        // Insert payment record for cash
        $insert = "INSERT INTO `payement` VALUES (NULL,?,'','','','',?,?)";
        $q = $db::$con->prepare($insert);
        $q->bind_param('ssi', $total_price, $payment_method, $uid);
        
        if ($q->execute()) {
            // Insert order and order items
            $order_insert = "INSERT INTO `orders` (amount, uid, payementmethod, location) VALUES (?, ?, ?, ?)";
            $order_stmt = $db::$con->prepare($order_insert);
            $order_stmt->bind_param('isss', $total_price, $uid, $payment_method, $location);
            $order_stmt->execute();
            $order_id = $db::$con->insert_id;
            
            foreach ($products as $product) {
                $item_insert = "INSERT INTO `order_items` (order_id, product_id, quantity, price, provider_id) 
                               VALUES (?, ?, ?, ?, ?)";
                $item_stmt = $db::$con->prepare($item_insert);
                $item_stmt->bind_param('iiiii', $order_id, $product['productid'], $product['quantity'], 
                                     $product['price'], $product['pid']);
                $item_stmt->execute();
                
                // Update product quantity in inventory
                $update_qty = "UPDATE product SET quantity = quantity - ? WHERE productid = ?";
                $update_stmt = $db::$con->prepare($update_qty);
                $update_stmt->bind_param('ii', $product['quantity'], $product['productid']);
                $update_stmt->execute();
               
            }
            
            // Clear cart and redirect
            unset($_SESSION['selected_products']);
            unset($_SESSION['product_cart']);
            header('Location: testing.php?order_id='.$order_id);
            exit();
        } else {
            echo "Payment insert failed: " . $q->error;
            exit();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Checkout | CΛR WORX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --dark-gold: #c19b2e;
            --black: #121212;
            --darker: #0a0a0a;
            --light-gray: #9e9898;
            --danger: #e74c3c;
            --product-color: #3498db;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: var(--black);
            color: white;
            min-height: 100vh;
            padding: 20px;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
            padding: 20px 0;
        }

        .header h1 {
            color: var(--gold);
            font-size: 2.5rem;
            margin-bottom: 10px;
        }

        .checkout-container {
            display: flex;
            gap: 30px;
            flex-wrap: wrap;
        }

        .checkout-section {
            flex: 1;
            min-width: 300px;
            background: linear-gradient(145deg, #1a1a1a, #121212);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .section-title {
            color: var(--gold);
            margin-bottom: 20px;
            font-size: 1.5rem;
            border-bottom: 1px solid rgba(212, 175, 55, 0.2);
            padding-bottom: 10px;
        }

        .cart-items {
            margin-bottom: 20px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 0;
            border-bottom: 1px solid rgba(255, 255, 255, 0.05);
        }

        .cart-item-title {
            color: white;
            font-size: 1.1rem;
        }

        .cart-item-price {
            color: var(--gold);
            font-weight: bold;
        }

        .summary {
            margin-top: 30px;
        }

        .summary-row {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            padding: 8px 0;
        }

        .summary-row.total {
            border-top: 1px solid rgba(212, 175, 55, 0.3);
            margin-top: 10px;
            padding-top: 15px;
            font-size: 1.2rem;
            font-weight: bold;
        }

        .payment-options {
            margin-bottom: 20px;
        }

        .payment-method {
            display: flex;
            align-items: center;
            gap: 15px;
            padding: 15px;
            border-radius: 10px;
            background: rgba(10, 10, 10, 0.5);
            margin-bottom: 15px;
            cursor: pointer;
            transition: all 0.3s;
            border: 1px solid transparent;
        }

        .payment-method.selected {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
        }

        .payment-method i {
            font-size: 1.5rem;
            color: var(--gold);
        }

        .payment-method h3 {
            color: white;
            margin-bottom: 5px;
        }

        .payment-method p {
            color: var(--light-gray);
            font-size: 0.9rem;
        }

        .payment-details {
            margin-top: 20px;
            padding: 20px;
            background: rgba(10, 10, 10, 0.3);
            border-radius: 10px;
            display: none;
        }

        .payment-details.active {
            display: block;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            color: var(--light-gray);
        }

        .form-group input {
            width: 100%;
            padding: 12px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 5px;
            font-size: 1rem;
        }

        .row {
            display: flex;
            gap: 15px;
        }

        .row .form-group {
            flex: 1;
        }

        .checkout-btn {
            width: 100%;
            padding: 15px;
            background: var(--gold);
            color: black;
            border: none;
            border-radius: 8px;
            font-size: 1.1rem;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }

        .checkout-btn:hover {
            background: var(--dark-gold);
        }

        .location-section {
            margin-top: 20px;
            padding: 20px;
            background: rgba(10, 10, 10, 0.3);
            border-radius: 10px;
        }

        @media (max-width: 768px) {
            .checkout-container {
                flex-direction: column;
            }
            
            .row {
                flex-direction: column;
                gap: 0;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-shopping-bag"></i> Product Checkout</h1>
        </div>
        
        <form method="post">
            <div class="checkout-container">
                <div class="checkout-section">
                    <h2 class="section-title">Order Summary</h2>
                    
                    <div class="cart-items">
                        <?php foreach ($products as $product): ?>
                            <div class="cart-item">
                                <div class="cart-item-title">
                                    <?= htmlspecialchars($product['name']) ?> 
                                    <span style="color: var(--light-gray); font-size: 0.9rem;">x<?= $product['quantity'] ?></span>
                                </div>
                                <div class="cart-item-price">$<?= number_format($product['price'] * $product['quantity'], 2) ?></div>
                            </div>
                            <?php if ($product['pid'] > 0): ?>
                                <div class="cart-item" style="padding-top: 0; border: none;">
                                    <div class="cart-item-title" style="color: var(--light-gray); font-size: 0.9rem;">
                                        Provided by: <?= htmlspecialchars($product['pid']) ?>
                                    </div>
                                </div>
                            <?php endif; ?>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="summary">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>$<?= number_format($total_price, 2) ?></span>
                        </div>
                        <div class="summary-row">
                            <span>Shipping</span>
                            <span>$30.00</span>
                        </div>
                        <div class="summary-row">
                            <span>Tax</span>
                            <span>$15.00</span>
                        </div>
                        <div class="summary-row total">
                            <span>Total</span>
                            <span>$<?= number_format($total_price+15+30, 2) ?></span>
                        </div>
                    </div>
                </div>
                
                <div class="checkout-section">
                    <h2 class="section-title">Delivery Information</h2>
                    
                    <div class="location-section">
                        <div class="form-group">
                            <label for="location">Delivery Location</label>
                            <input type="text" id="location" name="location" placeholder="Enter your delivery address" >
                        </div>
                    </div>
                    
                    <h2 class="section-title">Payment Method</h2>
                    
                    <div class="payment-options">
                        <input type="hidden" name="payment_method" id="payment-method-input" value="cash">
                        
                        <div class="payment-method " id="cash-option">
                            <i class="fa-solid fa-money-bill-wave"></i>
                            <div>
                                <h3>Cash on Delivery</h3>
                                <p>Pay when you receive your order</p>
                            </div>
                        </div>
                        
                        <div class="payment-method" id="online-option">
                            <i class="fa-brands fa-cc-visa"></i>
                            <div>
                                <h3>Credit/Debit Card</h3>
                                <p>Secure online payment</p>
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
                        <i class="fas fa-check-circle"></i> COMPLETE ORDER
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
        
        // Format card number input
        document.getElementById('card-number').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\s+/g, '');
            if (value.length > 0) {
                value = value.match(new RegExp('.{1,4}', 'g')).join(' ');
            }
            e.target.value = value;
        });
        
        // Format expiry date input
        document.getElementById('card-expiry').addEventListener('input', function(e) {
            let value = e.target.value.replace(/\D/g, '');
            if (value.length > 2) {
                value = value.substring(0, 2) + '/' + value.substring(2, 4);
            }
            e.target.value = value;
        });
    </script>
</body>
</html>