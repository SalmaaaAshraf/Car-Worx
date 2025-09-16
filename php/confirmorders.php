<?php
require '../vendor/autoload.php';
$y = new \App\database();
$y->connect();
$y->check();

// Check if provider is logged in
if (!isset($_SESSION['memid'])) {
    header("Location: login.php");
    exit();
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app_id = $_POST['app_id'] ?? null;
    $uid = $_POST['user_id'] ?? null;
    $action = $_POST['action'] ?? null;
    if (!$app_id || !$uid || !$action) {
        
       
       
    }
    if($action === 'complete'){
        $stmt = "UPDATE appointment SET status = 'completed' WHERE app_id = ? ";
        $q=$y::$con->prepare($stmt);
        $q->bind_param('i',$app_id);
        $q->execute();
        if (!isset($_SESSION['approved_appointments'])) {
        $_SESSION['approved_appointments'] = [];
    }
    
    // Add the approved appointment to the array
    $_SESSION['completed_appointments'][] = $app_id;
    
        $_SESSION['success'] = "Appointment #$app_id has been completed successfully.";
        \App\alerts::printmessege($_SESSION['success'],"normal");
    
    }
    elseif ($action === 'cancel'){
        $stmt = "UPDATE appointment SET status = 'cancel' WHERE app_id = ?";
        $q=$y::$con->prepare($stmt);
        $q->bind_param('i',$app_id);
        $q->execute();
        if (!isset($_SESSION['rejected_appointments'])) {
        $_SESSION['rejected_appointments'] = [];
    }
    
    // Add the rejected appointment to the array
    $_SESSION['canceled_appointments'][] = $app_id;
    
        
        $_SESSION['fail'] = "Appointment #$app_id has been rejected successfully.";
        \App\alerts::printmessege($_SESSION['fail'],"normal");

    }

    
    
    
    
    
    
    
    }

// Fetch confirmed appointments with service details for this provider
$provider_id = $_SESSION['memid'];
$stmt = "
    SELECT 
        app_id, 
        user_id, 
        app_date, 
        app_time,
        services.sid,
        service_name,
        service_type,
        price,
        app_location
    FROM appointment
    JOIN services ON appointment.sid = services.sid
    WHERE appointment.pid = ? AND status = 'confirmed'
    ORDER BY app_date ASC, app_time ASC
";
$q = $y::$con->prepare($stmt);
$q->bind_param('i', $provider_id);
$q->execute();
$result = $q->get_result();
$appointments = [];

// Fetch all results
while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Confirmed Appointments | CAR WORX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --gold: #d4af37;
            --black: #111111;
            --dark: #1a1a1a;
            --light: #f5f5f5;
            --gray: #333333;
            --green: #2a9d8f;
            --red: #e76f51;
            --blue: #3a86ff;
            --transition: all 0.3s cubic-bezier(0.165, 0.84, 0.44, 1);
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Times New Roman', Times, serif;
        }

        body {
            background-color: var(--black);
            color: var(--light);
            padding: 2rem;
        }

        .container {
            max-width: 1200px;
            margin: 0 auto;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 3rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray);
        }

        .header h1 {
            font-weight: 300;
            font-size: 2rem;
            color: var(--gold);
            letter-spacing: 1px;
        }

        .orders-container {
            display: grid;
            gap: 1.5rem;
        }

        .order-card {
            background: var(--dark);
            border-radius: 6px;
            padding: 1.5rem;
            border: 1px solid var(--gray);
            transition: var(--transition);
        }

        .order-card:hover {
            border-color: var(--gold);
        }

        .order-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid var(--gray);
        }

        .order-id {
            font-size: 0.9rem;
            color: var(--gold);
            letter-spacing: 1px;
        }

        .order-status {
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
            background: rgba(58, 134, 255, 0.1);
            color: var(--blue);
            border: 1px solid var(--blue);
        }

        .order-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        @media (max-width: 768px) {
            .order-details {
                grid-template-columns: 1fr;
            }
        }

        .detail-group {
            margin-bottom: 1rem;
        }

        .detail-label {
            color: #999;
            font-size: 0.8rem;
            margin-bottom: 0.3rem;
            letter-spacing: 0.5px;
        }

        .detail-value {
            font-size: 0.9rem;
        }

        .services-list {
            margin-top: 1rem;
        }

        .service-item {
            display: flex;
            justify-content: space-between;
            padding: 0.8rem 0;
            border-bottom: 1px dashed var(--gray);
        }

        .service-item:last-child {
            border-bottom: none;
        }

        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            background-color: var(--black);
            padding: 1.5rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            z-index: 1000;
            border-bottom: 1px solid var(--gray);
        }

        .logo {
            font-family: 'Times New Roman', serif;
            color: var(--gold);
            font-size: 1.5rem;
            letter-spacing: 1px;
        }

        body {
            padding-top: 80px;
        }

        .no-orders {
            text-align: center;
            padding: 2rem;
            color: var(--gold);
            font-size: 1.2rem;
        }

        .message {
            padding: 1rem;
            margin-bottom: 1rem;
            border-radius: 4px;
            text-align: center;
        }

        .success {
            background-color: rgba(42, 157, 143, 0.2);
            color: var(--green);
            border: 1px solid var(--green);
        }

        .error {
            background-color: rgba(231, 111, 81, 0.2);
            color: var(--red);
            border: 1px solid var(--red);
        }

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .complete-btn {
            padding: 0.8rem 1.5rem;
            background: var(--green);
            color: var(--light);
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            letter-spacing: 0.5px;
            flex: 1;
        }

        .complete-btn:hover {
            background: #21867a;
        }

        .cancel-btn {
            padding: 0.8rem 1.5rem;
            background: var(--red);
            color: var(--light);
            border: none;
            border-radius: 4px;
            font-weight: 500;
            cursor: pointer;
            transition: var(--transition);
            letter-spacing: 0.5px;
            flex: 1;
        }

        .cancel-btn:hover {
            background: #d45a3a;
        }

        .status-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            border-radius: 4px;
            font-size: 0.8rem;
            font-weight: 500;
        }

        .status-confirmed {
            background: rgba(58, 134, 255, 0.1);
            color: var(--blue);
            border: 1px solid var(--blue);
        }
    </style>
