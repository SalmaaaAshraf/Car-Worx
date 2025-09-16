<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db::connect();
date_default_timezone_set('Africa/Cairo');// Example: 'America/New_York'

// Check if customer is logged in
if (!isset($_SESSION['customerid'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['customerid'];

// First, check and update any appointments that need automatic cancellation
$current_time = date('Y-m-d H:i:s');
$twenty_four_hours_ago = date('Y-m-d H:i:s', strtotime('-48 hours'));

// Cancel pending appointments older than 24 hours
$stmt = $db::$con->prepare("
    UPDATE appointment 
    SET status = 'cancelled',
       
        updated_at = ?
    WHERE user_id = ? 
    AND status = 'pending' 
    AND updated_at <= ?
");
$stmt->bind_param('sis', $current_time, $user_id, $twenty_four_hours_ago);
$stmt->execute();

// Cancel confirmed appointments older than 24 hours without payment
$stmt = $db::$con->prepare("
    UPDATE appointment 
    SET status = 'cancelled', 
        
        updated_at = ?
    WHERE user_id = ? 
    AND status = 'confirmed' 
    AND updated_at <= ?
    AND app_id NOT IN (
        SELECT appo_id FROM appo_pay WHERE appo_id IS NOT NULL
    )
");
$stmt->bind_param('sis', $current_time, $user_id, $twenty_four_hours_ago);
$stmt->execute();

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
        updated_at,
        (SELECT COUNT(*) FROM appo_pay WHERE appo_pay.appo_id = appointment.app_id) as payment_count
    FROM appointment 
    JOIN services ON appointment.sid = services.sid
    WHERE user_id = ?
    ORDER BY 
        CASE 
            WHEN status = 'pending' THEN 0
            WHEN status = 'confirmed' THEN 1
            WHEN status = 'rejected' THEN 2
            WHEN status = 'cancelled' THEN 3
            WHEN status = 'completed' THEN 4
            ELSE 5
        END
");
$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

$pending_appointments = [];
$confirmed_appointments = [];
$rejected_appointments = [];
$cancelled_appointments = [];
$completed_appointments = [];
$total_price = 0;

while ($row = $result->fetch_assoc()) {
    switch ($row['status']) {
        case 'confirmed':
            $confirmed_appointments[] = $row;
            $total_price += $row['price'];
            break;
        case 'pending':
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
            break;
    }
}

// Store confirmed appointments data in session for checkout
if (!empty($confirmed_appointments)) {
    $_SESSION['checkout_appointments'] = $confirmed_appointments;
    $_SESSION['checkout_total'] = $total_price;
    $_SESSION['approved_appointments'] = array_column($confirmed_appointments, 'app_id');
}

// Handle service removal/cancellation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['remove_service'])) {
    $app_id_to_remove = (int)$_POST['remove_service'];
    
    // First check if this appointment belongs to the current user
    $check_stmt = $db::$con->prepare("SELECT status FROM appointment WHERE app_id = ? AND user_id = ?");
    $check_stmt->bind_param('ii', $app_id_to_remove, $user_id);
    $check_stmt->execute();
    $check_result = $check_stmt->get_result();
    
    if ($check_result->num_rows > 0) {
        $appointment = $check_result->fetch_assoc();
        
        // If appointment is pending or confirmed, mark as cancelled
        if (in_array($appointment['status'], ['pending', 'confirmed'])) {
            $stmt = $db::$con->prepare("
                UPDATE appointment 
                SET status = 'cancelled', 
                 
                    updated_at = ?
                WHERE app_id = ?
            ");
            $current_time = date('Y-m-d H:i:s');
            $stmt->bind_param('si', $current_time, $app_id_to_remove);
        } else {
            // For rejected or already cancelled, just delete
            $stmt = $db::$con->prepare("DELETE FROM appointment WHERE app_id = ?");
            $stmt->bind_param('i', $app_id_to_remove);
        }
        
        $stmt->execute();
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
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cancel'])) {
    if (!empty($confirmed_appointments)) {
        $app_ids = implode(',', array_column($confirmed_appointments, 'app_id'));
        $reason = "Cancelled all by customer";
        $status='cancelled';
        $current_time = date('Y-m-d H:i:s');
        
        // Update appointments to cancelled status
        $stmt = $db::$con->prepare("
            UPDATE appointment 
            SET status = ?,
               
                updated_at = ?
            WHERE app_id IN ($app_ids)
        ");
        $stmt->bind_param('sss', $status, $current_time);
        $stmt->execute();
    }
    
    unset($_SESSION['approved_appointments']);
    unset($_SESSION['checkout_appointments']);
    unset($_SESSION['checkout_total']);
    header("Location: ".$_SERVER['PHP_SELF']);
    exit();
}

// Handle proceed to checkout
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['proceed'])) {
    if (!empty($confirmed_appointments)) {
        header("Location: checkout.php");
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

    .service-meta {
      display: flex;
      gap: 1.5rem;
      color: var(--light-gray);
      font-size: 0.9rem;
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

      .remove-btn {
        margin-left: 0;
        margin-top: 0.5rem;
        align-self: flex-end;
      }
    }
    </style>
</head>
<body>
    <form method="post">
        <div class="dashboard-header">
            <h1>Appointment Status</h1>
        </div>
        
        <!-- Completed Appointments Section -->
        <?php if (!empty($completed_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-check-circle status-icon" style="color: var(--success);"></i>
                    <h2 class="status-message">Completed Appointments</h2>
                    <span class="status-badge badge-approved">Service Completed</span>
                    
                    <p class="status-details">
                        These appointments have been successfully completed. Thank you for choosing our services!
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($completed_appointments as $appointment): ?>
                            <div class="service-item">
                                <div class="service-details">
                                    <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> Completed on: <?= htmlspecialchars($appointment['app_date']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                    </div>
                                    <div class="service-meta" style="margin-top: 8px;">
                                        <span><i class="fas fa-info-circle"></i> Status: <strong>Completed</strong> on <?= date('M j, Y g:i a', strtotime($appointment['updated_at'])) ?></span>
                                    </div>
                                </div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Remove from List">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Confirmed Appointments Section -->
        <?php if (!empty($confirmed_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-check-circle status-icon" style="color: var(--success);"></i>
                    <h2 class="status-message">Confirmed Appointments</h2>
                    <span class="status-badge badge-approved">Ready for Checkout</span>
                    
                    <p class="status-details">
                        Your appointments have been confirmed by the service provider. 
                        Please review your services below and proceed to checkout to complete your booking.
                        <?php 
                        // Show warning if any confirmed appointments are approaching 24-hour limit
                        foreach ($confirmed_appointments as $app) {
                            $confirm_time = strtotime($app['updated_at']);
                            $time_remaining = $confirm_time + 86400 - time();
                            if ($time_remaining < 86400 && $time_remaining > 0 && $app['payment_count'] == 0) {
                                echo '<br><br><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> ';
                                echo 'Please complete payment within '.gmdate("H\h i\m", $time_remaining).' or your appointment will be automatically cancelled.';
                                break;
                            }
                        }
                        ?>
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($confirmed_appointments as $appointment): ?>
                            <div class="service-item">
                                <div class="service-details">
                                    <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> Scheduled for: <?= htmlspecialchars($appointment['app_date']) ?> at <?= htmlspecialchars($appointment['app_time']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                    </div>
                                    <div class="service-meta" style="margin-top: 8px;">
                                        <span><i class="fas fa-info-circle"></i> Confirmed on: <?= date('M j, Y g:i a', strtotime($appointment['updated_at'])) ?></span>
                                        <?php if ($appointment['payment_count'] > 0): ?>
                                            <span><i class="fas fa-check-circle" style="color: var(--success);"></i> Payment received</span>
                                        <?php else: ?>
                                            <?php 
                                            $confirm_time = strtotime($appointment['updated_at']);
                                            $time_remaining = $confirm_time + 86400 - time();
                                            if ($time_remaining > 0) {
                                                echo '<span><i class="fas fa-clock" style="color: var(--warning);"></i> Payment due in '.gmdate("H\h i\m", $time_remaining).'</span>';
                                            }
                                            ?>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <div class="service-price">$<?= number_format($appointment['price'], 2) ?></div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Cancel Appointment">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                        
                        <div class="total-price">
                            Total: <span>$<?= number_format($total_price, 2) ?></span>
                        </div>
                    </div>
                    
                    <div class="action-buttons">
                        <button class="btn btn-danger" type="submit" name="cancel">
                            <i class="fas fa-times"></i> Cancel All Appointments
                        </button>
                        <button class="btn btn-success" type="submit" name="proceed">
                            <i class="fas fa-credit-card"></i> Proceed to Checkout
                        </button>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Pending Appointments Section -->
        <?php if (!empty($pending_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-clock status-icon" style="color: var(--warning);"></i>
                    <h2 class="status-message">Pending Appointments</h2>
                    <span class="status-badge badge-pending">Waiting for Approval</span>
                    
                    <p class="status-details">
                        Your appointment requests have been received and are waiting for provider confirmation.
                        You'll be notified via email once your requests are reviewed.
                        <?php 
                        // Show warning if any pending appointments are approaching 24-hour limit
                        foreach ($pending_appointments as $app) {
                            $create_time = strtotime($app['updated_at']);
                            $time_remaining = $create_time + 86400 - time();
                            if ($time_remaining < 86400 && $time_remaining > 0) {
                                echo '<br><br><i class="fas fa-exclamation-triangle" style="color: var(--warning);"></i> ';
                                echo 'This request will be automatically cancelled in '.gmdate("H\h i\m", $time_remaining).' if not approved.';
                                break;
                            }
                        }
                        ?>
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($pending_appointments as $appointment): ?>
                            <div class="service-item">
                                <div class="service-details">
                                    <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> Requested for: <?= htmlspecialchars($appointment['app_date']) ?> at <?= htmlspecialchars($appointment['app_time']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                    </div>
                                    <div class="service-meta" style="margin-top: 8px;">
                                        <span><i class="fas fa-info-circle"></i> Status: <strong>Pending Approval</strong> since <?= date('M j, Y g:i a', strtotime($appointment['updated_at'])) ?></span>
                                        <?php 
                                        $create_time = strtotime($appointment['updated_at']);
                                        $time_remaining = $create_time + 86400 - time();
                                        if ($time_remaining > 0) {
                                            echo '<span><i class="fas fa-clock" style="color: var(--warning);"></i> Auto-cancel in '.gmdate("H\h i\m", $time_remaining).'</span>';
                                        }
                                        ?>
                                    </div>
                                </div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Cancel Request">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="status-updates">
                        <h3 style="color: var(--gold); margin-bottom: 1rem; font-size: 1.1rem;">
                            <i class="fas fa-bell"></i> What to Expect Next
                        </h3>
                        <div class="update-item">
                            <p>Your service provider will review your appointment request</p>
                            <p class="update-time">Typically within 24-48 hours</p>
                        </div>
                        <div class="update-item">
                            <p>You'll receive an email notification when your appointment is confirmed or rejected</p>
                        </div>
                        <div class="update-item">
                            <p>If additional information is needed, the provider may contact you</p>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Rejected Appointments Section -->
        <?php if (!empty($rejected_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-times-circle status-icon" style="color: var(--danger);"></i>
                    <h2 class="status-message">Rejected Appointments</h2>
                    <span class="status-badge badge-rejected">Not Available</span>
                    
                    <p class="status-details">
                        The following appointment requests couldn't be fulfilled by the service provider.
                        You may book alternative services or contact us for assistance.
                    </p>
                    
                    <div class="service-list">
                        <?php foreach ($rejected_appointments as $appointment): ?>
                            <div class="service-item">
                                <div class="service-details">
                                    <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> Requested for: <?= htmlspecialchars($appointment['app_date']) ?> at <?= htmlspecialchars($appointment['app_time']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                    </div>
                                    <div class="service-meta" style="margin-top: 8px;">
                                        <span><i class="fas fa-info-circle"></i> Status: <strong>Rejected</strong> on <?= date('M j, Y g:i a', strtotime($appointment['updated_at'])) ?></span>
                                        <?php if (!empty($appointment['cancellation_reason'])): ?>
                                            <span><i class="fas fa-comment-alt"></i> Reason: <?= htmlspecialchars($appointment['cancellation_reason']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Remove from List">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="carservice.php" class="btn btn-gold">
                            <i class="fas fa-plus-circle"></i> Book Alternative Service
                        </a>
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
                            <div class="service-item">
                                <div class="service-details">
                                    <div class="service-name"><?= htmlspecialchars($appointment['service_name']) ?></div>
                                    <div class="service-meta">
                                        <span><i class="far fa-calendar-alt"></i> Was scheduled for: <?= htmlspecialchars($appointment['app_date']) ?> at <?= htmlspecialchars($appointment['app_time']) ?></span>
                                        <span><i class="fas fa-map-marker-alt"></i> <?= htmlspecialchars($appointment['app_location']) ?></span>
                                    </div>
                                    <div class="service-meta" style="margin-top: 8px;">
                                        <span><i class="fas fa-info-circle"></i> Status: <strong>Cancelled</strong> on <?= date('M j, Y g:i a', strtotime($appointment['updated_at'])) ?></span>
                                        <?php if (!empty($appointment['cancellation_reason'])): ?>
                                            <span><i class="fas fa-comment-alt"></i> Reason: <?= htmlspecialchars($appointment['cancellation_reason']) ?></span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <button type="submit" name="remove_service" value="<?= $appointment['app_id'] ?>" class="remove-btn" title="Remove from List">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                    
                    <div class="action-buttons">
                        <a href="carservice.php" class="btn btn-gold">
                            <i class="fas fa-plus-circle"></i> Book New Service
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        
        <!-- Show message if no appointments at all -->
        <?php if (empty($pending_appointments) && empty($confirmed_appointments) && empty($rejected_appointments) && empty($cancelled_appointments) && empty($completed_appointments)): ?>
            <div class="profile-container">
                <div class="appointment-status">
                    <i class="fas fa-calendar-times status-icon"></i>
                    <h2 class="status-message">No Appointments Found</h2>
                    <p class="status-details">
                        You don't have any pending or confirmed appointments. 
                        <a href="carservice.php" style="color: var(--gold); text-decoration: none;">
                            <i class="fas fa-plus-circle"></i> Book a service
                        </a> to get started.
                    </p>
                </div>
            </div>
        <?php endif; ?>
    </form>
</body>
</html> 