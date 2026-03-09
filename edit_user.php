<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

if (!isset($_GET['id'])) {
    echo "ไม่พบผู้ใช้ที่ต้องการแก้ไข";
    exit;
}

$id = intval($_GET['id']);
$sql = "SELECT * FROM users WHERE id = $id";
$result = $conn->query($sql);

if ($result->num_rows === 0) {
    echo "ไม่พบข้อมูลผู้ใช้";
    exit;
}

$user = $result->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $fullname   = $conn->real_escape_string($_POST['fullname']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $email      = $conn->real_escape_string($_POST['email']);
    $role       = $conn->real_escape_string($_POST['role']);

    $update_sql = "
        UPDATE users 
        SET student_id='$student_id',
            fullname='$fullname',
            phone='$phone',
            email='$email',
            role='$role'
        WHERE id=$id
    ";

    if ($conn->query($update_sql) === TRUE) {
        echo "<script>alert('อัปเดตข้อมูลสำเร็จ'); window.location='users.php';</script>";
        exit;
    } else {
        echo "เกิดข้อผิดพลาด: " . $conn->error;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<title>แก้ไขข้อมูลผู้ใช้</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@400;500;600&display=swap" rel="stylesheet">
<style>
body {
    font-family: "Prompt", sans-serif;
    background: linear-gradient(135deg, #fff8f0 0%, #ffffff 100%);
    margin: 0;
    padding: 0;
}

.container {
    max-width: 450px;
    margin: 60px auto;
    background: #fff;
    padding: 30px 35px;
    border-radius: 16px;
    box-shadow: 0 8px 22px rgba(0,0,0,0.08);
    border: 1px solid #fde68a;
}

h2 {
    text-align: center;
    color: #d97706;
    margin-bottom: 25px;
}

label {
    display: block;
    margin-top: 12px;
    font-weight: 500;
    color: #374151;
}

input, select {
    width: 100%;
    padding: 10px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 8px;
    font-size: 16px;
    box-sizing: border-box;
}

button.submit {
    width: 100%;
    padding: 12px;
    margin-top: 20px;
    background: linear-gradient(135deg, #f59e0b, #f97316);
    color: white;
    border: none;
    border-radius: 8px;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
    font-weight: 500;
}

button.submit:hover {
    background: linear-gradient(135deg, #ea580c, #c2410c);
    transform: translateY(-2px);
}

a.back {
    display: block;
    text-align: center;
    margin-top: 18px;
    text-decoration: none;
    color: white;
    background: #6b7280;
    padding: 10px;
    border-radius: 8px;
    transition: 0.3s;
}

a.back:hover {
    background: #4b5563;
}
</style>
</head>
<body>

<div class="container">
    <h2>แก้ไขข้อมูลผู้ใช้</h2>

    <form method="POST">
        <label>รหัสนักเรียน</label>
        <input type="text" name="student_id" value="<?php echo htmlspecialchars($user['student_id']); ?>" required>

        <label>ชื่อ-นามสกุล</label>
        <input type="text" name="fullname" value="<?php echo htmlspecialchars($user['fullname']); ?>" required>

        <label>เบอร์โทร</label>
        <input type="text" name="phone" value="<?php echo htmlspecialchars($user['phone']); ?>" required>

        <label>อีเมล</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required>

        <label>สิทธิ์</label>
        <select name="role">
            <option value="user" <?php if($user['role']=='user') echo 'selected'; ?>>user</option>
            <option value="admin" <?php if($user['role']=='admin') echo 'selected'; ?>>admin</option>
        </select>

        <button type="submit" class="submit">บันทึกการแก้ไข</button>
    </form>

    <a href="users.php" class="back">⬅ กลับไปหน้ารายชื่อผู้ใช้</a>
</div>

</body>
</html>
