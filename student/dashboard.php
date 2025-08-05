<?php include '../includes/session.php';?>
<?php include '../includes/db.php';?>
<?php
$currentUserID = $_SESSION['user_id'];
$result = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT firstName, lastName 
FROM users WHERE userID = $currentUserID
"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Student Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h2> Welcome to student Dashboard</h2>
    <p> Hello, <?= $result['firstName'] . ' ' . $result['lastName'] ?>!</p>

    <ul>
        <li><a href="enroll.php">Enroll in course</a></li>
        <li><a href="submit_feedbacks.php">submit feedbacks</a></li>
        <li><a href="view_feedbacks.php">view feedbacks</a></li>
        <li><a href="../auth/logout.php">Logout</a></li>
</ul>
</body>
</html>