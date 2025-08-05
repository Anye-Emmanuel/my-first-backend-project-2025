<?php
include '../includes/db.php';
include '../includes/session.php';


//CRAETE student +user
if($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add'])){
 $firstName = $_POST["firstName"];
 $lastName = $_POST["lastName"];
 $email = $_POST["email"];
 $gender = $_POST["gender"];
 $lastName = $_POST["lastName"];
 $dob = $_POST["dop"];
 $pob = $_POST["pob"];
 $phone = $_POST["phone"];
 $address = $_POST["address"];
 $pass = password_hash($_POST["password"], PASSWORD_DEFAULT);
 $mattriculeNo = strtolower("BITS-" . rand(1000,9999));

 mysqli_query($conn, "INSERT INTO user (firstName,lastName,email,role,pass,gender
                       VALUES ('$firstName','$lastName','$email','student','$pass','$address')");



mysqli_query($conn, "INSERT INTO students (userID,mattriculeNo,dob,pob,phone,address)
                    VALUES ('$userID','$mattriculeNo','$dob','$pob','$phone','$address')");

}
//DELETE students(and their users)
if(isset($_GET['delete'])){
    $userID = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM users WHERE userID = $userID");
    header("location:manage_stusents.php");
}

//JOIN users + students
$students = mysqli_query($conn, "
SELECT u.userID, u.firstName, u.lastName, u.email, u.gender, s.stID, s.mattriculeNo, s.dob, s.pob,s.phone, s.address, 
FROM user u
JOIN students s ON u.userID = s.userID
");
?>

<!-- HTML: student from the student table --> 
 