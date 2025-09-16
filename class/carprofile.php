<?php
namespace App;
require "../vendor/autoload.php";
class carprofile {
    public function carp()
    {
        if (isset($_POST['nextbtn'])) {
            $carbrand =$_POST['brand'];
            $caryear=$_POST['caryear'];
            $fueltype = $_POST['fueltype'];
            $Lexpirydate= $_POST['exdate'];
            $tireage= $_POST['tireage'];
            $avgkm = $_POST['avgkm'];
            $oilstate =$_POST['oilstate'];
            $maintanencecheck=$_POST['check'];
            $batteryage = $_POST['batteryage'];
            $ridedistance= $_POST['rdistance'];
            $oiltype = $_POST['oiltype'];
            $enginperf = $_POST['perf'];
            database::connect();
            $insert = "INSERT INTO `vichle` VALUES (NULL,?,?,?,?,?,?,?,?,?,?,?,?)";
            $q = database::$con->prepare($insert);
            $q->bind_param('sisiiissisii',$carbrand,$caryear,$fueltype, $tireage, $Lexpirydate,$avgkm,$oilstate,$maintanencecheck,$batteryage,$oiltype,$ridedistance,$enginperf);
            $check = $q->execute();

            if ($check) {
                alerts::printmessege("successfully", 'normal');
                header('location:login.php?donesignup=1');
                ;
                
            } 
            else {
                alerts::printmessege("try again! fill all the inputs to complete your profile", 'danger');}
            
}
else{
    alerts::printmessege(" fill all the inputs to complete your profile","danger");
}









}

















}
    

















