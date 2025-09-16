<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$y=new \App\subscribe();
$y->logout();
$y->custauth();



$userid = $_SESSION['customerid'];

// Add this new function to generate interval-specific messages
function generateNotificationMessage($alertType, $daysBefore, $dueDate) {
    $formattedDate = (new DateTime($dueDate))->format('M j, Y');
    $monthsBefore = round($daysBefore / 30);
    
    switch($alertType) {
        case 'license':
            if ($daysBefore >= 90) return "ℹ️ Friendly reminder: Your driver's license will expire in about $monthsBefore months on $formattedDate";
            if ($daysBefore >= 60) return "🔔 License renewal: Your license expires in $monthsBefore months on $formattedDate";
            if ($daysBefore >= 30) return "⚠️ Important: License expires in 1 month! Renewal should be scheduled now";
            if ($daysBefore >= 15) return "🚨 Urgent: License expires in 15 days! Renew immediately";
            if ($daysBefore >= 7) return "⏰ Final reminder: License expires next week! Renew today";
            return "❗ Last chance! Your license expires TOMORROW";
            
        case 'oil_change':
            if ($daysBefore >= 90) return "ℹ️ Next recommended oil change: Around $formattedDate based on your usage";
            if ($daysBefore >= 60) return "🔧 Oil change coming up in about $monthsBefore months";
            if ($daysBefore >= 30) return "🛢️ Time to schedule your next oil change (due in 1 month)";
            if ($daysBefore >= 15) return "⚠️ Oil change needed soon (in 15 days). Book your appointment";
            if ($daysBefore >= 7) return "⏳ Oil change due next week! Recommended for optimal engine performance";
            return "❗ Oil change due NOW - prolonged delay may damage your engine";
            
        case 'maintenance':
            if ($daysBefore >= 90) return "ℹ️ Next vehicle maintenance check scheduled for around $formattedDate";
            if ($daysBefore >= 60) return "🔧 Vehicle maintenance due in about $monthsBefore months";
            if ($daysBefore >= 30) return "🛠️ Time to schedule your maintenance check (due in 1 month)";
            if ($daysBefore >= 15) return "⚠️ Maintenance check needed soon (in 15 days)";
            if ($daysBefore >= 7) return "⏳ Maintenance due next week! Important for vehicle longevity";
            return "❗ Maintenance due NOW - don't delay important vehicle care";
            
        default:
            return "Reminder: Action needed by $formattedDate";
    }
}

// Then modify the scheduleFutureAlerts function to use these messages:
function scheduleFutureAlerts($db, $userId, $alertType, $message, $dueDate) {
    // First check if this alert already exists
    $checkStmt = $db::$con->prepare("SELECT vid FROM vichle WHERE user_id = ? AND alert_type = ? AND due_date = ?");
    $checkStmt->bind_param("iss", $userId, $alertType, $dueDate);
    $checkStmt->execute();
    $result = $checkStmt->get_result();
    
    if ($result->num_rows > 0) {
        // Alert already exists, get its ID
        $row = $result->fetch_assoc();
        $alertId = $row['vid'];
    } else {
        // Save main alert if it doesn't exist
        $stmtt = "INSERT INTO vichle (user_id, alert_type, message, due_date) VALUES (?, ?, ?, ?)";
        $stmt = $db::$con->prepare($stmtt);
        $stmt->bind_param("isss", $userId, $alertType, $message, $dueDate);
        if (!$stmt->execute()) {
            throw new Exception("Failed to insert alert: " . $stmt->error);
        }
        $alertId = $db::$con->insert_id;
    }
    
    // Delete any existing notifications for this alert
    $deleteStmt = $db::$con->prepare("DELETE FROM vechile WHERE alert_id = ?");
    $deleteStmt->bind_param("i", $alertId);
    $deleteStmt->execute();
    
    // Calculate notification dates (in days before due date)
    $intervals = [120, 90, 60, 30, 15, 7, 1]; // Days before due date
    
    foreach ($intervals as $days) {
        $notificationDate = (new DateTime($dueDate))->modify("-$days days")->format('Y-m-d');
        $intervalMessage = generateNotificationMessage($alertType, $days, $dueDate);
        
        // Modify the INSERT to include the message
        $stmtt = "INSERT INTO vechile (alert_id, notification_date, message) VALUES (?, ?, ?)";
        $stmt = $db::$con->prepare($stmtt);
        $stmt->bind_param("iss", $alertId, $notificationDate, $intervalMessage);
        if (!$stmt->execute()) {
            throw new Exception("Failed to insert notification: " . $stmt->error);
        }
    }
}

