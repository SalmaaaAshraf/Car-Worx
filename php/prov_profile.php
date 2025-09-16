<?php
 require "../vendor/autoload.php";
$y=new \App\database();
$y->connect();
$y->check();
$e=new \App\subscribe();
$e->auth();
//$s=new \App\provider();
//$s->price();
class alerts
{
    public static function printmessege($text, $type){
        if ($type == "danger") {
            echo "<div style='
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                width: 100%;
                text-align: center;
                margin: 0;
                padding: 12px 0;
                background-color: #111111;
                font-weight: bold;
                color: white;
                border-bottom: 2px solid #ff4444;
                box-sizing: border-box;
                font-family: inherit;
                letter-spacing: 0.5px;
            ' class='alert alert-danger' role='alert'>
                <span style='background-color: #ff4444; color: white; padding: 2px 8px; border-radius: 3px; margin-right: 8px;'>!</span>
                " . $text . "
            </div>";
        } else {
            echo "<div style='
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                z-index: 1000;
                width: 100%;
                text-align: center;
                margin: 0;
                padding: 12px 0;
                background-color: #f5f5f5;
                font-weight: bold;
                color: rgb(3, 3, 3);
                border-bottom: 2px solid #888888;
                box-sizing: border-box;
                font-family: inherit;
                letter-spacing: 0.5px;
            ' class='alert alert-primary' role='alert'>
                <span style='
                    background-color: #888888; 
                    color: white;
                    padding: 2px 6px 3px 6px; 
                    border-radius: 3px;
                    margin-right: 8px;
                    font-weight: bold;
                    font-size: 14px;
                '>✓</span>
                " . $text . "
            </div>";
        }
        }
    }



if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if user is logged in
if (!isset($_SESSION['memid'])) {
    echo "User not logged in.";
    exit();
}

// Check if approved in session





if (isset($_SESSION['success_message'])) {
    echo 'Prices are added successfully';
    unset($_SESSION['success_message']); // Clear the session message
}



?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Profile | Car Worx</title>
    <link rel="stylesheet" href="../assets/css/profile.css">
</head>
<body>
<?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/providernav.php') ;
$mem_id=$_SESSION['memid'];
$records=\App\database::$con->query("select * from `serviceProvider` where `mem_id`='$mem_id'");
$data=mysqli_fetch_array($records);
if($data){
    $brand=$data['storename'];
    $phone=$data['centerphone'];
    $type=$data['buisenesstype'];
    $SA=$data['area ofrange'];
    }


?>

    
    <div class="container">
        <h1>Business Profile</h1>
        
        <!-- Success message (hidden by default) -->
        <div class="success-message" style="display: none;">Business information updated successfully!</div>
        
        <form method="post" action="profile.php">
            <div class="profile-grid">
                <!-- Business Information Card -->
                <div class="profile-card">
                    <h2 class="profile-title">Business Information</h2>
                    
                    <div class="info-item">
                        <span class="info-label">Name:</span>
                        <span class="info-value"><?php echo $brand?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Type:</span>
                        <span class="info-value"><?php echo $type?></span>
                    </div>
    <?php
$pid = $_SESSION['memid'];
$b=new \App\database();
$b->connect();

// Check if this provider was recently approved
$isApproved = false;
if (isset($_SESSION['approved_provider']) && $_SESSION['approved_provider'] == $pid) {
    $isApproved = true;
    unset($_SESSION['approved_provider']); // Clear the session flag
};
    
    // Fetch verification code from prov_verify table
    $query = "SELECT verifycode FROM prov_verify WHERE pid = ?";
    $stmt = $b::$con->prepare($query);
    $stmt->bind_param('i', $pid);
    $stmt->execute();
    $result = $stmt->get_result();
    if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $verify_code = $row['verifycode'];?>
    <div class="info-item">
    <span class="info-label">Your verification code:</span>
   <span class="info-value"><?php echo htmlspecialchars($verify_code); ?></span>
                    </div>
                    <?php
 
    }else {
        echo '<div class="info-item">';
    echo'<span class="info-label">Your code: </span>';
    echo'<span class="info-value"> no assigned code yet</span>';
                    echo'</div>';
    }?>
                    
                    <div class="info-item">
                        <span class="info-label">Service Area:</span>
                        <span class="info-value"><?php echo $SA?></span>
                    </div>
                    
                    <div class="info-item">
                        <span class="info-label">Phone:</span>
                        <span class="info-value"><?php echo $phone?></span>
                    </div>
                    
                    <!-- Edit button (you can implement the functionality later) -->
                    
                </div>
                
                <!-- Performance Metrics Card -->
                <div class="profile-card">
                    <h2 class="profile-title">Performance Metrics</h2>
                    
                    <div class="metrics-grid">
                        <div class="metric-card">
                            <div class="metric-value">142</div>
                            <div class="metric-label">Completed Orders</div>
                        </div>
                        
                        <div class="metric-card">
                            <div class="metric-value">4.8 ★ (64 reviews)</div>
                            <div class="metric-label">Customer Rating</div>
                        </div>
                        
                        <div class="metric-card">
                            <div class="metric-value">Under 1 hour</div>
                            <div class="metric-label">Avg. Response Time</div>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</body>
</html>