<?php
session_start();
require('connect.php');

// ตรวจสอบว่า Login หรือยัง
if (!isset($_SESSION['std_id'])) {
    header("Location: login.php");
    exit();
}

// SQL JOIN เพื่อดึงชื่ออาจารย์และตึก (อ้างอิงตามรูปตารางของคุณ)
$sql = "SELECT c.*, i.inst_name, r.building 
        FROM courses c 
        LEFT JOIN instructors i ON c.instructor_id = i.inst_id 
        LEFT JOIN rooms r ON c.room_id = r.room_id";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <title>ระบบลงทะเบียนเรียน</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="nav">
        <div class="user-info">
            <strong>นักศึกษา:</strong> <?php echo $_SESSION['full_name']; ?> 
            (<?php echo $_SESSION['std_id']; ?>) | 
            <strong>สาขา:</strong> <?php echo $_SESSION['major']; ?>
        </div>
        <a href="logout.php" class="btn-logout">ออกจากระบบ</a>
    </div>

    <div class="container">
        <h2>รายวิชาที่เปิดสอน</h2>
        <table>
            <thead>
                <tr>
                    <th>รหัสวิชา</th>
                    <th>ชื่อวิชา</th>
                    <th>หน่วยกิต</th>
                    <th>อาจารย์ผู้สอน</th>
                    <th>ห้อง (ตึก)</th>
                    <th>ที่ว่าง</th>
                    <th>ลงทะเบียน</th>
                </tr>
            </thead>
            <tbody>
                <?php while($row = $result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $row['course_id']; ?></td>
                    <td><?php echo $row['course_name']; ?></td>
                    <td><?php echo $row['credits']; ?></td>
                    <td><?php echo $row['inst_name']; ?></td>
                    <td><?php echo $row['room_id']; ?> (<?php echo $row['building']; ?>)</td>
                    <td><?php echo $row['current_seats']; ?>/<?php echo $row['max_seats']; ?></td>
                    <td>
                        <form action="enroll.php" method="POST">
                            <input type="hidden" name="course_id" value="<?php echo $row['course_id']; ?>">
                            <button type="submit" class="btn-reg" 
                                <?php echo ($row['current_seats'] >= $row['max_seats']) ? 'disabled' : ''; ?>>
                                ลงทะเบียน
                            </button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    <div class="container" style="margin-top: 50px; border-top: 4px solid #ff7800;">
    <h2 style="color: #e65c00;">รายการวิชาที่ลงทะเบียนแล้ว</h2>
    <table>
        <thead>
            <tr style="background-color: #fff5f0;">
                <th>รหัสวิชา</th>
                <th>ชื่อวิชา</th>
                <th>หน่วยกิต</th>
                <th>ดำเนินการ</th>
            </tr>
        </thead>
        <tbody>
            <?php
            $std_id = $_SESSION['std_id'];
            // ดึงข้อมูลวิชาที่นักศึกษาคนนี้ลงทะเบียนไว้
            $enrolled_sql = "SELECT e.id as enroll_id, c.course_id, c.course_name, c.credits 
                             FROM enrollments e
                             JOIN courses c ON e.course_id = c.course_id
                             WHERE e.std_id = '$std_id'";
            $enrolled_result = $conn->query($enrolled_sql);

            if ($enrolled_result->num_rows > 0) {
                while($item = $enrolled_result->fetch_assoc()): ?>
                <tr>
                    <td><?php echo $item['course_id']; ?></td>
                    <td><?php echo $item['course_name']; ?></td>
                    <td><?php echo $item['credits']; ?></td>
                    <td>
                        <form action="drop.php" method="POST" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการถอนวิชานี้?')">
                            <input type="hidden" name="enroll_id" value="<?php echo $item['enroll_id']; ?>">
                            <input type="hidden" name="course_id" value="<?php echo $item['course_id']; ?>">
                            <button type="submit" class="btn-drop">ถอนรายวิชา</button>
                        </form>
                    </td>
                </tr>
                <?php endwhile; 
            } else {
                echo "<tr><td colspan='4' style='text-align:center;'>ยังไม่ได้ลงทะเบียนวิชาใดๆ</td></tr>";
            }
            ?>
        </tbody>
    </table>
    </div>
</body>
</html>