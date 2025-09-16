<?php
require "../vendor/autoload.php";
$y = new \App\database();
$y->connect();
$y->check();
$h = new \App\subscribe();
$h->custauth();
$h->logout();
if (isset($_SESSION['customerid'])) {
    $stmtt = "SELECT * FROM customer WHERE mem_id = ?";
    $stmt = $y::$con->prepare($stmtt);
    $stmt->bind_param("i", $_SESSION['customerid']);
    $stmt->execute();
    $result = $stmt->get_result();
    $userVehicle = $result->fetch_assoc();
    $stmt->close();
    $_SESSION['roadbrand']=$userVehicle['car_brand'];
    $_SESSION['roadmodel']=$userVehicle['car_model'];
     $_SESSION['roadyear']=$userVehicle['car_year'];
    $_SESSION['color']=$userVehicle['color'];
     $_SESSION['plate']=$userVehicle['plate'];
  

}


if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['request'])) {
    $services = $_POST['service'] ?? [];
    $add = $_POST['additional'] ?? '';
    $url = $_POST['url'] ?? '';
    $city = $_POST['city'] ?? '';
    $locdetails = $_POST['location_details'] ?? '';
   
    
    // Validate inputs
    if (!empty($services) && !empty($url)  && !empty($locdetails)) {
        // Store in session
        $_SESSION['roadservice'] = implode(',', $services);
        $_SESSION['roadadd'] = $add;
        $_SESSION['roadurl'] = $url;
        $_SESSION['roadcity'] = $city;
        $_SESSION['roadlocdetails'] = $locdetails;
       
        
        // Redirect with selected services as parameters
        $serviceParams = implode('&service[]=', $services);
        header('location:roadresult.php?servicetype=roadside&service[]=' . $serviceParams);
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Roadside Assistance | Car Worx</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/roadside.css">
  <style>
    .city-select {
        background-color: #000;
        color: #c5a42e;
        border: 1px solid #c5a42e;
        padding: 8px;
        border-radius: 4px;
        width: 100%;
    }
    .city-select option {
        background-color: #000;
        color:#c5a42e;
        padding: 5px;
    }
    .city-select:focus {
        outline: none;
        border-color: #c5a42e;
        box-shadow: 0 0 5px rgba(255, 255, 0, 0.5);
    }
    .car-info {
        display: flex;
        gap: 15px;
        margin-bottom: 20px;
    }
    .car-info .form-group {
        flex: 1;
    }
    
    /* User Vehicle Info Box Styling */
    .user-vehicle-box {
        background-color: #1a1a1a;
        border: 1px solid #c5a42e;
        border-radius: 8px;
        padding: 20px;
        margin-bottom: 25px;
        color: white;
    }
    
    .user-vehicle-box h3 {
        color: #c5a42e;
        margin-top: 0;
        margin-bottom: 15px;
        font-size: 1.2rem;
        border-bottom: 1px solid #333;
        padding-bottom: 10px;
    }
    
    .vehicle-details {
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
        gap: 15px;
    }
    
    .vehicle-detail {
        display: flex;
        flex-direction: column;
    }
    
    .vehicle-detail-label {
        font-size: 0.9rem;
        color: #aaa;
        margin-bottom: 5px;
    }
    
    .vehicle-detail-value {
        font-size: 1rem;
        font-weight: 500;
    }
    
    @media (max-width: 768px) {
        .vehicle-details {
            grid-template-columns: 1fr;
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
      <h1><i class="fas fa-road"></i> Roadside Assistance</h1>
      <p>Get immediate help when you need it most. Our team is available 24/7.</p>
    </div>
     <div class="booking-container">
      <div class="emergency-banner">
        <i class="fas fa-exclamation-triangle"></i>
        <div class="emergency-text">
          <strong>Emergency?</strong> Call our hotline immediately: <strong>1-800-CAR-WORX</strong>
        </div>
      </div>
    
    <?php if (isset($userVehicle) && !empty($userVehicle)): ?>
    <div class="user-vehicle-box">
        <h3><i class="fas fa-car"></i> Your Vehicle Information</h3>
        <div class="vehicle-details">
            <div class="vehicle-detail">
                <span class="vehicle-detail-label">Brand</span>
                <span class="vehicle-detail-value"><?= htmlspecialchars($userVehicle['car_brand'] ?? 'Not specified') ?></span>
            </div>
            <div class="vehicle-detail">
                <span class="vehicle-detail-label">Model</span>
                <span class="vehicle-detail-value"><?= htmlspecialchars($userVehicle['car_model'] ?? 'Not specified') ?></span>
            </div>
            <div class="vehicle-detail">
                <span class="vehicle-detail-label">Year</span>
                <span class="vehicle-detail-value"><?= htmlspecialchars($userVehicle['car_year'] ?? 'Not specified') ?></span>
            </div>
            <div class="vehicle-detail">
                <span class="vehicle-detail-label">Color</span>
                <span class="vehicle-detail-value"><?= htmlspecialchars($userVehicle['color'] ?? 'Not specified') ?></span>
            </div>
            <div class="vehicle-detail">
                <span class="vehicle-detail-label">License Plate</span>
                <span class="vehicle-detail-value"><?= htmlspecialchars($userVehicle['plate'] ?? 'Not specified') ?></span>
            </div>
        </div>
    </div>
    <?php endif; ?>
    
   
      
      <div class="booking-card">
        <form id="assistanceForm" method="post">
          <div class="form-group">
            <label>Vehicle Information</label>
          </div>

          <div class="form-group">
            <label>Services Needed (Select one or more)</label>
            <div class="service-options">
              <label class="service-option">
                <input type="checkbox" name="service[]" value="tire">
                <span class="checkmark"></span>
                <span class="service-name">Flat Tire</span>
              </label>
              
              <label class="service-option">
                <input type="checkbox" name="service[]" value="jump">
                <span class="checkmark"></span>
                <span class="service-name">Jump Start</span>
              </label>
              
           
              
              <label class="service-option">
                <input type="checkbox" name="service[]" value="lock">
                <span class="checkmark"></span>
                <span class="service-name">Lockout Service</span>
              </label>
              
              <label class="service-option">
                <input type="checkbox" name="service[]" value="tow">
                <span class="checkmark"></span>
                <span class="service-name">Towing</span>
              </label>
            </div>
          </div>
          
          <div class="form-group">
            <label for="issue">Additional Notes</label>
            <textarea id="issue" class="form-control" name="additional" rows="3" 
            placeholder="if you have another car please provide its details here"></textarea>
          </div>

          <div class="form-group">
            <label>Your Location</label>
            <div class="location-section">
              <input type="text" id="location" class="form-control" name="url" placeholder="Address or nearest intersection" required>
              <div class="location-status">
                <span class="status-icon status-inactive" id="locationStatusIcon">!</span>
                <span id="locationStatusText">Location not yet detected</span>
              </div>
              <button type="button" class="btn btn-secondary" id="getLocationBtn">
                <i class="fas fa-location-crosshairs"></i> Detect My Location
              </button>
            </div>
          </div>
          
         

          <div class="form-group">
            <label for="location-details">Specific Location Details</label>
            <textarea id="location-details" name="location_details" class="form-control" rows="3" placeholder="E.g.: Near City Stars Mall, behind Gas Station" required></textarea>
          </div>
          
          <button type="submit" class="btn" name="request">
            <i class="fas fa-paper-plane"></i> Request Assistance
          </button>
        </form>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      document.getElementById('getLocationBtn').addEventListener('click', function() {
        const statusIcon = document.getElementById('locationStatusIcon');
        const statusText = document.getElementById('locationStatusText');
        const locationInput = document.getElementById('location');
        
        statusIcon.className = 'status-icon status-inactive';
        statusIcon.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';
        statusText.textContent = 'Detecting your location...';
        
        if (navigator.geolocation) {
          navigator.geolocation.getCurrentPosition(
            function(position) {
              const lat = position.coords.latitude;
              const lng = position.coords.longitude;
            
              statusIcon.className = 'status-icon status-active';
              statusIcon.innerHTML = '✓';
              statusText.textContent = 'Location detected successfully';
              locationInput.value = `Lat: ${lat.toFixed(4)}, Lng: ${lng.toFixed(4)}`;
            },
            function(error) {
              statusIcon.className = 'status-icon status-inactive';
              statusIcon.innerHTML = '!';
              statusText.textContent = 'Error detecting location: ' + error.message;
            }
          );
        } else {
          statusIcon.className = 'status-icon status-inactive';
          statusIcon.innerHTML = '!';
          statusText.textContent = 'Geolocation is not supported by your browser';
        }
      });
    });
  </script>
</body>
</html>