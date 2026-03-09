<?php
session_name("USERSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$result = false;

if (!empty($_SESSION['student_id'])) {
    $sql = "
        SELECT bf.* FROM borrow_forms bf 
        JOIN users u ON bf.user_id = u.id 
        WHERE u.student_id = ?
        ORDER BY bf.created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $_SESSION['student_id']);
    $stmt->execute();
    $result = $stmt->get_result();
}

if (!$result || $result->num_rows === 0) {
    $sql = "
        SELECT * FROM borrow_forms 
        WHERE user_id = ?
        ORDER BY created_at DESC
    ";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $_SESSION['user_id']);
    $stmt->execute();
    $result = $stmt->get_result();
}

// คำนวณยอดรวมทั้งหมด
$total_amount = 0;
if ($result && $result->num_rows > 0) {
    $result->data_seek(0);
    while($row = $result->fetch_assoc()) {
        $total_amount += ($row['uniformFee'] ?? 0) + ($row['supplyFee'] ?? 0);
    }
    $result->data_seek(0);
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes">
    <title>ประวัติการเบิกเงิน | ระบบเบิกเงิน RMUTI</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary: #ff1493;
            --primary-dark: #ff1493;
            --primary-light: #fff0f5;
            --primary-soft: #ffb6c1;
            --primary-pale: #ffe4e1;
            --secondary: #ff85b3;
            --success: #ff9eb5;
            --success-dark: #ff7a9e;
            --warning: #ffb347;
            --danger: #ff4466;
            --danger-dark: #ff1a47;
            --dark: #4a2c3a;
            --light: #fff5f9;
            --white: #ffffff;
            --gray: #9b6b7c;
            --gray-light: #f8d7e3;
            --border: #ffd9e6;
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
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #ffb6c1 0%, #ffb6c1 50%, #ffb6c1 100%);
            min-height: 100vh;
            color: var(--dark);
            line-height: 1.5;
            padding: 16px;
            position: relative;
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
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 16px 20px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            margin-bottom: 20px;
            border: 1px solid rgba(255, 182, 193, 0.5);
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

        .header-container {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 12px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .brand-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
            transition: var(--transition);
            flex-shrink: 0;
        }

        .brand-icon i {
            font-size: 22px;
            color: white;
        }

        .brand-logo {
            height: 45px;
            width: auto;
            border-radius: 8px;
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.3);
            transition: var(--transition);
        }

        .brand-logo:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(255, 20, 147, 0.4);
        }

        .brand-text h1 {
            font-size: clamp(18px, 5vw, 22px);
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 2px;
            line-height: 1.2;
        }

        .brand-text p {
            font-size: clamp(11px, 3vw, 13px);
            color: var(--gray);
        }

        .user-profile {
            display: flex;
            align-items: center;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            padding: 6px 14px;
            border-radius: 40px;
            border: 1px solid var(--border);
            transition: var(--transition);
        }

        .user-info:hover {
            background: white;
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .user-avatar {
            width: 32px;
            height: 32px;
            background: var(--primary);
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 13px;
            flex-shrink: 0;
        }

        .user-details {
            display: flex;
            flex-direction: column;
        }

        .user-name {
            font-weight: 600;
            color: var(--dark);
            font-size: 13px;
        }

        .user-role {
            font-size: 10px;
            color: var(--gray);
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius);
            padding: 18px 15px;
            border: 1px solid rgba(255, 182, 193, 0.5);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .stat-icon {
            width: 45px;
            height: 45px;
            border-radius: 10px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 20px;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .stat-card:hover .stat-icon {
            background: var(--primary);
            color: white;
            transform: scale(1.05);
        }

        .stat-content {
            flex: 1;
        }

        .stat-label {
            font-size: 13px;
            color: var(--gray);
            margin-bottom: 4px;
        }

        .stat-value {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }

        .stat-badge {
            font-size: 11px;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 4px;
            margin-top: 2px;
        }

        .stat-badge i {
            color: var(--primary);
            font-size: 10px;
        }

        /* Content Section */
        .content-section {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            overflow: hidden;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 182, 193, 0.5);
        }

        .content-header {
            padding: 16px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 10px;
            background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
        }

        .content-header-left {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .content-header i {
            font-size: 20px;
            color: var(--primary);
            background: white;
            width: 38px;
            height: 38px;
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: var(--shadow);
        }

        .content-header h2 {
            font-size: 18px;
            color: var(--dark);
            font-weight: 600;
        }

        .total-badge {
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 6px 16px;
            border-radius: 30px;
            font-size: 13px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 6px;
            border: 1px solid var(--border);
        }

        .total-badge i {
            color: var(--primary);
            font-size: 12px;
        }

        /* Table */
        .table-container {
            overflow-x: auto;
            padding: 0;
            -webkit-overflow-scrolling: touch;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            min-width: 650px;
        }

        thead th {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            padding: 15px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            color: white;
            border: none;
            position: relative;
            white-space: nowrap;
        }

        thead th:last-child {
            text-align: right;
            padding-right: 25px;
        }

        thead th:not(:last-child)::after {
            content: '';
            position: absolute;
            right: 0;
            top: 20%;
            height: 60%;
            width: 1px;
            background: rgba(255, 255, 255, 0.2);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: var(--transition);
        }

        tbody tr:hover {
            background: var(--primary-light);
        }

        tbody td {
            padding: 15px 20px;
            font-size: 14px;
            vertical-align: middle;
            color: var(--dark);
        }

        tbody td:last-child {
            text-align: right;
            padding-right: 25px;
        }

        .id-badge {
            font-weight: 600;
            color: var(--primary);
            background: var(--primary-light);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 12px;
            display: inline-block;
            border: 1px solid var(--border);
        }

        .date-badge {
            display: flex;
            flex-direction: column;
        }

        .date-badge .date {
            font-weight: 500;
            color: var(--dark);
            display: flex;
            align-items: center;
            gap: 5px;
            font-size: 13px;
        }

        .date-badge .date i {
            color: var(--primary);
            font-size: 11px;
        }

        .date-badge .time {
            font-size: 11px;
            color: var(--gray);
            margin-top: 2px;
            display: flex;
            align-items: center;
            gap: 4px;
        }

        .date-badge .time i {
            color: var(--gray);
            font-size: 10px;
        }

        .btn-group {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
            justify-content: flex-end;
        }

        .btn {
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 6px;
            transition: var(--transition);
            border: none;
            cursor: pointer;
            white-space: nowrap;
        }

        .btn:active {
            transform: scale(0.97);
        }

        .btn-view {
            background: var(--primary-light);
            color: var(--primary);
            border: 1px solid transparent;
        }

        .btn-view:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 105, 180, 0.3);
        }

        .btn-delete {
            background: #fee2e2;
            color: var(--danger);
            border: 1px solid transparent;
        }

        .btn-delete:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-2px);
            box-shadow: 0 4px 10px rgba(255, 68, 102, 0.3);
        }

        .btn i {
            font-size: 12px;
        }

        /* Custom Confirm Dialog */
        .confirm-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.5);
            backdrop-filter: blur(5px);
            z-index: 1000;
            display: none;
            justify-content: center;
            align-items: center;
            animation: fadeIn 0.3s ease;
            padding: 16px;
        }

        .confirm-dialog {
            background: white;
            border-radius: var(--radius-lg);
            padding: 25px;
            max-width: 380px;
            width: 100%;
            text-align: center;
            box-shadow: var(--shadow-lg);
            animation: slideUp 0.3s ease;
            border: 1px solid var(--border);
        }

        .confirm-icon {
            width: 60px;
            height: 60px;
            background: #fee2e2;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 15px;
            color: var(--danger);
            font-size: 28px;
        }

        .confirm-title {
            font-size: 20px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 10px;
        }

        .confirm-message {
            color: var(--gray);
            margin-bottom: 20px;
            font-size: 15px;
            line-height: 1.5;
        }

        .confirm-buttons {
            display: flex;
            gap: 12px;
        }

        .confirm-btn {
            flex: 1;
            padding: 12px;
            border: none;
            border-radius: var(--radius);
            font-weight: 600;
            font-size: 15px;
            cursor: pointer;
            transition: var(--transition);
            font-family: 'Prompt', sans-serif;
        }

        .confirm-btn:active {
            transform: scale(0.97);
        }

        .confirm-btn.cancel {
            background: var(--light);
            color: var(--gray);
            border: 1px solid var(--border);
        }

        .confirm-btn.cancel:hover {
            background: var(--gray-light);
            transform: translateY(-2px);
        }

        .confirm-btn.delete {
            background: var(--danger);
            color: white;
        }

        .confirm-btn.delete:hover {
            background: var(--danger-dark);
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(255, 68, 102, 0.3);
        }

        /* Empty State */
        .empty-state {
            padding: 60px 20px;
            text-align: center;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.3;
            color: var(--primary);
        }

        .empty-state h3 {
            font-size: 22px;
            margin-bottom: 10px;
            color: var(--dark);
        }

        .empty-state p {
            color: var(--gray);
            margin-bottom: 20px;
            font-size: 15px;
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            padding: 14px 28px;
            border-radius: 40px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            transition: var(--transition);
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
            font-size: 14px;
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 20, 147, 0.5);
        }

        .btn-primary:active {
            transform: scale(0.97);
        }

        /* Navigation Buttons */
        .nav-buttons {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 25px;
            flex-wrap: wrap;
        }

        .nav-btn {
            padding: 14px 28px;
            border-radius: 40px;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: var(--transition);
            font-size: 15px;
            flex: 1;
            min-width: 200px;
            justify-content: center;
        }

        .nav-btn:active {
            transform: scale(0.97);
        }

        .nav-btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        }

        .nav-btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 20, 147, 0.5);
        }

        .nav-btn-secondary {
            background: white;
            color: var(--primary);
            border: 2px solid var(--primary);
        }

        .nav-btn-secondary:hover {
            background: var(--primary-light);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            color: rgba(255, 255, 255, 0.8);
            font-size: 13px;
            position: relative;
            z-index: 10;
        }

        .footer a {
            color: white;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .footer a:hover {
            color: var(--primary-light);
            text-decoration: underline;
        }

        /* Tablet */
        @media (min-width: 768px) {
            body {
                padding: 20px;
            }

            .header {
                padding: 20px 30px;
            }

            .brand-icon {
                width: 50px;
                height: 50px;
            }

            .brand-icon i {
                font-size: 24px;
            }

            .brand-logo {
                height: 50px;
            }

            .brand-text h1 {
                font-size: 22px;
            }

            .stats-grid {
                gap: 20px;
            }

            .stat-card {
                padding: 20px;
            }

            .stat-icon {
                width: 50px;
                height: 50px;
                font-size: 22px;
            }

            .stat-value {
                font-size: 28px;
            }

            .content-header {
                padding: 18px 25px;
            }

            .content-header i {
                width: 40px;
                height: 40px;
                font-size: 22px;
            }

            .content-header h2 {
                font-size: 18px;
            }

            thead th {
                padding: 15px 20px;
                font-size: 14px;
            }

            thead th:last-child {
                padding-right: 25px;
            }

            tbody td {
                padding: 15px 20px;
                font-size: 14px;
            }

            tbody td:last-child {
                padding-right: 25px;
            }

            .nav-btn {
                flex: 0 1 auto;
                min-width: auto;
            }
        }

        /* Desktop */
        @media (min-width: 1024px) {
            .stats-grid {
                gap: 25px;
            }

            .stat-card {
                padding: 22px;
            }
        }

        /* Touch Optimization */
        @media (hover: none) and (pointer: coarse) {
            .btn:hover,
            .nav-btn:hover,
            .stat-card:hover,
            .user-info:hover {
                transform: none;
            }

            .btn:active {
                transform: scale(0.97);
            }

            .nav-btn:active {
                transform: scale(0.97);
            }
        }

        /* Animations for table rows */
        tbody tr {
            animation: rowFadeIn 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes rowFadeIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        tbody tr:nth-child(1) { animation-delay: 0.1s; }
        tbody tr:nth-child(2) { animation-delay: 0.15s; }
        tbody tr:nth-child(3) { animation-delay: 0.2s; }
        tbody tr:nth-child(4) { animation-delay: 0.25s; }
        tbody tr:nth-child(5) { animation-delay: 0.3s; }
        tbody tr:nth-child(6) { animation-delay: 0.35s; }
        tbody tr:nth-child(7) { animation-delay: 0.4s; }
        tbody tr:nth-child(8) { animation-delay: 0.45s; }
        tbody tr:nth-child(9) { animation-delay: 0.5s; }
        tbody tr:nth-child(10) { animation-delay: 0.55s; }
    </style>
</head>
<body>

<!-- Floating Background Elements -->
<div class="bg-decoration">
    <div class="bg-circle bg-circle-1"></div>
    <div class="bg-circle bg-circle-2"></div>
    <div class="bg-circle bg-circle-3"></div>
</div>

<!-- Custom Confirm Dialog -->
<div class="confirm-overlay" id="confirmOverlay">
    <div class="confirm-dialog">
        <div class="confirm-icon">
            <i class="fas fa-exclamation-triangle"></i>
        </div>
        <h3 class="confirm-title">ยืนยันการลบ</h3>
        <p class="confirm-message" id="confirmMessage">คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?</p>
        <div class="confirm-buttons">
            <button class="confirm-btn cancel" onclick="hideConfirm()">ยกเลิก</button>
            <button class="confirm-btn delete" id="confirmDeleteBtn">ลบรายการ</button>
        </div>
    </div>
</div>

<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="header-container">
            <div class="brand">
                <img src="https://democratic-salmon-s8tdaaxbvb.edgeone.app/รูปตราสาขา.jpg" alt="โลโก้ RMUTI" class="brand-logo">
                <div class="brand-text">
                    <h1>ระบบเบิกเงิน RMUTI</h1>
                    <p>มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน</p>
                </div>
            </div>
            <div class="user-profile">
                <div class="user-info">
                    <div class="user-avatar">
                        <i class="fas fa-user"></i>
                    </div>
                    <div class="user-details">
                        <span class="user-name"><?php echo htmlspecialchars($_SESSION['fullname'] ?? 'ผู้ใช้งาน'); ?></span>
                        <span class="user-role">ผู้ใช้ทั่วไป</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <?php if($result && $result->num_rows > 0): ?>
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">รายการทั้งหมด</div>
                <div class="stat-value"><?php echo $result->num_rows; ?></div>
                <div class="stat-badge">
                    <i class="fas fa-check-circle"></i> รายการ
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-coins"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">รวมยอดเบิก</div>
                <div class="stat-value"><?php echo number_format($total_amount); ?></div>
                <div class="stat-badge">
                    <i class="fas fa-baht-sign"></i> บาท
                </div>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Content Section -->
    <div class="content-section">
        <div class="content-header">
            <div class="content-header-left">
                <i class="fas fa-history"></i>
                <h2>ประวัติการเบิกเงิน</h2>
            </div>
            <?php if($result && $result->num_rows > 0): ?>
            <div class="total-badge">
                <i class="fas fa-list"></i>
                <?php echo $result->num_rows; ?> รายการ
            </div>
            <?php endif; ?>
        </div>
        
        <?php if($result && $result->num_rows > 0): ?>
        <div class="table-container">
            <table>
                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>วันที่ทำรายการ</th>
                        <th>ชื่อนักเรียน/นักศึกษา</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $counter = 1;
                    while($row = $result->fetch_assoc()): 
                    ?>
                    <tr>
                        <td>
                            <span class="id-badge">#<?php echo str_pad($counter, 3, '0', STR_PAD_LEFT); ?></span>
                        </td>
                        <td>
                            <div class="date-badge">
                                <span class="date">
                                    <i class="far fa-calendar-alt"></i>
                                    <?php echo !empty($row['created_at']) ? date('d/m/Y', strtotime($row['created_at'])) : '-'; ?>
                                </span>
                                <span class="time">
                                    <i class="far fa-clock"></i>
                                    <?php echo !empty($row['created_at']) ? date('H:i', strtotime($row['created_at'])) : '-'; ?> น.
                                </span>
                            </div>
                        </td>
                        <td>
                            <div style="font-weight: 500; color: var(--dark);"><?php echo htmlspecialchars($row['studentName']); ?></div>
                            <small style="color: var(--gray);"><?php echo htmlspecialchars($row['major'] ?? 'ไม่ระบุสาขา'); ?></small>
                        </td>
                        <td>
                            <div class="btn-group">
                                <a href="view_student2.php?id=<?php echo $row['id']; ?>" class="btn btn-view" title="ดูรายละเอียด">
                                    <i class="fas fa-eye"></i>
                                    <span>ดูรายละเอียด</span>
                                </a>
                                <a href="javascript:void(0);" class="btn btn-delete" 
                                   onclick="showDeleteConfirm('delete_form.php?id=<?php echo $row['id']; ?>', '<?php echo htmlspecialchars($row['studentName']); ?>')" 
                                   title="ลบรายการ">
                                    <i class="fas fa-trash-alt"></i>
                                    <span>ลบ</span>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                    $counter++;
                    endwhile; 
                    ?>
                </tbody>
            </table>
        </div>
        <?php else: ?>
        <div class="empty-state">
            <i class="fas fa-folder-open"></i>
            <h3>ไม่พบประวัติการเบิกเงิน</h3>
            <p>คุณยังไม่มีรายการเบิกเงินในระบบ เริ่มต้นสร้างรายการใหม่ได้เลย</p>
            <a href="index.php" class="btn-primary">
                <i class="fas fa-plus-circle"></i> สร้างรายการเบิกเงิน
            </a>
        </div>
        <?php endif; ?>
    </div>

    <!-- Navigation Buttons -->
    <div class="nav-buttons">
        <a href="index.php" class="nav-btn nav-btn-primary">
            <i class="fas fa-plus-circle"></i> สร้างรายการเบิกใหม่
        </a>
        <a href="index.php" class="nav-btn nav-btn-secondary">
            <i class="fas fa-arrow-left"></i> กลับหน้าหลัก
        </a>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© <?php echo date('Y'); ?> มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน วิทยาเขตสุรินทร์</p>
        <p>พัฒนาโดย <a href="#">ฝ่ายเทคโนโลยีสารสนเทศ</a></p>
    </div>
</div>

<script>
// Variables for delete confirmation
let deleteUrl = '';

// Custom confirm dialog functions
function showDeleteConfirm(url, studentName) {
    deleteUrl = url;
    const overlay = document.getElementById('confirmOverlay');
    const message = document.getElementById('confirmMessage');
    message.textContent = `คุณแน่ใจหรือไม่ว่าต้องการลบรายการของ ${studentName}? การกระทำนี้ไม่สามารถยกเลิกได้`;
    overlay.style.display = 'flex';
}

function hideConfirm() {
    const overlay = document.getElementById('confirmOverlay');
    overlay.style.display = 'none';
}

// Handle delete confirmation
document.getElementById('confirmDeleteBtn').addEventListener('click', function() {
    if (deleteUrl) {
        window.location.href = deleteUrl;
    }
    hideConfirm();
});

// Close confirm dialog when clicking outside
document.getElementById('confirmOverlay').addEventListener('click', function(e) {
    if (e.target === this) {
        hideConfirm();
    }
});

// Animation for table rows
document.querySelectorAll('tbody tr').forEach(row => {
    row.addEventListener('mouseenter', function() {
        if (window.matchMedia('(hover: hover)').matches) {
            this.style.transform = 'scale(1.002)';
        }
    });
    
    row.addEventListener('mouseleave', function() {
        if (window.matchMedia('(hover: hover)').matches) {
            this.style.transform = 'scale(1)';
        }
    });
});

// Header animation on scroll
const header = document.querySelector('.header');
window.addEventListener('scroll', function() {
    if(window.scrollY > 100 && window.innerWidth > 768) {
        header.style.transform = 'scale(0.98)';
        header.style.opacity = '0.9';
    } else {
        header.style.transform = 'scale(1)';
        header.style.opacity = '1';
    }
});

// Parallax effect for floating elements (disable on mobile)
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