<?php
session_start();
include('../dbConnection.php');
if(!isset($_SESSION['is_admin_login'])){ echo json_encode(['status'=>0]); exit(); }
header('Content-type: application/json');

$name = $_POST['course_name'];
$author = $_POST['course_author'];
$duration = $_POST['course_duration'];
$desc = $_POST['course_desc'];
$img = $_POST['course_img'] ?: '../image/courseimg/default.jpg';
$lessons_json = $_POST['lessons'] ?? '[]';
$lessons = json_decode($lessons_json, true);

$sql = "INSERT INTO course (course_name, course_author, course_duration, course_desc, course_img) VALUES ('$name','$author','$duration','$desc','$img')";
if($conn->query($sql)){
  $course_id = $conn->insert_id;
  // Insert lessons
  foreach($lessons as $l){
    $lname = $conn->real_escape_string($l['name']);
    $ldesc = $conn->real_escape_string($l['desc']);
    $llink = $conn->real_escape_string($l['link']);
    $conn->query("INSERT INTO lesson (lesson_name, lesson_desc, lesson_link, course_id, course_name) VALUES ('$lname','$ldesc','$llink','$course_id','$name')");
  }
  echo json_encode(['status'=>1, 'course_id'=>$course_id]);
} else {
  echo json_encode(['status'=>0]);
}
?>