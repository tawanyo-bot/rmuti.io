<?php
session_start();
include 'db.php';

// ถ้าเป็นการส่งข้อมูลจาก fetch
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);
    $student_id = $conn->real_escape_string($data['student_id']);
    $fullname = $conn->real_escape_string($data['fullname']);
    $phone = $conn->real_escape_string($data['phone']);
    $email = $conn->real_escape_string($data['email']);
    $password = password_hash($data['password'], PASSWORD_DEFAULT);

    // ตรวจสอบว่ามีอีเมลหรือรหัสนักศึกษานี้แล้วหรือยัง
    $check = $conn->query("SELECT * FROM users WHERE email='$email' OR student_id='$student_id'");
    if ($check->num_rows > 0) {
        echo json_encode(["success" => false, "message" => "บัญชีนี้มีอยู่แล้ว"]);
        exit();
    }

    // เพิ่มข้อมูลใหม่ พร้อม role = user
    $sql = "INSERT INTO users (student_id, fullname, phone, email, password, created_at, role)
            VALUES ('$student_id', '$fullname', '$phone', '$email', '$password', NOW(), 'user')";

    if ($conn->query($sql)) {
        echo json_encode(["success" => true, "message" => "สมัครสมาชิกสำเร็จ!"]);
    } else {
        echo json_encode(["success" => false, "message" => "เกิดข้อผิดพลาด: " . $conn->error]);
    }
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>สมัครสมาชิก | ระบบเบิกเงิน RMUTI</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
* {
    margin: 0;
    padding: 0;
    box-sizing: border-box;
}