// Function to calculate alerts based on inputs
function calculateAlerts($postData, $db, $userId) {
    $alerts = [];
    $currentDate = new DateTime();
    
    // License Expiry Alert
    if (!empty($postData['license_expiry'])) {
        $expiryDate = new DateTime($postData['license_expiry']);
        $interval = $currentDate->diff($expiryDate);
        
        // Schedule notifications for license expiry
        $licenseDueDate = $expiryDate->format('Y-m-d');
        scheduleFutureAlerts(
            $db,
            $userId,
            'license',
            "Driver's License Expiry",
            $licenseDueDate
        );
        
        // Immediate alerts
        if ($interval->invert == 1) {
            $alerts[] = [
                'type' => 'license',
                'message' => "🚨 LICENSE EXPIRED! Renew immediately.",
                'priority' => 'high',
                'due_date' => $licenseDueDate
            ];
        } elseif ($interval->y == 0 && $interval->m < 6) {
            if ($interval->m < 1) {
                $alerts[] = [
                    'type' => 'license',
                    'message' => "📝 License expires in " . $interval->d . " days. Renew soon.",
                    'priority' => 'high',
                    'due_date' => $licenseDueDate
                ];
            } else {
                $alerts[] = [
                    'type' => 'license',
                    'message' => "ℹ️ License expires in " . $interval->m . " months.",
                    'priority' => 'medium',
                    'due_date' => $licenseDueDate
                ];
            }
        }
    }
    
    // Oil Change Alerts
    if (!empty($postData['last_oil_change'])) {
        $lastOilChange = new DateTime($postData['last_oil_change']);
        $interval = $lastOilChange->diff($currentDate);
        $monthsSinceOilChange = $interval->m + ($interval->y * 12);
        
        // Determine oil change frequency
        $recommendedInterval = 6; // default for synthetic
        
        if ($postData['oil_type'] == 'Conventional') {
            $recommendedInterval = 3;
        } elseif ($postData['oil_type'] == 'Synthetic Blend') {
            $recommendedInterval = 5;
        } elseif ($postData['oil_type'] == 'High Mileage') {
            $recommendedInterval = 4;
        }
        
        // Adjust for driving conditions
        if ($postData['road_type'] == 'rough terrain' || $postData['driving_climate'] == 'Hot') {
            $recommendedInterval -= 1;
        }
        
        // Calculate due date
        $oilDueDate = clone $lastOilChange;
        $oilDueDate->modify("+$recommendedInterval months");
        
        // Schedule notifications
        scheduleFutureAlerts(
            $db,
            $userId,
            'oil_change',
            "Oil Change Due",
            $oilDueDate->format('Y-m-d')
        );
        
        // Immediate alerts
        if ($monthsSinceOilChange >= $recommendedInterval) {
            $alerts[] = [
                'type' => 'oil_change',
                'message' => "⚠️ Oil Change Needed! It's been $monthsSinceOilChange months since your last oil change.",
                'priority' => 'high',
                'due_date' => $oilDueDate->format('Y-m-d')
            ];
        } elseif ($monthsSinceOilChange >= ($recommendedInterval - 1)) {
            $alerts[] = [
                'type' => 'oil_change',
                'message' => "🔔 Oil Change Coming Due Soon (in " . ($recommendedInterval - $monthsSinceOilChange) . " month).",
                'priority' => 'medium',
                'due_date' => $oilDueDate->format('Y-m-d')
            ];
        }
    }
    
    // Maintenance Alerts
    if (!empty($postData['last_maintenance'])) {
        $lastMaintenance = new DateTime($postData['last_maintenance']);
        $interval = $lastMaintenance->diff($currentDate);
        $monthsSinceMaintenance = $interval->m + ($interval->y * 12);
        
        $recommendedMaintenanceInterval = 6; // default
        
        // Adjust based on driving conditions
        if ($postData['monthly_miles'] > 1500) {
            $recommendedMaintenanceInterval = 4;
        } elseif ($postData['road_type'] == 'rough terrain') {
            $recommendedMaintenanceInterval = 5;
        }
        
        // Calculate due date
        $maintenanceDueDate = clone $lastMaintenance;
        $maintenanceDueDate->modify("+$recommendedMaintenanceInterval months");
        
        // Schedule notifications
        scheduleFutureAlerts(
            $db,
            $userId,
            'maintenance',
            "Maintenance Check Due",
            $maintenanceDueDate->format('Y-m-d')
        );
        
        // Immediate alerts
        if ($monthsSinceMaintenance >= $recommendedMaintenanceInterval) {
            $alerts[] = [
                'type' => 'maintenance',
                'message' => "🛠️ Maintenance Check Needed! It's been $monthsSinceMaintenance months since last maintenance.",
                'priority' => 'high',
                'due_date' => $maintenanceDueDate->format('Y-m-d')
            ];
        } else {
            $remainingMonths = $recommendedMaintenanceInterval - $monthsSinceMaintenance;
            $alerts[] = [
                'type' => 'maintenance',
                'message' => "⏳ Next maintenance due in $remainingMonths months.",
                'priority' => 'medium',
                'due_date' => $maintenanceDueDate->format('Y-m-d')
            ];
        }
    }
    
    // If no alerts, give positive feedback
    if (empty($alerts)) {
        $alerts[] = [
            'type' => 'general',
            'message' => "✅ Your vehicle is in good condition! No immediate alerts.",
            'priority' => 'low',
            'due_date' => null
        ];
    }
    
    return $alerts;
}

