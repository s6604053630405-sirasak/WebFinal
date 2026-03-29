<?php
session_start();
require('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_SESSION['std_id'])) {
    $enroll_id = $_POST['enroll_id'];
    $course_id = $_POST['course_id'];

    // 1. ลบรายการออกจากตาราง enrollments
    $delete_sql = "DELETE FROM enrollments WHERE id = ?";
    $stmt = $conn->prepare($delete_sql);
    $stmt->bind_param("i", $enroll_id);

    if ($stmt->execute()) {
        // 2. คืนที่นั่งในตาราง courses (ลดจำนวนลง 1)
        $update_sql = "UPDATE courses SET current_seats = current_seats - 1 WHERE course_id = ?";
        $update_stmt = $conn->prepare($update_sql);
        $update_stmt->bind_param("s", $course_id);
        $update_stmt->execute();

        echo "<script>alert('ถอนรายวิชาเรียบร้อยแล้ว'); window.location='index.php';</script>";
    } else {
        echo "<script>alert('เกิดข้อผิดพลาดในการถอนรายวิชา'); window.location='index.php';</script>";
    }
}
?>