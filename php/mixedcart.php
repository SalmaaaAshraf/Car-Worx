<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$h = new \App\subscribe();
$h->custauth();
$h->logout();



// 2. Initialize user cart system
if (!isset($_SESSION['product_cart'])) {
    $_SESSION['product_cart'] = [];
}

$product_cart = &$_SESSION['product_cart'];
// Handle Add to Cart for Products

// Handle Add to Cart for Products
if (isset($_GET['addtocart']) && isset($_GET['pid'])) {
    $product_id = (int)$_GET['pid'];
    $provider_id = isset($_GET['provider_id']) ? (int)$_GET['provider_id'] : 0;
    $quantity = isset($_GET['quantity']) ? (int)$_GET['quantity'] : 1;
    
    $item_exists = false;
    foreach ($product_cart as $index => $item) {
        if ($item['pid'] == $product_id && $item['provider_id'] == $provider_id) {
            $product_cart[$index]['quantity'] += 1; // Increment quantity if exists
            $item_exists = true;
            break;
        }
    }
    
    if (!$item_exists) {
        $stmt = \App\database::$con->prepare("
            SELECT price, name, category, productid,pid, quantity as available_quantity 
            FROM product
            WHERE productid = ? AND (pid = ? OR ? = 0)
        ");
        $stmt->bind_param("iii", $product_id, $provider_id, $provider_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($row = $result->fetch_assoc()) {
            $row['quantity'] = $quantity; // Initial quantity in cart
            $product_cart[] = $row;
        }
    }
}

// Handle Remove Product from Cart
if (isset($_GET['remove'])) {
    $index = (int)$_GET['remove'];
    if (isset($product_cart[$index])) {
        unset($product_cart[$index]);
        $product_cart = array_values($product_cart);
    }
    header("Location: mixedcart.php");
    exit();
}

// Handle Quantity Update for Products
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_quantity'])) {
    foreach ($_POST['quantity'] as $index => $quantity) {
        $quantity = (int)$quantity;
        if (isset($product_cart[$index])) {
            // Ensure quantity doesn't exceed available stock
            $max_quantity = $product_cart[$index]['available_quantity'];
            $product_cart[$index]['quantity'] = min($quantity, $max_quantity);
        }
    }
    header("Location: mixedcart.php");
    exit();
}

// Handle Checkout Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submitcheckout'])) {
    if (!empty($product_cart)) {
        $_SESSION['selected_products'] = $product_cart;
        header("Location: productcheckout.php");
        exit();
    } else {
        \App\alerts::printmessege('Your cart is empty', "danger");
    }
}

// Calculate total price
$total_price = 0.00;
foreach ($product_cart as $item) {
    $total_price += (float)$item['price'] * (int)$item['quantity'];
}
$_SESSION['cart_total'] = $total_price;
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Cart | CΛR WORX</title>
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
            border-left: 3px solid var(--product-color);
            transition: all 0.3s ease;
        }

        .cart-item:hover {
            background: rgba(20, 20, 20, 0.7);
        }

        .item-info {
            flex: 1;
        }

        .item-title {
            color: var(--product-color);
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

        .item-price {
            font-weight: bold;
            color: var(--gold);
            font-size: 1.1rem;
            min-width: 100px;
            text-align: right;
        }

        .item-quantity {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-right: 20px;
        }

        .quantity-input {
            width: 60px;
            padding: 5px;
            background: rgba(255, 255, 255, 0.1);
            border: 1px solid rgba(255, 255, 255, 0.2);
            color: white;
            border-radius: 4px;
            text-align: center;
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

        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 12px;
            font-size: 0.7rem;
            font-weight: bold;
            margin-left: 8px;
        }

        .product-badge {
            background-color: var(--product-color);
            color: black;
        }

        @media (max-width: 768px) {
            .cart-item {
                flex-direction: column;
                align-items: flex-start;
                gap: 15px;
            }

            .item-price, .item-quantity {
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
  
        <div class="container">
            <div class="header">
                <h1><i class="fas fa-shopping-cart"></i> Product Cart</h1>
            </div>
            
            <div class="cart-container">
                <?php if (empty($product_cart)): ?>
                    <div class="empty-cart">
                        <p>Your cart is empty</p>
                        <a href="products.php" class="btn btn-continue">
                            <i class="fas fa-arrow-left"></i> Browse Products
                        </a>
                    </div>
                <?php else: ?>
                    <form method="post" >
                        <div class="cart-items">
                            <?php foreach ($product_cart as $index => $item): ?>
                                <div class="cart-item">
                                    <div class="item-info">
                                        <div class="item-title">
                                            <?= htmlspecialchars($item['name']) ?>
                                            <span class="badge product-badge">Product</span>
                                        </div>
                                        <div class="item-meta">
                                            <span>Type: <?= htmlspecialchars($item['category']) ?></span>
                                            <span>Available: <?= htmlspecialchars($item['available_quantity']) ?></span>
                                            <?php if ($item['pid'] > 0): ?>
                                                <span>Provider: <?= htmlspecialchars($item['pid']) ?></span>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <div class="item-quantity">
                                        <label>Qty:</label>
                                        <input type="number" name="quantity[<?= $index ?>]" 
                                               class="quantity-input" 
                                               min="1" max="<?= $item['available_quantity'] ?>" 
                                               value="<?= $item['quantity'] ?>">
                                    </div>
                                    <div class="item-price">$<?= number_format($item['price'] * $item['quantity'], 2) ?></div>
                                    <div class="item-actions">
                                        <a href="mixedcart.php?remove=<?= $index ?>" class="remove-btn" title="Remove Product">
                                            <i class="fas fa-trash"></i>
                                        </a>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                        <button type="submit" name="update_quantity" class="btn" style="background: var(--product-color); margin-bottom: 20px;">
                            <i class="fas fa-sync-alt"></i> Update Quantities
                        </button>
                    </form>
                    <form method="post" >
                    <div class="cart-summary">
                        <div class="cart-total">
                            <span class="total-label">Total:</span>
                            <span class="total-amount">$<?= number_format($total_price, 2) ?></span>
                        </div>
                        
                        <div class="cart-actions">
                            <a href="viewproducts.php" class="btn btn-continue">
                                <i class="fas fa-arrow-left"></i> Continue Shopping
                            </a>
                            <button type="submit" name="submitcheckout" class="btn btn-checkout">
                                <i class="fas fa-credit-card"></i> Proceed to Checkout
                            </button>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
                    </form>
</body>
</html>