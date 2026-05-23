<?php 
session_start();
include('../dbConnection.php');

header('Content-type: application/json');

if(isset($_POST['checkLogemail']) && isset($_POST['stuLogEmail']) && isset($_POST['stuLogPass'])){
  $stuLogEmail = $_POST['stuLogEmail'];
  $stuLogPass = $_POST['stuLogPass'];
  
  $sql = "SELECT stu_id, stu_name, stu_email FROM student WHERE stu_email='$stuLogEmail' AND stu_pass='$stuLogPass'";
  $result = $conn->query($sql);
  
  if($result === false){
    echo json_encode(0);
    exit();
  }
  
  $row = $result->num_rows;
  
  if($row === 1){
    $data = $result->fetch_assoc();
    $_SESSION['is_student_login'] = true;
    $_SESSION['stuLogEmail'] = $stuLogEmail;
    $_SESSION['stu_id'] = $data['stu_id'];
    $_SESSION['stu_name'] = $data['stu_name'];
    echo json_encode(1);
  } else {
    echo json_encode(0);
  }
}
?>