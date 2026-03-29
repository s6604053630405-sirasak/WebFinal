<?php
session_start();
require('connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $std_id = $_POST['std_id'];
    $password = $_POST['password'];

    $stmt = $conn->prepare("SELECT * FROM students WHERE std_id = ? AND password = ?");
    $stmt->bind_param("ss", $std_id, $password);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($row = $result->fetch_assoc()) {
        $_SESSION['std_id'] = $row['std_id'];
        $_SESSION['major'] = $row['major'];
        $_SESSION['full_name'] = $row['title'] . $row['name'] . " " . $row['surname'];
        header("Location: index.php");
        exit();
    } else {
        $error = "รหัสนักศึกษาหรือรหัสผ่านไม่ถูกต้อง!";
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <link rel="stylesheet" href="style.css">
    <title>เข้าสู่ระบบ</title>
</head>
<body class="login-page"> <div class="login-container">
        <div class="login-card">
            <h2 style="color: #ff7800; margin-bottom: 30px;">Student Login</h2>
            
            <?php if(isset($error)) echo "<p style='color:red; margin-bottom: 15px;'>$error</p>"; ?>
            
            <form method="POST">
                <input type="text" name="std_id" placeholder="รหัสนักศึกษา" required>
                <input type="password" name="password" placeholder="รหัสผ่าน" required>
                <button type="submit" class="btn-login">เข้าสู่ระบบ</button>
            </form>
            
            <p style="margin-top: 20px; font-size: 0.8rem; color: #888;">
                ระบบลงทะเบียนเรียนออนไลน์ v1.0
            </p>
        </div>
    </div>
</body>
</html>