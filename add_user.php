<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

// ตรวจสอบว่ามีการส่งฟอร์มหรือไม่
$success_message = '';
$error_message = '';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $student_id = $conn->real_escape_string($_POST['student_id']);
    $fullname   = $conn->real_escape_string($_POST['fullname']);
    $phone      = $conn->real_escape_string($_POST['phone']);
    $email      = $conn->real_escape_string($_POST['email']);
    $role       = $conn->real_escape_string($_POST['role']);

    // ตรวจสอบข้อมูลซ้ำ
    $check_sql = "SELECT * FROM users WHERE email='$email' OR student_id='$student_id'";
    $check = $conn->query($check_sql);
    
    if ($check->num_rows > 0) {
        $error_message = "มีผู้ใช้นี้แล้วในระบบ";
    } else {
        $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO users (student_id, fullname, phone, email, password, role) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->bind_param("ssssss", $student_id, $fullname, $phone, $email, $password, $role);
        
        if($stmt->execute()){
            $success_message = "เพิ่มผู้ใช้สำเร็จ";
        } else {
            $error_message = "เกิดข้อผิดพลาด: " . $conn->error;
        }
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
<title>เพิ่มผู้ใช้ใหม่ | ระบบเบิกเงิน RMUTI</title>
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
        --secondary-dark: #ff3eb5;
        --success: #10b981;
        --success-dark: #059669;
        --danger: #ff4466;
        --danger-dark: #ff1a47;
        --warning: #ffb347;
        --dark: #4a2c3a;
        --gray: #9b6b7c;
        --gray-light: #f8d7e3;
        --border: #ffd9e6;
        --light: #fff5f9;
        --white: #ffffff;
        --shadow-sm: 0 1px 2px 0 rgba(255, 105, 180, 0.05);
        --shadow: 0 4px 6px -1px rgba(255, 105, 180, 0.2);
        --shadow-md: 0 10px 15px -3px rgba(255, 105, 180, 0.2);
        --shadow-lg: 0 20px 25px -5px rgba(255, 20, 147, 0.3);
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
        background: linear-gradient(135deg, #ffb6c1 0%, #ff85b3 50%, #ff85b3 100%);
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
        background: rgba(255, 255, 255, 0.15);
        animation: float 20s infinite ease-in-out;
    }

    .bg-circle-1 {
        width: min(300px, 50vw);
        height: min(300px, 50vw);
        top: -100px;
        right: -100px;
        animation-duration: 25s;
        background: radial-gradient(circle, rgba(255,182,193,0.3) 0%, rgba(255,105,180,0.1) 100%);
    }

    .bg-circle-2 {
        width: min(400px, 60vw);
        height: min(400px, 60vw);
        bottom: -150px;
        left: -150px;
        animation-duration: 30s;
        animation-delay: -5s;
        background: radial-gradient(circle, rgba(255,192,203,0.3) 0%, rgba(255,20,147,0.1) 100%);
    }

    .bg-circle-3 {
        width: min(200px, 40vw);
        height: min(200px, 40vw);
        top: 30%;
        left: 10%;
        animation-duration: 22s;
        animation-delay: -2s;
        background: radial-gradient(circle, rgba(255,160,122,0.2) 0%, rgba(255,105,180,0.1) 100%);
    }

    @keyframes float {
        0%, 100% { transform: translateY(0) scale(1); }
        50% { transform: translateY(-30px) scale(1.05); }
    }

    .container {
        max-width: 550px;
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
        border: 1px solid rgba(255, 182, 193, 0.5);
        animation: slideDown 0.3s ease;
        position: relative;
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
        position: absolute;
        top: 10px;
        right: 10px;
    }

    .alert-close:hover {
        background: var(--gray-light);
        color: var(--danger);
    }

    /* Header */
    .header {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        padding: 30px 25px;
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        margin-bottom: 25px;
        border: 1px solid rgba(255, 182, 193, 0.5);
        text-align: center;
        animation: slideDown 0.5s ease;
        position: relative;
        overflow: hidden;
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


    .logo-header img {
        height: 50px;
        width: auto;
        border-radius: 12px;
        border: 2px solid white;
        box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
        transition: var(--transition);
    }

    .logo-header img:hover {
        transform: scale(1.05);
        box-shadow: 0 8px 25px rgba(255, 20, 147, 0.4);
    }

    .header h1 {
        font-size: clamp(24px, 7vw, 30px);
        font-weight: 700;
        color: var(--dark);
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 12px;
        flex-wrap: wrap;
    }

    .header h1 i {
        color: var(--primary);
        background: var(--primary-light);
        width: 50px;
        height: 50px;
        border-radius: 15px;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: var(--shadow);
        transition: var(--transition);
    }

    .header h1 i:hover {
        transform: rotate(5deg) scale(1.05);
    }

    .header p {
        color: var(--gray);
        font-size: 15px;
        margin-bottom: 15px;
    }

    .admin-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        padding: 8px 20px;
        border-radius: 30px;
        font-weight: 600;
        font-size: 14px;
        box-shadow: 0 4px 12px rgba(255, 105, 180, 0.4);
        border: 1px solid rgba(255, 255, 255, 0.2);
        max-width: 100%;
        word-break: break-word;
        margin: 0 auto;
        width: fit-content;
    }

    .admin-badge i {
        font-size: 14px;
    }

    /* Form Container */
    .form-container {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border-radius: var(--radius-xl);
        box-shadow: var(--shadow-lg);
        padding: 30px 25px;
        margin-bottom: 20px;
        border: 1px solid rgba(255, 182, 193, 0.5);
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

    

    /* Form Elements */
    .form-group {
        margin-bottom: 22px;
        animation: slideIn 0.5s ease forwards;
        opacity: 0;
    }

    .form-group:nth-child(1) { animation-delay: 0.1s; }
    .form-group:nth-child(2) { animation-delay: 0.15s; }
    .form-group:nth-child(3) { animation-delay: 0.2s; }
    .form-group:nth-child(4) { animation-delay: 0.25s; }
    .form-group:nth-child(5) { animation-delay: 0.3s; }
    .form-group:nth-child(6) { animation-delay: 0.35s; }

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
        margin-bottom: 7px;
        color: var(--dark);
        font-size: 14px;
    }

    .required::after {
        content: " *";
        color: var(--danger);
        font-weight: 700;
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
        left: 16px;
        top: 50%;
        transform: translateY(-50%);
        color: var(--gray);
        font-size: 16px;
        transition: var(--transition);
        z-index: 1;
    }

    .input, select {
        width: 100%;
        padding: 14px 14px 14px 45px;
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

    .input:focus, select:focus {
        outline: none;
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.15);
        transform: translateY(-2px);
    }

    .input:focus + i, select:focus + i {
        color: var(--primary);
        transform: translateY(-50%) scale(1.1);
    }

    .input::placeholder {
        color: var(--gray-light);
        font-weight: 300;
        font-size: 14px;
    }

    select {
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23ff69b4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 14px center;
        background-size: 16px;
        padding-right: 40px;
    }

    /* Password Strength */
    .password-strength {
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 10px;
        flex-wrap: wrap;
    }

    .strength-bar {
        flex: 1;
        height: 6px;
        background: var(--gray-light);
        border-radius: 3px;
        overflow: hidden;
        min-width: 120px;
    }

    .strength-fill {
        height: 100%;
        width: 0%;
        border-radius: 3px;
        transition: all 0.3s ease;
    }

    .strength-text {
        font-size: 12px;
        color: var(--gray);
        min-width: 70px;
        text-align: right;
        font-weight: 500;
    }

    /* Role Selector */
    .role-selector {
        display: flex;
        gap: 15px;
        margin-top: 10px;
        flex-wrap: wrap;
    }

    .role-option {
        flex: 1;
        min-width: 130px;
        text-align: center;
        padding: 18px 10px;
        border: 2px solid var(--border);
        border-radius: var(--radius-lg);
        cursor: pointer;
        transition: var(--transition);
        background: white;
    }

    .role-option:active {
        transform: scale(0.97);
    }

    .role-option:hover {
        border-color: var(--primary);
        transform: translateY(-3px);
        box-shadow: var(--shadow);
    }

    .role-option.selected {
        border-color: var(--primary);
        background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
        box-shadow: 0 6px 15px rgba(255, 105, 180, 0.2);
    }

    .role-option i {
        font-size: 24px;
        margin-bottom: 10px;
        display: block;
        color: var(--primary);
        transition: var(--transition);
    }

    .role-option:hover i {
        transform: scale(1.1);
    }

    .role-option.selected i {
        color: var(--primary-dark);
    }

    .role-option .role-name {
        font-size: 15px;
        font-weight: 600;
        color: var(--dark);
    }

    .role-option.selected .role-name {
        color: var(--primary-dark);
    }

    /* Buttons */
    .btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        width: 100%;
        padding: 16px;
        border: none;
        border-radius: var(--radius);
        font-weight: 600;
        font-size: 16px;
        cursor: pointer;
        transition: var(--transition);
        font-family: 'Prompt', sans-serif;
        text-decoration: none;
        margin-top: 15px;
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
        width: 200px;
        height: 200px;
    }

    .btn-primary {
        background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
        color: white;
        box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
    }

    .btn-primary:hover {
        transform: translateY(-3px);
        box-shadow: 0 8px 25px rgba(255, 20, 147, 0.5);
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
        transform: translateY(-3px);
        box-shadow: var(--shadow);
    }

    .btn i {
        font-size: 18px;
        transition: transform 0.3s ease;
    }

    .btn:hover i {
        transform: translateX(5px);
    }

    .btn:disabled {
        opacity: 0.7;
        cursor: not-allowed;
        transform: none !important;
    }

    /* Tooltip */
    .tooltip {
        position: relative;
        display: inline-block;
        margin-left: 5px;
        color: var(--gray);
        cursor: help;
    }

    .tooltip .tooltip-text {
        visibility: hidden;
        width: 200px;
        background: var(--dark);
        color: white;
        text-align: center;
        border-radius: var(--radius);
        padding: 10px 12px;
        position: absolute;
        z-index: 100;
        bottom: 150%;
        left: 50%;
        transform: translateX(-50%);
        opacity: 0;
        transition: opacity 0.3s;
        font-size: 12px;
        font-weight: normal;
        pointer-events: none;
        box-shadow: var(--shadow);
        line-height: 1.5;
    }

    .tooltip .tooltip-text::after {
        content: "";
        position: absolute;
        top: 100%;
        left: 50%;
        margin-left: -5px;
        border-width: 5px;
        border-style: solid;
        border-color: var(--dark) transparent transparent transparent;
    }

    .tooltip:hover .tooltip-text {
        visibility: visible;
        opacity: 1;
    }

    /* Responsive */
    @media (min-width: 768px) {
        body {
            padding: 20px;
        }
        
        .header {
            padding: 35px;
        }
        
        .logo-header img {
            height: 55px;
        }
        
        .form-container {
            padding: 35px;
        }
        
        .role-selector {
            flex-wrap: nowrap;
        }
        
        .role-option {
            padding: 18px 10px;
        }
        
        .role-option i {
            font-size: 24px;
        }
        
        .role-option .role-name {
            font-size: 15px;
        }
        
        .btn {
            padding: 16px;
            font-size: 16px;
        }
    }

    @media (max-width: 480px) {
        .header h1 {
            flex-direction: column;
            gap: 8px;
        }
        
        .header h1 i {
            width: 45px;
            height: 45px;
            font-size: 22px;
        }
        
        .logo-header img {
            height: 45px;
        }
        
        .input, select {
            padding: 13px 13px 13px 42px;
            font-size: 14px;
        }
        
        .btn {
            padding: 14px;
            font-size: 15px;
        }
        
        .password-strength {
            flex-direction: column;
            align-items: flex-start;
            gap: 6px;
        }
        
        .strength-text {
            text-align: left;
        }
        
        .role-option {
            min-width: 100%;
            padding: 15px;
        }
        
        .role-option i {
            font-size: 22px;
        }
        
        .role-option .role-name {
            font-size: 14px;
        }
        
        .tooltip .tooltip-text {
            width: 150px;
            font-size: 11px;
        }
    }

    /* Touch Optimization */
    @media (hover: none) and (pointer: coarse) {
        .role-option:hover,
        .btn-primary:hover,
        .btn-secondary:hover,
        .input-group:hover {
            transform: none;
        }
        
        .role-option:active {
            transform: scale(0.97);
            background: var(--primary-light);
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
    <!-- Success/Error Messages -->
    <?php if (!empty($success_message)): ?>
    <div class="alert alert-success" id="successAlert">
        <div class="alert-icon"><i class="fas fa-check"></i></div>
        <div class="alert-content"><?php echo $success_message; ?></div>
        <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('successAlert');
            if (alert) alert.remove();
        }, 4000);
    </script>
    <?php endif; ?>

    <?php if (!empty($error_message)): ?>
    <div class="alert alert-error" id="errorAlert">
        <div class="alert-icon"><i class="fas fa-exclamation-triangle"></i></div>
        <div class="alert-content"><?php echo $error_message; ?></div>
        <button class="alert-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <script>
        setTimeout(() => {
            const alert = document.getElementById('errorAlert');
            if (alert) alert.remove();
        }, 4000);
    </script>
    <?php endif; ?>

    <!-- Header -->
    <div class="header">
        <div class="logo-header">
            <h1>
                <i class="fas fa-user-plus"></i>
                เพิ่มผู้ใช้ใหม่
            </h1>
        </div>
        <p>สร้างบัญชีผู้ใช้ใหม่เข้าสู่ระบบเบิกเงิน</p>
        <div class="admin-badge">
            <i class="fas fa-shield-alt"></i>
            <?php echo htmlspecialchars($_SESSION['fullname']); ?> • ผู้ดูแลระบบ
        </div>
    </div>

    <!-- Form -->
    <form method="POST" class="form-container" id="addUserForm">
        <div class="form-group">
            <label for="student_id" class="required">
                รหัสนักศึกษา/บุคลากร
                <span class="tooltip">
                    <i class="fas fa-info-circle"></i>
                    <span class="tooltip-text">กรอกรหัสนักศึกษา 12 หลัก หรือรหัสบุคลากร</span>
                </span>
            </label>
            <div class="input-group">
                <i class="fas fa-id-card"></i>
                <input type="text" id="student_id" name="student_id" class="input" placeholder="รหัส 12 หลัก" maxlength="12" required>
            </div>
        </div>

        <div class="form-group">
            <label for="fullname" class="required">ชื่อ-นามสกุล</label>
            <div class="input-group">
                <i class="fas fa-user"></i>
                <input type="text" id="fullname" name="fullname" class="input" placeholder="ชื่อ-นามสกุล" required>
            </div>
        </div>

        <div class="form-group">
            <label for="phone" class="required">เบอร์โทรศัพท์</label>
            <div class="input-group">
                <i class="fas fa-phone"></i>
                <input type="tel" id="phone" name="phone" class="input" placeholder="เบอร์โทร 10 หลัก" maxlength="10" required>
            </div>
        </div>

        <div class="form-group">
            <label for="email" class="required">อีเมล</label>
            <div class="input-group">
                <i class="fas fa-envelope"></i>
                <input type="email" id="email" name="email" class="input" placeholder="example@rmuti.ac.th" required>
            </div>
        </div>

        <div class="form-group">
            <label for="password" class="required">รหัสผ่าน</label>
            <div class="input-group">
                <i class="fas fa-lock"></i>
                <input type="password" id="password" name="password" class="input" placeholder="สร้างรหัสผ่าน" required onkeyup="checkPasswordStrength(this.value)">
            </div>
            <div class="password-strength">
                <div class="strength-bar">
                    <div class="strength-fill" id="password-strength-fill"></div>
                </div>
                <div class="strength-text" id="password-strength-text">ความแข็งแรง</div>
            </div>
        </div>

        <div class="form-group">
            <label class="required">สิทธิ์การใช้งาน</label>
            <div class="role-selector">
                <div class="role-option selected" data-value="user" onclick="selectRole(this)">
                    <i class="fas fa-user"></i>
                    <div class="role-name">ผู้ใช้ทั่วไป</div>
                </div>
                <div class="role-option" data-value="admin" onclick="selectRole(this)">
                    <i class="fas fa-shield-alt"></i>
                    <div class="role-name">ผู้ดูแลระบบ</div>
                </div>
            </div>
            <input type="hidden" id="role" name="role" value="user">
        </div>

        <button type="submit" class="btn btn-primary" id="submitBtn">
            <i class="fas fa-user-plus"></i> เพิ่มผู้ใช้
        </button>
    </form>

    <a href="dashboard_admin.php" class="btn btn-secondary">
        <i class="fas fa-arrow-left"></i> กลับสู่แดชบอร์ด
    </a>
