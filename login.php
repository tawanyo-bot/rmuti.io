<?php
include 'db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json');

    $data = json_decode(file_get_contents("php://input"), true);
    $email = $conn->real_escape_string($data['email']);
    $studentIdAsPass = $conn->real_escape_string($data['password']);

    $sql = "SELECT * FROM users WHERE email='$email'";
    $result = $conn->query($sql);

    if ($result->num_rows === 1) {
        $user = $result->fetch_assoc();
        
        if ($studentIdAsPass === $user['student_id']) { 

            if ($user['role'] === 'admin') {
                session_name("ADMINSESSID");
            } else {
                session_name("USERSESSID");
            }
            session_start();

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['student_id'] = $user['student_id'];
            $_SESSION['fullname'] = $user['fullname'];
            $_SESSION['role'] = $user['role'];

            echo json_encode([
                "success" => true,
                "message" => "เข้าสู่ระบบสำเร็จ",
                "user" => [
                    "id" => $user['id'],
                    "student_id" => $user['student_id'],
                    "fullname" => $user['fullname'],
                    "role" => $_SESSION['role']
                ]
            ]);
        } else {
            echo json_encode(["success" => false, "message" => "รหัสนักศึกษาไม่ถูกต้อง"]);
        }
    } else {
        echo json_encode(["success" => false, "message" => "ไม่พบอีเมลนี้ในระบบ"]);
    }

    $conn->close();
    exit();
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>ระบบเบิกเงิน | เข้าสู่ระบบ</title>
<link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
    :root {
        --primary: #ff69b4;
        --primary-dark: #ff1493;
        --primary-light: #fff0f5;
        --primary-soft: #ffb6c1;
        --primary-pale: #ffe4e1;
        --secondary: #ff85b3;
        --secondary-light: #ffc0cb;
        --accent: #ff3eb5;
        --success: #ff9eb5;
        --danger: #ff4466;
        --dark: #4a2c3a;
        --gray: #9b6b7c;
        --gray-light: #f8d7e3;
        --white: #ffffff;
        --shadow: 0 4px 6px -1px rgba(255, 105, 180, 0.2);
        --shadow-lg: 0 20px 25px -5px rgba(255, 105, 180, 0.3);
        --radius: 12px;
        --radius-lg: 16px;
        --radius-xl: 24px;
        --transition: all 0.3s ease;
    }

    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
    }

    body {
        font-family: 'Prompt', sans-serif;
        background: linear-gradient(135deg, #ffb6c1 0%, #ff85b3 50%, #ff85b3 100%);
        min-height: 100vh;
        display: flex;
        justify-content: center;
        align-items: center;
        position: relative;
        overflow: hidden;
    }

    /* Floating Background */
    .bg-decoration {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        z-index: 1;
        overflow: hidden;
        pointer-events: none;
    }

    .floating-element {
        position: absolute;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.1);
        animation: float 20s infinite ease-in-out;
    }

    .floating-element:nth-child(1) {
        width: 300px;
        height: 300px;
        top: -100px;
        right: -100px;
        animation-duration: 25s;
        background: radial-gradient(circle, rgba(255,182,193,0.3) 0%, rgba(255,105,180,0.1) 100%);
    }

    .floating-element:nth-child(2) {
        width: 400px;
        height: 400px;
        bottom: -150px;
        left: -150px;
        animation-duration: 30s;
        animation-delay: -5s;
        background: radial-gradient(circle, rgba(255,192,203,0.3) 0%, rgba(255,20,147,0.1) 100%);
    }

    .floating-element:nth-child(3) {
        width: 200px;
        height: 200px;
        top: 30%;
        left: 10%;
        animation-duration: 22s;
        animation-delay: -2s;
        background: radial-gradient(circle, rgba(255,160,122,0.2) 0%, rgba(255,105,180,0.1) 100%);
    }

    .floating-element:nth-child(4) {
        width: 150px;
        height: 150px;
        top: 60%;
        right: 15%;
        animation-duration: 28s;
        animation-delay: -8s;
        background: radial-gradient(circle, rgba(255,182,193,0.3) 0%, rgba(255,105,180,0.1) 100%);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-30px) scale(1.05); }
    }

    /* Loading Overlay */
    .loading-overlay {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(255, 240, 245, 0.95);
        backdrop-filter: blur(10px);
        z-index: 1000;
        display: none;
        justify-content: center;
        align-items: center;
        flex-direction: column;
        animation: fadeIn 0.3s ease;
    }

    .loading-overlay.show {
        display: flex;
    }

    .loading-spinner {
        width: 80px;
        height: 80px;
        border: 4px solid var(--primary-pale);
        border-top: 4px solid var(--primary);
        border-radius: 50%;
        animation: spin 1s linear infinite;
        margin-bottom: 20px;
        box-shadow: 0 0 20px var(--primary-light);
    }

    @keyframes spin {
        0% { transform: rotate(0deg); }
        100% { transform: rotate(360deg); }
    }

    .loading-text {
        font-size: 18px;
        color: var(--dark);
        font-weight: 500;
        margin-bottom: 10px;
    }

    .loading-progress {
        width: 200px;
        height: 4px;
        background: var(--primary-pale);
        border-radius: 2px;
        overflow: hidden;
        margin-top: 10px;
    }

    .loading-progress-bar {
        width: 0%;
        height: 100%;
        background: linear-gradient(90deg, var(--primary), var(--secondary), var(--primary-dark));
        border-radius: 2px;
        transition: width 0.3s ease;
    }

    .loading-dots {
        display: flex;
        gap: 8px;
        margin-top: 15px;
    }

    .loading-dots span {
        width: 10px;
        height: 10px;
        border-radius: 50%;
        background: var(--primary);
        animation: dots 1.4s infinite ease-in-out;
    }

    .loading-dots span:nth-child(1) { animation-delay: 0s; background: var(--primary); }
    .loading-dots span:nth-child(2) { animation-delay: 0.2s; background: var(--secondary); }
    .loading-dots span:nth-child(3) { animation-delay: 0.4s; background: var(--primary-dark); }

    @keyframes dots {
        0%, 80%, 100% { transform: scale(0); opacity: 0.3; }
        40% { transform: scale(1); opacity: 1; }
    }

    /* Main Card */
    .card {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 45px 40px;
        border-radius: var(--radius-xl);
        box-shadow: 0 25px 50px -12px rgba(255, 20, 147, 0.4);
        width: 440px;
        text-align: center;
        position: relative;
        z-index: 10;
        border: 1px solid rgba(255, 182, 193, 0.5);
        animation: cardAppear 0.8s cubic-bezier(0.23, 1, 0.32, 1);
    }

    @keyframes cardAppear {
        from {
            opacity: 0;
            transform: scale(0.9) translateY(20px);
        }
        to {
            opacity: 1;
            transform: scale(1) translateY(0);
        }
    }

    /* Header */
    .header {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 15px;
        margin-bottom: 35px;
    }

    .logo-wrapper {
        position: relative;
    }

    .header img {
        height: 70px;
        width: auto;
        border-radius: 12px;
        box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
        transition: var(--transition);
        border: 2px solid white;
    }

    .header img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(255, 20, 147, 0.4);
    }

    .header-text {
        text-align: left;
    }

    .header-text h2 {
        margin: 0 0 5px 0;
        color: var(--primary-dark);
        font-size: 28px;
        font-weight: 700;
        line-height: 1.2;
    }

    .header-text p {
        color: var(--gray);
        font-size: 14px;
        margin: 0;
    }

    /* Form */
    .form-group {
        margin-bottom: 25px;
        text-align: left;
        animation: slideIn 0.5s ease forwards;
        opacity: 0;
    }

    .form-group:nth-child(1) { animation-delay: 0.2s; }
    .form-group:nth-child(2) { animation-delay: 0.3s; }

    @keyframes slideIn {
        from {
            opacity: 0;
            transform: translateX(-20px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }

    label {
        display: block;
        margin-bottom: 8px;
        font-weight: 600;
        color: var(--dark);
        font-size: 16px;
    }

    .input-wrapper {
        position: relative;
        transition: var(--transition);
    }

    .input-wrapper i {
        position: absolute;
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--primary);
        font-size: 16px;
        transition: var(--transition);
        z-index: 1;
    }

    input {
        width: 100%;
        padding: 14px 16px 14px 45px;
        border: 2px solid var(--primary-pale);
        border-radius: var(--radius);
        background: white;
        font-family: 'Prompt', sans-serif;
        font-size: 15px;
        transition: var(--transition);
        color: var(--dark);
    }

    input:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.15);
    }

    input:focus + i {
        color: var(--primary-dark);
    }

    input::placeholder {
        color: var(--primary-pale);
        font-weight: 300;
    }

    /* Button */
    button {
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: var(--radius);
        font-size: 16px;
        cursor: pointer;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        font-weight: 600;
        margin-top: 15px;
        position: relative;
        overflow: hidden;
        transition: var(--transition);
        box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        animation: slideIn 0.5s ease 0.4s forwards;
        opacity: 0;
    }

    button:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 20, 147, 0.5);
    }

    button i {
        font-size: 16px;
        transition: transform 0.3s ease;
    }

    button:hover i {
        transform: translateX(5px);
    }

    /* Register Link */
    .register-link {
        margin-top: 25px;
        font-size: 15px;
        color: var(--gray);
        animation: slideIn 0.5s ease 0.5s forwards;
        opacity: 0;
    }

    .register-link a {
        color: var(--primary-dark);
        text-decoration: none;
        font-weight: 600;
        transition: var(--transition);
        display: inline-flex;
        align-items: center;
        gap: 5px;
        padding: 5px 10px;
        border-radius: 20px;
    }

    .register-link a:hover {
        color: white;
        background: var(--primary);
        transform: scale(1.05);
    }

    .register-link a:hover i {
        transform: translateX(5px);
    }

    .register-link a i {
        font-size: 12px;
        transition: transform 0.3s ease;
    }

    /* Alert Message */
    .alert {
        position: fixed;
        top: 20px;
        right: 20px;
        padding: 16px 24px;
        background: white;
        border-radius: var(--radius);
        box-shadow: var(--shadow-lg);
        display: flex;
        align-items: center;
        gap: 12px;
        z-index: 1100;
        transform: translateX(400px);
        transition: transform 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        border-left: 4px solid;
        max-width: 360px;
    }

    .alert.show {
        transform: translateX(0);
    }

    .alert-success {
        border-left-color: var(--primary);
    }

    .alert-success .alert-icon {
        background: var(--primary);
    }

    .alert-error {
        border-left-color: var(--danger);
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
    }

    .alert-title {
        font-weight: 600;
        color: var(--dark);
        margin-bottom: 2px;
        font-size: 15px;
    }

    .alert-message {
        color: var(--gray);
        font-size: 13px;
    }

    .alert-close {
        background: none;
        border: none;
        color: var(--primary-pale);
        cursor: pointer;
        font-size: 16px;
        padding: 5px;
        transition: var(--transition);
        border-radius: 4px;
    }

    .alert-close:hover {
        background: var(--primary-light);
        color: var(--danger);
    }

    /* Responsive */
    @media (max-width: 480px) {
        .card {
            width: 90%;
            padding: 35px 25px;
            margin: 20px;
        }

        .header {
            flex-direction: column;
            text-align: center;
        }

        .header-text {
            text-align: center;
        }

        .header img {
            height: 60px;
        }

        .header-text h2 {
            font-size: 24px;
        }

        input {
            padding: 12px 14px 12px 42px;
        }

        button {
            padding: 14px;
        }

        .floating-element {
            opacity: 0.3;
        }
    }
