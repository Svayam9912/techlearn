<?php
session_start();
include('../dbConnection.php');

if(!isset($_SESSION['is_student_login'])){
  echo json_encode(['status' => 0]);
  exit();
}

header('Content-type: application/json');

$stu_email = $_SESSION['stuLogEmail'];
$sql = "UPDATE student SET is_premium=0, premium_expiry=NULL WHERE stu_email='$stu_email'";
if($conn->query($sql)){
  $_SESSION['is_premium'] = 0;
  echo json_encode(['status' => 1]);
} else {
  echo json_encode(['status' => 0]);
}
?>
