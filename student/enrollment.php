<?php
include '../includes/db.php';
include '../includes/sessions.php';

$userID = $_SESSION['user_id'];
// Get students stID
$getStudent = mysqli_query($conn, "SELECT stID FROM students WHERE userID =$user_id");
$student = mysql_fetch_assac($getStudent);
$stID = $student['stID'];


//ENROLL

if($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['courseID'])){
    $courseID = $_POST['courseID'];

    //prevent duplicate enrrollment
    $check = mysql_query($conn, "SELECT * FROM enrollment WHERE stID = $stID AND courseID = $courseID");
    if(mysql_num_rows($check) == 0){
        mysql_query($conn, "INSERT INTO enrollmentc(stID,courseID) VALUES ($stID, $courseID)");

    }

    
}

//get all courses the student is not enrolled in
$availibleCourses = mysqli_query($conn, "SELECT * FROM courses 
WHERE courseID NOT IN (
SELECT courseID FROM enrollment WHERE stID = $stID 
)
");


//get enrolled courses
$enrolledCourses = mysql_query($conn, "
SELECT c.name, c.instructor
FROM course c
JOIN enrollment e ON c.coureseID= e.courseID
 WHERE e.stID = $stID
 ");
    ?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Enrole in Courses</title>
</head>
<body>
    <h2>Enrole in Courses</h2>
    <form action="" method="POST">
        <lable> Select courses:</lable><br>
        <select name="courseID" required>
            <option value="">--Select course--</option>
            <?php while ($row = mysqli_fetch_assaoc($availableCourses)) { ?>
             <option value="<?= $row['courseID'] ?>"><?= $row['name'] ?> (<?  $row['instructor'] ?>)
             </option> <?php } ?> 
          <select><br><br>
          <input type="submit" value="Entoll">
            </form>

            <h2> My Enrolled Courses</h2>
            <table border="1" cellpadding="5">
                <tr>
                    <th> Course Name</th>
                    <th>Instructor</th>
            </tr>
            <?php while ($row = mysqli_fetch_assoc($enrolledCourses)){ ?>
            <tr>
                <td><?= $row['name'] ?></td>
                <td><?= $row['instructor'] ?></td>
            </td>
           <?php } ?>
            </table>
            <br><a href="dashboard.php"><-- Back to Student Dashboard</a>
</body>
</html>