</style>
</head>
<body>

<!-- Floating Background -->
<div class="bg-decoration">
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
    <div class="floating-element"></div>
</div>

<!-- Loading Overlay -->
<div class="loading-overlay" id="loadingOverlay">
    <div class="loading-spinner"></div>
    <div class="loading-text" id="loadingText">กำลังเข้าสู่ระบบ</div>
    <div class="loading-progress">
        <div class="loading-progress-bar" id="loadingProgressBar"></div>
    </div>
    <div class="loading-dots">
        <span></span>
        <span></span>
        <span></span>
    </div>
</div>

<!-- Login Card -->
<div class="card">
    <div class="header">
        <div class="logo-wrapper">
            <img src="https://democratic-salmon-s8tdaaxbvb.edgeone.app/รูปตราสาขา.jpg" alt="โลโก้ RMUTI">
        </div>
        <div class="header-text">
            <h2>ระบบบันทึกเงิน</h2> <!-- แก้ไขตามรูป -->
            <p>มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน</p>
        </div>
    </div>

    <form id="loginForm">
        <div class="form-group">
            <label>อีเมล</label> <!-- แก้ไขตามรูป -->
            <div class="input-wrapper">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" placeholder="example@rmuti.ac.th" required autocomplete="off">
            </div>
        </div>
        
        <div class="form-group">
            <label>รหัสนักศึกษา</label> <!-- แก้ไขตามรูป -->
            <div class="input-wrapper">
                <i class="fas fa-id-card"></i>
                <input type="text" id="student_id" placeholder="กรอกรหัสนักศึกษา 12 หลัก" required autocomplete="off">
            </div>
        </div>
        
        <button type="submit" id="loginBtn">
            <span>เข้าสู่ระบบ</span> <!-- แก้ไขตามรูป -->
            <i class="fas fa-arrow-right"></i>
        </button>
    </form>

    <div class="register-link">
        <p>ยังไม่มีบัญชี? 
            <a href="register.php">
                สมัครสมาชิก  <!-- แก้ไขตามรูป -->
                <i class="fas fa-chevron-right"></i>
            </a>
        </p>
    </div>
