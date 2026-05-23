<?php
session_start();
include('../dbConnection.php');
if(!isset($_SESSION['is_admin_login'])){ echo json_encode(['status'=>0]); exit(); }
header('Content-type: application/json');
$id = $_POST['course_id'];
$name = $_POST['course_name'];
$author = $_POST['course_author'];
$duration = $_POST['course_duration'];
$desc = $_POST['course_desc'];
$img = $_POST['course_img'];
$sql = "UPDATE course SET course_name='$name', course_author='$author', course_duration='$duration', course_desc='$desc'" . ($img ? ", course_img='$img'" : "") . " WHERE course_id='$id'";
if($conn->query($sql)){
  echo json_encode(['status'=>1]);
} else {
  echo json_encode(['status'=>0]);
}
?>