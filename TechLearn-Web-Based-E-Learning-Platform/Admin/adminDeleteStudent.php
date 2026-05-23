<?php
session_start();
include('../dbConnection.php');
if(!isset($_SESSION['is_admin_login'])){ echo json_encode(['status'=>0]); exit(); }
header('Content-type: application/json');
$stu_id = $_POST['stu_id'];
$conn->query("DELETE FROM courseorder WHERE stu_email=(SELECT stu_email FROM student WHERE stu_id='$stu_id')");
if($conn->query("DELETE FROM student WHERE stu_id='$stu_id'")){
  echo json_encode(['status'=>1]);
} else {
  echo json_encode(['status'=>0]);
}
?>
