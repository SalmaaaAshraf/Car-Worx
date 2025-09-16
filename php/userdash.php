<?php
require "../vendor/autoload.php";
$db = new \App\database();
$db->connect();
$h = new \App\subscribe();
$h->custauth();
$h->logout();

// Get user profile data
$userId = $_SESSION['customerid'];
$userQuery = "SELECT * FROM member WHERE mem_id = ?";
$userStmt = $db::$con->prepare($userQuery);
$userStmt->bind_param('i', $userId);
$userStmt->execute();
$userResult = $userStmt->get_result();
$userProfile = $userResult->fetch_assoc();

// Get user's confirmed/future appointments
$currentDate = date('Y-m-d');
$appointmentsQuery = "SELECT appointment.*, services.service_name 
                      FROM appointment
                      JOIN services  ON appointment.sid = services.sid
                      WHERE appointment.user_id = ? 
                      AND appointment.status = 'confirmed'
                      AND appointment.app_date >= ?
                      ORDER BY appointment.app_date ASC";
$appointmentsStmt = $db::$con->prepare($appointmentsQuery);
$appointmentsStmt->bind_param('is', $userId, $currentDate);
$appointmentsStmt->execute();
$appointmentsResult = $appointmentsStmt->get_result();
$appointments = $appointmentsResult->fetch_all(MYSQLI_ASSOC);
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

    .profile-section, .appointments-section {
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

    .appointment-item {
      background: rgba(15, 15, 15, 0.7);
      border-left: 4px solid var(--gold);
      padding: 1rem;
      margin-bottom: 1rem;
      border-radius: 8px;
    }

    .appointment-header {
      display: flex;
      justify-content: space-between;
      margin-bottom: 0.5rem;
    }

    .appointment-service {
      font-weight: bold;
      color: var(--gold);
    }

    .appointment-date {
      color: var(--light-gray);
    }

    .appointment-details {
      display: grid;
      grid-template-columns: 1fr 1fr;
      gap: 1rem;
      margin-top: 0.5rem;
    }

    .appointment-detail {
      display: flex;
    }

    .detail-label {
      font-weight: bold;
      color: var(--gold);
      min-width: 80px;
    }

    .no-appointments {
      color: var(--light-gray);
      text-align: center;
      padding: 1rem;
    }

    @media (max-width: 768px) {
      .profile-container {
        grid-template-columns: 1fr;
        padding: 1rem;
      }
      
      .appointment-details {
        grid-template-columns: 1fr;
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
          <?= strtoupper(substr($userProfile['first name'], 0, 1) . strtoupper(substr($userProfile['last name'], 0, 1))) ?>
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
        </div>
      <?php else: ?>
        <p>Profile information not available.</p>
      <?php endif; ?>
    </div>
    
    <!-- Appointments Section -->
    <div class="appointments-section">
      <h2 class="section-title">Upcoming Appointments</h2>
      
      <div class="appointments-list">
        <?php if (!empty($appointments)): ?>
          <?php foreach ($appointments as $appointment): ?>
            <div class="appointment-item">
              <div class="appointment-header">
                <span class="appointment-service"><?= htmlspecialchars($appointment['service_name']) ?></span>
                <span class="appointment-date">
                  <i class="far fa-calendar-alt"></i> 
                  <?= date('M j, Y', strtotime($appointment['app_date'])) ?>
                  <i class="far fa-clock"></i> 
                  <?= date('g:i A', strtotime($appointment['app_time'])) ?>
                </span>
              </div>
              
              <div class="appointment-details">
                <div class="appointment-detail">
                  <span class="detail-label">Location:</span>
                  <span><?= htmlspecialchars($appointment['app_location']) ?></span>
                </div>
                <div class="appointment-detail">
                  <span class="detail-label">Status:</span>
                  <span style="color: #00C851;"><?= ucfirst($appointment['status']) ?></span>
                </div>
               
               
              </div>
            </div>
          <?php endforeach; ?>
        <?php else: ?>
          <div class="no-appointments">
            <p>You have no upcoming appointments.</p>
            <p><a href="services.php" style="color: var(--gold);">Book a service</a> to get started.</p>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</body>
</html>