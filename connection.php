<?php
error_reporting(0);
$servername = "localhost";
$username = "root";
$dbname="my_first";
$conn = mysqli_connect($servername, $username, "", $dbname);

if($conn){
    echo "Connection successful";
}
else{
    echo "No connection";
}
?>