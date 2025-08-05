<?php
include '../includes/db.php';
include '../includes/session.php';


$userID = $_SESSION['user_id'];
$stQuery = mysqli_query($conn, "SELECT stID FROM students WHERE userID = $userId ");
$student = mysqli_fetch_assoc($stQuery);
$stID = $student['stID'];


// submit feedbacks

if($_SERVER["REQUEST_METHOD"] === "POST"){
    $courseID = $_POST['courseID'];
    $message = $_POST['message'];
    $rating = $_POST['rating'];


    mysqli_query($conn, "INSERT INTO feedbacks (message, rating, stID,courseID)
                          VALUES ('$message','$rating','$stID','$courseID)");

}

//fetch only enrolled courses
$courses = mysqli_query($conn, "
SELECT c.courseID, c.name 
FROM courses c
JOIN enrollment e ON c.courseID = e. courseID
WHERE e.stID = $stID
");
?>