<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$h = new \App\subscribe();
$h->custauth();

// 2. Initialize user cart system
if (!isset($_SESSION['user_carts'])) {
    $_SESSION['user_carts'] = [];
}

if (!isset($_SESSION['user_carts'][$_SESSION['customerid']])) {
    $_SESSION['user_carts'][$_SESSION['customerid']] = [];
}

$user_cart = &$_SESSION['user_carts'][$_SESSION['customerid']];

// Handle Add to Cart
if (isset($_GET['addtocart'])) {
    $service_id = (int)$_GET['sid'];
    $provider_id = (int)$_GET['provider_id'];
    
    $item_exists = false;
    foreach ($user_cart as $item) {
        if ($item['sid'] == $service_id && $item['provider_id'] == $provider_id) {
            $item_exists = true;
            break;
        }
    }
    
    if (!$item_exists) {
        $stmt = \App\database::$con->prepare("
            SELECT price, service_name, service_type, sid, provider_id 
            FROM services 
            WHERE sid = ? AND provider_id = ?
        ");
        $stmt->bind_param("ii", $service_id, $provider_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $user_cart[] = $row;
        }
    }
}

// Handle Remove from Cart
if (isset($_GET['remove'])) {
    $index = (int)$_GET['remove'];
    if (isset($user_cart[$index])) {
        unset($user_cart[$index]);
        $user_cart = array_values($user_cart);
    }
    header("Location: oilscart.php");
    exit();
}

// Handle Book Appointments Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitbook'])) {
    if (!empty($user_cart)) {
       
        
        $_SESSION['selected_services'] = $user_cart;
        
            header("Location: app.php");
        
        exit();
    }else {
        \App\alerts::printmessege('Your cart is empty', "danger");
    }
}

// Calculate total price
$total_price = 0.00;
foreach ($user_cart as $item) {
    $total_price += (float)$item['price'];
}
$_SESSION['cart_total'] = $total_price;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Your Cart | CΛR WORX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --dark-gold: #c19b2e;
            --black: #121212;
            --darker: #0a0a0a;
            --light-gray: #9e9898;
            --danger: #e74c3c;
            --danger-dark: #c0392b;
            --card-bg: linear-gradient(145deg, #1a1a1a, #121212);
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

        .cart-container {
            background: var(--card-bg);
            border-radius: 15px;
            padding: 30px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
            border: 1px solid rgba(212, 175, 55, 0.1);
        }

        .empty-cart {
            text-align: center;
            padding: 50px 20px;
            color: var(--light-gray);
        }

        .empty-cart p {
            margin-bottom: 20px;
            font-size: 1.1rem;
        }

        .cart-items {
            margin-bottom: 30px;
        }

        .cart-item {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px;
            background: rgba(10, 10, 10, 0.5);
            border-radius: 10px;
            margin-bottom: 15px;
            border-left: 3px solid var(--gold);
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: rgba(20, 20, 20, 0.7);
        }

        .item-info {
            flex: 1;
        }

        .item-title {
            color: var(--gold);
            font-size: 1.2rem;
            margin-bottom: 5px;
            font-weight: 600;
        }

        .item-meta {
            display: flex;
            gap: 15px;
            color: var(--light-gray);
            font-size: 0.9rem;
            margin-bottom: 5px;
        }

        .roadside-badge {
            color: #ff9900;
            margin-left: 5px;
        }

        .item-price {
            font-weight: bold;
            color: var(--gold);
            font-size: 1.1rem;
            min-width: 100px;
            text-align: right;
        }

        .item-actions {
            display: flex;
            gap: 10px;
            margin-left: 20px;
        }

        .remove-btn {
            background: rgba(231, 76, 60, 0.2);
            color: var(--danger);
            border: none;
            width: 36px;
            height: 36px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .remove-btn:hover {
            background: var(--danger);
            color: white;
        }

        .cart-summary {
            border-top: 1px solid rgba(212, 175, 55, 0.2);
            padding-top: 20px;
            margin-top: 20px;
        }

        .cart-total {
            display: flex;
            justify-content: space-between;
            align-items: center;
            font-size: 1.3rem;
            margin-bottom: 30px;
        }

        .total-label {
            color: white;
        }

        .total-amount {
            color: var(--gold);
            font-weight: 700;
        }

        .cart-actions {
            display: flex;
            justify-content: space-between;
            gap: 20px;
        }

        .btn {
            padding: 15px 25px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            cursor: pointer;
            border: none;
            font-size: 1rem;
        }

        .btn-continue {
            background: #1a1a1a;
            color: white;
            border: 1px solid #333;
        }

        .btn-continue:hover {
            background: #222;
            border-color: #444;
        }

        .btn-checkout {
            background: var(--gold);
            color: black;
        }

        .btn-checkout:hover {
            background: var(--dark-gold);
        }

        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .item-price {
                text-align: left;
                width: 100%;
            }

            .item-actions {
                margin-left: 0;
                width: 100%;
                justify-content: flex-end;
            }

            .cart-actions {
                flex-direction: column;
            }

            .btn {
                justify-content: center;
                width: 100%;
            }
        }

        @media (max-width: 480px) {
            .header h1 {
                font-size: 2rem;
            }

            .cart-container {
                padding: 20px;
            }

            .item-meta {
                flex-direction: column;
                gap: 5px;
            }
        }
    </style>
</head>
<body>
    <form method="post" action="">
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shopping-cart"></i> Your Cart</h1>
            </div>
            
            <div class="cart-container">
                <?php if (empty($user_cart)): ?>
                    <div class="empty-cart">
                        <p>Your cart is empty</p>
                        <a href="index.php" class="btn btn-continue">
                            <i class="fas fa-arrow-left"></i> Browse Services
                        </a>
                    </div>
                <?php else: ?>
                    <div class="cart-items">
                        <?php foreach ($user_cart as $index => $item): ?>
                            <div class="cart-item">
                                <div class="item-info">
                                    <div class="item-title"><?= htmlspecialchars($item['service_name']) ?></div>
                                    <div class="item-meta">
                                        <span>Type: <?= htmlspecialchars($item['service_type']) ?></span>
                                        <?php if ($item['service_type'] == "Road Side Assistance"): ?>
                                            <span class="roadside-badge"><i class="fas fa-exclamation-triangle"></i> Emergency Service</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="item-price">$<?= number_format($item['price'], 2) ?></div>
                                <div class="item-actions">
                                    <a href="oilscart.php?remove=<?= $index ?>" class="remove-btn" title="Remove Service">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="cart-summary">
                        <div class="cart-total">
                            <span class="total-label">Total:</span>
                            <span class="total-amount">$<?= number_format($total_price, 2) ?></span>
                        </div>
                        
                        <div class="cart-actions">
                            <a href="carservice.php" class="btn btn-continue">
                                <i class="fas fa-arrow-left"></i> Continue Booking
                            </a>
                            <button type="submit" name="submitbook" class="btn btn-checkout">
                                <i class="fas fa-calendar-check"></i> Book All Appointments
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </form>
</body>
</html>