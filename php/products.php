<?php
require "../vendor/autoload.php";


$db = new \App\database();
$db::connect();
$prov_id = $_SESSION['memid'] ?? null;

if (isset($_POST['save_products']) && $prov_id) {
    // Change to MySQLi prepared statement syntax
    $stmtt = "INSERT INTO product (pid, name, quantity, price, category) VALUES (?, ?, ?, ?, ?)";
    $stmt = $db::$con->prepare($stmtt);
    
    $products = $_POST['products'] ?? [];
    $successCount = 0;
    $errorCount = 0;
    
    foreach ($products as $product) {
        try {
            // Bind parameters using MySQLi syntax
            $stmt->bind_param("issss", 
                $prov_id, 
                $product['name'], 
                $product['quantity'], 
                $product['price'], 
                $product['category']
            );
            
            if ($stmt->execute()) {
                $successCount++;
            } else {
                $errorCount++;
            }
        } catch (Exception $e) {
            $errorCount++;
            error_log("Database error: " . $e->getMessage());
        }
        
        // Reset the statement for next iteration
        $stmt->reset();
    }
    
    if ($errorCount == 0 && $successCount > 0) {
        \App\alerts::printmessege("Successfully saved $successCount products", 'normal');
    } elseif ($errorCount > 0) {
        \App\alerts::printmessege("Saved $successCount products, but failed to save $errorCount products", 'danger');
    }
    
    $stmt->close();
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Product Entry</title>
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
      max-width: 900px;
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

    .cyber-form-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
      gap: 1.5rem;
      position: relative;
      z-index: 2;
    }

    .cyber-input-card {
      background: rgba(15, 15, 15, 0.7);
      border: 1px solid rgba(212, 175, 55, 0.2);
      border-radius: 12px;
      padding: 1.5rem;
      transition: all 0.3s ease;
      box-shadow: 0 5px 15px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .cyber-input-card:hover {
      transform: translateY(-5px);
      border-color: var(--gold);
    }

    .cyber-input-card::after {
      content: '';
      position: absolute;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      pointer-events: none;
    }

    .cyber-input-card label {
      display: block;
      color: var(--gold);
      margin-bottom: 0.8rem;
      font-size: 1rem;
      font-weight: 600;
      letter-spacing: 0.5px;
    }

    .cyber-input-card select,
    .cyber-input-card input {
      width: 100%;
      padding: 0.8rem 1rem;
      background: rgba(0, 0, 0, 0.6);
      border: 1px solid rgba(212, 175, 55, 0.3);
      border-radius: 8px;
      color: white;
      font-family: 'Times New Roman', Times, serif;
      font-size: 1rem;
      transition: all 0.3s;
    }

    .cyber-input-card select:focus,
    .cyber-input-card input:focus {
      outline: none;
      border-color: var(--gold);
      box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.3);
      background: rgba(0, 0, 0, 0.8);
    }

    .activate-btn {
      grid-column: 1 / -1;
      text-align: center;
      margin-top: 2rem;
    }

    .cyber-button {
      background: linear-gradient(145deg, var(--gold));
      color: white;
      border: none;
      padding: 1rem 3rem;
      border-radius: 50px;
      font-size: 1.1rem;
      letter-spacing: 1px;
      cursor: pointer;
      transition: all 0.4s ease;
      position: relative;
      overflow: hidden;
      z-index: 1;
    }

    .cyber-button:hover {
      transform: translateY(-3px);
      box-shadow: 
        0 8px 25px rgba(212, 175, 55, 0.6),
        0 0 15px rgba(212, 175, 55, 0.3);
    }

    .cyber-button:active {
      transform: translateY(1px);
    }

    .cyber-button::before {
      content: '';
      position: absolute;
      top: 0;
      left: -100%;
      width: 100%;
      height: 100%;
      background: linear-gradient(
        90deg,
        transparent,
        rgba(255, 255, 255, 0.2),
        transparent
      );
      transition: 0.5s;
      z-index: -1;
    }

    .cyber-button:hover::before {
      left: 100%;
    }

    .add-product-btn {
      background: transparent;
      color: var(--gold);
      border: 1px dashed var(--gold);
      padding: 0.5rem;
      border-radius: 50%;
      width: 40px;
      height: 40px;
      font-size: 1.5rem;
      cursor: pointer;
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 1rem auto;
      transition: all 0.3s;
    }

    .add-product-btn:hover {
      background: rgba(212, 175, 55, 0.1);
      transform: rotate(90deg);
    }

    .product-group {
      margin-bottom: 2rem;
      border-bottom: 1px solid rgba(212, 175, 55, 0.2);
      padding-bottom: 1rem;
    }

    .product-group:last-child {
      border-bottom: none;
    }

    .remove-product-btn {
      background: rgba(255, 0, 0, 0.2);
      color: #ff6b6b;
      border: 1px solid #ff6b6b;
      border-radius: 4px;
      padding: 0.3rem 0.6rem;
      font-size: 0.8rem;
      cursor: pointer;
      margin-top: 1rem;
      transition: all 0.3s;
    }

    .remove-product-btn:hover {
      background: rgba(255, 0, 0, 0.3);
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
      .cyber-form-grid {
        grid-template-columns: 1fr;
      }
    }
    </style>
