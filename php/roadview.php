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

// Get session data
$url = $_SESSION['roadurl'] ?? '';
$add = $_SESSION['roadadd'] ?? '';
$brand = $_SESSION['roadbrand'] ?? '';
$model = $_SESSION['roadmodel'] ?? '';
$year = $_SESSION['roadyear'] ?? '';
$color = $_SESSION['color'] ?? '';
$plate = $_SESSION['plate'] ?? '';
$city = $_SESSION['roadcity'] ?? '';
$locdetails = $_SESSION['roadlocdetails'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $app_id = $_POST['app_id'] ?? null;
    $uid = $_POST['user_id'] ?? null;
    $action = $_POST['action'] ?? null;
    $time = $_POST['arrival'] ?? null;
    
    if (!$app_id || !$uid || !$action || !$time) {
        // Handle missing data
    }
    
    if ($action === 'approve') {
        $stmt = "UPDATE appointment SET status = 'confirmed', confirmed_at = NOW() ,app_time = ? WHERE app_id = ? AND status='pendingr'";
        $q = $y::$con->prepare($stmt);
        $q->bind_param('si', $time, $app_id);
        $q->execute();
        
        if (!isset($_SESSION['approved_appointments'])) {
            $_SESSION['approved_appointments'] = [];
        }
        $_SESSION['approved_appointments'][] = $app_id;
        
        $_SESSION['success'] = "Appointment #$app_id has been approved successfully.";
        \App\alerts::printmessege($_SESSION['success'], "normal");
    }
    elseif ($action === 'reject') {
        $stmt = "UPDATE appointment SET status = 'rejected',app_time=? WHERE app_id = ?";
        $q = $y::$con->prepare($stmt);
        $q->bind_param('si',$time ,$app_id);
        $q->execute();
        
        if (!isset($_SESSION['rejected_appointments'])) {
            $_SESSION['rejected_appointments'] = [];
        }
        $_SESSION['rejected_appointments'][] = $app_id;
        
        $_SESSION['fail'] = "Appointment #$app_id has been rejected successfully.";
        \App\alerts::printmessege($_SESSION['fail'], "danger");
    }
}

// Fetch pending appointments with service details for this provider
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
        app_location,
        additional,
        url,
        car_brand,
        car_model,
        car_year,
        color,
         plate
       
       
    FROM appointment
    JOIN services ON appointment.sid = services.sid
    JOIN customer  ON appointment.user_id = customer.mem_id
     
    WHERE appointment.pid = ? AND status = 'pendingr' AND service_type='Road Side Assistance'
";
$q = $y::$con->prepare($stmt);
$q->bind_param('i', $provider_id);
$q->execute();
$result = $q->get_result();
$appointments = [];

