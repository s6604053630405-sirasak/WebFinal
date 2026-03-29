<?php
session_start(); // 1. ต้อง start ก่อนเพื่อให้ PHP รู้ว่าจะจัดการ Session ก้อนไหน

// 2. ล้างค่าตัวแปร Session ทั้งหมดที่มี (เช่น std_id, full_name)
session_unset(); 

// 3. ทำลาย Session นั้นทิ้งอย่างถาวรจากเซิร์ฟเวอร์
session_destroy(); 

// 4. ส่งผู้ใช้งานกลับไปยังหน้า Login ทันที
header("Location: login.php");
exit();
?>