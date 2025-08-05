<?php
include '../includes/db.php';
session_start();



if($_SERVER["REQUEST_METHOD"] == "POST"){
    $email = $_POST["email"];
    $password = $_POST["password"];


    $result = mysqli_query($conn, "SELECT *FROM users WHERE email ='$email'");
    if($row = mysqli_fetch_assoc($result)){
     if(password_verify($password, $row['pass'])){
        $_SESSION['user_id'] = $row['userID'];
        $_SESSION['role'] = $row['role'];


        if($row['role'] === 'admin'){
            header("location: ../admin/dashboard.php");
        }
        else{
            header("location: ../student/dashboard.php");
        }
        
      }
      else{
        echo "invalid password.";
      }
    }
    else{
        echo "user not found.";
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Login</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h2>login</h2>
<form method="POST" action="">
     Email: <input type ="email" name="email" required><br><br>
     password: <input type ="password" name="password" required><br><br> 
     <input type="submit" value="Login">
</form>
<p> Dont't have an account? <a href ="register.php">Register here </a></p> 
</body>
</html>