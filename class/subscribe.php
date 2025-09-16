<?php 
namespace App;
class subscribe
{
    public function signup()
    {
        if (isset($_POST['signbtn'])) {
            $firstname =$_POST['firstName'];
            $lastname=$_POST['lastName'];
            $email = $_POST['email'];
            $numb = $_POST['phone'];
            $pass = $_POST['password'];
            $con_pass = $_POST['confirmPassword'];
            $role=$_POST['role'];
           
            
            if ($pass != $con_pass) {
                alerts::printmessege("PASSWORDS DIDN'T MATCH!", "danger");}
            else if (strlen($_POST['password']) < 8)
            {alerts::printmessege("password must contain at least 8 charcters,1uppercase,1lowercase,special charachter(@#$%&*!)", "danger");}
            else if(!preg_match("/[a-zA-Z]/", $_POST['password']))
            {alerts::printmessege("password must contain at least 8 charcters,1uppercase,1lowercase,special charachter(@#$%&*!)", "danger");}
            else if(!preg_match('@[^\w]@', $_POST['password']))
            {alerts::printmessege("password must contain at least 8 charcters,1uppercase,1lowercase,special charachter(@#$%&*!)", "danger");}


            else {
                database::connect();
                $insert = "INSERT INTO `member` VALUES (NULL,?,?,?,?,?,?)";
                $q = database::$con->prepare($insert);
                $hash = password_hash($pass, PASSWORD_DEFAULT);
                $q->bind_param('ssssis',$firstname,$lastname,$hash, $email, $numb,$role);
                $check = $q->execute();
                $mem_id = database::$con->insert_id; // ← Get the generated mem_id
                $_SESSION['mem_id'] = $mem_id;  
                
                
                if ($check) {
                    if($role === "user"){
                        header('location:customerselect.php');
            
                       
                    }
                    elseif($role === "provider"){
                       
                        header('location:provider_form.php');
                    }
                    else{
                        alerts::printmessege("you must choose a role", 'danger');
                     
                    }
                    
                    
                } 


            }

        }



    } 
    
    
  public function sp(){
    if(isset($_POST['submitbtn'])){
        // Handle regular form data
        $storename = $_POST['storeName'];
        $city = $_POST['city'];
        $range = $_POST['serviceArea'];
        $phone = $_POST['phone'];
        $url = $_POST['locationUrl'];
        $workfrom = $_POST['workHoursStart'];
        $workto = $_POST['workHoursEnd'];
        $web = $_POST['website'];
        $tax = $_POST['taxNumber'];
        $details = $_POST['location-details'];
        $email = $_POST['email'];
        $businesstype = $_POST['businessType'];
        $workingDays = isset($_POST['working_days']) ? $_POST['working_days'] : [];
        
        // Handle file uploads
        $uploadDir = '../finalproject/php/uploads/';  // Added trailing slash
        
        // Create directory if it doesn't exist
        if (!file_exists($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        // Initialize file paths
        $licensePath = null;
        $nidPath = null;
        
        // 1. Process Trade License
        if ($_FILES['trade_license']['error'] === UPLOAD_ERR_OK) {
            $licenseFileName = uniqid() . '_' . basename($_FILES['trade_license']['name']);
            $licensePath = $uploadDir . $licenseFileName;
            
            if (!move_uploaded_file($_FILES['trade_license']['tmp_name'], $licensePath)) {
                alerts::printmessege("Failed to upload trade license", 'danger');
                return;
            }
        } else {
            alerts::printmessege("Trade license upload error", 'danger');
            return;
        }
        
        // 2. Process National ID
        if ($_FILES['id']['error'] === UPLOAD_ERR_OK) {
            $nidFileName = uniqid() . '_' . basename($_FILES['id']['name']);
            $nidPath = $uploadDir . $nidFileName;
            
            if (!move_uploaded_file($_FILES['id']['tmp_name'], $nidPath)) {
                // Clean up the already uploaded license file if ID fails
                if (file_exists($licensePath)) {
                    unlink($licensePath);
                }
                alerts::printmessege("Failed to upload national ID", 'danger');
                return;
            }
        } else {
            // Clean up the already uploaded license file if ID fails
            if (file_exists($licensePath)) {
                unlink($licensePath);
            }
            alerts::printmessege("National ID upload error", 'danger');
            return;
        }

        database::connect();
        $mem_id = $_SESSION['mem_id'];
        
        // Store file paths instead of file contents
        $insert = "INSERT INTO `serviceProvider` VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?,?,?)";
        $q = database::$con->prepare($insert);
        $q->bind_param('iisssiiississss', $mem_id, $phone, $range, $storename, 
                      $businesstype, $workfrom, $workto, $tax, $nidPath, 
                      $licensePath, $url, $web, $email,$city, $details);
        $check=$q->execute();
        
 if ($check) {
    // WORKING DAYS HANDLING DIRECTLY IN THE FUNCTION
    // First delete any existing availability for this provider
    $deleteQuery = "DELETE FROM prov_workdays WHERE provider_id = ?";
    $deleteStmt = database::$con->prepare($deleteQuery);
    $deleteStmt->bind_param('i', $mem_id);
    $deleteStmt->execute();
    
    // Insert new availability only if working days were submitted
    if (!empty($workingDays)) {
        $insertQuery = "INSERT INTO prov_workdays VALUES (NULL, ?, ?)";
        $insertStmt = database::$con->prepare($insertQuery);
        
        // Map day names to numbers (0=Sunday, 1=Monday, etc.)
        $dayMap = [
            'Sunday' => 0,
            'Monday' => 1,
            'Tuesday' => 2,
            'Wednesday' => 3,
            'Thursday' => 4,
            'Friday' => 5,
            'Saturday' => 6
        ];
        
        foreach($workingDays as $dayName) {
            if (isset($dayMap[$dayName])) {
                $dayNumber = $dayMap[$dayName];
                $insertStmt->bind_param('ii', $mem_id, $dayNumber);
                $insertStmt->execute();
            }
        }
    }
    
    // Only redirect if everything was successful
    header('Location: login2.php?donesignup=1');
    exit(); // Important to prevent further execution
} else {
    // Clean up uploaded files if database insert fails
    if (file_exists($licensePath)) {
        unlink($licensePath);
    }
    if (file_exists($nidPath)) {
        unlink($nidPath);
    }
    
    alerts::printmessege("Registration failed: " . database::$con->error, 'danger');}}}
 
    public function alertlogin(){
        if (isset($_GET['donesignup'])){
            alerts::printmessege('your account is created successfully',"normal");}
}
public function login()
    { if (isset($_POST['logbtn'])){
        database::connect();
        $email=$_POST['mail'];
        $pass=$_POST['pass'];
        $selectst="SELECT * FROM `member` WHERE `email` = ?";
        $q=database::$con->prepare($selectst);
        $q->bind_param('s',$email);
        $q->execute();
        $result=$q->get_result();
        if($result->num_rows==1){
            $data=$result->fetch_assoc();
           //$data=['id'=33,'email'=ahmed@gmail,name=ahmed,'password'=hashed]
            if(password_verify($pass,$data['password'])){
                $_SESSION['firstname']=$data['first name'];
                $_SESSION['customerid']=$data['mem_id'];
                if($data['role']=='user')
                {header('location:userhomepage.php');}
                else{alerts::printmessege('sign in with another account ','danger');}
                //alerts::printmessege("WELCOME ".$data['first name'],'normal');
                
                
            }
            else{
                alerts::printmessege("ERROR! password cannot be found",'danger');
            }

        }
        else{
            alerts::printmessege(" Email not found!","danger");
        }
    }

    }
    public static function brand(){
         if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST["submit_car_profile"])){
            $carbrand=$_POST['car_brand']??'';
            $carmodel=$_POST['car_model']??'';
            $caryear=$_POST['car_year']??'';
            $carplate=$_POST['plate']??'';
            $carcolor=$_POST['color']??'';
        database::connect();
        $customer_id = $_SESSION['mem_id'];
        
        // Store file paths instead of file contents
        $inserted = "INSERT INTO `customer` VALUES (?,?,?,?,?,?)";
        $query = database::$con->prepare($inserted);
        $query->bind_param('isssss', $customer_id, $carbrand, $carmodel, $caryear, 
                      $carcolor, $carplate);
        $checked=$query->execute();
        if($checked){
            header('location:login.php');
        }
        else{alerts::printmessege('error ! try agian',"danger");}

        

    }}
    public static function logout(){
    if(isset($_GET['logout'])){
        session_unset();
        session_destroy();
        header('location:login.php');

    }}


