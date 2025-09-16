<?php
require "../vendor/autoload.php";


$y = new \App\database();
$y->connect();
$y->check();

$provider_id =  $_GET['provider_id'] ?? null;
$service_id =  $_GET['sid'] ?? null;
if ($provider_id){
$provider_query = "SELECT * FROM serviceprovider WHERE mem_id = $provider_id";
    $provider_result = \App\database::$con->query($provider_query);
    $provider = $provider_result->fetch_assoc();

    // Get service details
    $service_query = "SELECT * FROM services WHERE sid = $service_id AND provider_id = $provider_id";
    $service_result = \App\database::$con->query($service_query);
    $service = $service_result->fetch_assoc();



    // Calculate estimated arrival time (provider's average response time + travel time)
    $average_response_time = 30; // minutes (default)
    $travel_time = 15; // minutes (default)

    if (!empty($provider['average_response_time'])) {
        $average_response_time = $provider['average_response_time'];
    }

    $total_minutes = $average_response_time + $travel_time;
    $current_time = time();
    $appointment_time = $current_time + ($total_minutes * 60);

    // Format dates
    $current_date = date('Y-m-d H:i:s', $current_time);
    $appointment_date = date('Y-m-d H:i:s', $appointment_time);
    $day_name = date('l', $appointment_time);

    // Get user's location from session
    $user_location = isset($_SESSION['roadurl']) ? $_SESSION['roadurl'] : 'Location not specified';
    $city = isset($_SESSION['roadcity']) ? $_SESSION['roadcity'] : '';
    $location_details = isset($_SESSION['roadlocdetails']) ? $_SESSION['roadlocdetails'] : '';

    // Get vehicle info from session
    $car_color = isset($_SESSION['car_color']) ? $_SESSION['car_color'] : '';
    $plate_number = isset($_SESSION['plate_number']) ? $_SESSION['plate_number'] : '';

    // Store the booking in the database
    $user_id = $_SESSION['customerid'];
    $status = 'pending';

     $insert = $y::$con->prepare(
            "INSERT INTO appointment VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?)"
        );
    $insert->bind_param('sssiiiss', $day_name, $appointment_time, $appointment_date, $provider_id, $service_id, $user_id, $status, $location_details);

    $insert_result = $insert->execute();
    $appointment_id = \App\database::$con->insert_id;

    // Save to pending results if booking was successful
    if ($insert_result) {
        $_SESSION['pendingresults'][] = array(
            'appointment_id' => $appointment_id,
            'service_id' => $service_id,
            'provider_id' => $provider_id,
            'service_name' => $service['service_name'],
            'price' => $service['price'],
            'appointment_date' => $appointment_date,
            'day_name' => $day_name,
            'total_minutes' => $total_minutes,
            'provider_name' => $provider['storename'],
            'provider_phone' => $provider['centerphone'],
            'car_color' => $car_color,
            'plate_number' => $plate_number,
            'location' => $user_location,
            'city' => $city,
            'location_details' => $location_details
        );
    }}


// Clear the cart after processing
unset($_SESSION['selected_services']);

