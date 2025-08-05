<?php
include '../includes/db';
include '../includes/session.php';
$userID = $_SESSION["user_id"];
$student = mysqli_fetch_assoc(mysqli_query($conn, "SELECT stID FROM students WHERE userID = $userID"));
$stID = $student['stID'];


$feedbacks = mysqli_query($conn, "
SELECT f.fID, f.message, f.rating, f.feedbackDate, c.nam AS courseName, r.message AS response,r.resDate
FROM feedbacks f
JOIN courses c ON f.courseID = c.courseID
LEFT JOIN responses r ON f.fID = r.fID
WHERE f.stID = $stISD
ORDER BY f.feedbackDate DESC
");

?>