body {
    font-family: 'Prompt', sans-serif;
    background: linear-gradient(135deg, #f8f9ff 0%, #eef2ff 100%);
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
    padding: 20px;
    position: relative;
    overflow-x: hidden;
}

/* พื้นหลังอนิเมชั่น */
.background-animation {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    z-index: -1;
    overflow: hidden;
}

.floating-element {
    position: absolute;
    border-radius: 10px;
    opacity: 0.1;
    animation: float 20s infinite linear;
}

.floating-element:nth-child(1) {
    width: 80px;
    height: 80px;
    background: #4f46e5;
    top: 10%;
    left: 5%;
    animation-delay: 0s;
}

.floating-element:nth-child(2) {
    width: 120px;
    height: 120px;
    background: #10b981;
    top: 20%;
    right: 10%;
    animation-delay: -5s;
    animation-duration: 25s;
}

.floating-element:nth-child(3) {
    width: 60px;
    height: 60px;
    background: #f59e0b;
    bottom: 15%;
    left: 15%;
    animation-delay: -10s;
    animation-duration: 18s;
}

.floating-element:nth-child(4) {
    width: 100px;
    height: 100px;
    background: #ec4899;
    bottom: 25%;
    right: 20%;
    animation-delay: -15s;
    animation-duration: 22s;
}

@keyframes float {
    0%, 100% {
        transform: translateY(0) rotate(0deg);
    }
    33% {
        transform: translateY(-30px) rotate(120deg);
    }
    66% {
        transform: translateY(20px) rotate(240deg);
    }
}

/* Container */
.container {
    display: flex;
    width: 100%;
    max-width: 1000px;
    background: white;
    border-radius: 24px;
    overflow: hidden;
    box-shadow: 0 20px 60px rgba(0, 0, 0, 0.1);
    position: relative;
}

/* Side Panel */
.side-panel {
    flex: 1;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: white;
    padding: 50px 40px;
    display: flex;
    flex-direction: column;
    justify-content: center;
    position: relative;
    overflow: hidden;
}

.side-panel::before {
    content: '';
    position: absolute;
    width: 200%;
    height: 200%;
    background: radial-gradient(circle, rgba(255,255,255,0.1) 1px, transparent 1px);
    background-size: 30px 30px;
    top: -50%;
    left: -50%;
    animation: moveBackground 20s linear infinite;
}

@keyframes moveBackground {
    0% {
        transform: translate(0, 0);
    }
    100% {
        transform: translate(30px, 30px);
    }
}

.logo-container {
    display: flex;
    align-items: center;
    margin-bottom: 30px;
    position: relative;
    z-index: 2;
}

.logo {
    width: 60px;
    height: 60px;
    margin-right: 15px;
    background: white;
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
}

.logo i {
    font-size: 28px;
    color: #4f46e5;
}

.logo-text h1 {
    font-size: 24px;
    font-weight: 700;
    margin-bottom: 5px;
}

.logo-text p {
    font-size: 14px;
    opacity: 0.9;
}

.side-content {
    position: relative;
    z-index: 2;
}

.side-content h2 {
    font-size: 28px;
    font-weight: 700;
    margin-bottom: 15px;
    line-height: 1.3;
}

.side-content p {
    font-size: 15px;
    margin-bottom: 30px;
    opacity: 0.9;
    line-height: 1.6;
}

.features {
    margin-top: 30px;
}

.feature {
    display: flex;
    align-items: center;
    margin-bottom: 18px;
}

.feature i {
    font-size: 18px;
    margin-right: 15px;
    background: rgba(255, 255, 255, 0.2);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
}

.feature-text h4 {
    font-size: 15px;
    font-weight: 600;
    margin-bottom: 4px;
}

.feature-text p {
    font-size: 13px;
    margin: 0;
    opacity: 0.8;
}

/* Form Panel */
.form-panel {
    flex: 1.2;
    padding: 50px 50px;
    position: relative;
}

.back-home {
    position: absolute;
    top: 30px;
    right: 30px;
    color: #6b7280;
    font-size: 14px;
    display: flex;
    align-items: center;
    text-decoration: none;
    transition: color 0.3s;
}

.back-home i {
    margin-right: 8px;
}

.back-home:hover {
    color: #4f46e5;
}

.form-header {
    margin-bottom: 35px;
}

.form-header h2 {
    font-size: 28px;
    font-weight: 700;
    color: #1f2937;
    margin-bottom: 10px;
}

.form-header p {
    color: #6b7280;
    font-size: 15px;
}

.form-container {
    width: 100%;
}

.form-group {
    margin-bottom: 22px;
    position: relative;
}

.form-group label {
    display: block;
    font-size: 14px;
    font-weight: 500;
    color: #374151;
    margin-bottom: 8px;
}

.input-with-icon {
    position: relative;
}

.input-with-icon i {
    position: absolute;
    left: 16px;
    top: 50%;
    transform: translateY(-50%);
    color: #9ca3af;
    font-size: 18px;
}

.input-with-icon input {
    width: 100%;
    padding: 16px 16px 16px 50px;
    border: 2px solid #e5e7eb;
    border-radius: 12px;
    font-size: 16px;
    font-family: 'Prompt', sans-serif;
    transition: all 0.3s;
    background-color: #f9fafb;
}

.input-with-icon input:focus {
    outline: none;
    border-color: #4f46e5;
    background-color: white;
    box-shadow: 0 0 0 4px rgba(79, 70, 229, 0.1);
}

.input-with-icon input:focus + i {
    color: #4f46e5;
}

.password-toggle {
    position: absolute;
    right: 16px;
    top: 50%;
    transform: translateY(-50%);
    background: none;
    border: none;
    color: #9ca3af;
    cursor: pointer;
    font-size: 18px;
    z-index: 10;
}

.password-toggle:hover {
    color: #4f46e5;
}

.form-footer {
    display: flex;
    align-items: center;
    margin-top: 15px;
    margin-bottom: 25px;
}

.remember-me {
    display: flex;
    align-items: center;
}

.remember-me input {
    margin-right: 8px;
    width: 18px;
    height: 18px;
    accent-color: #4f46e5;
}

.remember-me label {
    font-size: 14px;
    color: #6b7280;
    cursor: pointer;
}

.submit-btn {
    width: 100%;
    padding: 18px;
    background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
    color: white;
    border: none;
    border-radius: 12px;
    font-size: 16px;
    font-weight: 600;
    font-family: 'Prompt', sans-serif;
    cursor: pointer;
    transition: all 0.3s;
    display: flex;
    align-items: center;
    justify-content: center;
    margin-bottom: 25px;
    box-shadow: 0 10px 20px rgba(79, 70, 229, 0.2);
}

.submit-btn i {
    margin-left: 10px;
    transition: transform 0.3s;
}

.submit-btn:hover {
    transform: translateY(-2px);
    box-shadow: 0 15px 30px rgba(79, 70, 229, 0.3);
}

.submit-btn:hover i {
    transform: translateX(5px);
}

.submit-btn:active {
    transform: translateY(0);
}

.login-link {
    text-align: center;
    font-size: 15px;
    color: #6b7280;
    padding-top: 20px;
    border-top: 1px solid #e5e7eb;
}

.login-link a {
    color: #4f46e5;
    text-decoration: none;
    font-weight: 600;
    margin-left: 5px;
    transition: color 0.3s;
}

.login-link a:hover {
    color: #3730a3;
    text-decoration: underline;
}

/* Responsive */
@media (max-width: 992px) {
    .container {
        flex-direction: column;
        max-width: 600px;
    }
    
    .side-panel {
        padding: 40px 30px;
    }
    
    .form-panel {
        padding: 40px 30px;
    }
}

@media (max-width: 576px) {
    .form-panel {
        padding: 30px 20px;
    }
    
    .side-panel {
        padding: 30px 20px;
    }
    
    .form-header h2 {
        font-size: 26px;
    }
}

/* Animation for form */
@keyframes fadeInUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.form-group, .form-footer, .submit-btn, .login-link {
    animation: fadeInUp 0.5s ease-out forwards;
    opacity: 0;
}

.form-group:nth-child(1) { animation-delay: 0.1s; }
.form-group:nth-child(2) { animation-delay: 0.2s; }
.form-group:nth-child(3) { animation-delay: 0.3s; }
.form-group:nth-child(4) { animation-delay: 0.4s; }
.form-group:nth-child(5) { animation-delay: 0.5s; }
.form-footer { animation-delay: 0.6s; }
.submit-btn { animation-delay: 0.7s; }
.login-link { animation-delay: 0.8s; }
</style>
</head>
<body>
<div class="background-animation">
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
</div>

<div class="container">
    <!-- Side Panel -->
    <div class="side-panel">
        <div class="logo-container">
            <div class="logo">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div class="logo-text">
                <h1>RMUTI</h1>
                <p>ระบบเบิกเงินออนไลน์</p>
            </div>
        </div>
        
        <div class="side-content">
            <h2>สมัครสมาชิกระบบเบิกเงิน</h2>
            <p>สำหรับนักศึกษาและบุคลากรมหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน วิทยาเขตสุรินทร์</p>
            
            <div class="features">
                <div class="feature">
                    <i class="fas fa-check-circle"></i>
                    <div class="feature-text">
                        <h4>เบิกเงินออนไลน์</h4>
                        <p>ยื่นคำร้องเบิกเงินได้ทุกที่ทุกเวลา</p>
                    </div>
                </div>
                <div class="feature">
                    <i class="fas fa-history"></i>
                    <div class="feature-text">
                        <h4>ติดตามสถานะ</h4>
                        <p>ตรวจสอบสถานะคำร้องได้ตลอด 24 ชม.</p>
                    </div>
                </div>
                <div class="feature">
                    <i class="fas fa-print"></i>
                    <div class="feature-text">
                        <h4>พิมพ์เอกสาร</h4>
                        <p>พิมพ์ใบเบิกเงินและเอกสารที่เกี่ยวข้อง</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Form Panel -->
    <div class="form-panel">
        <a href="login.php" class="back-home">
            <i class="fas fa-arrow-left"></i> กลับไปหน้าเข้าสู่ระบบ
        </a>
        
        <div class="form-header">
            <h2>สร้างบัญชีผู้ใช้ใหม่</h2>
            <p>กรอกข้อมูลเพื่อสร้างบัญชีใช้งานระบบเบิกเงิน</p>
        </div>
        
        <div class="form-container">
            <form id="registerForm">
                <div class="form-group">
                    <label for="student_id">รหัสนักศึกษา/บุคลากร</label>
                    <div class="input-with-icon">
                        <i class="fas fa-id-card"></i>
                        <input type="text" id="student_id" name="student_id" placeholder="ระบุรหัสนักศึกษา 12 หลัก" maxlength="12" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="fullname">ชื่อ-นามสกุล</label>
                    <div class="input-with-icon">
                        <i class="fas fa-user"></i>
                        <input type="text" id="fullname" name="fullname" placeholder="ชื่อ-นามสกุล (ภาษาไทย)" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="phone">เบอร์โทรศัพท์</label>
                    <div class="input-with-icon">
                        <i class="fas fa-phone"></i>
                        <input type="tel" id="phone" name="phone" placeholder="ระบุเบอร์โทรศัพท์ 10 หลัก" maxlength="10" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="email">อีเมล</label>
                    <div class="input-with-icon">
                        <i class="fas fa-envelope"></i>
                        <input type="email" id="email" name="email" placeholder="example@rmuti.ac.th หรือ อีเมลอื่น" required>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="password">รหัสผ่าน</label>
                    <div class="input-with-icon">
                        <i class="fas fa-lock"></i>
                        <input type="password" id="password" name="password" placeholder="สร้างรหัสผ่าน" required>
                        <button type="button" class="password-toggle" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <div class="form-footer">
                    <div class="remember-me">
                        <input type="checkbox" id="terms" name="terms" required>
                        <label for="terms">ฉันยอมรับ <a href="#" style="color: #4f46e5;">ข้อตกลงและเงื่อนไข</a></label>
                    </div>
                </div>
                
                <button type="submit" class="submit-btn">
                    สร้างบัญชีผู้ใช้ <i class="fas fa-user-plus"></i>
                </button>
                
                <div class="login-link">
                    มีบัญชีอยู่แล้ว? <a href="login.php">เข้าสู่ระบบที่นี่</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
// Toggle password visibility
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordInput = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordInput.type === 'password') {
        passwordInput.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordInput.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Real-time validation for student ID (12 digits)
document.getElementById('student_id').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, ''); // Remove non-digits
    if (this.value.length > 12) {
        this.value = this.value.slice(0, 12); // Limit to 12 digits
    }
});

