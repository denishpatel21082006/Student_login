
<?php

$host = "localhost";
$user = "root";
$pass = "";
$db   = "demo";

$con =mysqli_connect($host,$user,$pass,$db);

if($con){
//    echo"Database Connect";
}else{
    echo" Database Not Connect";
}