// Process form submission
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    try {
        $alerts = calculateAlerts($_POST, $db, $userid);
        
        // Store alerts in session for profile display only
        $_SESSION['vehicle_alerts'] = $alerts;
        
        // Success message
        echo '<div style="position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.85); z-index: 1000; display: flex; justify-content: center; align-items: center; font-family: \'Times New Roman\', Times, serif;">';
        echo '  <div style="background: rgba(32,32,32,0.9); border: 1px solid rgba(212,175,55,0.3); border-radius: 20px; padding: 3rem; text-align: center; max-width: 500px; box-shadow: 0 0 20px rgba(212,175,55,0.2);">';
        echo '    <div style="font-size: 4rem; color: #28a745; margin-bottom: 1rem;">';
        echo '      <i class="fas fa-check-circle"></i>';
        echo '    </div>';
        echo '    <h2 style="color: #d4af37; font-size: 2rem; margin-bottom: 1rem; letter-spacing: 1px;">ALERTS ACTIVATED!</h2>';
        echo '    <p style="color: #9e9898; font-size: 1rem; margin: 0.5rem 0;">Your vehicle alerts will be displayed in your profile</p>';
        echo '    <p style="color: #9e9898; font-size: 1rem; margin: 0.5rem 0;">Our AI system will monitor your vehicle and notify you</p>';
        echo '    <button onclick="window.location.href=\'userpro.php\'" style="background: linear-gradient(145deg, #d4af37, #cfaf2f); color: white; border: none; padding: 1rem 2.5rem; border-radius: 50px; font-size: 1rem; cursor: pointer; margin-top: 1.5rem; transition: all 0.4s ease; font-family: \'Times New Roman\', Times, serif;">';
        echo '      <i class="fas fa-user" style="margin-right: 0.5rem;"></i> VIEW PROFILE';
        echo '    </button>';
        echo '  </div>';
        echo '</div>';

    } catch (Exception $e) {
        echo '<div style="color: red; background: rgba(32,32,32,0.8); padding: 1rem; border-left: 5px solid red; margin: 1rem auto; max-width: 600px; font-family: \'Times New Roman\', Times, serif;">';
        echo '  <i class="fas fa-exclamation-triangle" style="margin-right: 0.5rem;"></i> Error: ' . htmlspecialchars($e->getMessage());
        echo '</div>';
    }
} 
else {
    // Display the form
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Vehicle Alerts</title>
 
  <link href="https://fonts.cdnfonts.com/css/audi-type" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
   <link rel="stylesheet" href="../assets/css/alerts.css">
</head>
<body>
  <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/hom2nav.php') ?>
  <div class="cyber-dashboard">
    <div class="holographic-panel">
      <div class="panel-header">
        <h1>CUSTOMIZED CAR ALERTS</h1>
        <p>Configure your vehicle's smart alerts system</p>
      </div>
      
      <form id="cyberAlertsForm" method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
        <div class="cyber-form-grid">
          <!-- License Expiry -->
          <div class="cyber-input-card">
            <label><i class="fas fa-calendar-star"></i> LICENSE EXPIRY</label>
            <input type="date" name="license_expiry" required>
          </div>
          
          <!-- Last Oil Change -->
          <div class="cyber-input-card">
            <label><i class="fas fa-oil-can"></i> LAST OIL CHANGE</label>
            <input type="date" name="last_oil_change" required>
          </div>
          
          <!-- Oil Type -->
          <div class="cyber-input-card">
            <label><i class="fas fa-oil-can"></i> OIL TYPE</label>
            <select name="oil_type" required>
              <option value="">Select</option>
              <option value="Conventional">Conventional</option>
              <option value="Full Synthetic">Full Synthetic</option>
              <option value="Synthetic Blend">Synthetic Blend</option>
              <option value="High Mileage">High Mileage</option>
            </select>
          </div>
          
          <!-- Last Maintenance -->
          <div class="cyber-input-card">
            <label><i class="fas fa-tools"></i> LAST MAINTENANCE</label>
            <input type="date" name="last_maintenance" required>
          </div>
          
          <!-- Monthly Miles -->
          <div class="cyber-input-card">
            <label><i class="fas fa-tachometer-alt"></i> MONTHLY MILES</label>
            <input type="number" name="monthly_miles" placeholder="e.g., 1000" required>
          </div>
          
          <!-- Road Type -->
          <div class="cyber-input-card">
            <label><i class="fas fa-road"></i> ROAD TYPE</label>
            <select name="road_type" required>
              <option value="">Select</option>
              <option value="High way/freeway">Highway/Freeway</option>
              <option value="city streets">City Streets</option>
              <option value="rough terrain">Rough Terrain</option>
            </select>
          </div>
          
          <!-- Driving Climate -->
          <div class="cyber-input-card">
            <label><i class="fas fa-cloud-sun"></i> DRIVING CLIMATE</label>
            <select name="driving_climate" required>
              <option value="">Select</option>
              <option value="Hot">Hot</option>
              <option value="cold">Cold</option>
              <option value="mild(mostly moderate)">Mild (Mostly Moderate)</option>
            </select>
          </div>
          
          <div class="activate-btn">
            <button type="submit" class="cyber-button" id="cyberSubmit">
              <i class="fas fa-rocket"></i> ACTIVATE ALERTS
            </button>
          </div>
        </div>
      </form>
    </div>
  </div>
</body>
</html>
<?php } ?>