while ($row = $result->fetch_assoc()) {
    $appointments[] = $row;
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Orders | CAR WORX</title>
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
            background: rgba(212, 175, 55, 0.1);
            color: var(--gold);
            border: 1px solid var(--gold);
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

        .action-buttons {
            display: flex;
            gap: 1rem;
            margin-top: 1rem;
        }

        .approve-btn {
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

        .approve-btn:hover {
            background: #21867a;
        }

        .reject-btn {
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

        .reject-btn:hover {
            background: #d45a3a;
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

        /* Vehicle info box */
        .vehicle-info {
            background: rgba(212, 175, 55, 0.1);
            border: 1px solid var(--gold);
            border-radius: 6px;
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .vehicle-info-title {
            color: var(--gold);
            font-size: 1rem;
            margin-bottom: 0.8rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .vehicle-details-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(150px, 1fr));
            gap: 1rem;
        }

        .vehicle-detail-item {
            display: flex;
            flex-direction: column;
        }

        .vehicle-detail-label {
            font-size: 0.7rem;
            color: #999;
            margin-bottom: 0.2rem;
        }

        .vehicle-detail-value {
            font-size: 0.9rem;
            color: var(--light);
        }

        /* Location info */
        .location-info {
            margin-top: 1rem;
        }

        .location-map {
            width: 100%;
            height: 200px;
            background-color: var(--gray);
            border-radius: 4px;
            margin-top: 0.5rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #999;
        }

        textarea {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--dark);
            border: 1px solid var(--gray);
            border-radius: 4px;
            color: var(--light);
            resize: vertical;
            min-height: 80px;
        }

        input[type="text"] {
            width: 100%;
            padding: 0.8rem;
            background-color: var(--dark);
            border: 1px solid var(--gray);
            border-radius: 4px;
            color: var(--light);
        }
    </style>
</head>
<body>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/navbar.php') ?>
    
    <div class="container">
        <div class="header">
            <h1>Pending Roadside Assistance Requests</h1>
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
                    No pending roadside assistance requests found.
                </div>
            <?php else: ?>
                <?php foreach ($appointments as $appointment): ?>
                <form method="post" class="order-card">
                    <input type="hidden" name="app_id" value="<?= htmlspecialchars($appointment['app_id']) ?>">
                    <input type="hidden" name="user_id" value="<?= htmlspecialchars($appointment['user_id']) ?>">
                    <input type="hidden" name="sid" value="<?= htmlspecialchars($appointment['sid']) ?>">
                    
                    <div class="order-header">
                        <div class="order-id">REQUEST #<?= htmlspecialchars($appointment['app_id']) ?></div>
                        <div class="order-status">Pending Approval</div>
                    </div>
                    
                    <!-- Vehicle Information Section -->
                    <div class="vehicle-info">
                        <div class="vehicle-info-title">
                            <i class="fas fa-car"></i> Customer Vehicle Information
                        </div>
                        <div class="vehicle-details-grid">
                            <div class="vehicle-detail-item">
                                <span class="vehicle-detail-label">Brand</span>
                                <span class="vehicle-detail-value"><?= htmlspecialchars($appointment['car_brand']) ?></span>
                            </div>
                            <div class="vehicle-detail-item">
                                <span class="vehicle-detail-label">Model</span>
                                <span class="vehicle-detail-value"><?= htmlspecialchars($appointment['car_model']) ?></span>
                            </div>
                            
                            <div class="vehicle-detail-item">
                                <span class="vehicle-detail-label">Color</span>
                                <span class="vehicle-detail-value"><?= htmlspecialchars($appointment['color']) ?></span>
                            </div>
                            <div class="vehicle-detail-item">
                                <span class="vehicle-detail-label">License Plate</span>
                                <span class="vehicle-detail-value"><?= htmlspecialchars($appointment['plate']) ?></span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="order-details">
                        <div>
                            <div class="detail-group">
                                <div class="detail-label">Customer ID</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['user_id']) ?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Additional Notes</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['additional']) ?></div>
                            </div>
                            
                            <div class="detail-group location-info">
                                <div class="detail-label">Location URL</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['url']) ?></div>
                                <div class="location-map">
                                    <i class="fas fa-map-marker-alt"></i> Location will be displayed here
                                </div>
                            </div>
                        </div>
                        
                        <div>
                            <div class="detail-group">
                                <div class="detail-label">Request Date</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['app_date']) ?></div>
                            </div>
                            
                           
                            
                            <div class="detail-group">
                                <div class="detail-label">Location Details</div>
                                <div class="detail-value"><?= htmlspecialchars($appointment['app_location'])?></div>
                            </div>
                            
                            <div class="detail-group">
                                <div class="detail-label">Your Arrival Time</div>
                                <input type="text" name="arrival" placeholder="Enter your estimated arrival time" required>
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
                    
                    <div class="action-buttons">
                        <button type="submit" name="action" value="approve" class="approve-btn">
                            <i class="fas fa-check"></i> Approve
                        </button>
                        <button type="submit" name="action" value="reject" class="reject-btn">
                            <i class="fas fa-times"></i> Reject
                        </button>
                    </div>
                </form>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</body>
</html>