</div>

<script>
// Role Selection
function selectRole(element) {
    document.querySelectorAll('.role-option').forEach(option => {
        option.classList.remove('selected');
    });
    element.classList.add('selected');
    document.getElementById('role').value = element.getAttribute('data-value');
}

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
document.getElementById('student_id').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
    if (this.value.length > 12) {
        this.value = this.value.slice(0, 12);
    }
});

document.getElementById('phone').addEventListener('input', function() {
    this.value = this.value.replace(/\D/g, '');
    if (this.value.length > 10) {
        this.value = this.value.slice(0, 10);
    }
});

// Form submission with loading state
document.getElementById('addUserForm').addEventListener('submit', function(e) {
    const submitBtn = document.getElementById('submitBtn');
    
    // ตรวจสอบข้อมูลเบื้องต้น
    const email = document.getElementById('email').value.trim();
    const phone = document.getElementById('phone').value.trim();
    const password = document.getElementById('password').value;
    
    if (!email.includes('@')) {
        e.preventDefault();
        showAlert('error', 'รูปแบบอีเมลไม่ถูกต้อง');
        return;
    }
    
    if (phone.length !== 10) {
        e.preventDefault();
        showAlert('error', 'เบอร์โทรศัพท์ต้องมี 10 หลัก');
        return;
    }
    
    if (password.length < 6) {
        e.preventDefault();
        showAlert('error', 'รหัสผ่านต้องมีอย่างน้อย 6 ตัวอักษร');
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
    container.insertBefore(alertDiv, header);
    
    setTimeout(() => {
        const alert = document.getElementById('dynamicAlert');
        if (alert) alert.remove();
    }, 4000);
}

// Focus effects
document.querySelectorAll('.input-group').forEach(group => {
    const input = group.querySelector('input, select');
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

// Initialize role selection
document.addEventListener('DOMContentLoaded', function() {
    selectRole(document.querySelector('.role-option[data-value="user"]'));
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