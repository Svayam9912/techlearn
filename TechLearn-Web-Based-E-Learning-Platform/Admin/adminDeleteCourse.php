<?php
session_start();
include('../dbConnection.php');
if(!isset($_SESSION['is_admin_login'])){ echo json_encode(['status'=>0]); exit(); }
header('Content-type: application/json');
$course_id = $_POST['course_id'];
$conn->query("DELETE FROM lesson WHERE course_id='$course_id'");
$conn->query("DELETE FROM courseorder WHERE course_id='$course_id'");
if($conn->query("DELETE FROM course WHERE course_id='$course_id'")){
  echo json_encode(['status'=>1]);
} else {
  echo json_encode(['status'=>0]);
}
?>
