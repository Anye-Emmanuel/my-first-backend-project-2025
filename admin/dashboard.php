<?php 
include '../includes/session.php';
include '../includes/db.php';

$currentUserID = $_SESSION['user_id'];
$result = mysqli_fetch_assoc(mysqli_query($conn,"
SELECT firstName, lastName 
FROM users WHERE userID = $currentUserID
"));
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
    <h2> Welcome to Admin Dashboard</h2>
<p> Hello, <?= $result['firstName'] . ' ' . $result['lastName'] ?>!</p>

    <ul>
        <li><a href="manage_students.php">Manage students </a></li>
        <li><a href="Manage_courses.php">Manage courses</a></li>
        <li><a href="view_feedbacks.php">View Feedbacks</a></li>
        <li><a href="../auth/logout.php">Logout</a></li>
</ul>
</body>
</html>