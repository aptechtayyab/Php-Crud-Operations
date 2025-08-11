<?php
include "db.php";
$idtobeDeleted = $_GET["id"];

$studentDataQuery = "select student_image from students where student_id = $idtobeDeleted;";

$student_image = mysqli_query($connection, $studentDataQuery);
$student_image = mysqli_fetch_assoc($student_image);
$imageToBeDeleted = $student_image["student_image"];
$filePath = "images/" . $imageToBeDeleted;
if (file_exists($filePath)) {
    unlink($filePath);
}
$query = "DELETE FROM students WHERE student_id = $idtobeDeleted;";
$response = mysqli_query($connection, $query);
if ($response) {
    header("Location: read.php");
} else {
    echo "<script>alert('Error')</script>";
    header("Location: read.php");
}