</head>
<body>
     <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/navbar.php') ?>
   

    <div class="container">
        <div class="header">
            <h1>Confirmed Appointments</h1>
        </div>

        <?php if (isset($_SESSION['success'])): ?>
            <div class="message success">
                <?= htmlspecialchars($_SESSION['success']) ?>
                <?php unset($_SESSION['success']); ?>
            </div>
        <?php endif; ?>

        <?php if (isset($_SESSION['error'])): ?>
            <div class="message error">
                <?= htmlspecialchars($_SESSION['error']) ?>
                <?php unset($_SESSION['error']); ?>
            </div>
        <?php endif; ?>

        <div class="orders-container">
            <?php if (empty($appointments)): ?>
                <div class="no-orders">
                    No confirmed appointments found.
                </div>
            <?php else: ?>
                <?php foreach ($appointments as $appointment): ?>
                <div class="order-card">
                    <div class="order-header">
                        <div class="order-id">APPOINTMENT #<?= htmlspecialchars($appointment['app_id']) ?></div>
                        <div class="order-status">Confirmed</div>
                    </div>
                    
                    <div class="order-details">
                        <div>
                            <div class="detail-group">
                                <div class="detail-label">Customer ID</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['user_id']) ?></div>
                            </div>
                            <div class="detail-group">
                                <div class="detail-label">Service Location</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['app_location']) ?></div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="detail-group">
                                <div class="detail-label">Appointment Date</div>
                                <div class="detail-value"><?= date('l, F j, Y', strtotime($appointment['app_date'])) ?></div>
                            </div>
                            <div class="detail-group">
                                <div class="detail-label">Appointment Time</div>
                                <div class="detail-value"><?= date('g:i A', strtotime($appointment['app_time'])) ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="detail-group">
                        <div class="detail-label">Service Details</div>
                        <div class="services-list">
                            <div class="service-item">
                                <div>Service Name</div>
                                <div><?= htmlspecialchars($appointment['service_name']) ?></div>
                            </div>
                            <div class="service-item">
                                <div>Service Type</div>
                                <div><?= htmlspecialchars($appointment['service_type']) ?></div>
                            </div>
                            <div class="service-item">
                                <div>Price</div>
                                <div>$<?= number_format($appointment['price'], 2) ?></div>
                            </div>
                        </div>
                    </div>
                    
                    <form method="post" class="action-buttons">
                        <input type="hidden" name="app_id" value="<?= htmlspecialchars($appointment['app_id']) ?>">
                        <input type="hidden" name="user_id" value="<?= htmlspecialchars($appointment['user_id']) ?>">
                        <button type="submit" name="action" value="complete" class="complete-btn">
                            <i class="fas fa-check-circle"></i> Mark Complete
                        </button>
                        <button type="submit" name="action" value="cancel" class="cancel-btn">
                            <i class="fas fa-times-circle"></i> Cancel
                        </button>
                    </form>
                </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>