</div>

<!-- Alert Message -->
<div class="alert" id="alertMessage">
    <div class="alert-icon" id="alertIcon">
        <i class="fas fa-check"></i>
    </div>
    <div class="alert-content">
        <div class="alert-title" id="alertTitle"></div>
        <div class="alert-message" id="alertMessageText"></div>
    </div>
    <button class="alert-close" onclick="hideAlert()">
        <i class="fas fa-times"></i>
    </button>
</div>

<script>
// Show alert function
function showAlert(type, message) {
    const alert = document.getElementById('alertMessage');
    const icon = document.getElementById('alertIcon');
    const title = document.getElementById('alertTitle');
    const text = document.getElementById('alertMessageText');
    
    alert.classList.remove('alert-success', 'alert-error', 'show');
    
    if (type === 'success') {
        alert.classList.add('alert-success');
        icon.innerHTML = '<i class="fas fa-check"></i>';
        title.textContent = 'สำเร็จ';
    } else {
        alert.classList.add('alert-error');
        icon.innerHTML = '<i class="fas fa-exclamation-triangle"></i>';
        title.textContent = 'เกิดข้อผิดพลาด';
    }
    
    text.textContent = message;
    alert.classList.add('show');
    
    setTimeout(hideAlert, 3000);
}

function hideAlert() {
    document.getElementById('alertMessage').classList.remove('show');
}

