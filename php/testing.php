<?php 
require "../vendor/autoload.php";

$h = new \App\subscribe();
$h->custauth();
$h->logout();
$user=$_SESSION['customerid'];
if (isset($_GET['donecheck'])){
  \App\alerts::printmessege('Appointment confirmed successfully!','normal');
  
}
if (isset($_POST['submitrate'])){
   \App\database::connect();
  $rate=$_POST['rating'];
  $note=$_POST['notes'];
 
  $insert = "INSERT INTO `feedback` VALUES (NULL,?,?,?)";
  $q = \App\database::$con->prepare($insert);
  $q->bind_param('iss',$user,$rate,$note);
  $check = $q->execute();
  if ($check){ header('location:userdash.php');}
  else{ \App\alerts::printmessege('feedback not inserted try agin','danger');}

}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Review Service | Car Worx</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
  <style>
    :root {
      --gold: #d4af37;
      --dark-gold: #a78b2f;
      --black: #0a0a0a;
      --darker: #070707;
      --light-gray: #9e9898;
      --card-bg: linear-gradient(145deg, #121212, #0d0d0d);
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family:'Times New Roman', Times, serif;
      background-color: var(--darker);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 40px;
    }

     
    .review-header {
      text-align: center;
      margin: 2rem 0;
      position: relative;
    }

    .review-header h1 {
      font-family:'Times New Roman', Times, serif;
      font-size: 2.8rem;
      color: var(--gold);
      margin: 0;
      text-shadow: 0 0 10px rgba(212, 175, 55, 0.3);
      letter-spacing: 1px;
    }

    .review-header h1::after {
      content: '';
      position: absolute;
      width: 100px;
      height: 3px;
      background: var(--gold);
      bottom: -10px;
      left: 50%;
      transform: translateX(-50%);
      animation: pulse 2s infinite;
    }

    @keyframes pulse {
      0% { width: 100px; opacity: 0.7; }
      50% { width: 150px; opacity: 1; }
      100% { width: 100px; opacity: 0.7; }
    }

     
    .review-container {
      width: 90%;
      max-width: 800px;
      margin: 0 auto 3rem;
      padding: 2rem;
      background: var(--card-bg);
      border-radius: 16px;
      border: 1px solid rgba(212, 175, 55, 0.2);
      box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
      position: relative;
      overflow: hidden;
    }

    .review-container::before {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(
        to bottom right,
        transparent 45%,
        rgba(212, 175, 55, 0.1) 50%,
        transparent 55%
      );
      transform: rotate(30deg);
      opacity: 0;
      transition: all 0.6s ease;
    }

    .review-container:hover::before {
      animation: shine 1.5s;
    }

    @keyframes shine {
      0% { opacity: 0; left: -50%; }
      20% { opacity: 0.5; }
      100% { opacity: 0; left: 150%; }
    }

     
    .service-card {
      background: rgba(20, 20, 20, 0.7);
      border-radius: 12px;
      padding: 1.5rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(212, 175, 55, 0.1);
      transition: all 0.4s ease;
    }

    .service-card:hover {
      transform: translateY(-5px);
      box-shadow: 0 10px 20px rgba(212, 175, 55, 0.2);
      border-color: rgba(212, 175, 55, 0.3);
    }

    .service-header {
      display: flex;
      align-items: center;
      margin-bottom: 1.5rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid rgba(212, 175, 55, 0.1);
    }

    .service-icon {
      font-size: 2rem;
      color: var(--gold);
      margin-right: 1.5rem;
      transition: transform 0.3s ease;
    }

     

    .service-info h3 {
      color: var(--gold);
      margin: 0;
      font-size: 1.4rem;
      font-weight: 600;
    }

    .service-info p {
      margin: 0.5rem 0 0;
      color: var(--light-gray);
      font-size: 0.95rem;
    }

    
    .rating-section {
      margin: 2rem 0;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .rating-title {
      color: var(--gold);
      margin-bottom: 1.5rem;
      font-weight: 600;
      font-size: 1.1rem;
      text-align: center;
    }

    .stars-container {
      background: rgba(15, 15, 15, 0.7);
      border-radius: 50px;
      padding: 1rem 2rem;
      margin-bottom: 2rem;
      border: 1px solid rgba(212, 175, 55, 0.2);
    }

    .stars {
      display: flex;
      gap: 0.8rem;
    }

    .stars input {
      display: none;
    }

    .stars label {
      font-size: 2.2rem;
      color: var(--light-gray);
      cursor: pointer;
      transition: all 0.3s ease;
      position: relative;
    }

  
    .stars input:checked ~ label,
    .stars:not(:hover) input:checked ~ label {
      color: var(--gold);
      text-shadow: 0 0 10px rgba(212, 175, 55, 0.5);
    }

    .stars:hover label:hover,
    .stars:hover label:hover ~ label {
      color: var(--light-gray);
    }

    .stars:hover label:hover {
      color: var(--gold);
      transform: scale(1.1);
    }

    .stars input:checked ~ label {
      transform: scale(1.1);
    }

     
    .rating-labels {
      display: flex;
      justify-content: space-between;
      width: 100%;
      max-width: 400px;
      margin-top: 0.5rem;
      font-size: 0.9rem;
      color: var(--light-gray);
    }

     
    .review-form {
      width: 100%;
    }

    .review-form textarea {
      width: 100%;
      padding: 1rem;
      background: rgba(15, 15, 15, 0.7);
      border: 1px solid var(--gold);
      border-radius: 8px;
      color: white;
      font-family:'Times New Roman', Times, serif;
      font-size: 1rem;
      resize: vertical;
      min-height: 120px;
      margin-bottom: 1.5rem;
      transition: all 0.3s ease;
    }

    .review-form textarea:focus {
      outline: none;
      border-color: var(--dark-gold);
      box-shadow: 0 0 15px rgba(212, 175, 55, 0.3);
    }

     
    .submit-btn {
      background-color: var(--gold);
      color: var(--black);
      border: none;
      padding: 1rem 2rem;
      border-radius: 8px;
      cursor: pointer;
      font-family:'Times New Roman', Times, serif;
      font-size: 1rem;
      font-weight: 600;
      transition: all 0.3s ease;
      width: 100%;
      text-transform: uppercase;
      letter-spacing: 1px;
      position: relative;
      overflow: hidden;
    }

    .submit-btn:hover {
      background-color: var(--gold);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
    }

    .submit-btn::after {
      content: '';
      position: absolute;
      top: -50%;
      left: -50%;
      width: 200%;
      height: 200%;
      background: linear-gradient(
        to bottom right,
        transparent 45%,
        rgba(255, 255, 255, 0.3) 50%,
        transparent 55%
      );
      transform: rotate(30deg);
      transition: all 0.6s ease;
      opacity: 0;
    }

    .submit-btn:hover::after {
      animation: shine 1s;
    }

     
    @media (max-width: 768px) {
      .review-header h1 {
        font-size: 2.2rem;
      }
      
      .review-container {
        padding: 1.5rem;
        width: 95%;
      }
      
      .service-icon {
        font-size: 1.8rem;
        margin-right: 1rem;
      }
      
      .service-info h3 {
        font-size: 1.2rem;
      }
      
      .stars label {
        font-size: 1.8rem;
      }
    }

    @media (max-width: 480px) {
      .review-header h1 {
        font-size: 1.8rem;
      }
      
      .service-header {
        flex-direction: column;
        align-items: flex-start;
      }
      
      .service-icon {
        margin-bottom: 0.5rem;
      }
      
      .stars-container {
        padding: 0.8rem 1.2rem;
      }
      
      .stars label {
        font-size: 1.6rem;
      }
    }
  </style>
</head>
<body>
  <form class="review-form" method="post">
  <div id="navbar"></div>
  <div class="review-header">
    <h1><i class="fas fa-star"></i> Rate Your Service</h1>
  </div>

  <div class="review-container">
  
    <div class="service-card">
      <div class="service-header">
        <div class="service-icon"><i class="fas fa-car"></i></div>
        <div class="service-info">
          <h3>Golden Wrench Auto</h3>
          <p>Oil Change Service - Completed on 15 May 2023</p>
        </div>
      </div>

      <div class="rating-section">
        <div class="rating-title">How would you rate your experience?</div>
        
        <div class="stars-container">
          <div class="stars">
             
            <input type="radio" id="star1" name="rating" value="1">
            <label for="star1"><i class="fas fa-star"></i></label>
            <input type="radio" id="star2" name="rating" value="2">
            <label for="star2"><i class="fas fa-star"></i></label>
            <input type="radio" id="star3" name="rating" value="3">
            <label for="star3"><i class="fas fa-star"></i></label>
            <input type="radio" id="star4" name="rating" value="4">
            <label for="star4"><i class="fas fa-star"></i></label>
            <input type="radio" id="star5" name="rating" value="5">
            <label for="star5"><i class="fas fa-star"></i></label>
          </div>
          <div class="rating-labels">
            <span>Excellent</span>
            <span>Very Good</span>
            <span>Good</span>
            <span>Fair</span>
            <span>Poor</span>
          </div>
        </div>

        
          <textarea name="notes"placeholder="Tell us about your experience with this service..."></textarea>
          <button type="submit" name="submitrate" class="submit-btn">Submit Review</button>
    
      </div>
    </div>
  </div>
  </form>
</body>
</html>