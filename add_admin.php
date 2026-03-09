<?php
session_start();
include 'db.php';

// เช็คว่าผู้ใช้เป็น admin จริง ๆ หรือไม่ (ให้เปิดใช้งานเมื่อพร้อม)
// if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
//     echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
//     exit;
// }

// ประมวลผลฟอร์มเมื่อ submit
$message = '';
$message_type = '';

if(isset($_POST['submit'])){
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $fullname   = $conn->real_escape_string($_POST['fullname']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $email      = $conn->real_escape_string($_POST['email']);
    
    // ตรวจสอบข้อมูลซ้ำ
    $check_sql = "SELECT * FROM users WHERE email='$email' OR student_id='$student_id'";
    $check_result = $conn->query($check_sql);
    
    if ($check_result->num_rows > 0) {
        $message = "มีผู้ใช้นี้ในระบบแล้ว (อีเมลหรือรหัสนักศึกษาซ้ำ)";
        $message_type = 'error';
    } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $role = 'admin';

        $sql = "INSERT INTO users (student_id, fullname, phone, email, password, role)
                VALUES ('$student_id','$fullname','$phone','$email','$password','$role')";

        if($conn->query($sql)){
            $message = "เพิ่มผู้ใช้ admin สำเร็จ!";
            $message_type = 'success';
        } else {
            $message = "เกิดข้อผิดพลาด: ".$conn->error;
            $message_type = 'error';
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
<title>เพิ่มผู้ใช้ Admin | ระบบเบิกเงิน RMUTI</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #8b5cf6;
        --primary-dark: #7c3aed;
        --primary-light: #ede9fe;
        --secondary: #a78bfa;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ef4444;
        --danger-dark: #dc2626;
        --warning: #f59e0b;
        --dark: #1f2937;
        --gray: #6b7280;
        --gray-light: #e5e7eb;
        --border: #e2e8f0;
        --light: #f9fafb;
        --white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
        --shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        --shadow-md: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
        --shadow-lg: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        --radius: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        --transition: all 0.3s ease;
    }

    * {
        box-sizing: border-box;
        margin: 0;
        padding: 0;
    }

    body {
        font-family: 'Prompt', sans-serif;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: var(--dark);
        line-height: 1.5;
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        padding: 16px;
        position: relative;
        overflow-x: hidden;
        -webkit-tap-highlight-color: transparent;
    }

    /* Floating Background */
    .bg-decoration {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
    }

    .bg-circle {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 20s infinite ease-in-out;
    }

    .bg-circle-1 {
        width: min(300px, 50vw);
        height: min(300px, 50vw);
        top: -100px;
        right: -100px;
        animation-duration: 25s;
    }

    .bg-circle-2 {
        width: min(400px, 60vw);
        height: min(400px, 60vw);
        bottom: -150px;
        left: -150px;
        animation-duration: 30s;
        animation-delay: -5s;
    }

    .bg-circle-3 {
        width: min(200px, 40vw);
        height: min(200px, 40vw);
        top: 30%;
        left: 10%;
        animation-duration: 22s;
        animation-delay: -2s;
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-30px) scale(1.05); }
    }

    .container {
        max-width: 500px;
        width: 100%;
        position: relative;
        z-index: 10;
        margin: 0 auto;
    }

    /* Alert Messages */
    .alert {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: var(--radius);
        padding: 16px 20px;
        margin-bottom: 20px;
        display: flex;
        align-items: center;
        gap: 12px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        animation: slideDown 0.3s ease;
    }

    .alert-success {
        border-left: 4px solid var(--success);
    }

    .alert-success .alert-icon {
        background: var(--success);
    }

    .alert-error {
        border-left: 4px solid var(--danger);
    }

    .alert-error .alert-icon {
        background: var(--danger);
    }

    .alert-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        flex-shrink: 0;
    }

    .alert-content {
        flex: 1;
        font-size: 14px;
        color: var(--dark);
    }

    .alert-close {
        background: none;
        border: none;
        color: var(--gray);
        cursor: pointer;
        font-size: 16px;
        padding: 5px;
        transition: var(--transition);
        border-radius: 4px;
    }

    .alert-close:hover {
        background: var(--gray-light);
        color: var(--danger);
    }

    /* Header */
    .header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 25px 20px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        margin-bottom: 20px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        text-align: center;
        animation: slideDown 0.5s ease;
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .header h1 {
        font-size: clamp(22px, 7vw, 28px);
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .header h1 i {
        color: var(--primary);
        background: var(--primary-light);
        width: 45px;
        height: 45px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow);
    }

    .header p {
        color: var(--gray);
        font-size: 14px;
    }

    /* Form Container */
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        padding: 25px 20px;
        margin-bottom: 16px;
        border: 1px solid rgba(255, 255, 255, 0.3);
        position: relative;
        animation: fadeIn 0.6s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .form-container::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, var(--primary) 0%, var(--secondary) 100%);
        border-radius: var(--radius-xl) var(--radius-xl) 0 0;
    }

    /* Form Elements */
    .form-group {
        margin-bottom: 20px;
        animation: slideIn 0.5s ease forwards;
        opacity: 0;
    }

    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.15s; }
    .form-group:nth-child(3) { animation-delay: 0.2s; }
    .form-group:nth-child(4) { animation-delay: 0.25s; }
    .form-group:nth-child(5) { animation-delay: 0.3s; }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-15px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    label {
        display: block;
        font-weight: 600;
        margin-bottom: 6px;
        color: var(--dark);
        font-size: 14px;
    }

    .input-group {
        position: relative;
        transition: var(--transition);
    }

    .input-group:active {
        transform: scale(0.99);
    }

    .input-group i {
        position: absolute;
        left: 14px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 15px;
        transition: var(--transition);
        z-index: 1;
    }

    input {
        width: 100%;
        padding: 13px 13px 13px 42px;
        border: 2px solid var(--border);
        border-radius: var(--radius);
        background: white;
        font-size: 15px;
        transition: var(--transition);
        font-family: 'Prompt', sans-serif;
        color: var(--dark);
        -webkit-appearance: none;
        appearance: none;
    }

    input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
        transform: translateY(-1px);
    }

    input:focus + i {
        color: var(--primary);
        transform: translateY(-50%) scale(1.1);
    }

    input::placeholder {
        color: var(--gray-light);
        font-weight: 300;
        font-size: 14px;
    }

    /* Password Strength */
    .password-strength {
        margin-top: 8px;
        display: flex;
        align-items: center;
        gap: 8px;
        flex-wrap: wrap;
    }

    .strength-bar {
        flex: 1;
        height: 5px;
        background: var(--gray-light);
        border-radius: 3px;
        overflow: hidden;
        min-width: 100px;
    }

    .strength-fill {
        height: 100%;
        width: 0%;
        border-radius: 3px;
        transition: all 0.3s ease;
    }

    .strength-text {
        font-size: 11px;
        color: var(--gray);
        min-width: 65px;
        text-align: right;
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        width: 100%;
        padding: 14px;
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 15px;
        cursor: pointer;
        transition: var(--transition);
        font-family: 'Prompt', sans-serif;
        text-decoration: none;
        margin-top: 12px;
        position: relative;
        overflow: hidden;
        -webkit-tap-highlight-color: transparent;
    }

    .btn:active {
        transform: scale(0.98);
    }

    .btn::after {
        content: '';
        position: absolute;
        top: 50%;
        left: 50%;
        width: 0;
        height: 0;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.3);
        transform: translate(-50%, -50%);
        transition: width 0.3s, height 0.3s;
    }

    .btn:active::after {
        width: 150px;
        height: 150px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        box-shadow: 0 4px 12px rgba(139, 92, 246, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(139, 92, 246, 0.5);
    }

    .btn-secondary {
        background: white;
        color: var(--gray);
        border: 2px solid var(--border);
    }

    .btn-secondary:hover {
        background: var(--primary-light);
        color: var(--primary-dark);
        border-color: var(--primary);
        transform: translateY(-2px);
        box-shadow: var(--shadow);
    }

    .btn i {
        font-size: 16px;
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: translateX(4px);
    }

    .btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Admin Badge */
    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: var(--warning);
        color: white;
        padding: 6px 16px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 13px;
        margin-top: 10px;
        box-shadow: 0 4px 10px rgba(245, 158, 11, 0.3);
    }

    .admin-badge i {
        font-size: 13px;
    }

    /* Back Link */
    .back-link {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: white;
        text-decoration: none;
        font-size: 14px;
        margin-top: 15px;
        padding: 8px 16px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 40px;
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
        transition: var(--transition);
    }

    .back-link:hover {
        background: rgba(255, 255, 255, 0.2);
        transform: translateX(-3px);
    }

    .back-link i {
        font-size: 14px;
    }

    /* Footer */
    .footer {
        text-align: center;
        margin-top: 20px;
    }

    /* Responsive */
    @media (min-width: 768px) {
        body {
            padding: 20px;
        }
        
        .header {
            padding: 30px;
        }
        
        .form-container {
            padding: 35px;
        }
        
        .btn {
            padding: 16px;
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .header h1 {
            flex-direction: column;
            gap: 6px;
        }
        
        .header h1 i {
            width: 40px;
            height: 40px;
            font-size: 20px;
        }
        
        input {
            padding: 12px 12px 12px 40px;
            font-size: 14px;
        }
        
        .btn {
            padding: 13px;
            font-size: 14px;
        }
        
        .password-strength {
            flex-direction: column;
            align-items: flex-start;
            gap: 5px;
        }
        
        .strength-text {
            text-align: left;
        }
    }

    /* Touch Optimization */
    @media (hover: none) and (pointer: coarse) {
        .btn-primary:hover,
        .btn-secondary:hover,
        .input-group:hover {
            transform: none;
        }
        
        .btn-primary:active {
            transform: scale(0.97);
            background: var(--primary-dark);
        }
        
        .btn-secondary:active {
            transform: scale(0.97);
            background: var(--primary-light);
        }
    }

    /* Loading Spinner */
    @keyframes spin {
        to { transform: rotate(360deg); }
    }

    .fa-spinner {
        animation: spin 1s linear infinite;
    }
</style>
</head>
<body>

<!-- Floating Background -->
<div class="bg-decoration">
    <div class="bg-circle bg-circle-1"></div>
    <div class="bg-circle bg-circle-2"></div>
    <div class="bg-circle bg-circle-3"></div>
</div>

<div class="container">
    <!-- Header -->
    <div class="header">
        <h1>
            <i class="fas fa-user-shield"></i>
            เพิ่มผู้ใช้ Admin
        </h1>
        <p>สร้างบัญชีผู้ดูแลระบบใหม่</p>
        <div class="admin-badge">
            <i class="fas fa-shield-alt"></i>
            ADMIN
        </div>
    </div>

    <!-- Alert Messages -->
    <?php if(!empty($message)): ?>
    <div class="alert alert-<?php echo $message_type; ?>" id="messageAlert">
        <div class="alert-icon"><i class="fas fa-<?php echo $message_type === 'success' ? 'check' : 'exclamation-triangle'; ?>"></i></div>
        <div class="alert-content"><?php echo $message; ?></div>
        <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('messageAlert');
            if (alert) alert.remove();
        }, 4000);
    </script>
    <?php endif; ?>

    <!-- Form -->
    <form method="post" class="form-container" id="adminForm">
        <div class="form-group">
            <label>รหัสนักศึกษา/บุคลากร</label>
            <div class="input-group">
                <i class="fas fa-id-card"></i>
                <input type="text" name="student_id" placeholder="รหัส 12 หลัก" maxlength="12" required>
            </div>
        </div>

        <div class="form-group">
            <label>ชื่อ-นามสกุล</label>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" name="fullname" placeholder="ชื่อ-นามสกุล" required>
            </div>
        </div>

        <div class="form-group">
            <label>เบอร์โทรศัพท์</label>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="text" name="phone" placeholder="เบอร์โทร 10 หลัก" maxlength="10" required>
            </div>
        </div>

        <div class="form-group">
            <label>อีเมล</label>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" name="email" placeholder="example@rmuti.ac.th" required>
            </div>
        </div>

        <div class="form-group">
            <label>รหัสผ่าน</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" name="password" id="password" placeholder="สร้างรหัสผ่าน" required onkeyup="checkPasswordStrength(this.value)">
            </div>
            <div class="password-strength">
                <div class="strength-bar">
                    <div class="strength-fill" id="password-strength-fill"></div>
                </div>
                <div class="strength-text" id="password-strength-text">ความแข็งแรง</div>
            </div>
        </div>

        <button type="submit" name="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-user-plus"></i> เพิ่มผู้ใช้ Admin
        </button>
    </form>

    <!-- Footer -->
    <div class="footer">
        <a href="dashboard_admin.php" class="back-link">
            <i class="fas fa-arrow-left"></i> กลับสู่แดชบอร์ด
        </a>
    </div>
