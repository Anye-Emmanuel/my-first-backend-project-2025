<?php
include'../includes/db.php';
session_start();


if($_SERVER["REQUEST_METHOD"] === "POST"){
    $first = trim($_POST["firstName"]);
    $last = trim($_POST["lastName"]);
    $email = trim($_POST["email"]);
    $gender = ($_POST["gender"]);
    $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);

    //check if email exist
    $check = mysqli_query($conn,"SELECT * FROM users WHERE email='$email'");
    if(mysqli_num_rows($check) > 0){
        echo "Email already in use";
    }
    else{
        mysqli_query($conn, "INSERT INTO users (firstName, lastName, email,role,pass,gender)
             VALUES ('$first','$last','$email','student','$pass','$gender')");


        $userID = mysqli_insert_id($conn);
        $mattriculeNo = strtoupper("BITS" . ran(1000,9999));


        mysqli_query($conn, "INSERT INTO students (userID,mattriculeNo)
                            VALUES('$userID', '$mattriculeNo')");

        $_SESSION['user_id'] = $userID;
        $_SESSION['role'] = 'student';
        header("Location: ../auth/login.php");                    
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>STUDENT REGISTRATION</tatle>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
   <h2>Register as a student</h2>
   <form method="POST" action="">
     First Name: <input type ="text" name="firstName" required><br><br> 
     Last Name: <input type ="text" name="lastName" required><br><br> 
     Email: <input type ="email" name="email" required><br><br>
     password: <input type ="password" name="password" required><br><br>  
     Gender :
     <select name="gender" required>
        <option value="">--Select--</option>
        <option value="Male">Male</option>  
        <option value="Female">Female</option>
</select><br><br>


     <input type="submit" value="Register">
</form>
<p> Already have an account? <a href="login.php">Login here </a></p>
</body>
</html>