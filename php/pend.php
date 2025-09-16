<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db::connect();
$h = new \App\subscribe();
$h->custauth();
$h->logout();
// At the top of your file, after database connection
cancelUnacceptedRequests($db);



$user_id = $_SESSION['customerid'];

// Fetch ALL appointments with their statuses
$stmt = $db::$con->prepare("
    SELECT 
        app_id, 
        user_id, 
        app_date, 
        app_time,
        status,
        appointment.sid,
        service_name,
        service_type,
        price,
        app_location,
        storename
        
    FROM appointment 
    JOIN services ON appointment.sid = services.sid
    JOIN serviceprovider ON appointment.pid = serviceprovider.mem_id
    WHERE user_id = ?
    AND service_type='Road Side Assistance'
    ORDER BY 
        CASE 
            WHEN status = 'pendingr' THEN 0
            WHEN status = 'confirmed' THEN 1
             WHEN status = 'completed' THEN 2
            WHEN status = 'rejected' THEN 3
            WHEN status = 'cancelled' THEN 4
            ELSE 4
        END
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$completed_appointments = [];
$pending_appointments = [];
$confirmed_appointments = [];
$rejected_appointments = [];
$cancelled_appointments = [];
$total_price = 0;

while ($row = $result->fetch_assoc()) {
    // Calculate waiting time for pending appointments
    if ($row['status'] == 'pendingr') {
        $appointment_datetime = strtotime($row['app_date'] . ' ' . $row['app_time']);
        $current_datetime = time();
        $row['remaining_seconds'] = $appointment_datetime - $current_datetime;
        
        if ($row['remaining_seconds'] < 0) {
            $row['waiting_time'] = "Provider arrived";
            $row['remaining_seconds'] = 0;
        } else {
            $hours = floor($row['remaining_seconds'] / 3600);
            $minutes = floor(($row['remaining_seconds'] % 3600) / 60);
            $seconds = $row['remaining_seconds'] % 60;
            $row['waiting_time'] = "$hours hours $minutes minutes remaining";
        }
    }
    
    switch ($row['status']) {
        case 'confirmed':
            $confirmed_appointments[] = $row;
            $total_price += $row['price'];
            break;
        case 'pendingr':
            $pending_appointments[] = $row;
            break;
        case 'rejected':
            $rejected_appointments[] = $row;
            break;
        case 'cancelled':
            $cancelled_appointments[] = $row;
            break;
        case 'completed':
        $completed_appointments[] = $row;
        $total_price += $row['price'];
        break;
    }
}

// Store confirmed appointments data in session for checkout
if (!empty($confirmed_appointments)) {
    $_SESSION['checkout_appointments'] = $confirmed_appointments;
    $_SESSION['checkout_total'] = $total_price;
    $_SESSION['approved_appointments'] = array_column($confirmed_appointments, 'app_id');
}

function cancelUnacceptedRequests($db) {
    // Cancel pending appointments where current time is >5 minute past their stored time
    $stmt = $db::$con->prepare("
        UPDATE appointment
        SET status = 'cancelled'
        WHERE status = 'pendingr'
        AND confirmed_at IS NOT NULL
        AND NOW() > DATE_ADD(confirmed_at, INTERVAL 1 MINUTE)
    ");
    $stmt->execute();
    
    return $stmt->affected_rows; // Returns how many were cancelled
}






// Handle service removal/cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['remove_service'])) {
        $app_id_to_remove = (int)$_POST['remove_service'];
        
        // First check if this appointment belongs to the current user
        $check_stmt = $db::$con->prepare("SELECT status FROM appointment WHERE app_id = ? AND user_id = ?");
        $check_stmt->bind_param('ii', $app_id_to_remove, $user_id);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();
        
        if ($check_result->num_rows > 0) {
            $appointment = $check_result->fetch_assoc();
            
            // If appointment is pending or confirmed, mark as cancelled
            if (in_array($appointment['status'], ['pendingr', 'confirmed'])) {
                $stmt = $db::$con->prepare("UPDATE appointment SET status = 'cancelled' WHERE app_id = ?");
                $stmt->bind_param('i', $app_id_to_remove);
                $stmt->execute();
            } else {
                // For rejected or already cancelled, just delete
                $stmt = $db::$con->prepare("DELETE FROM appointment WHERE app_id = ?");
                $stmt->bind_param('i', $app_id_to_remove);
                $stmt->execute();
            }
        }
        
        // Remove from session if exists
        if (isset($_SESSION['approved_appointments'])) {
            if (($key = array_search($app_id_to_remove, $_SESSION['approved_appointments']))) {
                unset($_SESSION['approved_appointments'][$key]);
            }
        }
        
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
    
    // Handle cancel all confirmed appointments
    if (isset($_POST['cancel_all'])) {
        if (!empty($confirmed_appointments)) {
            $app_ids = implode(',', array_column($confirmed_appointments, 'app_id'));
            
            // Update appointments to cancelled status
            $stmt = $db::$con->prepare("UPDATE appointment SET status = 'cancelled' WHERE app_id IN ($app_ids)");
            $stmt->execute();
        }
        
        unset($_SESSION['approved_appointments']);
        unset($_SESSION['checkout_appointments']);
        unset($_SESSION['checkout_total']);
        header("Location: ".$_SERVER['PHP_SELF']);
        exit();
    }
    
    // Handle proceed to checkout/rating
    if (isset($_POST['proceed'])) {
        if (!empty($confirmed_appointments)) {
            header("Location: testing.php");
            exit();
        }
    }
    
    // Handle find new provider for pending appointments
    if (isset($_POST['find_new_provider'])) {
        // Cancel the pending appointment
        $app_id_to_cancel = (int)$_POST['find_new_provider'];
        $stmt = $db::$con->prepare("UPDATE appointment SET status = 'cancelled' WHERE app_id = ?");
        $stmt->bind_param('i', $app_id_to_cancel);
        $stmt->execute();
        
        // Redirect to book new service
        header("Location: roadresult.php");
        exit();
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Appointment Status | CΛR WORX</title>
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
      --info: #3498db;
      --info-dark: #2980b9;
      --warning: #f39c12;
      --warning-dark: #e67e22;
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
    }

    .status-message {
      font-size: 1.8rem;
      margin-bottom: 1rem;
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
    
    .btn-info {
      background-color: var(--info);
      color: white;
    }

    .btn-info:hover {
      background-color: var(--info-dark);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(52, 152, 219, 0.4);
    }
    
    .btn-warning {
      background-color: var(--warning);
      color: white;
    }

    .btn-warning:hover {
      background-color: var(--warning-dark);
      transform: translateY(-3px);
      box-shadow: 0 8px 20px rgba(243, 156, 18, 0.4);
    }

    .status-badge {
      display: inline-block;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      font-weight: 600;
      margin-top: 0.5rem;
    }

    .badge-pending {
      background-color: rgba(243, 156, 18, 0.2);
      color: var(--warning);
      border: 1px solid var(--warning);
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
    
    .badge-waiting {
      background-color: rgba(243, 156, 18, 0.2);
      color: var(--warning);
      border: 1px solid var(--warning);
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
      transition: all 0.3s ease;
    }
    
    .service-item.pending {
      border-left-color: var(--warning);
    }
    
    .service-item.rejected {
      border-left-color: var(--danger);
    }
    
    .service-item.cancelled {
      border-left-color: var(--light-gray);
    }

    .service-item:hover {
      background: rgba(20, 20, 20, 0.7);
    }

    .service-details {
      flex: 1;
    }

    .service-name {
      font-weight: 600;
      color: var(--gold);
      margin-bottom: 0.3rem;
    }
    
    .service-name.pending {
      color: var(--warning);
    }
    
    .service-name.rejected {
      color: var(--danger);
    }
    
    .service-name.cancelled {
      color: var(--light-gray);
    }

    .service-meta {
      display: flex;
      gap: 1.5rem;
      color: var(--light-gray);
      font-size: 0.9rem;
      flex-wrap: wrap;
    }

    .service-meta span {
      display: flex;
      align-items: center;
      gap: 0.3rem;
    }

    .service-price {
      font-weight: 600;
      color: white;
      min-width: 80px;
      text-align: right;
    }

    .remove-btn {
      background: rgba(231, 76, 60, 0.2);
      color: var(--danger);
      border: none;
      width: 32px;
      height: 32px;
      border-radius: 50%;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-left: 1rem;
    }

    .remove-btn:hover {
      background: var(--danger);
      color: white;
    }
    
    .cancel-btn {
      background: rgba(243, 156, 18, 0.2);
      color: var(--warning);
      border: none;
      padding: 0.5rem 1rem;
      border-radius: 20px;
      display: flex;
      align-items: center;
      justify-content: center;
      cursor: pointer;
      transition: all 0.3s ease;
      margin-left: 1rem;
      font-size: 0.8rem;
      font-weight: 600;
    }

    .cancel-btn:hover {
      background: var(--warning);
      color: white;
    }

    .total-price {
      font-size: 1.2rem;
      font-weight: 600;
      text-align: right;
      margin-top: 1rem;
      padding-top: 1rem;
      border-top: 1px solid rgba(212, 175, 55, 0.2);
    }

    .total-price span {
      color: var(--gold);
    }
    
    .car-details {
      width: 100%;
      background: rgba(10, 10, 10, 0.5);
      border-radius: 8px;
      padding: 1rem;
      margin-bottom: 1rem;
      border-left: 3px solid var(--info);
    }
    
    .car-details-title {
      font-weight: 600;
      color: var(--info);
      margin-bottom: 0.5rem;
      display: flex;
      align-items: center;
      gap: 0.5rem;
    }
    
    .car-details-content {
      display: flex;
      flex-wrap: wrap;
      gap: 1rem;
    }
    
    .car-detail {
      display: flex;
      align-items: center;
      gap: 0.3rem;
      font-size: 0.9rem;
    }
    
    .car-detail-label {
      color: var(--light-gray);
    }
    
    .car-detail-value {
      color: white;
      font-weight: 500;
    }
    
    .waiting-time {
      color: var(--gold);
      font-weight: 600;
      margin-top: 0.5rem;
    }
    
    .pending-time {
      color: var(--warning);
      font-weight: 600;
      margin-top: 0.5rem;
    }

    .status-updates {
      width: 100%;
      margin-top: 1.5rem;
      padding: 1rem;
      background: rgba(10, 10, 10, 0.3);
      border-radius: 8px;
      border-left: 3px solid var(--gold);
    }

    .update-item {
      margin-bottom: 0.5rem;
      padding-bottom: 0.5rem;
      border-bottom: 1px dashed rgba(212, 175, 55, 0.2);
    }

    .update-item:last-child {
      border-bottom: none;
      margin-bottom: 0;
      padding-bottom: 0;
    }

    .update-time {
      font-size: 0.8rem;
      color: var(--light-gray);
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

      .remove-btn, .cancel-btn {
        margin-left: 0;
        margin-top: 0.5rem;
        align-self: flex-end;
      }
    }
    </style>
</head>
<body>
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
    <form method="post">
        <div class="dashboard-header">
            <h1>Appointment Status</h1>
        </div>
        
        <!-- Pending Appointments Section (Uber-style waiting) -->
        <?php if (!empty($pending_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-hourglass-half status-icon" style="color: var(--warning);"></i>
                    <h2 class="status-message">Waiting for Provider Response</h2>
                    <span class="status-badge badge-waiting">Pending</span>
                    
                    <p class="status-details">
                        Your appointment request has been sent to the provider. 
                        Please wait for confirmation. If no response within 5 minutes, 
                        you can select another provider.
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($pending_appointments as $appointment): ?>
                            <div class="service-item pending" data-remaining-seconds="<?= $appointment['remaining_seconds'] ?>" data-app-id="<?= $appointment['app_id'] ?>">
                                <div class="service-details">
                                    <div class="service-name pending"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="fas fa-store"></i> <?= htmlspecialchars($appointment['storename']) ?></span>
                                        <span><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($appointment['app_date']) ?></span>
                                        <span><i class="far fa-clock"></i> <?= htmlspecialchars($appointment['app_time']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                        <span class="pending-time"><?= $appointment['waiting_time'] ?></span>
                                    </div>
                                </div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="cancel-btn" title="Cancel Appointment">
                                    <i class="fas fa-times"></i> Cancel
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="status-updates">
                        <h3 style="color: var(--gold); margin-bottom: 1rem; font-size: 1.1rem;">
                            <i class="fas fa-bell"></i> What to Expect Next
                        </h3>
                        <div class="update-item">
                            <p>The service provider is reviewing your request</p>
                            <p class="update-time">Typically within a few minutes</p>
                        </div>
                        <div class="update-item">
                            <p>You'll be notified immediately when your appointment is confirmed or rejected</p>
                        </div>
                        <div class="update-item">
                            <p>If no response is received within 5 minutes, you can request a different provider</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Confirmed Appointments Section -->
        <?php if (!empty($confirmed_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-check-circle status-icon" style="color: var(--success);"></i>
                    <h2 class="status-message">Appointments Approved!</h2>
                    <span class="status-badge badge-approved">Approved</span>
                    
                    <p class="status-details">
                        Your request was approved by the service provider. 
                        The provider is on their way to you.
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($confirmed_appointments as $appointment): ?>
                            
                                <div class="service-details">
                                    <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <h4>Arrival Time <span> <?= htmlspecialchars($appointment['app_time']) ?></span></h4>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($appointment['app_date']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                        <span><i class="fas fa-store"></i> <?= htmlspecialchars($appointment['storename']) ?></span>
                                        <span class="waiting-time"><?= $appointment['waiting_time'] ?? 'Provider is on the way' ?></span>
                                    </div>
                                </div>
                                <div class="service-price">$<?= number_format($appointment['price'], 2) ?></div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Remove Service">
                                    <i class="fas fa-minus"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="total-price">
                            Total: <span>$<?= number_format($total_price, 2) ?></span>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-danger" type="submit" name="cancel_all">
                            <i class="fas fa-times"></i> Cancel All
                        </button>
          
                        <button class="btn btn-info" type="button" onclick="window.location.href='tel:+1234567890'">
                            <i class="fas fa-phone"></i> Call Provider
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Rejected Appointments Section -->
        <?php if (!empty($rejected_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-times-circle status-icon" style="color: var(--danger);"></i>
                    <h2 class="status-message">Appointment<?= count($rejected_appointments) > 1 ? 's' : '' ?> Rejected</h2>
                    <span class="status-badge badge-rejected">Rejected</span>
                    
                    <div class="service-list">
                        <?php foreach ($rejected_appointments as $rejected): ?>
                            <div class="service-item rejected">
                                <div class="service-details">
                                    <div class="service-name rejected"><?= htmlspecialchars($rejected['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="fas fa-store"></i> <?= htmlspecialchars($rejected['storename']) ?></span>
                                        <span><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($rejected['app_date']) ?></span>
                                        <span><i class="far fa-clock"></i> <?= htmlspecialchars($rejected['app_time']) ?></span>
                                        <span style="color: var(--danger);"><i class="fas fa-ban"></i> Rejected</span>
                                       
                                    </div>
                                </div>
                                <a href="roadside.php" class="btn btn-gold" style="padding: 0.5rem 1rem; font-size: 0.8rem;">
                                    <i class="fas fa-search"></i> New Provider
                                </a>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <p class="status-details" style="margin-top: 1.5rem;">
                        The provider has rejected your appointment request. You can choose another provider for your service.
                    </p>
                    
                    <div class="action-buttons">
                        <a href="roadside.php" class="btn btn-gold">
                            <i class="fas fa-plus-circle"></i> Book Alternative Service
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <!-- Completed Appointments Section -->
<?php if (!empty($completed_appointments)): ?>
    <div class="profile-container">
        <div class="appointment-status">
            <i class="fas fa-check-double status-icon" style="color: var(--success);"></i>
            <h2 class="status-message">Completed Services</h2>
            <span class="status-badge badge-approved">Completed</span>
            
            <p class="status-details">
                These services have been successfully completed. Please rate your experience.
            </p>
            
            <div class="service-list">
                <?php foreach ($completed_appointments as $appointment): ?>
                    <div class="service-item">
                        <div class="service-details">
                            <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                            <div class="service-meta">
                                <span><i class="far fa-calendar-alt"></i> <?= htmlspecialchars($appointment['app_date']) ?></span>
                                <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                <span><i class="fas fa-store"></i> <?= htmlspecialchars($appointment['storename']) ?></span>
                                <span><i class="fas fa-check-circle"></i> Completed</span>
                            </div>
                        </div>
                        <a href="testing.php?app_id=<?= $appointment['app_id'] ?>" class="btn btn-gold" style="padding: 0.5rem 1rem;">
                            <i class="fas fa-star"></i> Rate Service
                        </a>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
<?php endif; ?>





























        
        <!-- Cancelled Appointments Section -->
        <?php if (!empty($cancelled_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-ban status-icon" style="color: var(--light-gray);"></i>
                    <h2 class="status-message">Cancelled Appointments</h2>
                    <span class="status-badge badge-rejected">Cancelled</span>
                    
                    <p class="status-details">
                        These appointments were cancelled. You can book new services if needed.
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($cancelled_appointments as $appointment): ?>
                            <div class="service-item cancelled">
                                <div class="service-details">
                                    <div class="service-name cancelled"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> Was scheduled for: <?= htmlspecialchars($appointment['app_date']) ?> at <?= htmlspecialchars($appointment['app_time']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                        <span><i class="fas fa-store"></i> <?= htmlspecialchars($appointment['storename']) ?></span>
                                    </div>
                                </div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Remove from List">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="roadside.php" class="btn btn-gold">
                            <i class="fas fa-plus-circle"></i> Book New Service
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Show message if no appointments at all -->
        <?php if (empty($pending_appointments) && empty($confirmed_appointments) && empty($rejected_appointments) && empty($cancelled_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-calendar-times status-icon" style="color: var(--gold);"></i>
                    <h2 class="status-message">No Active Appointments</h2>
                    <p class="status-details">
                        You don't have any pending or active appointments at this time.
                        You can book a new service to get started.
                    </p>
                    <div class="action-buttons">
                        <a href="roadside.php" class="btn btn-gold">
                            <i class="fas fa-plus"></i> Book New Service
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </form>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        // Get all appointment elements that need countdowns
        const appointmentElements = document.querySelectorAll('.service-item[data-remaining-seconds]');
        
        appointmentElements.forEach(element => {
            const remainingSeconds = parseInt(element.getAttribute('data-remaining-seconds'));
            const timeDisplay = element.querySelector('.pending-time') || element.querySelector('.waiting-time');
            
            if (remainingSeconds > 0) {
                startCountdown(timeDisplay, remainingSeconds, element);
            }
        });
        
        function startCountdown(displayElement, totalSeconds, parentElement) {
            let secondsLeft = totalSeconds;
            
            // Update immediately
            updateDisplay();
            
            // Update every second
            const timer = setInterval(() => {
                secondsLeft--;
                
                if (secondsLeft <= 0) {
                    clearInterval(timer);
                    if (parentElement.classList.contains('pending')) {
                        // Show expired message
                        displayElement.innerHTML = '<i class="fas fa-clock"></i> Time expired, finding new provider...';
                        
                        // Create a form to submit when time expires
                        const form = document.createElement('form');
                        form.method = 'post';
                        form.style.display = 'none';
                        
                        const input = document.createElement('input');
                        input.type = 'hidden';
                        input.name = 'find_new_provider';
                        input.value = parentElement.dataset.appId || '';
                        
                        form.appendChild(input);
                        document.body.appendChild(form);
                        
                        // Submit form after 3 seconds
                        setTimeout(() => {
                            form.submit();
                        }, 3000);
                    } else {
                        displayElement.innerHTML = '<i class="fas fa-check-circle"></i> Provider arrived';
                    }
                    return;
                }
                
                updateDisplay();
            }, 1000);
            
            function updateDisplay() {
                const hours = Math.floor(secondsLeft / 3600);
                const minutes = Math.floor((secondsLeft % 3600) / 60);
                const seconds = secondsLeft % 60;
                
                if (hours > 0) {
                    displayElement.innerHTML = `<i class="fas fa-hourglass-half"></i> ${hours}h ${minutes}m ${seconds}s remaining`;
                } else {
                    displayElement.innerHTML = `<i class="fas fa-hourglass-half"></i> ${minutes}m ${seconds}s remaining`;
                }
            }
        }
    });
    </script>
</body>
</html>