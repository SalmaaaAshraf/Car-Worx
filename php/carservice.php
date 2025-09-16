<?php
require  "../vendor/autoload.php";
$auth=new \App\subscribe();
$auth->login();
$h = new \App\subscribe();
$h->custauth();
$h->logout();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Premium Service</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
    :root {
      --dark: #0a0a0a;
      --accent: #d4af37;
      --accent-light: rgba(212, 175, 55, 0.2);
      --light: #f3f4f6;
      --gray: #6b7280;
    }
    
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }
    
    body {
      background-color: var(--dark);
      font-family:'Times New Roman', Times, serif;
      color: var(--light);
      padding: 40px 20px;
      min-height: 100vh;
      padding-top: 80px;
      background-image: radial-gradient(circle at 10% 20%, rgba(212, 175, 55, 0.05) 0%, rgba(212, 175, 55, 0.03) 90%);
    }
    
    .container {
      max-width: 1200px;
      margin: 0 auto;
    }
    
    /* Header with animated underline */
    .header {
      text-align: center;
      margin-bottom: 50px;
      position: relative;
    }
    
    .header h1 {
      font-family:'Times New Roman', Times, serif;
      font-size: 2.5rem;
      color: var(--accent);
      margin-bottom: 15px;
      display: inline-block;
    }
    
    .header h1::after {
      content: '';
      position: absolute;
      width: 80px;
      height: 3px;
      background: var(--accent);
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      animation: underlinePulse 2s infinite;
    }
    
    @keyframes underlinePulse {
      0% { width: 80px; opacity: 1; }
      50% { width: 120px; opacity: 0.7; }
      100% { width: 80px; opacity: 1; }
    }
    
    .header p {
      color: var(--gray);
      max-width: 600px;
      margin: 15px auto 0;
      font-size: 1.05rem;
    }
    
    /* Creative service grid */
    .services-grid {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
      gap: 25px;
      perspective: 1000px;
    }
    
    .service-card {
      background: linear-gradient(145deg, #111111, #0a0a0a);
      border-radius: 12px;
      padding: 25px;
      text-align: center;
      transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
      box-shadow: 0 8px 20px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
      border: 1px solid rgba(212, 175, 55, 0.1);
      transform-style: preserve-3d;
    }
    
    .service-card::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(
        to bottom right,
        transparent 45%,
        var(--accent-light) 50%,
        transparent 55%
      );
      transform: rotate(30deg);
      transition: all 0.6s ease;
      opacity: 0;
    }
    
    .service-card:hover {
      transform: translateY(-8px) rotateX(5deg);
      box-shadow: 0 15px 30px rgba(212, 175, 55, 0.15);
      border-color: rgba(212, 175, 55, 0.3);
    }
    
    .service-card:hover::before {
      animation: shine 1.5s;
    }
    
    @keyframes shine {
      0% { opacity: 0; left: -50%; }
      20% { opacity: 0.5; }
      100% { opacity: 0; left: 150%; }
    }
    
    .service-icon {
      font-size: 2.2rem;
      color: var(--accent);
      margin-bottom: 20px;
      transition: all 0.3s ease;
      display: inline-block;
    }
    
    .service-card:hover .service-icon {
      transform: scale(1.1) translateY(-5px);
      text-shadow: 0 5px 15px rgba(212, 175, 55, 0.4);
    }
    
    .service-title {
      font-size: 1.1rem;
      font-weight: 600;
      margin-bottom: 12px;
      position: relative;
      display: inline-block;
      color: #d4af37;
    }
    
    .service-title::after {
      content: '';
      position: absolute;
      width: 30px;
      height: 2px;
      background: var(--accent);
      bottom: -8px;
      left: 50%;
      transform: translateX(-50%);
      transition: all 0.3s ease;
    }
    
    .service-card:hover .service-title::after {
      width: 50px;
    }
    
    .service-desc {
      font-size: 0.85rem;
      color:#9e9898;
      margin-bottom: 20px;
      line-height: 1.5;
    }
    
    .service-cta {
      color: var(--accent);
      font-size: 0.8rem;
      font-weight: 600;
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      transition: all 0.3s ease;
      position: relative;
    }
    
    .service-cta::after {
      content: '→';
      margin-left: 5px;
      transition: all 0.3s ease;
      opacity: 0;
      transform: translateX(-5px);
    }
    
    .service-cta:hover {
      letter-spacing: 0.5px;
    }
    
    .service-cta:hover::after {
      opacity: 1;
      transform: translateX(5px);
    }
    
    /* Responsive adjustments */
    @media (max-width: 768px) {
      .header h1 {
        font-size: 2rem;
      }
      
      .services-grid {
        grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
        gap: 15px;
      }
      
      .service-card {
        padding: 20px;
      }
      
      .service-icon {
        font-size: 1.8rem;
        margin-bottom: 15px;
      }
      
      .service-title {
        font-size: 1rem;
      }
    }
    
    @media (max-width: 480px) {
      .header h1 {
        font-size: 1.8rem;
      }
      
      .services-grid {
        grid-template-columns: 1fr 1fr;
      }
    }
  </style>
</head>
<body>
  <div id="navbar">
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
  </div>

  <div class="container">
    <div class="header">
      <h1>Start your order</h1>
        </div>
    
    <div class="services-grid">
      <div class="service-card">
        <div class="service-icon"><i class="fa-solid fa-car"></i></div>
        <h3 class="service-title">Tire Service</h3>
        <p class="service-desc">Premium tire changes with computerized balancing and alignment checks</p>
        <a href="new.php?servicetype=tireservices" class="service-cta">Book Now</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-oil-can"></i></div>
        <h3 class="service-title">Oil Services</h3>
        <p class="service-desc">Synthetic oil changes with complimentary multi-point inspection</p>
        <a href="new.php?servicetype=oilservices" class="service-cta">Book Now</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-bolt"></i></div>
        <h3 class="service-title">Electrical</h3>
        <p class="service-desc">Battery, alternator and electrical system diagnostics</p>
        <a href="new.php?servicetype=electrical" class="service-cta">Book Now</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-tools"></i></div>
        <h3 class="service-title">Full Periodic Maintenance</h3>
        <p class="service-desc"> 10k, 20k...etc service</p>
        <a href="new.php?servicetype=maintenance" class="service-cta">Book Now</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-filter"></i></div>
        <h3 class="service-title">Filters</h3>
        <p class="service-desc">Engine air, cabin air and oil filter replacements</p>
        <a href="new.php?servicetype=filters" class="service-cta">Book Now</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-tint"></i></div>
        <h3 class="service-title">Fluids</h3>
        <p class="service-desc">Brake, transmission, coolant and differential services</p>
        <a href="new.php?servicetype=fluids" class="service-cta">Book Now</a>
      </div>
      
      <div class="service-card">
        <div class="service-icon"><i class="fas fa-snowflake"></i></div>
        <h3 class="service-title">Climate</h3>
        <p class="service-desc" >AC system diagnostics, recharge and odor elimination </p>
        <a href="new.php?servicetype=climate" class="service-cta">Book Now</a>
      </div>
      
    </div>
  </div>


</body>
</html>