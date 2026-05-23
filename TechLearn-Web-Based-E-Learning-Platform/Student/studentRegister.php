<?php
session_start();
include('../dbConnection.php');

header('Content-type: application/json');

if(isset($_POST['register'])){
  $stu_name = $_POST['stu_name'];
  $stu_email = $_POST['stu_email'];
  $stu_pass = $_POST['stu_pass'];
  $stu_occ = $_POST['stu_occ'];

  // Check if email already exists
  $check = $conn->query("SELECT stu_id FROM student WHERE stu_email='$stu_email'");
  if($check->num_rows > 0){
    echo json_encode(['status' => 0, 'msg' => 'Email already registered!']);
    exit();
  }

  $stu_img = '../image/stu/student1.jpg';
  $sql = "INSERT INTO student (stu_name, stu_email, stu_pass, stu_occ, stu_img) VALUES ('$stu_name', '$stu_email', '$stu_pass', '$stu_occ', '$stu_img')";

  if($conn->query($sql)){
    echo json_encode(['status' => 1, 'msg' => 'Account created successfully!']);
  } else {
    echo json_encode(['status' => 0, 'msg' => 'Registration failed. Try again.']);
  }
}
?>
