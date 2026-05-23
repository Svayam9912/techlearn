<?php
session_start();
include('../dbConnection.php');

if(!isset($_SESSION['is_student_login'])){
  echo json_encode([]);
  exit();
}

header('Content-type: application/json');

$course_id = $_GET['course_id'];
$stu_email = $_SESSION['stuLogEmail'];

// Get premium status
$prem = $conn->query("SELECT is_premium FROM student WHERE stu_email='$stu_email'")->fetch_assoc();
$is_premium = $prem['is_premium'] ?? 0;

$sql = "SELECT * FROM lesson WHERE course_id='$course_id' ORDER BY lesson_id ASC";
$result = $conn->query($sql);
$lessons = [];
$i = 0;
while($row = $result->fetch_assoc()){
  $i++;
  // First 2 lessons are always free, rest need premium
  if($i <= 2 || $is_premium == 1){
    $row['locked'] = false;
  } else {
    $row['locked'] = true;
  }
  $lessons[] = $row;
}
echo json_encode(['lessons' => $lessons, 'is_premium' => $is_premium]);
?>