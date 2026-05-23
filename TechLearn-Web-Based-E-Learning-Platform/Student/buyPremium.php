<?php
session_start();
include('../dbConnection.php');

if(!isset($_SESSION['is_student_login'])){
  echo json_encode(['status' => 0, 'msg' => 'Not logged in']);
  exit();
}

header('Content-type: application/json');

$stu_email = $_SESSION['stuLogEmail'];
$payment_method = $_POST['payment_method'];

// Set expiry to 30 days from today
$expiry = date('Y-m-d', strtotime('+30 days'));

$sql = "UPDATE student SET is_premium=1, premium_expiry='$expiry' WHERE stu_email='$stu_email'";
if($conn->query($sql)){
  $_SESSION['is_premium'] = 1;
  echo json_encode(['status' => 1, 'msg' => 'Payment successful! You are now Premium!']);
} else {
  echo json_encode(['status' => 0, 'msg' => 'Something went wrong. Try again.']);
}
?>