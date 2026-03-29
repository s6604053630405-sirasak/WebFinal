<?php
session_start();
require('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['std_id'])) {
    $std_id = $_SESSION['std_id'];
    $course_id = $_POST['course_id'];

    $check = $conn->prepare("SELECT id FROM enrollments WHERE std_id = ? AND course_id = ?");
    $check->bind_param("ss", $std_id, $course_id);
    $check->execute();
    
    if ($check->get_result()->num_rows > 0) {
        echo "<script>alert('คุณลงทะเบียนวิชานี้ไปแล้ว'); window.location='index.php';</script>";
    } else {
        
        $conn->query("INSERT INTO enrollments (std_id, course_id) VALUES ('$std_id', '$course_id')");
        $conn->query("UPDATE courses SET current_seats = current_seats + 1 WHERE course_id = '$course_id'");
        echo "<script>alert('ลงทะเบียนสำเร็จ'); window.location='index.php';</script>";
    }
}
?>