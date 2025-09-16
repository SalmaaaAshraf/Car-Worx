<?php 
require "../vendor/autoload.php";
$y = new \App\database();
$y->connect();
$y->check();
$z = new \App\subscribe();
$z->custauth();
$z->logout();

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
   
  <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:wght@300;400;500;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <title>Home Page</title>
  <style>
     body {
      font-family:'Times New Roman', Times, serif;
      background-color: black; 
      color: white;
      margin: 0;
    }
    nav {
      background-color: #222;
      padding: 10px;
    }

    .the-text{
      color: white;
      margin-left: 35px;
      padding-right: 150px;
      padding-top: 100px;
    }

    .headline{
      font-size: 30px;
      color: #d4af37;
      font-weight: bold;
    }
    .paragraph{
      color:  #9e9898;
      font-size: 20px;
    }
    .section1 {
      position: relative;
      min-height: 100vh;    
      overflow: hidden;     
    }

    .main {
      display: flex;
      justify-content: flex-end;  
      align-items: center;      
      padding-right: 100px;
      padding-top: 100px;
      padding-left: 0px;
    }
    .image-hover {
      position: relative;
      width: 400px;
      height: auto;
      padding-bottom: 120px;
    }

    .image-hover img {
      position: absolute;
      top: 0;
      left: 0;
      transition: opacity 0.5s ease;
      width: 100%;
      height: auto;
    }

    .hover-img {
      opacity: 0;
    }

    .image-hover:hover .hover-img {
      opacity: 1;
      border:#222;
    }

    .image-hover:hover .default-img {
      opacity: 0;
    }

    .section1 .slider {
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
    }

    .slider {
      height: 100px;
      overflow: hidden;
      display: flex;
      align-items: center;
      background: black;
    }
    .slide-track {
      display: flex;
      animation: scroll 30s linear infinite;
    }
    .slide {
      flex: 0 0 auto;
      width: 150px;
      height: 100px;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 0 15px;
    }
    .slide img {
      height: 80%;
      width: auto;
      object-fit: contain;
      filter: invert(100%);
    }
    @keyframes scroll {
      0%   { transform: translateX(0); }
      100% { transform: translateX(-50%); }
    }

    .section2 {
      min-height: 100vh;
      margin-top: 100px;
      padding-left: 160px;
      padding-right: 160px;
      padding-bottom: 130px;
      background: black;
      position: relative;
      overflow: hidden;
    }
    
    .luxury-header {
      text-align: center;
      margin-bottom: 80px;
      position: relative;
    }
    
    .luxury-header h2 {
      color: #d4af37;
      font-size: 2.5rem;
      font-weight: 300;
      letter-spacing: 3px;
      margin-bottom: 0px;
      text-transform: uppercase;
      position: relative;
      display: inline-block;
    }
    
    .luxury-header h2:after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 2px;
      background: #d4af37;
    }
    
    .luxury-header p {
      color: #c0c0c0;
      font-size: 1.2rem;
      max-width: 800px;
      margin: 0 auto;
      line-height: 1.8;
      font-weight: 300;
    }
    
    /* Diamond Grid Layout */
    .diamond-grid {
      display: grid;
      grid-template-columns: repeat(3, 1fr);
      gap: 40px;
      max-width: 1400px;
      margin: 0 auto;
      padding: 0 40px;
      position: relative;
    }
    
    .diamond-service {
      position: relative;
      height: 230px;
      transition: all 0.8s cubic-bezier(0.19, 1, 0.22, 1);
    }
    
    .diamond-service:nth-child(2) {
      transform: translateY(-30px);
    }
    
    .diamond-service:nth-child(5) {
      transform: translateY(-30px);
    }

    .diamond-service:nth-child(7) {

      transform: translateX(330px);
    }
    
    .diamond-inner {
      position: relative;
      width: 100%;
      height: 100%;
      transform-style: preserve-3d;
      transition: transform 0.8s;
    }
    
    .diamond-service:hover .diamond-inner {
      transform: rotateY(180deg);
    }
    
    .diamond-front, .diamond-back {
      position: absolute;
      width: 100%;
      height: 100%;
      backface-visibility: hidden;
      border-radius: 5px;
      overflow: hidden;
      box-shadow: 0 30px 50px rgba(0, 0, 0, 0.3);
    }
    
    .diamond-front {
      background: linear-gradient(135deg, #1a1a1a 0%, #0a0a0a 100%);
      border: 1px solid rgba(212, 175, 55, 0.2);
      display: flex;
      flex-direction: column;
      justify-content: center;
      align-items: center;
      padding: 40px;
      text-align: center;
    }
    
    .diamond-back {
      background: linear-gradient(135deg, #0a0a0a 0%, #1a1a1a 100%);
      border: 1px solid rgba(212, 175, 55, 0.5);
      transform: rotateY(180deg);
      padding: 40px;
      display: flex;
      flex-direction: column;
      justify-content: center;
    }
    
    .service-icon {
      font-size: 3rem;
      color: #d4af37;
      margin-bottom: 30px;
    }
    
    .service-title {
      color: #d4af37;
      font-size: 1.3rem;
      font-weight: 300;
      letter-spacing: 1px;
      margin-bottom: 20px;
      position: relative;
    }
    
    .service-title:after {
      content: '';
      position: absolute;
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      width: 40px;
      height: 1px;
      background: #d4af37;
    }
    
    .service-description {
      color: #9e9898;
      font-size: 1rem;
      line-height: 1.8;
      margin-bottom: 30px;
    }
    
    .service-cta {
      color: #d4af37;
      text-decoration: none;
      font-size: 0.9rem;
      letter-spacing: 2px;
      text-transform: uppercase;
      position: relative;
      align-self: center;
      padding-bottom: 5px;
    }
    
    .service-cta:after {
      content: '';
      position: absolute;
      bottom: 0;
      left: 0;
      width: 100%;
      height: 1px;
      background: #d4af37;
      transform: scaleX(0);
      transform-origin: right;
      transition: transform 0.4s cubic-bezier(0.19, 1, 0.22, 1);
    }
    
    .service-cta:hover:after {
      transform: scaleX(1);
      transform-origin: left;
    }
    
 
    
 
  
    @media (max-width: 1200px) {
      .diamond-grid {
        grid-template-columns: repeat(2, 1fr);
      }
      
      .diamond-service:nth-child(2),
      .diamond-service:nth-child(5) {
        transform: translateY(0);
      }
      
      .diamond-service:nth-child(odd) {
        transform: translateY(50px);
      }
    }
    
    @media (max-width: 768px) {
      .luxury-header h2 {
        font-size: 2.5rem;
      }
      
      .luxury-header p {
        font-size: 1.1rem;
        padding: 0 20px;
      }
      
      .diamond-grid {
        grid-template-columns: 1fr;
        padding: 0 20px;
      }
      
      .diamond-service {
        height: 350px;
      }
      
      .diamond-service:nth-child(odd) {
        transform: translateY(0);
      }
    }

/* Testimonials Section */
.testimonials-section {
  background-color: #0a0a0a;
  padding: 80px 0;
  position: relative;
}

.testimonials-section .section-title {
  color: #d4af37;
  font-size: 2.5rem;
  text-align: center;
  margin-bottom: 60px;
  position: relative;
}

.testimonials-section .section-title:after {
  content: '';
  position: absolute;
  bottom: -15px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 2px;
  background: #d4af37;
}

.testimonials-grid {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
  gap: 30px;
  max-width: 1200px;
  margin: 0 auto;
  padding: 0 20px;
}

.testimonial-card {
  background: #1a1a1a;
  border: 1px solid rgba(212, 175, 55, 0.2);
  border-radius: 8px;
  padding: 30px;
  transition: transform 0.3s;
}

.testimonial-card:hover {
  transform: translateY(-10px);
  box-shadow: 0 15px 30px rgba(0,0,0,0.3);
}

.testimonial-rating {
  color: #d4af37;
  margin-bottom: 20px;
}

.testimonial-rating i {
  margin-right: 3px;
}

.testimonial-text {
  color: #c0c0c0;
  font-style: italic;
  line-height: 1.6;
  margin-bottom: 25px;
  position: relative;
}

.testimonial-text:before,
.testimonial-text:after {
  color: #d4af37;
  font-size: 1.5rem;
  font-family: serif;
  line-height: 1;
  position: absolute;
}

.testimonial-text:before {
  content: '“';
  top: -10px;
  left: -15px;
}

.testimonial-text:after {
  content: '”';
  bottom: -20px;
  right: -15px;
}

.testimonial-author {
  display: flex;
  align-items: center;
  margin-top: 30px;
}

.author-avatar {
  width: 60px;
  height: 60px;
  border-radius: 50%;
  object-fit: cover;
  border: 2px solid #d4af37;
  margin-right: 15px;
}

.author-info h4 {
  color: #fff;
  margin: 0 0 5px 0;
  font-size: 1.1rem;
}

.author-info p {
  color: #9e9898;
  margin: 0;
  font-size: 0.9rem;
}
/* Coming Soon Badge Styles */
.coming-soon-badge {
  position: absolute;
  top: 15px;
  right: 15px;
  background: #d4af37;
  color: #000;
  padding: 5px 10px;
  border-radius: 20px;
  font-size: 0.7rem;
  font-weight: bold;
  letter-spacing: 1px;
  text-transform: uppercase;
  animation: pulse 2s infinite;
}

.coming-soon-overlay {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0,0,0,0.7);
  display: flex;
  align-items: center;
  justify-content: center;
  border-radius: 5px;
}

.coming-soon-overlay span {
  color: #d4af37;
  font-size: 1.5rem;
  font-weight: bold;
  text-transform: uppercase;
  letter-spacing: 2px;
  transform: rotate(-15deg);
}

@keyframes pulse {
  0% { transform: scale(1); }
  50% { transform: scale(1.05); }
  100% { transform: scale(1); }
}

/* Disable hover effect for coming soon service */
.diamond-service:nth-child(2):hover .diamond-inner {
  transform: none;
  cursor: not-allowed;
}

/* Make the CTA look disabled */
.diamond-service:nth-child(2) .service-cta {
  color: #666;
  pointer-events: none;
}

.diamond-service:nth-child(2) .service-cta:after {
  background: #666;
}

/* Responsive Adjustments */
@media (max-width: 768px) {
  .testimonials-section {
    padding: 60px 0;
  }
  
  .testimonials-grid {
    grid-template-columns: 1fr;
  }
  
  .testimonial-card {
    padding: 25px;
  }
}
   

  
    .process {
      padding: 100px 160px;
      background: #111;
      position: relative;
      overflow: hidden;
      margin-top: 170px;
      margin-bottom: 50px;
    }
    
    .process h2 {
      color: #d4af37;
      font-size: 2.5rem;
      text-align: center;
      margin-bottom: 80px;
      position: relative;
    }
    
    .process h2:after {
      content: '';
      position: absolute;
      bottom: -15px;
      left: 50%;
      transform: translateX(-50%);
      width: 100px;
      height: 2px;
      background: #d4af37;
    }
    
    .steps {
      display: flex;
      justify-content: space-between;
      max-width: 1200px;
      margin: 0 auto;
    }
    
    .step {
      flex: 1;
      padding: 0 20px;
      text-align: center;
      position: relative;
      padding-top: 0px;
      margin-bottom: 50px;
    }
    
    .step-number {
      width: 60px;
      height: 60px;
      background: #d4af37;
      color: #000;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      font-size: 1.8rem;
      font-weight: bold;
      margin: 0 auto 25px;
    }
    
    .step h3 {
      color: #d4af37;
      font-size: 1.3rem;
      margin-bottom: 15px;
    }
    
    .step p {
      color: #9e9898;
      line-height: 1.6;
    }
    
    .step:not(:last-child):after {
      content: '';
      position: absolute;
      top: 30px;
      right: -50px;
      width: 100px;
      height: 2px;
      background: #d4af37;
    }

    .contact-section {
  background-color: #0a0a0a;
  padding: 100px 0;
  position: relative;
}

.contact-container {
  max-width: 700px;
  margin: 0 auto;
  padding: 0 20px;
}

.contact-header {
  text-align: center;
  margin-bottom: 60px;
}

.contact-header h2 {
  color: #d4af37;
  font-size: 2.5rem;
  margin-bottom: 15px;
  position: relative;
}

.contact-header h2:after {
  content: '';
  position: absolute;
  bottom: -15px;
  left: 50%;
  transform: translateX(-50%);
  width: 100px;
  height: 2px;
  background: #d4af37;
}

.contact-header p {
  color: #9e9898;
  font-size: 1.1rem;
  max-width: 700px;
  margin: 0 auto;
  line-height: 1.6;
}

.contact-content {
  display: grid;
  grid-template-columns: 1fr ;
  gap: 50px;
}

.contact-info {
  display: grid;
  grid-template-columns: repeat(2, 1fr);
  gap: 30px;
}

.info-item {
  display: flex;
  align-items: flex-start;
  gap: 20px;
  padding: 25px;
  background: rgba(26, 26, 26, 0.7);
  border-radius: 8px;
  transition: all 0.3s ease;
  border: 1px solid rgba(212, 175, 55, 0.1);
}

.info-item:hover {
  transform: translateY(-5px);
  border-color: rgba(212, 175, 55, 0.3);
  box-shadow: 0 10px 20px rgba(0, 0, 0, 0.2);
}

.info-icon {
  width: 50px;
  height: 50px;
  background: rgba(212, 175, 55, 0.1);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #d4af37;
  font-size: 1.2rem;
  flex-shrink: 0;
}

.info-text h3 {
  color: #d4af37;
  font-size: 1.2rem;
  margin-bottom: 8px;
  font-weight: 500;
}

.info-text p {
  color: #9e9898;
  line-height: 1.6;
  margin: 0;
}

.contact-form {
  background: rgba(26, 26, 26, 0.7);
  padding: 40px;
  border-radius: 8px;
  border: 1px solid rgba(212, 175, 55, 0.1);
}

.form-group {
  position: relative;
  margin-top: 10px;
}

.form-group label {
  position: absolute;
  top: -10px;
  left: 15px;
  background: #505050;
  padding: 0 10px;
  color: #d4af37;
  font-size: 0.9rem;
}

.form-group input,
.form-group select,
.form-group textarea {
  width: 100%;
  padding: 15px;
  background: transparent;
  border: 1px solid rgba(212, 175, 55, 0.3);
  border-radius: 4px;
  color: white;
  font-size: 1rem;
  transition: all 0.3s;
}

.form-group input:focus,
.form-group select:focus,
.form-group textarea:focus {
  outline: none;
  border-color: #d4af37;
  box-shadow: 0 0 0 2px rgba(212, 175, 55, 0.2);
}

.form-group textarea {
  resize: vertical;
  min-height: 120px;
}

.submit-btn {
  background: #d4af37;
  color: #000;
  border: none;
  padding: 15px 30px;
  font-size: 1rem;
  font-weight: 600;
  border-radius: 4px;
  cursor: pointer;
  transition: all 0.3s;
  width: 100%;
  display: flex;
  align-items: center;
  justify-content: center;
  gap: 10px;
}

.submit-btn:hover {
  
  transform: translateY(-2px);
  box-shadow: 0 5px 15px rgba(212, 175, 55, 0.3);
}

 


@media (max-width: 992px) {
  .contact-content {
    grid-template-columns: 1fr;
  }
  
  .contact-info {
    grid-template-columns: 1fr 1fr;
  }
}

@media (max-width: 768px) {
  .contact-section {
    padding: 60px 0;
  }
  
  .contact-info {
    grid-template-columns: 1fr;
  }
  
  .contact-form {
    padding: 30px;
  }
}



.luxury-footer {
  background: #0a0a0a;
  color: #9e9898;
  padding: 80px 0 0;
  border-top: 1px solid rgba(212, 175, 55, 0.1);
  position: relative;
}

.footer-container {
  padding-top: 50px;
  max-width: 1200px;
   
  margin: 0 auto;
  padding: 0 20px;
  padding-bottom: 0px;
}

.footer-grid {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 40px;
  margin-bottom: 60px;
}

.footer-column {
  padding: 20px;
}

.footer-title {
  color: #d4af37;
  font-size: 1.3rem;
  margin-bottom: 25px;
  position: relative;
  padding-bottom: 15px;
}

.footer-title:after {
  content: '';
  position: absolute;
  bottom: 0;
  left: 0;
  width: 50px;
  height: 2px;
  background: #d4af37;
}

.footer-about {
  line-height: 1.6;
  margin-bottom: 25px;
}

.footer-social {
  display: flex;
  gap: 15px;
}

.social-icon {
  width: 40px;
  height: 40px;
  background: rgba(26, 26, 26, 0.7);
  border-radius: 50%;
  display: flex;
  align-items: center;
  justify-content: center;
  color: #d4af37;
  transition: all 0.3s;
  border: 1px solid rgba(212, 175, 55, 0.3);
}

.social-icon:hover {
  background: #d4af37;
  color: #000;
  transform: translateY(-3px);
}

.footer-links {
  list-style: none;
  padding: 0;
  margin: 0;
}

.footer-links li {
  margin-bottom: 12px;
}

.footer-links a {
  color: #9e9898;
  text-decoration: none;
  transition: all 0.3s;
  display: inline-block;
}

.footer-links a:hover {
  color: #d4af37;
  transform: translateX(5px);
}

.footer-newsletter-text {
  line-height: 1.6;
  margin-bottom: 20px;
}

.newsletter-form .input-group {
  display: flex;
  margin-bottom: 25px;
}

.newsletter-form input {
  flex: 1;
  padding: 12px 15px;
  background: rgba(26, 26, 26, 0.7);
  border: 1px solid rgba(212, 175, 55, 0.3);
  color: white;
  border-radius: 4px 0 0 4px;
  border-right: none;
}

.newsletter-form button {
  background: #d4af37;
  color: #000;
  border: none;
  padding: 0 20px;
  cursor: pointer;
  border-radius: 0 4px 4px 0;
  transition: all 0.3s;
}

.newsletter-form button:hover {
  background: #c5a227;
}

.footer-contact p {
  display: flex;
  align-items: center;
  gap: 10px;
  margin-bottom: 10px;
}

.footer-contact i {
  color: #d4af37;
  width: 20px;
  text-align: center;
}

.footer-bottom {
  border-top: 1px solid rgba(212, 175, 55, 0.1);
  padding: 25px 0;
  display: flex;
  justify-content: space-between;
  align-items: center;
}

.copyright {
  font-size: 0.9rem;
}

.legal-links {
  display: flex;
  gap: 20px;
}

.legal-links a {
  color: #9e9898;
  text-decoration: none;
  font-size: 0.9rem;
  transition: all 0.3s;
}

.legal-links a:hover {
  color: #d4af37;
}

/* Responsive Styles */
@media (max-width: 992px) {
  .footer-grid {
    grid-template-columns: repeat(2, 1fr);
  }
}

@media (max-width: 768px) {
  .luxury-footer {
    padding: 60px 0 0;
  }
  
  .footer-grid {
    grid-template-columns: 1fr;
    gap: 30px;
  }
  
  .footer-bottom {
    flex-direction: column;
    gap: 15px;
    text-align: center;
  }
  
  .legal-links {
    flex-wrap: wrap;
    justify-content: center;
  }
}
  </style>
</head>
<body>
   <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
   <div id="navbar"></div>

  <section class="section1">
    <div class="main">
     <div class="the-text">
      <p class="headline">All your car needs &#727; in one place</p>
      <p class="paragraph"> Discover all your car needs, from fuel delivery to repairs,<br> and easily order everything with a single click. Alternatively, <br>schedule the service  you want, whenever and wherever you need,<br> with just one click.</p>
     </div> 
      <div class="image-hover">
        <img class="default-img" src="lightoff.jpeg" alt="Car with lights off">
        <img class="hover-img" src="lighton.jpeg" alt="Car with lights on">
      </div>
       
    </div>

    <div class="slider">
      <div class="slide-track">
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/audi.svg" alt="Audi"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/bmw.svg" alt="BMW"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/mercedes.svg" alt="Mercedes"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/volkswagen.svg" alt="Volkswagen"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/toyota.svg" alt="Toyota"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/chevrolet.svg" alt="Chevrolet"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/nissan.svg" alt="Nissan"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/honda.svg" alt="Honda"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/hyundai.svg" alt="Hyundai"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/landrover.svg" alt="Land Rover"></div>
        <!-- 2nd pass (duplicate) -->
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/audi.svg" alt="Audi"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/bmw.svg" alt="BMW"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/mercedes.svg" alt="Mercedes"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/volkswagen.svg" alt="Volkswagen"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/toyota.svg" alt="Toyota"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/chevrolet.svg" alt="Chevrolet"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/nissan.svg" alt="Nissan"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/honda.svg" alt="Honda"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/hyundai.svg" alt="Hyundai"></div>
        <div class="slide"><img src="https://cdn.jsdelivr.net/npm/simple-icons@v9/icons/landrover.svg" alt="Land Rover"></div>
      </div>
    </div>
  </section>

  <!-- Ultra Luxury Section 2 -->
  <section id="features" class="section2">
    
    
    <div class="luxury-header">
      <h2>Services</h2>
        </div>
    
    <div class="diamond-grid">
      <!-- Service 1 -->
      <div class="diamond-service">
        <div class="diamond-inner">
          <div class="diamond-front">
            <div class="service-icon">🛠️</div>
            <h3 class="service-title">Car Maintenance and Repairs</h3>
            <p class="service-description">Professional care for your vehicle's optimal performance</p>
          </div>
          <div class="diamond-back">
            <p class="service-description">Our master technicians provide concierge-level maintenance using only the finest materials and most advanced diagnostic systems.</p>
            <a href="carservice.php" class="service-cta">Request Service</a>
          </div>
        </div>
      </div>
      
    <!-- Service 2 - Fuel Delivery with Coming Soon Badge -->
<div class="diamond-service">
  <div class="diamond-inner">
    <div class="diamond-front">
      <div class="service-icon">⛽</div>
      <h3 class="service-title">On Demand Fuel Delivery</h3>
      <p class="service-description">Premium fuel delivered to your location</p>
      <div class="coming-soon-badge">Coming Soon</div>
    </div>
    <div class="diamond-back">
      <p class="service-description">Our discreet attendants deliver high-performance fuels directly to your vehicle, available 24/7 worldwide through our global partner network.</p>
      <div class="coming-soon-overlay">
        <span>Launching Soon</span>
      </div>
    </div>
  </div>
</div>
      
      <!-- Service 3 -->
      <div class="diamond-service">
        <div class="diamond-inner">
          <div class="diamond-front">
            <div class="service-icon">💎</div>
            <h3 class="service-title">On Demand Car Wash</h3>
            <p class="service-description">Professional cleaning at your convenience</p>
          </div>
          <div class="diamond-back">
            <p class="service-description">Hand-applied treatments and premium products that maintain your vehicle's showroom finish with meticulous attention to detail.</p>
            <a href="carwash.php" class="service-cta">Book Detailer</a>
          </div>
        </div>
      </div>
      
      <!-- Service 4 -->
      <div class="diamond-service">
        <div class="diamond-inner">
          <div class="diamond-front">
            <div class="service-icon">🛡️</div>
            <h3 class="service-title">RoadSide Assistance</h3>
            <p class="service-description">24/7 support wherever you travel</p>
          </div>
          <div class="diamond-back">
            <p class="service-description">24/7 access to our command center with guaranteed response times, including private aviation support for urgent situations.</p>
            <a href="roadside.php" class="service-cta">Enroll Now</a>
          </div>
        </div>
      </div>
      
      <!-- Service 5 -->
        <!-- Service 5 -->
      <div class="diamond-service">
        <div class="diamond-inner">
          <div class="diamond-front">
            <div class="service-icon">🛒</div>
            <h3 class="service-title">In App Car Shop</h3>
            <p class="service-description">Premium automotive products</p>
          </div>
          <div class="diamond-back">
            <p class="service-description">Access to limited edition parts, bespoke accessories, and rare collectibles through our exclusive partnerships with luxury brands.</p>
            <a href="viewproducts.php" class="service-cta">View Portfolio</a>
          </div>
        </div>
      </div>
      
      <!-- Service 6 -->
      <div class="diamond-service">
        <div class="diamond-inner">
          <div class="diamond-front">
            <div class="service-icon">⚡</div>
            <h3 class="service-title">Alerts</h3>
            <p class="service-description">Cutting-edge electric vehicle care</p>
          </div>
          <div class="diamond-back">
            <p class="service-description">Specialized programs for high-performance EVs including battery optimization, over-the-air update management, and charging network access.</p>
            <a href="alerts.php" class="service-cta">Learn Technology</a>
          </div>
        </div>
      </div>

       <!-- Service 7 -->
      <div class="diamond-service">
        <div class="diamond-inner">
          <div class="diamond-front">
            <div class="service-icon">📚</div>
            <h3 class="service-title">Educational Tips</h3>
            <p class="service-description">Essential driving tips</p>
          </div>
          <div class="diamond-back">
            <p class="service-description">How to check tire wear with a quarter (it's better than the penny trick), when to use engine braking, and why your mirrors should barely show your own car.</p>
            <a href="educational.php" class="service-cta">  See All Tips</a>
          </div>
        </div>
      </div>
    </div>
   


  <!-- How It Works Section -->
  <section class="process">
    <h2>How It Works</h2>
    <div class="steps">
      <div class="step">
        <div class="step-number">1</div>
        <h3>Book Online</h3>
        <p>Select service & location via app/website</p>
      </div>
      <div class="step">
        <div class="step-number">2</div>
        <h3>We Come to You</h3>
        <p>Certified technician arrives at your location</p>
      </div>
      <div class="step">
        <div class="step-number">3</div>
        <h3>Relax & Track</h3>
        <p>Real-time updates until completion</p>
      </div>
    </div>


    <div class="steps">
        <div class="step">
          <div class="step-number">1</div>
          <h3>Schedule Appointment</h3>
          <p>Select service & choose the nearby workshop from your location</p>
        </div>
        <div class="step">
          <div class="step-number">2</div>
          <h3>Receive Confirmation</h3>
          <p>Get instant booking confirmation with workshop details and directions</p>
        </div>
        <div class="step">
          <div class="step-number">3</div>
          <h3>Visit Our Workshop</h3>
          <p>Arrive at your scheduled time for premium service at our state-of-the-art facility</p>
          </div>
      </div>

  </section>


=
<!-- Contact Section -->
  <section id="contact" class="contact-section">
    <div class="contact-container">
      <div class="contact-header">
        <h2>Contact Us</h2>
        <p>Reach out for personalized service and exclusive membership inquiries</p>
      </div>
      
      <div class="contact-content">
        <!-- Contact Info -->
        <div class="contact-info">
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-map-marker-alt"></i>
            </div>
            <div class="info-text">
              <h3>Our Headquarters</h3>
              <p>123 Luxury Avenue<br>New Cairo, Egypt</p>
            </div>
          </div>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-phone-alt"></i>
            </div>
            <div class="info-text">
              <h3>Phone</h3>
              <p>+20 123 456 7890<br>24/7 Support Available</p>
            </div>
          </div>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-envelope"></i>
            </div>
            <div class="info-text">
              <h3>Email</h3>
              <p>info@carworx.com<br>support@carworx.com</p>
            </div>
          </div>
          
          <div class="info-item">
            <div class="info-icon">
              <i class="fas fa-clock"></i>
            </div>
            <div class="info-text">
              <h3>Operating Hours</h3>
              <p>24/7 Emergency Services<br>Business Hours: 8AM - 10PM</p>
            </div>
          </div>
        </div>
        
        <!-- Contact Form -->
        <div class="contact-form">
          <form id="contactForm">
       
            
            <div class="form-group">
              <textarea id="message" name="message" rows="4" ></textarea>
              <label for="message">Write Your Message</label>
            </div>
            
            <button type="submit" class="submit-btn">Send Message <i class="fas fa-paper-plane"></i></button>
          </form>
        </div>
      </div>
    </div>
  </section>

  
  <!-- Footer -->
  <footer class="luxury-footer">
    <div class="footer-container">
      <!-- Footer Columns -->
      <div class="footer-grid">
        <!-- Company Info -->
        <div class="footer-column">
          <h3 class="footer-title">Car Worx</h3>
          <p class="footer-about">Premium automotive services for everyone. Experience unparalleled care for your vehicle with our exclusive membership benefits.</p>
          <div class="footer-social">
            <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-icon"><i class="fab fa-youtube"></i></a>
          </div>
        </div>
        
        <!-- Quick Links -->
        <div class="footer-column">
          <h3 class="footer-title">Quick Links</h3>
          <ul class="footer-links">
            <li><a href="home.html">Home</a></li>
            <li><a href="home.html#features">Services</a></li>
           
            <li><a href="home.html#testimonials">Reviews</a></li>
             <li><a href="home.html#contact">Contact Us</a></li>
           
          </ul>
        </div>
        
        <!-- Services -->
        <div class="footer-column">
          <h3 class="footer-title">Our Services</h3>
          <ul class="footer-links">
            <li><a href="carservice.html">Maintenance & Repairs</a></li>
            <li><a href="fuel.html">Fuel Delivery</a></li>
            <li><a href="carwash.html">Car Wash</a></li>
            <li><a href="roadside.html">Roadside Assistance</a></li>
            <li><a href="alerts.html">Custom Alerts</a></li>
             <li><a href=" ">Car Shop</a></li>
            
          </ul>
        </div>
        
        <!-- Newsletter -->
        <div class="footer-column">
          <h3 class="footer-title">Newsletter</h3>
          <p class="footer-newsletter-text">Subscribe to receive exclusive offers and updates</p>
          <form class="newsletter-form">
            <div class="input-group">
              <input type="email" placeholder="Your Email" >
              <button type="submit"><i class="fas fa-paper-plane"></i></button>
            </div>
          </form>
          <div class="footer-contact">
            <p><i class="fas fa-phone-alt"></i> +20 123 456 7890</p>
            <p><i class="fas fa-envelope"></i> info@carworx.com</p>
          </div>
        </div>
      </div>
      
      <!-- Footer Bottom -->
      <div class="footer-bottom">
        <div class="copyright">
          &copy; 2025 Car Worx. All Rights Reserved.
        </div>
        <div class="legal-links">
          <a href="#">Privacy Policy</a>
          <a href="#">Terms of Service</a>
          
        </div>
      </div>
    </div>
  </footer>



 
</body>
</html>