// Show loading overlay with progress
function showLoading(message = 'กำลังเข้าสู่ระบบ', progress = 0) {
    const overlay = document.getElementById('loadingOverlay');
    const loadingText = document.getElementById('loadingText');
    const progressBar = document.getElementById('loadingProgressBar');
    
    loadingText.textContent = message;
    progressBar.style.width = progress + '%';
    overlay.classList.add('show');
}

function updateLoadingProgress(progress, message) {
    const loadingText = document.getElementById('loadingText');
    const progressBar = document.getElementById('loadingProgressBar');
    
    if (message) loadingText.textContent = message;
    progressBar.style.width = progress + '%';
}

function hideLoading() {
    const overlay = document.getElementById('loadingOverlay');
    overlay.classList.remove('show');
}

// Login form submission
document.getElementById("loginForm").addEventListener("submit", async(e) => {
    e.preventDefault();
    
    const email = document.getElementById("email").value.trim();
    const student_id = document.getElementById("student_id").value.trim();
    const loginBtn = document.getElementById("loginBtn");
    
    // Validate inputs
    if (!email || !student_id) {
        showAlert('error', 'กรุณากรอกข้อมูลให้ครบถ้วน');
        return;
    }
    
    if (!email.includes('@')) {
        showAlert('error', 'รูปแบบอีเมลไม่ถูกต้อง');
        return;
    }
    
    // Show loading overlay
    showLoading('กำลังตรวจสอบข้อมูล...', 20);
    
    // Simulate progress
    setTimeout(() => updateLoadingProgress(40, 'กำลังเชื่อมต่อเซิร์ฟเวอร์...'), 300);
    setTimeout(() => updateLoadingProgress(60, 'กำลังตรวจสอบสิทธิ์...'), 600);
    setTimeout(() => updateLoadingProgress(80, 'กำลังโหลดข้อมูลผู้ใช้...'), 900);

    try {
        const res = await fetch("login.php", {
            method: "POST",
            headers: { "Content-Type": "application/json" },
            body: JSON.stringify({ email: email, password: student_id }),
            credentials: "include"
        });
        
        updateLoadingProgress(90, 'กำลังประมวลผล...');
        
        const data = await res.json();

        if (data.success) {
            updateLoadingProgress(100, 'เข้าสู่ระบบสำเร็จ! กำลังนำคุณไปยังหน้าหลัก...');
            
            setTimeout(() => {
                hideLoading();
                if (data.user.role.trim() === "admin") {
                    window.location.href = "dashboard_admin.php";
                } else {
                    window.location.href = "index.php";
                }
            }, 1500);
        } else {
            hideLoading();
            showAlert('error', data.message);
        }
    } catch (error) {
        console.error("Error:", error);
        hideLoading();
        showAlert('error', "ไม่สามารถเชื่อมต่อกับเซิร์ฟเวอร์ได้");
    }
});

