<?php
session_start();
include('../dbConnection.php');

if(!isset($_SESSION['is_student_login'])){
  echo json_encode(0);
  exit();
}

header('Content-type: application/json');

$stu_email = $_SESSION['stuLogEmail'];
$course_id = $_POST['course_id'];

// Check if already enrolled
$check = $conn->query("SELECT * FROM courseorder WHERE stu_email='$stu_email' AND course_id='$course_id'");
if($check->num_rows > 0){
  echo json_encode(1);
  exit();
}

// Get course name
$course = $conn->query("SELECT course_name FROM course WHERE course_id='$course_id'")->fetch_assoc();
$course_name = $course['course_name'];

$sql = "INSERT INTO courseorder (stu_email, course_id) VALUES ('$stu_email', '$course_id')";
if($conn->query($sql)){
  echo json_encode(1);
} else {
  echo json_encode(0);
}
?>