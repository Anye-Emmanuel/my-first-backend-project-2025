<?php
include '../includes/db.php';
include '../includes/session.php';


$fID = $_GET['fID'] ?? null;

if(!$fID){
    die("Feedback ID missing.");

}

//handle submission
if($_SESSION["REQUEST_METHOD"] == "POST"){
    $msg = $_POST["message"];
    mysql_query($conn, "INSERT INTO responses (fID, message) VALUES ($fID, '$msg')");
    header("location: view_feedbacks.php");
    exit();

}

//fetch feedback

$feedback = mysqli_fetch_assoc(mysqli_query($conn, "
SELECT f.message AS feedback, f.raring, f.feedbackDate,
        u.firstNmae u.lastName, c.name AS courseName
        FROM feedbacks f
        JOIN students s ON f.stID =s.stID
        JOIN users u ON s.userID = u.userID
        JOIN courses c ON f.courseID = c. courseID
        WHERE f.fID = $fID
        "));
?>