// Focus effect for inputs
document.querySelectorAll('input').forEach(input => {
    input.addEventListener('focus', function() {
        this.parentElement.classList.add('focused');
    });
    
    input.addEventListener('blur', function() {
        this.parentElement.classList.remove('focused');
    });
});

// Parallax effect for floating elements
document.addEventListener('mousemove', (e) => {
    const floatingElements = document.querySelectorAll('.floating-element');
    const mouseX = e.clientX / window.innerWidth;
    const mouseY = e.clientY / window.innerHeight;
    
    floatingElements.forEach((element, index) => {
        const speed = 15 + (index * 3);
        const x = (mouseX - 0.5) * speed;
        const y = (mouseY - 0.5) * speed;
        element.style.transform = `translate(${x}px, ${y}px)`;
    });
});

// Ripple effect for button
document.querySelector('button[type="submit"]').addEventListener('click', function(e) {
    const ripple = document.createElement('span');
    ripple.style.position = 'absolute';
    ripple.style.background = 'rgba(255, 182, 193, 0.5)';
    ripple.style.borderRadius = '50%';
    ripple.style.width = '100px';
    ripple.style.height = '100px';
    ripple.style.left = e.offsetX + 'px';
    ripple.style.top = e.offsetY + 'px';
    ripple.style.transform = 'translate(-50%, -50%) scale(0)';
    ripple.style.animation = 'ripple 0.6s ease-out';
    ripple.style.pointerEvents = 'none';
    
    const style = document.createElement('style');
    style.textContent = `
        @keyframes ripple {
            to {
                transform: translate(-50%, -50%) scale(4);
                opacity: 0;
            }
        }
    `;
    document.head.appendChild(style);
    
    this.style.position = 'relative';
    this.style.overflow = 'hidden';
    this.appendChild(ripple);
    
    setTimeout(() => {
        ripple.remove();
        style.remove();
    }, 600);
});
</script>

</body>
</html>