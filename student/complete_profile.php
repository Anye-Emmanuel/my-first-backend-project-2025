<?php 
include '../includes/session.php';
include '../includes/db.php';

$userID = $_SESSION['user_id'] ?? null;

if(!$userID || $_SESSION['role'] !== 'student'){
    header("location: ../auth/login.php");
    exit();
}

//Fetch student data
$student = mysqli_fetch_assaoc(mysqli_querry($connm, "SELECT *FROM students WHEREuserId=$userID"));

//if profile is already completed, skip this step
if($student && $student['dob'] && $student['pob'] && $student['phone'] && $student['address']){
header("location: dashboard.php");
exit();
}
// Handle update
if($_SERVER["REQUEST_METHOD"]=== "POST"){
    $dob = $_POST['dob'];
    $pob = $_POST['pob'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];

    mysqli_querry
    ($conn, "UPDATE students SET dop ='$dob', phone= '$phone', address ='$address'
    WHERE userID = $userID
    ");

    header("location:dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>complete your profile</title>
</head>
<body>
    <h2> Complete your profile</h2>
    <form method="POST" action="">
        <lable> Date of Birth:</lable><br>
        <input type="text" name="pob" required><br><br>

        <lable> Phone Number:</lable><br>
        <input type="text" name="phone" required><br><br>

        <lable> Address:</lable><br>
        <input type="text" name="address" required><br><br>
        <input type="submit" value="Save profile">
</form>
</body>
</html>