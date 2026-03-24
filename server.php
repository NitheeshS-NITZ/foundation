<?php
$hostname = 'localhost';
$username = 'root';
$password = '';
$database = 'rahul';
$con = mysqli_connect($hostname, $username, $password, $database);
if ($con) {
    //echo "DATABASE Connnected successfully";
}else {
    echo "DATABASE Conecected failed".mysqli_connect_error();
}
?>