</div>

<script>
// Password Strength Checker
function checkPasswordStrength(password) {
    const strengthFill = document.getElementById('password-strength-fill');
    const strengthText = document.getElementById('password-strength-text');
    
    if (password.length === 0) {
        strengthFill.style.width = '0%';
        strengthFill.style.background = '';
        strengthText.textContent = 'ความแข็งแรง';
        strengthText.style.color = 'var(--gray)';
        return;
    }
    
    let strength = 0;
    if (password.length >= 8) strength++;
    if (/[A-Z]/.test(password)) strength++;
    if (/[a-z]/.test(password)) strength++;
    if (/\d/.test(password)) strength++;
    if (/[!@#$%^&*()_+\-=\[\]{};':"\\|,.<>\/?]/.test(password)) strength++;
    
    const percentage = (strength / 5) * 100;
    strengthFill.style.width = percentage + '%';
    
    if (strength <= 1) {
        strengthFill.style.background = 'var(--danger)';
        strengthText.textContent = 'อ่อนมาก';
        strengthText.style.color = 'var(--danger)';
    } else if (strength <= 2) {
        strengthFill.style.background = 'var(--warning)';
        strengthText.textContent = 'อ่อน';
        strengthText.style.color = 'var(--warning)';
    } else if (strength <= 3) {
        strengthFill.style.background = '#3b82f6';
        strengthText.textContent = 'ปานกลาง';
        strengthText.style.color = '#3b82f6';
    } else if (strength <= 4) {
        strengthFill.style.background = 'var(--success)';
        strengthText.textContent = 'แข็งแรง';
        strengthText.style.color = 'var(--success)';
    } else {
        strengthFill.style.background = 'var(--success-dark)';
        strengthText.textContent = 'แข็งแรงมาก';
        strengthText.style.color = 'var(--success-dark)';
    }
}

// Input validation
document.querySelector('input[name="student_id"]').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
    if (this.value.length > 12) {
        this.value = this.value.slice(0, 12);
    }
});