// Real-time validation for phone number (10 digits)
document.getElementById('phone').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, ''); // Remove non-digits
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10); // Limit to 10 digits
    }
});

// Form submission
document.getElementById('registerForm').addEventListener('submit', async function(e) {
    e.preventDefault();
    
    const student_id = document.getElementById('student_id').value.trim();
    const fullname = document.getElementById('fullname').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const email = document.getElementById('email').value.trim();
    const password = document.getElementById('password').value.trim();
    const terms = document.getElementById('terms').checked;
    
    // Validate student ID format (12 digits)
    if (!/^\d{12}$/.test(student_id)) {
        alert('กรุณาระบุรหัสนักศึกษา/บุคลากรให้ถูกต้อง (ตัวเลข 12 หลัก)');
        return;
    }
    
    // Validate phone number (10 digits)
    if (!/^\d{10}$/.test(phone)) {
        alert('กรุณาระบุเบอร์โทรศัพท์ให้ถูกต้อง (ตัวเลข 10 หลัก)');
        return;
    }
    
    // Validate email format
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
        alert('กรุณาระบุอีเมลให้ถูกต้อง');
        return;
    }
    
    // Validate password (min 6 characters)
    if (password.length < 6) {
        alert('รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร');
        return;
    }
    
    // Check terms agreement
    if (!terms) {
        alert('กรุณายอมรับข้อตกลงและเงื่อนไข');
        return;
    }
    
    // Get submit button
    const submitBtn = document.querySelector('.submit-btn');
    const originalText = submitBtn.innerHTML;
    
    // Show loading state
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังดำเนินการ...';
    submitBtn.disabled = true;
    
    try {
        // Send registration data to server
        const res = await fetch('register.php', {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({ 
                student_id, 
                fullname, 
                phone, 
                email, 
                password 
            }),
        });
        
        const data = await res.json();
        
        if (data.success) {
            // Show success message with animation
            submitBtn.innerHTML = '<i class="fas fa-check"></i> สมัครสมาชิกสำเร็จ!';
            submitBtn.style.background = 'linear-gradient(135deg, #10b981 0%, #34d399 100%)';
            
            // Redirect to login page after 2 seconds
            setTimeout(() => {
                window.location.href = 'login.php?registered=true';
            }, 2000);
        } else {
            // Show error message
            alert(data.message || 'เกิดข้อผิดพลาดในการสมัครสมาชิก');
            
            // Reset button
            submitBtn.innerHTML = originalText;
            submitBtn.disabled = false;
        }
    } catch (error) {
        console.error('Error:', error);
        alert('เกิดข้อผิดพลาดในการเชื่อมต่อกับเซิร์ฟเวอร์');
        
        // Reset button
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }
});

// Add focus effects to inputs
document.querySelectorAll('.input-with-icon input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.style.transform = 'scale(1.02)';
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.style.transform = 'scale(1)';
    });
});
</script>
</body>
</html>