</head>
<body>
    <div class="cyber-dashboard">
        <div class="holographic-panel">
            <div class="panel-header">
                <h1>PRODUCT ENTRY</h1>
                <p>Add your products to the inventory system</p>
            </div>
            
            
            <form id="productForm" method="POST" action="">
                <div id="productsContainer">
                    <!-- First product group -->
                    <div class="product-group">
                        <div class="cyber-form-grid">
                            <div class="cyber-input-card">
                                <label for="product_name_1">Product Name</label>
                                <input type="text" id="product_name_1" name="products[1][name]" required>
                            </div>
                            
                            <div class="cyber-input-card">
                                <label for="product_quantity_1">Quantity</label>
                                <input type="number" id="product_quantity_1" name="products[1][quantity]" required min="1">
                            </div>
                            
                            <div class="cyber-input-card">
                                <label for="product_price_1">Price</label>
                                <input type="number" id="product_price_1" name="products[1][price]" required min="0.01" step="0.01">
                            </div>
                            
                            <div class="cyber-input-card">
                                <label for="product_category_1">Category</label>
                                <select id="product_category_1" name="products[1][category]" required>
                                    <option value="">Select Category</option>
                                    <option value="spare_parts">Spare Parts</option>
                                    <option value="car_accessories">Car Accessories</option>
                                </select>
                            </div>
                        </div>
                        
                        <button type="button" class="remove-product-btn" style="display: none;">Remove Product</button>
                    </div>
                </div>
                
                <button type="button" id="addProductBtn" class="add-product-btn">+</button>
                
                <div class="activate-btn">
                    <button type="submit" name="save_products" class="cyber-button">SAVE PRODUCTS</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let productCount = 1;
            const productsContainer = document.getElementById('productsContainer');
            const addProductBtn = document.getElementById('addProductBtn');
            
            // Add new product group
            addProductBtn.addEventListener('click', function() {
                productCount++;
                
                const productGroup = document.createElement('div');
                productGroup.className = 'product-group';
                
                productGroup.innerHTML = `
                    <div class="cyber-form-grid">
                        <div class="cyber-input-card">
                            <label for="product_name_${productCount}">Product Name</label>
                            <input type="text" id="product_name_${productCount}" name="products[${productCount}][name]" required>
                        </div>
                        
                        <div class="cyber-input-card">
                            <label for="product_quantity_${productCount}">Quantity</label>
                            <input type="number" id="product_quantity_${productCount}" name="products[${productCount}][quantity]" required min="1">
                        </div>
                        
                        <div class="cyber-input-card">
                            <label for="product_price_${productCount}">Price</label>
                            <input type="number" id="product_price_${productCount}" name="products[${productCount}][price]" required min="0.01" step="0.01">
                        </div>
                        
                        <div class="cyber-input-card">
                            <label for="product_category_${productCount}">Category</label>
                            <select id="product_category_${productCount}" name="products[${productCount}][category]" required>
                                <option value="">Select Category</option>
                                <option value="spare_parts">Spare Parts</option>
                                <option value="car_accessories">Car Accessories</option>
                            </select>
                        </div>
                    </div>
                    
                    <button type="button" class="remove-product-btn">Remove Product</button>
                `;
                
                productsContainer.appendChild(productGroup);
                
                // Show remove buttons for all but the first product
                document.querySelectorAll('.remove-product-btn').forEach(btn => {
                    btn.style.display = 'block';
                });
            });
            
            // Remove product group
            productsContainer.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-product-btn')) {
                    const productGroup = e.target.closest('.product-group');
                    productGroup.remove();
                    
                    // Hide remove button if only one product remains
                    if (document.querySelectorAll('.product-group').length === 1) {
                        document.querySelector('.remove-product-btn').style.display = 'none';
                    }
                }
            });
        });
    </script>
</body>
</html>