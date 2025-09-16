<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$y=new \App\subscribe();
$y->logout();

$h = new \App\subscribe();
$h->custauth();

$userid = $_SESSION['customerid'];

// Check if user has activated any alerts
$hasActivatedAlerts = false;
$stmt = $db::$con->prepare("SELECT COUNT(*) FROM vichle WHERE user_id = ?");
$stmt->bind_param("i", $userid);
$stmt->execute();
if ($stmt->get_result()->fetch_row()[0] > 0) {
    $hasActivatedAlerts = true;
}

// Function to check for daily notifications
function checkDailyNotifications($db, $userId) {
    $today = date('Y-m-d');
    
    // Get all notifications scheduled for today
    $stmt = $db::$con->prepare("
        SELECT vichle.*, vechile.message as notification_message 
        FROM vechile 
        JOIN vichle ON vechile.alert_id = vichle.vid
        WHERE vechile.notification_date = ? AND vichle.user_id = ?
    ");
    $stmt->bind_param("si", $today, $userId);
    $stmt->execute();
    $notifications = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
    
    // Format the notifications for display
    $alerts = [];
    foreach ($notifications as $notification) {
        $alerts[] = [
            'type' => $notification['alert_type'],
            'message' => $notification['notification_message'] ?: $notification['message'],
            'priority' => getPriorityForDaysLeft($notification['due_date']),
            'due_date' => $notification['due_date']
        ];
    }
    
    return $alerts;
}

// Helper function to determine priority
function getPriorityForDaysLeft($dueDate) {
    $today = new DateTime();
    $due = new DateTime($dueDate);
    $interval = $today->diff($due);
    $daysLeft = $interval->days * ($interval->invert ? -1 : 1);
    
    if ($daysLeft <= 7) return 'high';
    if ($daysLeft <= 30) return 'medium';
    return 'low';
}

// Function to get educational tip
function getEducationalTip() {
    $educationalTips = [
        "💡 Tip: Regular oil changes extend engine life. Consider synthetic oil for better performance.",
        "🔧 Maintenance Tip: Rotate your tires every 5,000-8,000 miles for even wear",
        "⛽ Driving Tip: Avoid rapid acceleration and braking to improve fuel efficiency",
        "🛠️ Pro Tip: Check tire pressure monthly - proper inflation improves safety and mileage",
        "🌡️ Climate Tip: In hot weather, park in shade to preserve your vehicle's interior"
    ];
    
    $randomIndex = array_rand($educationalTips);
    return [
        'type' => 'education',
        'message' => $educationalTips[$randomIndex],
        'priority' => 'low',
        'due_date' => null
    ];
}

// Main alert logic
$alerts = [];

// 1. First check session for immediate alerts (only if user just activated alerts)
if (isset($_SESSION['vehicle_alerts'])) {
    $alerts = $_SESSION['vehicle_alerts'];
    unset($_SESSION['vehicle_alerts']); // Clear after showing once
}

// 2. If no session alerts, check for daily notifications
if (empty($alerts) && $hasActivatedAlerts) {
    $alerts = checkDailyNotifications($db, $userid);
}

// 3. If still empty and has activated alerts, show upcoming alerts
if (empty($alerts) && $hasActivatedAlerts) {
    $stmt = $db::$con->prepare("
        SELECT *, 
            CASE 
                WHEN DATEDIFF(due_date, CURDATE()) <= 7 THEN 'high'
                WHEN DATEDIFF(due_date, CURDATE()) <= 30 THEN 'medium'
                ELSE 'low'
            END as priority
        FROM vichle 
        WHERE user_id = ? 
        AND due_date >= CURDATE()
        ORDER BY due_date ASC
        LIMIT 3
    ");
    $stmt->bind_param("i", $userid);
    $stmt->execute();
    $result = $stmt->get_result();
    
    while ($alert = $result->fetch_assoc()) {
        $alerts[] = [
            'type' => $alert['alert_type'],
            'message' => $alert['message'],
            'priority' => $alert['priority'],
            'due_date' => $alert['due_date']
        ];
    }
}

// 4. If no alerts at all, show educational tip
if (empty($alerts)) {
    $alerts[] = $hasActivatedAlerts 
        ? [
            'type' => 'info',
            'message' => "No notifications today. Your vehicle is in good condition!",
            'priority' => 'low',
            'due_date' => null
        ]
        : [
            'type' => 'info',
            'message' => "You haven't set up any alerts yet. Activate alerts to get notifications.",
            'priority' => 'low',
            'due_date' => null
        ];
    
    // Add educational tip in both cases
    $alerts[] = getEducationalTip();
}

// Get user profile information
$stmt = $db::$con->prepare("
    SELECT customer.*, `first name`,`last name` ,email, phone 
    FROM customer 
    INNER JOIN member ON customer.mem_id = member.mem_id
    WHERE customer.mem_id = ?
");
$stmt->bind_param("i", $userid);
$stmt->execute();
$userProfile = $stmt->get_result()->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Your Profile</title>
  <style>
    :root {
      --gold: #d4af37;
      --black: #000;
      --light-gray: #9e9898;
      --dark-gray: #202020;
    }

    body {
      font-family:'Times New Roman', Times, serif;
      background: black;
      color: white;
      margin: 0;
      min-height: 100vh;
      padding-top: 80px;
    }

    .profile-container {
      max-width: 1200px;
      margin: 2rem auto;
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 2rem;
      padding: 0 1rem;
    }

    .profile-section, .alert-section {
      background: rgba(32, 32, 32, 0.9);
      border: 1px solid rgba(212, 175, 55, 0.3);
      border-radius: 20px;
      padding: 2rem;
      backdrop-filter: blur(5px);
    }

    .section-title {
      color: var(--gold);
      margin-top: 0;
      border-bottom: 1px solid var(--gold);
      padding-bottom: 0.5rem;
    }

    .alert-item {
      background: rgba(15, 15, 15, 0.7);
      border-left: 4px solid var(--gold);
      padding: 1rem;
      margin-bottom: 1rem;
      border-radius: 8px;
      display: flex;
      align-items: center;
    }

    .alert-item.high {
      border-left-color: #ff4444;
    }

    .alert-item.medium {
      border-left-color: #ffbb33;
    }

    .alert-item.low {
      border-left-color: #00C851;
    }

    .alert-icon {
      font-size: 1.5rem;
      margin-right: 1rem;
    }

    .alert-content {
      flex-grow: 1;
    }

    .alert-due {
      color: var(--light-gray);
      font-size: 0.9rem;
      margin-top: 0.5rem;
    }

    .profile-info {
      margin-top: 1.5rem;
    }

    .profile-row {
      display: flex;
      margin-bottom: 1rem;
      padding-bottom: 1rem;
      border-bottom: 1px solid rgba(212, 175, 55, 0.2);
    }

    .profile-label {
      font-weight: bold;
      color: var(--gold);
      min-width: 120px;
    }

    .profile-value {
      flex-grow: 1;
    }

    .profile-avatar {
      width: 100px;
      height: 100px;
      border-radius: 50%;
      background-color: var(--dark-gray);
      display: flex;
      align-items: center;
      justify-content: center;
      margin: 0 auto 1rem;
      border: 2px solid var(--gold);
      font-size: 2.5rem;
    }

    @media (max-width: 768px) {
      .profile-container {
        grid-template-columns: 1fr;
        padding: 1rem;
      }
    }
  </style>
  <link href="https://fonts.cdnfonts.com/css/audi-type" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
  
  <div class="profile-container">
    <!-- User Profile Section -->
    <div class="profile-section">
      <h2 class="section-title">Your Profile</h2>
      
      <?php if ($userProfile): ?>
        <div class="profile-avatar">
          <?= strtoupper(substr($userProfile['first name'], 0, 1)) ?>
        </div>
        
        <div class="profile-info">
          <div class="profile-row">
            <span class="profile-label">Name:</span>
            <span class="profile-value"><?= htmlspecialchars($userProfile['first name']) ?> <?= htmlspecialchars($userProfile['last name']) ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label">Email:</span>
            <span class="profile-value"><?= htmlspecialchars($userProfile['email']) ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label">Phone:</span>
            <span class="profile-value"><?= htmlspecialchars($userProfile['phone']) ?></span>
          </div>
          <div class="profile-row">
            <span class="profile-label">vichle info:</span>
            <span class="profile-value"><?='Brand :'. htmlspecialchars($userProfile['car_brand']) ?>, <?='Model :'. htmlspecialchars($userProfile['car_model']) ?></span>
          </div>
        </div>
      <?php else: ?>
        <p>Profile information not available.</p>
      <?php endif; ?>
    </div>
 <!-- Vehicle Alerts Section -->
    <div class="alert-section">
      <h2 class="section-title">Vehicle Alerts</h2>
      <p style="color: var(--light-gray); margin-top: -0.5rem;">AI-powered monitoring of your vehicle</p>
      
      <div class="alert-list">
        <?php foreach ($alerts as $alert): ?>
          <div class="alert-item <?= htmlspecialchars($alert['priority'] ?? 'medium') ?>">
            <div class="alert-icon">
              <?php switch($alert['type']) {
                  case 'license': echo '📝'; break;
                  case 'oil_change': echo '🛢️'; break;
                  case 'maintenance': echo '🔧'; break;
                  case 'education': echo '💡'; break;
                  case 'info': echo 'ℹ️'; break;
                  default: echo 'ℹ️';
              } ?>
            </div>
            <div class="alert-content">
              <p><?= htmlspecialchars($alert['message']) ?></p>
              <?php if (!empty($alert['due_date'])): ?>
                <p class="alert-due">Due: <?= htmlspecialchars($alert['due_date']) ?></p>
              <?php endif; ?>
            </div>
          </div>
        <?php endforeach; ?>
        
        <?php if (!$hasActivatedAlerts): ?>
          <div class="alert-item">
            <div class="alert-icon">🚗</div>
            <div class="alert-content">
              <p><a href="alerts.php" style="color: var(--gold);">Set up vehicle alerts</a> to get personalized notifications</p>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>