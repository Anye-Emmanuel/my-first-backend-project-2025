<?php
include '../includes/db.php';
include '../includes/session.php';


//Get all feedbacks with students + couse + response info
$feedbacks = mysql_query($conn, "
SELECT f.fID, f.message AS feedbacks, f.rating, f.feedbackDate,
        c.name AS courseName,
        s.mattriculeNo,
        u.firstName, u.lastName,
        r.message AS response,r.restDate
        FROM feedbacks f
        JOIN students s ON f.stID = s.stID
        JOIN users u ON s.userID = u.userID
        JOIN courses c ON f.courseID = c.couseID
        LEFT JOIN responses r ON f.fID = r.fID
        ORDER BY f.feedbackDate DESC
        ");
?>