document.querySelector('input[name="phone"]').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
});

// Form submission with loading state
document.getElementById('adminForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    
    // Validate phone number
    const phone = document.querySelector('input[name="phone"]').value.trim();
    if (phone.length !== 10) {
        e.preventDefault();
        showAlert('error', 'เบอร์โทรศัพท์ต้องมี 10 หลัก');
        return;
    }
    
    // Validate email
    const email = document.querySelector('input[name="email"]').value.trim();
    if (!email.includes('@')) {
        e.preventDefault();
        showAlert('error', 'รูปแบบอีเมลไม่ถูกต้อง');
        return;
    }
    
    const originalText = submitBtn.innerHTML;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> กำลังเพิ่มผู้ใช้...';
    submitBtn.disabled = true;
    
    // Allow form to submit normally
    setTimeout(() => {
        submitBtn.innerHTML = originalText;
        submitBtn.disabled = false;
    }, 5000);
});

// Show alert function
function showAlert(type, message) {
    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.id = 'dynamicAlert';
    alertDiv.innerHTML = `
        <div class="alert-icon"><i class="fas fa-${type === 'success' ? 'check' : 'exclamation-triangle'}"></i></div>
        <div class="alert-content">${message}</div>
        <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    `;
    
    const container = document.querySelector('.container');
    const header = document.querySelector('.header');
    container.insertBefore(alertDiv, header.nextSibling);
    
    setTimeout(() => {
        const alert = document.getElementById('dynamicAlert');
        if (alert) alert.remove();
    }, 3000);
}

// Focus effects
document.querySelectorAll('.input-group').forEach(group => {
    const input = group.querySelector('input');
    if (input) {
        input.addEventListener('focus', function() {
            if (window.matchMedia('(hover: hover)').matches) {
                group.style.transform = 'scale(1.02)';
            }
        });
        
        input.addEventListener('blur', function() {
            if (window.matchMedia('(hover: hover)').matches) {
                group.style.transform = 'scale(1)';
            }
        });
    }
});

// Parallax effect (disable on mobile)
if (window.innerWidth > 768) {
    document.addEventListener('mousemove', (e) => {
        const circles = document.querySelectorAll('.bg-circle');
        const mouseX = e.clientX / window.innerWidth;
        const mouseY = e.clientY / window.innerHeight;
        
        circles.forEach((circle, index) => {
            const speed = 15 + (index * 5);
            const x = (mouseX - 0.5) * speed;
            const y = (mouseY - 0.5) * speed;
            circle.style.transform = `translate(${x}px, ${y}px)`;
        });
    });
}

// Disable hover effects on touch devices
if ('ontouchstart' in window) {
    document.body.classList.add('touch-device');
}
</script>

</body>
</html>