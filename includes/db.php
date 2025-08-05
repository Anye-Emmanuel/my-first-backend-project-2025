<?php
$host = "localhost";
$dbname = "student_mgmt_system";
$username = "root";
$password = "";


//create connection
$conn = mysqli_connect($host, $username, $password, $dbname);


//check connection
if(!$conn){
    die("connection failed:" . mysqli_connect_error());

}
//echo "Database connected successfully";
?>