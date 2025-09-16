<?php 
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$db->check();
$h = new \App\subscribe();
$h->custauth();
$h->logout();

date_default_timezone_set('Africa/Cairo');

// Handle direct booking (single service from URL)
if (isset($_GET['sid']) && isset($_GET['pid'])) {
    $service_id = $_GET['sid'];
    $provider_id = $_GET['provider_id'];
    
    // Get service details
    $stmt = $db::$con->prepare("SELECT services.*, serviceprovider.storename FROM services  
                               JOIN serviceProvider  ON services.provider_id = serviceprovider.mem_id 
                               WHERE services.sid = ? AND services.provider_id = ?");
    $stmt->bind_param('ii', $service_id, $provider_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($service = $result->fetch_assoc()) {
        $_SESSION['selected_services'] = [
            [
                'sid' => $service['sid'],
                'provider_id' => $service['provider_id'],
                'service_name' => $service['service_name'],
                'price' => $service['price'],
                'storename' => $service['storename']
            ]
        ];
    } else {
        \App\alerts::printmessege("Service not found", "danger");
        header("Location: carservice.php");
        exit();
    }
}
// Handle cart booking (multiple services)
elseif (!isset($_SESSION['selected_services']) || empty($_SESSION['selected_services'])) {
    header("Location: new.php");
    exit();
}

// Handle location selection

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['location_type'])) {
    if ($_POST['location_type'] === 'home' && isset($_POST['home_address'])) {
        $_SESSION['appointment_location'] = $_POST['home_address'];
        $_SESSION['appointment_url'] = $_POST['home_url'];
        $_SESSION['location_type'] = 'home';
    } else {
        $_SESSION['appointment_location'] = "At your center";
        $_SESSION['location_type'] = 'shop';
    }
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['confirm_booking'])) {
    if(!isset($_POST['location_type']))
    {\App\alerts::printmessege('you must choose location type','danger');}
    $db::connect();
    
    $customer_id = $_SESSION['customerid'];
    $success_count = 0;
    $error_messages = [];
    
    foreach ($_POST['selected_day'] as $index => $selected_day) {
        if (empty($selected_day)) continue;
        
        $selected_time = $_POST['selected_time'][$index] ?? '';
        if (empty($selected_time)) {
            $error_messages[] = "No time selected for service index $index";
            continue;
        }
        
        $time_parts = explode('|', $selected_time);
        if (count($time_parts) !== 2) {
            $error_messages[] = "Invalid time format for service index $index";
            continue;
        }
        
        $day = $time_parts[0];
        $time = $time_parts[1];
        $hour = (int)explode(':', $time)[0];
        
        // Add working hours validation
        $provider = $providers_info[$_SESSION['selected_services'][$index]['provider_id']] ?? null;
        if ($provider && ($hour < $provider['workhoursstart'] || $hour >= $provider['workhoursend'])) {
            $error_messages[] = "Time slot $time is outside provider's working hours (" . 
                               $provider['workhoursstart'] . ":00 - " . $provider['workhoursend'] . ":00)";
            continue;
        }
        
        $today = new DateTime();
        $today_day_number = $today->format('w');
        $days_to_add = (7 + $day - $today_day_number) % 7;
        
        if ($days_to_add === 0 && $time < $today->format('H:i')) {
            $days_to_add = 7;
        }
        
        $appointment_date = $today->modify("+$days_to_add days")->format('Y-m-d');
        
        $service_id = $_SESSION['selected_services'][$index]['sid'];
        $provider_id = $_SESSION['selected_services'][$index]['provider_id'];
        
        // Get provider location if not at home
        $appointment_location = $_SESSION['appointment_location'] ?? "At your center";
        $url = ''; // Initialize URL variable
        $additional_notes = $_POST['additional_notes'] ?? '';

        if ($_SESSION['location_type'] === 'shop') {
            // Fetch provider's location details
            $stmt = $db::$con->prepare("SELECT locationdetails, city, `url` FROM serviceProvider WHERE mem_id = ?");
            $stmt->bind_param('i', $provider_id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($provider_data = $result->fetch_assoc()) {
                $appointment_location = $provider_data['city'] . ', ' . $provider_data['locationdetails'];
                $url = $provider_data['url'] ?? '';
            }
        } else {
            // For home appointments, use user's provided URL and address
            $url = $_POST['home_url'] ?? '';
            $appointment_location = $_POST['home_address'] ?? '';
        }
        
        // Check if slot is available (only checking pending/confirmed)
        $stmt = $db::$con->prepare(
            "SELECT app_id FROM appointment 
             WHERE pid = ? AND app_day = ? AND app_time = ? AND app_date = ?
             AND status IN ('pending', 'confirmed')"
        );
        $stmt->bind_param('isss', $provider_id, $day, $time, $appointment_date);
        $stmt->execute();
        $stmt->store_result();
        
        if ($stmt->num_rows > 0) {
            $error_messages[] = "Time slot $time on " . 
                date('l', strtotime("Sunday +{$day} days")) . 
                " is already booked";
            continue;
        }
        
        // Book the appointment
        $pending_until = date('Y-m-d H:i:s', strtotime('+10 minute'));
        $status = "pending";
        $insert = $db::$con->prepare(
            "INSERT INTO appointment VALUES (NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?,?)"
        );
        $insert->bind_param('sssiiisssss', $day, $time, $appointment_date,$pending_until ,$provider_id, $service_id, $customer_id, $status, $appointment_location, $url, $additional_notes);
        
        if ($insert->execute()) {
            $success_count++;
            // Store the appointment ID in the session for checkout
            $_SESSION['selected_services'][$index]['app_id'] = $insert->insert_id;
        } else {
            $error_messages[] = "Failed to book appointment for service index $index";
        }
    }
    
    if ($success_count > 0) {
        if ($success_count === count($_SESSION['selected_services'])) {
            $checkout_data = [
                'services' => [],
                'total_price' => 0
            ];
            
            foreach ($_SESSION['selected_services'] as $index => $service) {
                if (isset($_POST['selected_day'][$index])) {
                    $time_parts = explode('|', $_POST['selected_time'][$index]);
                    $day = $_POST['selected_day'][$index];
                    $time = $time_parts[1];
                    
                    $checkout_data['services'][] = [
                        'app_id' => $service['app_id'],
                        'sid' => $service['sid'],
                        'pid' => $service['provider_id'],
                        'pend'=> $pending_until ,
                        'service_name' => $service['service_name'],
                        'price' => $service['price'],
                        'day' => $day,
                        'time' => $time,
                        'day_name' => date('l', strtotime("Sunday +{$day} days")),
                        'time_display' => date('g:i A', strtotime($time)),
                        'appointment_date' => $appointment_date,
                        'appointment_date_display' => date('l, F j, Y', strtotime($appointment_date))
                    ];
                    $checkout_data['total_price'] += $service['price'];
                }
            }
            
            $_SESSION['checkout_data'] = $checkout_data;
             header('Location: gg.php');
            \App\alerts::printmessege("provider will view $success_count out of " . count($_SESSION['selected_services']) . " appointments and confirmation messege will be sent today in appointments page", "warning");
           
            exit();
        } else {
            \App\alerts::printmessege("provider will view $success_count out of " . count($_SESSION['selected_services']) . " appointments and confirmation messege will be sent today in appointments page", "warning");
        }
    }
    
    if (!empty($error_messages)) {
        foreach ($error_messages as $message) {
            \App\alerts::printmessege($message, "danger");
        }
    }
}

$selected_services = $_SESSION['selected_services'];
$provider_ids = array_unique(array_column($selected_services, 'provider_id'));

// Get provider info, working days, and time slots
$providers_info = [];
$all_working_days = [];
$all_time_slots = [];
$booked_slots = [];

foreach ($provider_ids as $provider_id) {
    // Get provider basic info
    $stmt = $db::$con->prepare("SELECT storename, workhoursstart, workhoursend, locationdetails, city FROM serviceProvider WHERE mem_id = ?");
    $stmt->bind_param('i', $provider_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($provider = $result->fetch_assoc()) {
        $providers_info[$provider_id] = $provider;
        
        // Get working days
        $stmt = $db::$con->prepare("SELECT workingdays FROM prov_workdays WHERE provider_id = ?");
        $stmt->bind_param('i', $provider_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $working_days = [];
        while ($row = $result->fetch_assoc()) {
            $working_days[] = $row['workingdays'];
        }
        $all_working_days[$provider_id] = $working_days;
        
        // Generate time slots every 2 hours from 8 AM to 12 AM (24:00)
        $time_slots = [];
        for ($hour = 8; $hour <= 24; $hour += 2) {
            $display_hour = $hour == 24 ? 0 : $hour; // Convert 24 to 0 for display
            $is_available = ($hour >= $provider['workhoursstart'] && $hour < $provider['workhoursend']);
            
            $time_slots[] = [
                'hour' => $hour,
                'minute' => 0,
                'display' => $display_hour >= 12 ? 
                    ($display_hour == 12 ? "12:00 PM" : ($display_hour - 12) . ":00 PM") : 
                    $display_hour . ":00 AM",
                'available' => $is_available
            ];
        }
        $all_time_slots[$provider_id] = $time_slots;
        
        // Get booked slots for this provider (only pending/confirmed)
        $today = new DateTime();
        $stmt = $db::$con->prepare(
            "SELECT app_day, app_time, app_date, status 
             FROM appointment 
             WHERE pid = ? 
             AND status IN ('pending', 'confirmed')
             AND app_date >= CURDATE()"
        );
        $stmt->bind_param('i', $provider_id);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $booked_slots[$provider_id] = [];
        while ($row = $result->fetch_assoc()) {
            $booked_slots[$provider_id][] = [
                'day' => $row['app_day'],
                'time' => $row['app_time'],
                'date' => $row['app_date'],
                'status' => $row['status']
            ];
        }
    }
}

// Create weekly calendar view
$today = new DateTime();
$current_week_start = clone $today;
$current_week_start->modify('this week'); // Start of current week (Sunday)

// Create 4 weeks of date information
$weeks = [];
for ($week = 0; $week < 4; $week++) {
    $week_start = clone $current_week_start;
    $week_start->modify("+$week weeks");
    $week_end = clone $week_start;
    $week_end->modify('+6 days');
    
    $week_days = [];
    for ($day = 0; $day < 7; $day++) {
        $day_date = clone $week_start;
        $day_date->modify("+$day days");
        
        $week_days[] = [
            'name' => $day_date->format('l'),
            'number' => $day_date->format('w'), // 0 (Sunday) to 6 (Saturday)
            'date' => $day_date->format('Y-m-d'),
            'display_date' => $day_date->format('m/d/Y')
        ];
    }
    
    $weeks[] = [
        'start_date' => $week_start->format('m/d/Y'),
        'end_date' => $week_end->format('m/d/Y'),
        'days' => $week_days
    ];
}

$total_price = 0;
foreach ($selected_services as $service) {
    $total_price += (float)$service['price'];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Appointment | CΛR WORX</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/appcart.css">
    <style>
       :root {
            --gold: #d4af37;
            --black: #111111;
            --dark: #1a1a1a;
            --light: #f5f5f5;
            --gray: #333333;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            
        }

        body {
            background-color: var(--black);
            color: var(--light);
            font-family: Arial, sans-serif;
             padding-top:85px
            
        }

        .container {
            max-width: 1000px;
            margin: 0 auto;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .header h1 {
            color: var(--gold);
            font-size: 2.2rem;
            margin-bottom: 10px;
           
        }

        .service-card {
            background: #1e1e1e;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 3px solid var(--gold);
        }

        .service-header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 10px;
            align-items: center;
        }

        .service-title {
            color: var(--gold);
            font-size: 18px;
            font-weight: bold;
        }

        .service-price {
            font-weight: bold;
            color: var(--gold);
        }

        .provider-info {
            color: #aaa;
            margin-bottom: 15px;
            font-size: 14px;
        }

        .provider-info div {
            margin-bottom: 5px;
        }

        .booking-panel {
            margin-top: 20px;
        }

        .panel-header {
            margin-bottom: 15px;
        }

        .panel-title {
            font-size: 16px;
            color: var(--gold);
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .week-group {
            margin-bottom: 30px;
            border-bottom: 1px solid var(--gray);
            padding-bottom: 20px;
        }
        
        .week-header {
            color: var(--gold);
            margin-bottom: 15px;
            font-size: 1.1rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .week-header i {
            font-size: 1.2rem;
        }

        .days-container {
            display: flex;
            flex-wrap: wrap;
            gap: 15px;
            margin-bottom: 20px;
        }

        .day-group {
            flex: 1;
            min-width: 200px;
            position: relative;
        }

        .day-btn {
            padding: 10px 15px;
            border-radius: 5px;
            background: var(--dark);
            border: 1px solid var(--gray);
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            position: relative;
            width: 100%;
            margin-bottom: 10px;
        }

        .day-btn:hover {
            border-color: var(--gold);
        }

        .day-btn.selected {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
        }

        .day-btn.unavailable {
            opacity: 0.5;
            cursor: not-allowed;
            background: #333;
        }

        .day-name {
            display: block;
            font-weight: bold;
        }
        
        .day-date {
            display: block;
            font-size: 0.8rem;
            color: #aaa;
            margin-top: 3px;
        }

        .badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background: #e74c3c;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .time-slots-grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(80px, 1fr));
            gap: 8px;
            margin-top: 10px;
        }

        .time-slot {
            padding: 8px;
            border-radius: 5px;
            background: var(--dark);
            border: 1px solid var(--gray);
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
            position: relative;
        }

        .time-slot:hover {
            border-color: var(--gold);
        }

        .time-slot.selected {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
        }

        .time-slot.booked {
            opacity: 0.7;
            cursor: not-allowed;
            background: #333;
        }

        .time-slot.unavailable {
            opacity: 0.5;
            cursor: not-allowed;
            background: #333;
            position: relative;
        }

        .time-slot.unavailable::after {
            content: "Closed";
            position: absolute;
            top: 50%;
            left: 0;
            right: 0;
            text-align: center;
            color: #fff;
            font-size: 0.7em;
            transform: translateY(-50%);
        }

        .time-slot.booked.pending {
            border-left: 3px solid #f39c12;
        }

        .time-slot.booked.confirmed {
            border-left: 3px solid #e74c3c;
        }

        /* Location Selection Styling */
        .location-selection {
            background: #1e1e1e;
            border-radius: 8px;
            padding: 20px;
            margin-bottom: 20px;
            border-left: 3px solid var(--gold);
        }

        .location-selection h2 {
            color: var(--gold);
            font-size: 1.5rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .location-options {
            display: flex;
            gap: 15px;
            margin-bottom: 15px;
        }

        .location-option {
            flex: 1;
        }

        .location-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 15px;
            background: var(--dark);
            border: 1px solid var(--gray);
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s;
            text-align: center;
            height: 100%;
        }

        .location-btn:hover {
            border-color: var(--gold);
        }

        .location-btn.selected {
            border-color: var(--gold);
            background: rgba(212, 175, 55, 0.1);
        }

        .location-btn i {
            font-size: 2rem;
            margin-bottom: 10px;
            color: var(--gold);
        }

        .location-btn.selected i {
            color: var(--gold);
        }

        .address-input {
            display: none;
            margin-top: 15px;
        }

        .address-input.show {
            display: block;
        }

        .address-input input {
            width: 100%;
            padding: 10px;
            background: var(--dark);
            border: 1px solid var(--gray);
            border-radius: 4px;
            font-size: 1rem;
            color: var(--light);
        }

        .address-input input:focus {
            outline: none;
            border-color: var(--gold);
        }

        .additional-notes {
            margin: 20px 0;
            padding: 20px;
            background: #1e1e1e;
            border-radius: 8px;
            border-left: 3px solid var(--gold);
        }

        .additional-notes h2 {
            color: var(--gold);
            font-size: 1.5rem;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .additional-notes textarea {
            width: 100%;
            padding: 10px;
            background: var(--dark);
            border: 1px solid var(--gray);
            border-radius: 4px;
            font-size: 1rem;
            color: var(--light);
            min-height: 100px;
        }

        .additional-notes textarea:focus {
            outline: none;
            border-color: var(--gold);
        }

        .selected-services {
            margin-top: 20px;
        }

        .total-price {
            text-align: right;
            font-size: 20px;
            margin: 30px 0;
            padding: 15px;
            background: var(--dark);
            border-radius: 5px;
            border-left: 3px solid var(--gold);
        }

        .total-price strong {
            color: var(--gold);
        }

        .confirm-btn {
            width: 100%;
            padding: 15px;
            background: var(--gold);
            color: var(--black);
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 16px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
        }
        
        .location-option input[type="radio"] {
            position: absolute;
            opacity: 0;
            width: 0;
            height: 0;
        }

        .confirm-btn:hover {
            background: #e5c04d;
        }

        @media (max-width: 768px) {
            .day-group {
                min-width: 100%;
            }
            
            .location-options {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
    <div class="container">
        <div class="header">
            <h1><i class="fas fa-calendar-alt"></i> Schedule Your Appointment</h1>
            <?php if (count($selected_services) > 1): ?>
                <p>You are booking <?= count($selected_services) ?> services</p>
            <?php endif; ?>
        </div>
        
        <form method="post">
            <?php foreach ($selected_services as $index => $service): 
                $provider_id = $service['provider_id'];
                $provider = $providers_info[$provider_id] ?? null;
            ?>
                <div class="service-card">
                    <div class="service-header">
                        <span class="service-title"><?= htmlspecialchars($service['service_name']) ?></span>
                        <span class="service-price">$<?= number_format($service['price'], 2) ?></span>
                    </div>
                    
                    <?php if ($provider): ?>
                        <div class="provider-info">
                            <div><strong>Provider:</strong> <?= htmlspecialchars($provider['storename']) ?></div>
                            <div><strong>Location:</strong> <?= htmlspecialchars($provider['city']) ?>, <?= htmlspecialchars($provider['locationdetails']) ?></div>
                            <div><strong>Working Hours:</strong> <?= $provider['workhoursstart'] ?>:00 - <?= $provider['workhoursend'] ?>:00</div>
                        </div>
                    <?php endif; ?>
                    
                    <div class="booking-panel">
                        <div class="panel-header">
                            <h3 class="panel-title">
                                <i class="fas fa-calendar-day"></i>
                                Select Day and Time
                            </h3>
                        </div>

                        <?php foreach ($weeks as $week): ?>
                            <div class="week-group">
                                <h4 class="week-header">
                                    <i class="fas fa-calendar-week"></i>
                                    Week of <?= $week['start_date'] ?> to <?= $week['end_date'] ?>
                                </h4>
                                
                                <div class="days-container">
                                    <?php foreach ($week['days'] as $day): 
                                        $is_available = in_array($day['number'], $all_working_days[$provider_id] ?? []);
                                    ?>
                                        <div class="day-group">
                                            <label class="day-btn <?= $is_available ? '' : 'unavailable' ?>">
                                                <input type="radio" name="selected_day[<?= $index ?>]" 
                                                       value="<?= $day['number'] ?>" 
                                                       data-date="<?= $day['date'] ?>"
                                                       <?= !$is_available ? 'disabled' : '' ?>
                                                       style="display: none;">
                                                <span class="day-name"><?= $day['name'] ?></span>
                                                <span class="day-date"><?= $day['display_date'] ?></span>
                                                <?php if (!$is_available): ?>
                                                    <span class="badge">Closed</span>
                                                <?php endif; ?>
                                            </label>

                                            <?php if ($is_available): ?>
                                                <div class="time-slots-grid">
                                                    <?php foreach ($all_time_slots[$provider_id] as $slot): 
                                                        $time_slot_value = $slot['hour'] . ':' . ($slot['minute'] < 10 ? '0' . $slot['minute'] : $slot['minute']);
                                                        $is_booked = false;
                                                        $booking_status = '';
                                                        
                                                        // Check if this slot is booked with pending/confirmed status
                                                        if ($slot['available']) {
                                                            foreach ($booked_slots[$provider_id] ?? [] as $booked) {
                                                                if ($booked['day'] == $day['number'] && 
                                                                    $booked['time'] == $time_slot_value && 
                                                                    $booked['date'] == $day['date'] &&
                                                                    in_array($booked['status'], ['pending', 'confirmed'])) {
                                                                    $is_booked = true;
                                                                    $booking_status = $booked['status'];
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    ?>
                                                        <label class="time-slot <?= !$slot['available'] ? 'unavailable' : ($is_booked ? 'booked ' . $booking_status : '') ?>">
                                                            <input type="radio" name="selected_time[<?= $index ?>]" 
                                                                   value="<?= $day['number'] ?>|<?= $time_slot_value ?>" 
                                                                   data-date="<?= $day['date'] ?>"
                                                                   <?= !$slot['available'] || $is_booked ? 'disabled' : '' ?>
                                                                   style="display: none;">
                                                            <?= $slot['display'] ?>
                                                            <?php if ($is_booked): ?>
                                                                <span class="badge"><?= ucfirst($booking_status) ?></span>
                                                            <?php endif; ?>
                                                        </label>
                                                    <?php endforeach; ?>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endforeach; ?>
                                </div>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            <?php endforeach; ?>
            
            <div class="location-selection">
                <h2><i class="fas fa-map-marker-alt"></i> Service Location</h2>
                <div class="location-options">
                    <div class="location-option">
                        <label class="location-btn <?= isset($_SESSION['location_type']) && $_SESSION['location_type'] === 'shop' ? 'selected' : 'selected' ?>">
                            <input type="radio" name="location_type" value="shop" <?= isset($_SESSION['location_type']) && $_SESSION['location_type'] === 'shop' ? 'checked' : 'checked' ?>>
                            <i class="fas fa-store"></i>
                            <div>At Your Center</div>
                        </label>
                    </div>
                    <div class="location-option">
                        <label class="location-btn <?= isset($_SESSION['location_type']) && $_SESSION['location_type'] === 'home' ? 'selected' : '' ?>">
                            <input type="radio" name="location_type" value="home" <?= isset($_SESSION['location_type']) && $_SESSION['location_type'] === 'home' ? 'checked' : '' ?>>
                            <i class="fas fa-home"></i>
                            <div>At My Location</div>
                        </label>
                    </div>
                </div>
                <div class="address-input <?= isset($_SESSION['location_type']) && $_SESSION['location_type'] === 'home' ? 'show' : '' ?>">
                    <input type="text" name="home_address" placeholder="Enter your full address" value="<?= isset($_SESSION['location_type']) && $_SESSION['location_type'] === 'home' ? htmlspecialchars($_SESSION['appointment_location']) : '' ?>">
                    <input type="text" name="home_url" placeholder="Enter location URL (Google Maps, etc)" value="<?= isset($_SESSION['appointment_url']) ? htmlspecialchars($_SESSION['appointment_url']) : '' ?>">
                </div>
            </div>
            
            <div class="additional-notes">
                <h2><i class="fas fa-edit"></i> Additional Notes</h2>
                <textarea name="additional_notes" placeholder="Any special instructions or notes for the provider..."></textarea>
            </div>
            
            <div class="selected-services">
                <div class="total-price">
                    <strong>Total: $<?= number_format($total_price, 2) ?></strong>
                </div>
            </div>

            <button type="submit" class="confirm-btn" name="confirm_booking">
                <i class="fas fa-check-circle"></i>
                <?= count($selected_services) > 1 ? 'Confirm All Appointments' : 'Confirm Appointment' ?>
            </button>
        </form>
    </div>
    
    <script>
        // JavaScript for location selection
        document.querySelectorAll('input[name="location_type"]').forEach(radio => {
            radio.addEventListener('change', function() {
                document.querySelectorAll('.location-btn').forEach(btn => {
                    btn.classList.remove('selected');
                });
                this.closest('.location-btn').classList.add('selected');
                
                const addressInput = document.querySelector('.address-input');
                if (this.value === 'home') {
                    addressInput.classList.add('show');
                } else {
                    addressInput.classList.remove('show');
                }
            });
        });
        
        // JavaScript for visual feedback - updated for weekly view
        document.querySelectorAll('.day-btn:not(.unavailable)').forEach(btn => {
            btn.addEventListener('click', function() {
                const card = this.closest('.service-card');
                card.querySelectorAll('.day-btn.selected').forEach(el => el.classList.remove('selected'));
                this.classList.add('selected');
                
                // Hide all time slots in this service card
                card.querySelectorAll('.time-slots-grid').forEach(grid => {
                    grid.style.display = 'none';
                });
                
                // Show time slots for selected day
                const dayGroup = this.closest('.day-group');
                const timeSlotsGrid = dayGroup.querySelector('.time-slots-grid');
                if (timeSlotsGrid) {
                    timeSlotsGrid.style.display = 'grid';
                }
            });
        });
        
        // JavaScript for time slot selection
        document.querySelectorAll('.time-slot:not(.booked):not(.unavailable)').forEach(slot => {
            slot.addEventListener('click', function() {
                const card = this.closest('.service-card');
                card.querySelectorAll('.time-slot.selected').forEach(el => el.classList.remove('selected'));
                this.classList.add('selected');
            });
        });

        // Initialize - hide all time slots initially
        document.querySelectorAll('.time-slots-grid').forEach(grid => {
            grid.style.display = 'none';
        });
        
        // If a day is already selected (from form submission), show its time slots
        document.querySelectorAll('input[name^="selected_day"]:checked').forEach(radio => {
            const dayGroup = radio.closest('.day-group');
            if (dayGroup) {
                radio.closest('.day-btn').classList.add('selected');
                const timeSlotsGrid = dayGroup.querySelector('.time-slots-grid');
                if (timeSlotsGrid) {
                    timeSlotsGrid.style.display = 'grid';
                }
            }
        });
    </script>
</body>
</html>