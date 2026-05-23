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

$sql = "DELETE FROM courseorder WHERE stu_email='$stu_email' AND course_id='$course_id'";
if($conn->query($sql)){
  echo json_encode(1);
} else {
  echo json_encode(0);
}
?>