    public function providerlogin()
    { if (isset($_POST['logbtn'])){
        database::connect();
        $email=$_POST['mail'];
        $pass=$_POST['pass'];
        $selectst="SELECT * FROM `member` WHERE `email` = ?";
        $q=database::$con->prepare($selectst);
        $q->bind_param('s',$email);
        $q->execute();
        $result=$q->get_result();
        if($result->num_rows==1){
            $data=$result->fetch_assoc();
           //$data=['id'=33,'email'=ahmed@gmail,name=ahmed,'password'=hashed]
            if(password_verify($pass,$data['password'])){
                $_SESSION['firstname']=$data['first name'];
                $_SESSION['memid']=$data['mem_id'];
                header('location: prov_profile.php');
                exit();
            }
            else{
                alerts::printmessege("ERROR! password cannot be found",'danger');
            }

        }
        else{
            alerts::printmessege(" Enter the email you signed up with please!","danger");
        }
    }

    }
    public function auth(){
        if (!isset($_SESSION['memid'])){
            header('location:signUp.php');
            exit();
        }
    }
    public function custauth(){
    if (!isset($_SESSION['customerid'])) {
    header("Location: login.php");
    exit();
}}
    public function redirect(){
    if (isset($_SESSION['customerid'])) {
    header("Location: userhomepage.php");
    exit();
}}


    
    public static function roadside(){
        if (isset($_GET['servicetype=roadside'])){
            database::connect();
            $type=$_GET['servicetype=roadside'];
            $selectst="SELECT * FROM `services` WHERE service_type = ?";
            $q=database::$con->prepare($selectst);
             $q->bind_param('s',$type);
            $q->execute();
            $result=$q->get_result();


        }
    }
    

    




    


}