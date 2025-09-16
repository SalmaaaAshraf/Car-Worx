<?php 
require "../vendor/autoload.php";
$y=new \App\database();
$y->connect();
$y->check();
$h = new \App\subscribe();
$h->custauth();
$h->logout();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['ultimate'])) {
        $_SESSION['ultimate'] = 'ultimate';
        header('location:new.php?servicetype=carwash&servicename=ultimate');
        exit;
    }
    elseif (isset($_POST['premium'])) {
        $_SESSION['premium'] = 'premium';
        header('location:new.php?servicetype=carwash&servicename=premium');
        exit;
    }  
    elseif (isset($_POST['basic'])) {
        $_SESSION['basic'] = 'basic';
        header('location:new.php?servicetype=carwash&servicename=basic');
        exit;
    }
}

?> 
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Car Wash Services | Car Worx</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/carwash.css">
  <style>
    
  </style>
</head>
<body>
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
  <form method="post">
  <div id="navbar"></div>

  <div class="container">
    <div class="header">
      <h1><i class="fas fa-car"></i> Car Wash Services</h1>
      <p>Select from our premium wash packages to restore your vehicle's showroom shine</p>
    </div>
    
    <div class="packages-grid">
       
      <div class="wash-package">
        <div class="package-header">
          <h2 class="package-title">Basic Wash</h2>
          
        </div>
        <ul class="package-features">
          <li><i class="fas fa-check"></i> High-pressure exterior wash</li>
          <li><i class="fas fa-check"></i> Wheel and tire cleaning</li>
          <li><i class="fas fa-check"></i> Hand drying with microfiber</li>
          <li><i class="fas fa-check"></i> Window cleaning</li>
        </ul>
           
          <button class="select-btn" type="submit" name="basic">Select Basic</button>
        </a>
      </div>
      
       
      <div class="wash-package"  >
         
        <div class="package-header">
          <h2 class="package-title">Premium Wash</h2>
          
        </div>
        <ul class="package-features">
          <li><i class="fas fa-check"></i> Everything in Basic</li>
          <li><i class="fas fa-check"></i> Triple-foam conditioning wash</li>
          <li><i class="fas fa-check"></i> Undercarriage rinse</li>
          <li><i class="fas fa-check"></i> Tire dressing</li>
          <li><i class="fas fa-check"></i> Interior vacuum</li>
          <li><i class="fas fa-check"></i> Dashboard wipe-down</li>
        </ul>
           
          <button class="select-btn" type="submit" name="premium">Select Premium</button>
        </a>
      </div>
      
       
      <div class="wash-package">
        <div class="package-header">
          <h2 class="package-title">Ultimate Wash</h2>
         
        </div>
        <ul class="package-features">
          <li><i class="fas fa-check"></i> Everything in Premium</li>
          <li><i class="fas fa-check"></i> Ceramic coat protectant</li>
          <li><i class="fas fa-check"></i> Full interior detailing</li>
          <li><i class="fas fa-check"></i> Leather conditioning</li>
          <li><i class="fas fa-check"></i> Air freshener application</li>
          <li><i class="fas fa-check"></i> Engine bay cleaning</li>
        </ul>
        
          <button class="select-btn" type='submit' name="ultimate">Select Ultimate</button>
        </a>
      </div>
    </div>
  </div>
</form>

  
</body>
</html>