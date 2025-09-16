<?php 
require "../vendor/autoload.php";
$db = new \App\database();

$db->connect();

// Handle approval/rejection
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['approve']) || isset($_POST['reject'])) {
        $pid = $_POST['pid'];
        $status = isset($_POST['approve']) ? 'approved' : 'rejected';
        $code = isset($_POST['approve']) ? str_pad(mt_rand(0, 999999), 6, '0', STR_PAD_LEFT) : null;

        $query = "UPDATE prov_verify SET status = ?, verifycode = ? WHERE pid = ?";
        $stmt = \App\database::$con->prepare($query);
        $stmt->bind_param('ssi', $status, $code, $pid);
        
        if ($stmt->execute()) {
            $message = $status == 'approved' 
                ? "Provider approved and verification code generated." 
                : "Provider rejected.";
            \App\alerts::printmessege($message, "success");
        } else {
            \App\alerts::printmessege("Error updating status.", "danger");
        }
    }
}

// Get all pending requests with images
$query = "SELECT mem_id , storename, buisenesstype, taxno, 
                 nid, tradelicense
          FROM serviceprovider 
          JOIN prov_verify  ON mem_id = pid
          WHERE status = 'pending'";
$result = \App\database::$con->query($query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard | Service Provider Approvals</title>
  <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@700&family=Raleway:wght@300;400;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/admin2.css">
</head>
<body>

  <!-- The Modal for image zoom -->
  <div id="imageModal" class="modal">
    <span class="close">&times;</span>
    <img class="modal-content" id="modalImage">
  </div>

  <header class="admin-header">
    <div>
      <h1 class="dashboard-title">Admin Dashboard</h1>
      <span class="admin-badge"><i class="fas fa-shield-alt"></i> Provider Approvals</span>
    </div>
  </header>

  <main class="admin-container">
    <h1>Verification Code Requests</h1>
    
    <div class="approval-grid">
      <?php if ($result->num_rows > 0): ?>
        <?php while ($row = $result->fetch_assoc()): ?>
          <div class="approval-card">
            <div class="card-header">
              <h2 class="provider-name"><?= htmlspecialchars($row['storename']) ?></h2>
            </div>
            <div class="card-body">
              <div class="detail-grid">
                <div class="detail-item">
                  <span class="detail-label">Business Type</span>
                  <span class="detail-value"><?= htmlspecialchars($row['buisenesstype']) ?></span>
                </div>
                <div class="detail-item">
                  <span class="detail-label">Tax ID</span>
                  <span class="detail-value"><?= htmlspecialchars($row['taxno']) ?></span>
                </div>
              </div>
              
              <div class="document-section">
                <h3 class="detail-label">Verification Documents</h3>
                <div class="document-grid">
                  <div class="document-card">
                    <div class="document-title">National ID</div>
                    <?php if (!empty($row['nid'])): ?>
                      <img src="<?= htmlspecialchars($row['nid']) ?>" class="document-image" 
                           onclick="openModal(this)" alt="National ID">
                    <?php else: ?>
                      <div class="detail-value">No ID uploaded</div>
                    <?php endif; ?>
                  </div>
                  
                  <div class="document-card">
                    <div class="document-title">Trade License</div>
                    <?php if (!empty($row['tradelicense'])): ?>
                      <img src="<?= htmlspecialchars($row['tradelicense']) ?>" class="document-image" 
                           onclick="openModal(this)" alt="Trade License">
                    <?php else: ?>
                      <div class="detail-value">No license uploaded</div>
                    <?php endif; ?>
                  </div>
                </div>
              </div>
            </div>
            <div class="card-footer">
              <form method="POST">
                <input type="hidden" name="pid" value="<?= $row['mem_id'] ?>">
                <button type="submit" name="approve" class="btn btn-approve"><i class="fas fa-check"></i> Approve</button>
                <button type="submit" name="reject" class="btn btn-reject"><i class="fas fa-times"></i> Reject</button>
              </form>
            </div>
          </div>
        <?php endwhile; ?>
      <?php else: ?>
        <p>No pending verification requests.</p>
      <?php endif; ?>
    </div>
  </main>

  <script>
    // Modal functionality for image zoom
    const modal = document.getElementById("imageModal");
    const modalImg = document.getElementById("modalImage");
    const span = document.getElementsByClassName("close")[0];
    
    function openModal(img) {
      modal.style.display = "block";
      modalImg.src = img.src;
    }
    
    span.onclick = function() { 
      modal.style.display = "none";
    }
    
    window.onclick = function(event) {
      if (event.target == modal) {
        modal.style.display = "none";
      }
    }
  </script>
</body>
</html>