<?php  
require "../vendor/autoload.php";
$db = new \App\database();
$db::connect();

 ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Gallery</title>
    <style>
    :root {
      --gold: #d4af37;
      --black: #000;
      --light-gray: #9e9898;
    }

    @font-face {
      font-family:'Times New Roman', Times, serif;
      src: url('https://fonts.cdnfonts.com/css/audi-type');
    }

    body {
      font-family:'Times New Roman', Times, serif;
      background: black;
      color: white;
      margin: 0;
      min-height: 100vh;
      overflow-x: hidden;
      padding-top: 80px;
    }

    .cyber-dashboard {
      max-width: 1200px;
      margin: 2rem auto;
      perspective: 1000px;
    }

    .holographic-panel {
      background:rgba(32, 32, 32, 0.9);
      border: 1px solid rgba(212, 175, 55, 0.3);
      border-radius: 20px;
      padding: 3rem;
      position: relative;
      overflow: hidden;
      backdrop-filter: blur(5px);
    }

    .panel-header {
      text-align: center;
      margin-bottom: 3rem;
      position: relative;
      z-index: 2;
    }

    .panel-header h1 {
      font-family:'Times New Roman', Times, serif;
      font-size: 2.8rem;
      color: var(--gold);
      margin: 0;
      letter-spacing: 2px;
      position: relative;
    }

    .panel-header p {
      color: var(--light-gray);
      font-size: 1.1rem;
      margin-top: 1rem;
    }

    .product-grid {
      display: grid;
      grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
      gap: 2rem;
      position: relative;
      z-index: 2;
    }

    .product-card {
      background: rgba(15, 15, 15, 0.7);
      border: 1px solid rgba(212, 175, 55, 0.2);
      border-radius: 12px;
      padding: 1.5rem;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .product-card:hover {
      transform: translateY(-5px);
      border-color: var(--gold);
    }

    .product-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
    }

    .product-image {
      width: 100%;
      height: 180px;
      object-fit: contain;
      margin-bottom: 1rem;
      background: rgba(0, 0, 0, 0.2);
      border-radius: 8px;
    }

    .product-name {
      color: var(--gold);
      font-size: 1.3rem;
      margin-bottom: 0.8rem;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .product-detail {
      color: var(--light-gray);
      margin-bottom: 0.5rem;
      font-size: 1rem;
    }

    .product-price {
      color: var(--gold);
      font-size: 1.2rem;
      margin: 1rem 0;
    }

    .product-category {
      display: inline-block;
      background: rgba(212, 175, 55, 0.1);
      color: var(--gold);
      padding: 0.3rem 0.8rem;
      border-radius: 20px;
      font-size: 0.8rem;
      margin-bottom: 1rem;
    }

    .add-to-cart-btn {
      background: rgba(212, 175, 55, 0.2);
      color: var(--gold);
      border: 1px solid var(--gold);
      padding: 0.8rem 1.5rem;
      border-radius: 8px;
      font-size: 1rem;
      cursor: pointer;
      transition: all 0.3s;
      width: 100%;
      text-align: center;
    }

    .add-to-cart-btn:hover {
      background: rgba(212, 175, 55, 0.4);
      transform: translateY(-2px);
    }

    .quantity-selector {
      display: flex;
      align-items: center;
      margin: 1rem 0;
    }

    .quantity-selector input {
      width: 60px;
      padding: 0.5rem;
      background: rgba(0, 0, 0, 0.6);
      border: 1px solid rgba(212, 175, 55, 0.3);
      border-radius: 8px;
      color: white;
      text-align: center;
      margin: 0 0.5rem;
    }

    /* Responsive */
    @media (max-width: 768px) {
      .cyber-dashboard {
        padding: 1rem;
      }
      .holographic-panel {
        padding: 2rem 1.5rem;
      }
      .panel-header h1 {
        font-size: 2rem;
      }
      .product-grid {
        grid-template-columns: 1fr;
      }
    }
    </style>
</head>
<body>

    <div class="cyber-dashboard">
        <div class="holographic-panel">
            <div class="panel-header">
                <h1>PRODUCT GALLERY</h1>
                <p>Browse our selection of premium products</p>
            </div>
            
            <div class="product-grid">
                <?php
                // Define the image paths for each category
                $categoryImages = [
                    'spare_parts' => 'spare.jpg',
                    'car_accessories' => 'https://example.com/path/to/accessories-image.jpg'
                    // Add more categories and images as needed
                ];
                
                // Default image if category doesn't match
                $defaultImage = 'https://example.com/path/to/default-image.jpg';
                
                $query = "SELECT * FROM product";
                $result = $db::$con->query($query);
                
                if ($result && $result->num_rows > 0) {
                    while ($product = $result->fetch_assoc()) {
                        // Determine which image to use based on category
                        $category = strtolower($product['category']);
                        $productImage = $defaultImage;
                        
                        if (array_key_exists($category, $categoryImages)) {
                            $productImage = $categoryImages[$category];
                        }
                        
                        echo '
                        <div class="product-card">
                            <img src="'.htmlspecialchars($productImage).'" alt="'.htmlspecialchars($product['name']).'" class="product-image">
                            <h3 class="product-name">'.htmlspecialchars($product['name']).'</h3>
                            <span class="product-category">'.htmlspecialchars($product['category']).'</span>
                            <p class="product-detail">Available: '.htmlspecialchars($product['quantity']).' in stock</p>
                            <p class="product-price">$'.number_format($product['price'], 2).'</p>
                          <form method="post" action="mixedcart.php">
        <input type="hidden" name="addtocart" value="1">
        <input type="hidden" name="pid" value="'.$product['productid'].'">
        <input type="hidden" name="provider_id" value="'.$product['pid'].'">
        
                            
                            <div class="quantity-selector">
                                
                              <p>Quantity:<input type="number" name="quantity" id="quantity_'.$product['productid'].'" value="1" min="1" max="'.$product['quantity'].'"></p>
                                
                            </div>
                            
                            <a href="mixedcart.php?addtocart&provider_id=' . $product['pid'] . '&pid=' . $product['productid'].'&quantity=' . (isset($_POST['quantity']) ? $_POST['quantity'] : 1) . '" class="add-to-cart-btn">
                <i class="fas fa-shopping-cart"></i> Add to Cart
                </a>
                        </div>';
                    }
                } else {
                    echo '<p class="product-detail" style="grid-column: 1/-1; text-align: center;">No products available at the moment.</p>';
                }
                ?>
            </div>
        </div>
    </div>
              </form>

  
</body>
</html>