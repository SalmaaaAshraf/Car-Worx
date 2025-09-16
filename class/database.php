<?php
namespace App;
use mysqli;
class database
{
    private static string $host='localhost';
    private static string $username='root';
    private static string $dbname='car worx';
    private static string $password='';
    public static mysqli $con;
    public static function connect()
    {
        self::$con =mysqli_connect(self::$host,self::$username,self::$password,self::$dbname);

    }
    public static function check(){
        if(! self::$con){
            echo "!";
        }
        else{
            echo '';
        }

    }

}?>