// Clear other session data if booking was successful
if (!empty($_SESSION['pendingresults'])) {
    unset($_SESSION['roadservice']);
    unset($_SESSION['roadadd']);
    unset($_SESSION['roadurl']);
    unset($_SESSION['roadcity']);
    unset($_SESSION['roadlocdetails']);
    unset($_SESSION['car_color']);
    unset($_SESSION['plate_number']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Roadside Assistance Pending | Car Worx</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@400;600;700&family=Playfair+Display:wght@700&display=swap" rel="stylesheet">
    <style>
    :root {
      --gold: #d4af37;
      --dark-gold: #a78b2f;
      --black: #0a0a0a;
      --darker: #070707;
      --light-gray: #9e9898;
      --card-bg: linear-gradient(145deg, #121212, #0d0d0d);
      --danger: #e74c3c;
      --danger-dark: #c0392b;
      --success: #2ecc71;
      --success-dark: #27ae60;
    }

    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Raleway', sans-serif;
      background-color: var(--darker);
      color: white;
      min-height: 100vh;
      display: flex;
      flex-direction: column;
      align-items: center;
      padding-top: 45px;
    }

    .dashboard-header {
      text-align: center;
      margin: 2rem 0;
      position: relative;
      width: 90%;
      max-width: 800px;
    }

    .dashboard-header h1 {
      font-family: 'Playfair Display', serif;
      font-size: 2.8rem;
      color: var(--gold);
      margin: 0;
    }

    .profile-container {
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

    .section-title {
      color: var(--gold);
      margin: 1.5rem 0 1rem;
      font-size: 1.4rem;
      font-weight: 600;
      display: flex;
      align-items: center;
      gap: 0.8rem;
    }

    .section-title i {
      font-size: 1.2rem;
    }

    .appointment-status {
      display: flex;
      flex-direction: column;
      align-items: center;
      padding: 2rem;
      text-align: center;
    }

    .status-icon {
      font-size: 4rem;
      margin-bottom: 1.5rem;
      color: var(--gold);
    }

    .status-message {
      font-size: 1.8rem;
      margin-bottom: 1rem;
      color: var(--gold);
      font-weight: 600;
    }

    .status-details {
      color: var(--light-gray);
      margin-bottom: 2rem;
      line-height: 1.6;
      max-width: 600px;
    }

    .appointment-info {
      width: 100%;
      margin: 2rem 0;
      border-top: 1px solid rgba(212, 175, 55, 0.2);
      border-bottom: 1px solid rgba(212, 175, 55, 0.2);
      padding: 1.5rem 0;
    }

    .info-row {
      display: flex;
      justify-content: space-between;
      margin-bottom: 1rem;
    }

    .info-row:last-child {
      margin-bottom: 0;
    }

    .info-label {
      color: var(--gold);
      font-weight: 600;
    }

    .info-value {
      color: white;
    }

    .action-buttons {
      display: flex;
      justify-content: center;
      gap: 1.5rem;
      margin-top: 2rem;
      width: 100%;
    }

    .btn {
      padding: 0.8rem 1.8rem;
      border-radius: 8px;
      cursor: pointer;
      font-family: 'Raleway', sans-serif;
      font-size: 0.95rem;
      font-weight: 600;
      transition: all 0.3s ease;
      text-transform: uppercase;
      letter-spacing: 1px;
      display: flex;
      align-items: center;
      gap: 0.5rem;
      border: none;
      min-width: 200px;
      justify-content: center;
      text-decoration: none;
    }

    .btn-gold {
      background-color: var(--gold);
      color: var(--black);
    }

    .btn-gold:hover {
      background-color: var(--dark-gold);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(212, 175, 55, 0.4);
    }

    .btn-danger {
      background-color: var(--danger);
      color: white;
    }

    .btn-danger:hover {
      background-color: var(--danger-dark);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(231, 76, 60, 0.4);
    }

    .btn-success {
      background-color: var(--success);
      color: white;
    }

    .btn-success:hover {
      background-color: var(--success-dark);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(46, 204, 113, 0.4);
    }

    .status-badge {
      display: inline-block;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 600;
      margin-top: 0.5rem;
    }

    .badge-pending {
      background-color: rgba(212, 175, 55, 0.2);
      color: var(--gold);
      border: 1px solid var(--gold);
    }

    .badge-approved {
      background-color: rgba(46, 204, 113, 0.2);
      color: var(--success);
      border: 1px solid var(--success);
    }

    .badge-rejected {
      background-color: rgba(231, 76, 60, 0.2);
      color: var(--danger);
      border: 1px solid var(--danger);
    }

    /* Service list styles */
    .service-list {
      width: 100%;
      margin: 1.5rem 0;
    }

    .service-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 1rem;
      background: rgba(10, 10, 10, 0.5);
      border-radius: 8px;
      margin-bottom: 0.8rem;
      border-left: 3px solid var(--gold);
    }

    .service-details {
      flex: 1;
    }

    .service-name {
      font-weight: 600;
      color: var(--gold);
      margin-bottom: 0.3rem;
    }

    .service-meta {
      display: flex;
      gap: 1.5rem;
      color: var(--light-gray);
      font-size: 0.9rem;
    }

    .service-price {
      font-weight: 600;
      color: white;
    }

    /* Map container */
    .map-container {
      height: 250px;
      background-color: #2a2a2a;
      border-radius: 8px;
      margin-top: 1rem;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--light-gray);
      position: relative;
      overflow: hidden;
    }

    .map-container i {
      font-size: 2rem;
      margin-bottom: 0.5rem;
    }

    .map-placeholder {
      text-align: center;
      padding: 1rem;
    }

    /* Provider info */
    .provider-info {
      display: flex;
      align-items: center;
      margin-top: 1.5rem;
      padding-top: 1.5rem;
      border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .provider-avatar {
      width: 60px;
      height: 60px;
      border-radius: 50%;
      background-color: #333;
      margin-right: 15px;
      display: flex;
      align-items: center;
      justify-content: center;
      color: var(--gold);
      font-size: 24px;
    }

    .provider-name {
      font-weight: 600;
      margin-bottom: 5px;
    }

    .provider-rating {
      color: var(--gold);
    }

    /* Estimated time */
    .estimated-time {
      font-size: 1.2rem;
      color: var(--gold);
      font-weight: 600;
      margin: 1.5rem 0;
      text-align: center;
      padding: 0.8rem;
      background: rgba(212, 175, 55, 0.1);
      border-radius: 8px;
      border: 1px dashed var(--gold);
    }

    @media (max-width: 768px) {
      .dashboard-header h1 {
        font-size: 2.2rem;
      }
      
      .profile-container {
        padding: 1.5rem;
      }
      
      .action-buttons {
        flex-direction: column;
      }
      
      .btn {
        width: 100%;
      }

      .service-meta {
        flex-direction: column;
        gap: 0.3rem;
      }
    }

    @media (max-width: 480px) {
      .dashboard-header h1 {
        font-size: 1.8rem;
      }
      
      .status-message {
        font-size: 1.4rem;
      }
      
      .info-row {
        flex-direction: column;
        gap: 0.3rem;
      }

      .service-item {
        flex-direction: column;
        align-items: flex-start;
      }
    }
    </style>
</head>
<body>
    <div id="navbar"></div>

    <div class="dashboard-header">
        <h1><i class="fas fa-road"></i> Roadside Assistance</h1>
    </div>
    
    <div class="profile-container">
        <div class="appointment-status">
            <i class="fas fa-clock status-icon"></i>
            <h2 class="status-message">Service Requests Submitted</h2>
            <span class="status-badge badge-pending">Pending Confirmation</span>
            
            <p class="status-details">
                Your roadside assistance requests have been received and are waiting for provider confirmation.
                Here are the details of your requests:
            </p>
            
            <div class="service-list">
              
                <div class="service-item">
                    <div class="service-details">
                        <div class="service-name"><?= htmlspecialchars($pending['service_name']) ?></div>
                        <div class="service-meta">
                            <span><i class="fas fa-car"></i> <?= htmlspecialchars($pending['car_color']) ?> (<?= htmlspecialchars($pending['plate_number']) ?>)</span>
                            <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($pending['city']) ?></span>
                            <span><i class="fas fa-money-bill-wave"></i> <?= htmlspecialchars($pending['price']) ?> EGP</span>
                        </div>
                        
                        <div class="map-container">
                            <div class="map-placeholder">
                                <i class="fas fa-map-marked-alt"></i>
                                <p><?= htmlspecialchars($pending['location']) ?></p>
                                <small><?= htmlspecialchars($pending['location_details']) ?></small>
                            </div>
                        </div>
                        
                        <div class="estimated-time">
                            <i class="fas fa-hourglass-half"></i> Estimated arrival time: <?= $pending['total_minutes'] ?> minutes<br>
                            <small>(by <?= date('h:i A', strtotime($pending['appointment_date'])) ?> on <?= $pending['day_name'] ?>)</small>
                        </div>
                        
                        <div class="provider-info">
                            <div class="provider-avatar">
                                <i class="fas fa-user"></i>
                            </div>
                            <div>
                                <div class="provider-name"><?= htmlspecialchars($pending['provider_name']) ?></div>
                                <div class="provider-rating">
                                    <i class="fas fa-star"></i> 
                                    
                                </div>
                                <div><i class="fas fa-phone"></i> <?= htmlspecialchars($pending['provider_phone']) ?></div>
                            </div>
                        </div>
                        
                        <div class="action-buttons">
                            <a href="tel:<?= htmlspecialchars($pending['provider_phone']) ?>" class="btn btn-gold">
                                <i class="fas fa-phone"></i> Call Provider
                            </a>
                            <a href="#" class="btn btn-success track-btn" data-appointment-id="<?= $pending['appointment_id'] ?>">
                                <i class="fas fa-map-marked-alt"></i> Track Service
                            </a>
                        </div>
                    </div>
                </div>
              
            </div>
        </div>
    </div>

    <script>
    // Real-time status checking for all appointments
    setInterval(function() {
        <?php foreach ($_SESSION['pendingresults'] as $pending): ?>
        fetch('check_status.php?appointment_id=<?= $pending['appointment_id'] ?>')
            .then(response => response.json())
            .then(data => {
                if (data.status === 'accepted') {
                    // Find the corresponding service item and update it
                    const serviceItem = document.querySelector(`.track-btn[data-appointment-id="<?= $pending['appointment_id'] ?>"]`).closest('.service-item');
                    
                    if (serviceItem) {
                        const statusIcon = serviceItem.querySelector('.status-icon');
                        const statusMessage = serviceItem.querySelector('.status-message');
                        const statusBadge = serviceItem.querySelector('.status-badge');
                        const estimatedTime = serviceItem.querySelector('.estimated-time');
                        
                        if (statusIcon) {
                            statusIcon.className = 'fas fa-check-circle status-icon';
                            statusIcon.style.color = 'var(--success)';
                        }
                        
                        if (statusMessage) {
                            statusMessage.textContent = 'Provider On The Way';
                        }
                        
                        if (statusBadge) {
                            statusBadge.className = 'status-badge badge-approved';
                            statusBadge.textContent = 'Approved';
                        }
                        
                        if (estimatedTime) {
                            estimatedTime.innerHTML = `
                                <i class="fas fa-car-side"></i> Provider is on the way<br>
                                <small>Updated ETA: ${data.estimated_time} minutes</small>
                            `;
                        }
                    }
                }
                if (data.status === 'completed') {
                    window.location.href = 'completed.php?id=<?= $pending['appointment_id'] ?>';
                }
            });
        <?php endforeach; ?>
    }, 30000);

    // Track button functionality for all services
    document.querySelectorAll('.track-btn').forEach(btn => {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            const appointmentId = this.getAttribute('data-appointment-id');
            alert(`Tracking will be available for service #${appointmentId} once the provider starts their trip to your location.`);
        });
    });
    </script>
</body>
</html>