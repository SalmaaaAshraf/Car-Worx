<?php
 require "../vendor/autoload.php";
$y = new \App\verifyy();
$y->requestcodee();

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

if (isset($_SESSION['memid'])) {
    $pid = $_SESSION['memid'];
} else {
    echo "User not logged in.";
    exit(); 
}
if (isset($_POST['submitcode'])){
    $_SESSION['vcode']=$_POST['code'];
    
    $pid = $_SESSION['memid'];
    $y=new \App\database;
    $y->connect();
    $selectst="SELECT`verifycode`,`status` FROM `prov_verify` WHERE `pid` = ?";
    $q=$y::$con->prepare($selectst);
    $q->bind_param('i',$pid);
    $q->execute();
    $result=$q->get_result();
    if($result->num_rows==1){
    $data=$result->fetch_assoc();
    if ($data['status']=='approved'){
        if ($_SESSION['vcode']==$data['verifycode']){
        header('location:price.php');} 
        else{alerts::printmessege("code doesnt match try again","danger");}}
    elseif($data['status']=='rejected')
    {
        alerts::printmessege("sorry! verification code rejected","danger");
    }



}
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Provider Verification</title>
    <link href="https://fonts.googleapis.com/css2?family=Raleway:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
    <link rel="stylesheet" href="../assets/css/verify.css">
    
      
</head>
<body>
    <?php require($_SERVER['DOCUMENT_ROOT'] . '/finalproject/php/layout/providernav.php') ;?>
    <header class="admin-header">
        <div class="header-content">
            <h1 class="dashboard-title">Provider Verification</h1>
            <span class="admin-badge"><i class="fas fa-shield-alt"></i> Secure Portal</span>
        </div>
    </header>

    <div class="admin-container">
        <div class="verification-container">
            <h2 class="verification-title"><i class="fas fa-user-shield"></i> Verify Your Provider Account</h2>
            <p class="verification-description">
                To access provider features, please enter your verification code below. 
                If you haven't received a code, you can request one by clicking the "Request Code" button.
            </p>

            <form id="verificationForm" method='post'>
                <div class="input-group">
                    <label for="verificationCode" class="input-label">Verification Code</label>
                    <input type="text" id="verificationCode" name="code" class="verification-input" 
                           placeholder="Enter your 6-digit verification code" >
                </div>

                <div class="button-group">
                    <button type="submit" name="submitcode" class="btn btn-submit">
                        <i class="fas fa-check-circle"></i> Submit Code
                    </button>
                    <button type="submit" id="requestCodeBtn" name="requestcode"class="btn btn-request">
                        <i class="fas fa-envelope"></i> Request Code
                    </button>
                </div>

                <div id="statusMessage" class="status-message"></div>
            </form>
        </div>
    </div>

    
</body>
</html>