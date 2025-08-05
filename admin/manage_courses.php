<?php
include '../includes/db.php';
include '../includes/session.php'; //ensure admins is logged in 

//CREATE courses
if($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['add'])){
    $name = $_POST["name"];
    $description = $_POST["description"];
    $instructor = $_POST["instructor"];


    mysqli_query($conn, "INSERT INTO courses (name,description,instuctor)
                          VALUES ('$name', '$description','$instructor')");

}

//DELETE Course
if(isset($_GET['delete'])){
    $id = $_GET['delete'];
    mysqli_query($conn, "DELETE FROM courses WHERE courseID = $id");
    header("location: manage_courses.php");

}

//READ ALL Courses
$courses = mysqli_query ($conn, "SELECT * FROM courses");
?>
<!-- HTML; form to add courses and display table of all courses -->