<?php
session_name("USERSESSID");
session_start();
include 'db.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);
if (!$id) {
    die("ไม่พบ ID ข้อมูลที่ต้องการดู");
}

$stmt = $conn->prepare("SELECT * FROM borrow_forms WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    die("ไม่พบข้อมูลในระบบ");
}

$student = $result->fetch_assoc();
$stmt->close();

$totalAmount = ($student['uniformFee'] ?? 0) + ($student['supplyFee'] ?? 0);

// ฟังก์ชันสำหรับดึงโลโก้ธนาคาร
function getBankLogo($bank_name) {
    $logos = [
        'กรุงไทย' => 'https://romantic-green-rmjnn2e2of.edgeone.app/images.png',
        'กสิกรไทย' => 'https://decisive-blush-dsdpdmkzuz.edgeone.app/a03cf5e37b4b1d0b376ad04a6b39e0b3.jpg',
        'ไทยพาณิชย์' => 'https://southern-azure-49viuhwlj0.edgeone.app/scb-logo.png',
        'กรุงเทพ' => 'https://distinctive-aqua-ua9k3lb8qd.edgeone.app/1a9fa59de070d1ff9a1d86e01e1ba749.jpg',
        'กรุงศรีอยุธยา' => 'https://atomic-azure-wmdtjzqnbk.edgeone.app/images%20(1).png',
        'ทหารไทยธนชาต' => 'https://cautious-olive-ft34crf7mf.edgeone.app/images%20(2).png',
        'ออมสิน' => 'https://minimal-apricot-f9rvrnvmrg.edgeone.app/images%20(3).png',
        'ธกส' => 'https://nuclear-amethyst-6ocnjlkwfe.edgeone.app/BAAC_Logo.svg.png'
    ];
    
    return $logos[$bank_name] ?? 'https://cdn-icons-png.flaticon.com/128/2830/2830284.png';
}

// ฟังก์ชันแปลงวันที่เป็นภาษาไทย
function thai_date($datetime) {
    if (empty($datetime)) return '-';
    $months = [
        '01' => 'มกราคม', '02' => 'กุมภาพันธ์', '03' => 'มีนาคม',
        '04' => 'เมษายน', '05' => 'พฤษภาคม', '06' => 'มิถุนายน',
        '07' => 'กรกฎาคม', '08' => 'สิงหาคม', '09' => 'กันยายน',
        '10' => 'ตุลาคม', '11' => 'พฤศจิกายน', '12' => 'ธันวาคม'
    ];
    $date = date('d', strtotime($datetime));
    $month = $months[date('m', strtotime($datetime))];
    $year = date('Y', strtotime($datetime)) + 543;
    $time = date('H:i', strtotime($datetime));
    return "$date $month $year เวลา $time น.";
}

// ฟังก์ชันแปลงตัวเลขเป็นตัวหนังสือภาษาไทย
function thai_number_to_text($number) {
    $texts = [
        '', 'หนึ่ง', 'สอง', 'สาม', 'สี่', 'ห้า', 'หก', 'เจ็ด', 'แปด', 'เก้า'
    ];
    $units = ['', 'สิบ', 'ร้อย', 'พัน', 'หมื่น', 'แสน', 'ล้าน'];
    
    $number = intval($number);
    if ($number == 0) return 'ศูนย์';
    
    $str = '';
    $pos = 0;
    
    while ($number > 0) {
        $digit = $number % 10;
        if ($digit > 0) {
            if ($pos == 1 && $digit == 1) {
                $str = 'เอ็ด' . $str;
            } elseif ($pos == 0 && $digit == 2) {
                $str = 'ยี่' . $str;
            } else {
                $str = $texts[$digit] . $units[$pos] . $str;
            }
        }
        $number = floor($number / 10);
        $pos++;
    }
    
    return $str . 'บาท';
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายละเอียดข้อมูล | <?= htmlspecialchars($student['studentName']) ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #ffb6c1 0%, #ffb6c1 50%, #ffb6c1 100%);
            color: #4a2c3a;
            line-height: 1.6;
            padding: 24px;
            min-height: 100vh;
        }

        :root {
            --primary: #ff69b4;
            --primary-dark: #ff1493;
            --primary-light: #fff0f5;
            --primary-soft: #ffb6c1;
            --primary-pale: #ffe4e1;
            --secondary: #ff85b3;
            --accent: #ff3eb5;
            --dark: #4a2c3a;
            --darker: #2d1b24;
            --border: #ffd9e6;
            --border-light: #ffe4f0;
            --bg-light: #fff5f9;
            --muted: #9b6b7c;
            --muted-light: #c99aab;
            --danger: #ff4466;
            --success: #ff9eb5;
            --warning: #ffb347;
            --info: #ff69b4;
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
            width: 300px;
            height: 300px;
            top: -100px;
            right: -100px;
            animation-duration: 25s;
            background: radial-gradient(circle, rgba(255,182,193,0.3) 0%, rgba(255,105,180,0.1) 100%);
        }

        .bg-circle-2 {
            width: 400px;
            height: 400px;
            bottom: -150px;
            left: -150px;
            animation-duration: 30s;
            animation-delay: -5s;
            background: radial-gradient(circle, rgba(255,192,203,0.3) 0%, rgba(255,20,147,0.1) 100%);
        }

        .bg-circle-3 {
            width: 200px;
            height: 200px;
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
            max-width: 1000px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 32px;
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(255, 20, 147, 0.3);
            margin-bottom: 24px;
            text-align: center;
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

        .header h1 {
            font-size: 28px;
            font-weight: 600;
            color: var(--primary-dark);
            margin-bottom: 12px;
        }

        .date-badge {
            color: var(--muted);
            font-size: 14px;
            margin-bottom: 16px;
        }

        .student-badge {
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 12px 32px;
            border-radius: 50px;
            font-size: 20px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 12px;
            border: 1px solid var(--border);
            box-shadow: 0 4px 6px -1px rgba(255, 105, 180, 0.2);
        }

        .student-badge i {
            color: var(--primary);
        }

        /* Logo Header */
        .logo-header {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
            margin-bottom: 20px;
        }

        .logo-header img {
            height: 60px;
            width: auto;
            border-radius: 12px;
            border: 2px solid white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
            transition: all 0.3s ease;
        }

        .logo-header img:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.4);
        }

        .logo-header h2 {
            font-size: 24px;
            color: var(--primary-dark);
            font-weight: 600;
        }

        /* Content Card */
        .content-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: 24px;
            box-shadow: 0 20px 25px -5px rgba(255, 20, 147, 0.3);
            border: 1px solid rgba(255, 182, 193, 0.5);
            overflow: hidden;
            margin-bottom: 24px;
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

        /* Section */
        .section {
            border-bottom: 1px solid var(--border);
            transition: all 0.3s ease;
        }

        .section:last-child {
            border-bottom: none;
        }

        .section:hover {
            background: rgba(255, 255, 255, 0.5);
        }

        .section-header {
            padding: 18px 24px;
            background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .section-header i {
            width: 24px;
            color: var(--primary);
            font-size: 18px;
        }

        .section-header h3 {
            font-size: 18px;
            font-weight: 600;
            color: var(--primary-dark);
        }

        /* Grid Layout */
        .info-grid {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 0;
        }

        .info-item {
            display: flex;
            border-bottom: 1px solid var(--border-light);
            border-right: 1px solid var(--border-light);
            transition: all 0.2s ease;
        }

        .info-item:hover {
            background: var(--primary-light);
        }

        .info-item:nth-child(even) {
            border-right: none;
        }

        .info-item.full-width {
            grid-column: 1 / -1;
            border-right: none;
        }

        .info-label {
            width: 160px;
            padding: 14px 16px;
            background: rgba(255, 255, 255, 0.5);
            font-size: 13px;
            font-weight: 500;
            color: var(--muted);
            display: flex;
            align-items: center;
            gap: 8px;
            border-right: 1px solid var(--border-light);
        }

        .info-label i {
            width: 16px;
            color: var(--primary);
            opacity: 0.8;
            font-size: 13px;
        }

        .info-value {
            flex: 1;
            padding: 14px 16px;
            font-size: 14px;
            color: var(--dark);
            display: flex;
            align-items: center;
            flex-wrap: wrap;
            gap: 8px;
            background: white;
        }

        /* Address Style */
        .address-text {
            line-height: 1.6;
        }

        /* Badges */
        .badge {
            display: inline-flex;
            align-items: center;
            padding: 4px 12px;
            background: var(--primary-light);
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
            color: var(--primary-dark);
            gap: 4px;
            border: 1px solid var(--border);
            transition: all 0.2s ease;
        }

        .badge:hover {
            transform: translateY(-2px);
            box-shadow: 0 2px 4px rgba(255, 105, 180, 0.2);
        }

        .badge-primary {
            background: var(--primary-light);
            color: var(--primary-dark);
            border-color: var(--border);
        }

        .badge-success {
            background: #f0fdf4;
            color: #166534;
            border-color: #bbf7d0;
        }

        .badge-warning {
            background: #fffbeb;
            color: #92400e;
            border-color: #fde68a;
        }

        .badge-info {
            background: var(--primary-light);
            color: var(--primary-dark);
            border-color: var(--border);
        }

        /* Bank Style */
        .bank-info {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-wrap: wrap;
        }

        .bank-name {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: var(--primary-light);
            padding: 6px 14px;
            border-radius: 8px;
            border: 1px solid var(--border);
            transition: all 0.2s ease;
        }

        .bank-name:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(255, 105, 180, 0.2);
        }

        .bank-logo {
            width: 24px;
            height: 24px;
            object-fit: contain;
            border-radius: 4px;
        }

        .bank-name i {
            color: var(--primary);
        }

        .account-number {
            font-family: monospace;
            font-size: 16px;
            font-weight: 600;
            color: var(--primary-dark);
            letter-spacing: 0.5px;
            background: var(--primary-light);
            padding: 4px 12px;
            border-radius: 8px;
            border: 1px solid var(--border);
        }

        /* File Links */
        .file-links {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .file-link {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 18px;
            background: var(--primary-light);
            border: 1px solid var(--border);
            border-radius: 10px;
            color: var(--primary-dark);
            text-decoration: none;
            font-size: 13px;
            transition: all 0.3s ease;
        }

        .file-link:hover {
            background: var(--primary);
            color: white;
            border-color: var(--primary);
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(255, 105, 180, 0.3);
        }

        .file-link:hover i {
            color: white;
        }

        .file-link i {
            color: var(--primary);
            font-size: 14px;
            transition: all 0.3s ease;
        }

        /* Amount Style */
        .amount-list {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .amount-item {
            padding: 6px 16px;
            background: var(--primary-light);
            border-radius: 20px;
            font-size: 14px;
            border: 1px solid var(--border);
            color: var(--primary-dark);
            transition: all 0.2s ease;
        }

        .amount-item:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 6px rgba(255, 105, 180, 0.2);
        }

        .total-amount {
            font-size: 24px;
            font-weight: 700;
            color: var(--danger);
            background: #fee2e2;
            padding: 4px 16px;
            border-radius: 30px;
            border: 1px solid #fecaca;
        }

        /* Note Box */
        .note-box {
            margin: 20px 24px;
            padding: 18px 22px;
            background: var(--primary-light);
            border: 1px solid var(--border);
            border-radius: 16px;
            color: var(--primary-dark);
            font-size: 14px;
            display: flex;
            gap: 12px;
            transition: all 0.3s ease;
        }

        .note-box:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 16px rgba(255, 105, 180, 0.2);
        }

        .note-box i {
            color: var(--primary);
            opacity: 0.8;
            font-size: 18px;
        }

        /* Button Group */
        .button-group {
            display: flex;
            justify-content: center;
            gap: 15px;
            margin-top: 32px;
            flex-wrap: wrap;
            animation: slideUp 0.7s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .btn {
            padding: 14px 32px;
            border-radius: 50px;
            font-size: 16px;
            font-weight: 500;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: all 0.3s ease;
            border: 1px solid transparent;
        }

        .btn:hover {
            transform: translateY(-3px);
        }

        .btn-back {
            background: white;
            color: var(--muted);
            border-color: var(--border);
        }

        .btn-back:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
            border-color: var(--primary);
            box-shadow: 0 8px 16px rgba(255, 105, 180, 0.2);
        }

        .btn-edit {
            background: var(--primary-light);
            color: var(--primary-dark);
            border-color: var(--border);
        }

        .btn-edit:hover {
            background: var(--primary);
            color: white;
            box-shadow: 0 8px 16px rgba(255, 105, 180, 0.3);
        }

        .btn-print {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        }

        .btn-print:hover {
            background: var(--primary-dark);
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.5);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 16px; }
            
            .info-grid { grid-template-columns: 1fr; }
            
            .info-item {
                flex-direction: column;
                border-right: none;
            }
            
            .info-item:nth-child(even) { border-right: none; }
            
            .info-label {
                width: 100%;
                border-right: none;
                border-bottom: 1px solid var(--border-light);
                padding: 12px 16px;
            }
            
            .info-value { padding: 12px 16px; }
            
            .button-group { 
                flex-direction: column;
                padding: 0 20px;
            }
            
            .btn { 
                width: 100%;
                justify-content: center;
            }
            
            .header { padding: 24px; }
            .header h1 { font-size: 22px; }
            .student-badge { 
                font-size: 16px;
                padding: 10px 20px;
            }

            .logo-header img {
                height: 50px;
            }

            .logo-header h2 {
                font-size: 20px;
            }
        }

        @media (max-width: 480px) {
            .section-header {
                padding: 14px 18px;
            }
            
            .section-header h3 {
                font-size: 16px;
            }
            
            .file-links {
                flex-direction: column;
            }
            
            .file-link {
                width: 100%;
                justify-content: center;
            }
            
            .total-amount {
                font-size: 20px;
            }

            .logo-header {
                flex-direction: column;
                gap: 10px;
            }
        }

        /* Animation for sections */
        .section {
            animation: sectionFadeIn 0.5s ease forwards;
            opacity: 0;
        }

        @keyframes sectionFadeIn {
            from {
                opacity: 0;
                transform: translateX(-10px);
            }
            to {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .section:nth-child(1) { animation-delay: 0.1s; }
        .section:nth-child(2) { animation-delay: 0.15s; }
        .section:nth-child(3) { animation-delay: 0.2s; }
        .section:nth-child(4) { animation-delay: 0.25s; }
        .section:nth-child(5) { animation-delay: 0.3s; }
        .section:nth-child(6) { animation-delay: 0.35s; }
        .section:nth-child(7) { animation-delay: 0.4s; }
        .section:nth-child(8) { animation-delay: 0.45s; }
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
        <h1>รายละเอียดคำขอเบิกเงิน</h1>
        <div class="date-badge">
            <i class="far fa-calendar-alt" style="margin-right: 6px;"></i>
            สร้างเมื่อ: <?= thai_date($student['created_at'] ?? '') ?>
        </div>
        <div class="student-badge">
            <i class="fas fa-user-graduate"></i>
            <?= htmlspecialchars($student['studentName']) ?>
        </div>
    </div>

    <!-- Content Card -->
    <div class="content-card">
        <!-- ข้อมูลนักเรียน -->
        <div class="section">
            <div class="section-header">
                <i class="fas fa-graduation-cap"></i>
                <h3>ข้อมูลนักเรียน</h3>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-id-card"></i> เลขบัตรประชาชน</div>
                    <div class="info-value"><?= htmlspecialchars($student['idcard'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-layer-group"></i> ระดับชั้น</div>
                    <div class="info-value"><?= htmlspecialchars($student['classYear'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-code-branch"></i> สาขาวิชา</div>
                    <div class="info-value"><?= htmlspecialchars($student['major'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-calendar"></i> ปีการศึกษา</div>
                    <div class="info-value">
                        <span class="badge badge-primary">
                            <i class="far fa-calendar-alt"></i> เทอม <?= htmlspecialchars($student['semester'] ?? '-') ?>
                        </span>
                        <span class="badge badge-primary">
                            <i class="fas fa-calendar"></i> <?= htmlspecialchars($student['eduYear'] ?? '-') ?>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- ข้อมูลผู้ปกครอง -->
        <div class="section">
            <div class="section-header">
                <i class="fas fa-users"></i>
                <h3>ข้อมูลผู้ปกครอง</h3>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-user"></i> ชื่อผู้ปกครอง</div>
                    <div class="info-value"><?= htmlspecialchars($student['parentName'] ?? '-') ?></div>
                </div>
                <div class="info-item full-width">
                    <div class="info-label"><i class="fas fa-map-pin"></i> ที่อยู่</div>
                    <div class="info-value address-text">
                        <?= htmlspecialchars($student['address'] ?? '-') ?>
                        <?php if (!empty($student['address_subdistrict'])): ?>
                            <br><span style="color: var(--muted);">ตำบล/แขวง: <?= htmlspecialchars($student['address_subdistrict']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($student['address_district'])): ?>
                            <br><span style="color: var(--muted);">อำเภอ/เขต: <?= htmlspecialchars($student['address_district']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($student['address_province'])): ?>
                            <br><span style="color: var(--muted);">จังหวัด: <?= htmlspecialchars($student['address_province']) ?></span>
                        <?php endif; ?>
                        <?php if (!empty($student['address_zipcode'])): ?>
                            <br><span style="color: var(--muted);">รหัสไปรษณีย์: <?= htmlspecialchars($student['address_zipcode']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- ข้อมูลผู้ขอเบิก -->
        <div class="section">
            <div class="section-header">
                <i class="fas fa-user-tie"></i>
                <h3>ข้อมูลผู้ขอเบิก</h3>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-signature"></i> ชื่อ-สกุล</div>
                    <div class="info-value"><?= htmlspecialchars($student['self_name'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-briefcase"></i> ตำแหน่ง</div>
                    <div class="info-value"><?= htmlspecialchars($student['self_position'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-id-card"></i> เลขประชาชน</div>
                    <div class="info-value"><?= htmlspecialchars($student['self_idcard'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-building"></i> หน่วยงาน</div>
                    <div class="info-value"><?= htmlspecialchars($student['self_office'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-sitemap"></i> สังกัด</div>
                    <div class="info-value"><?= htmlspecialchars($student['self_department'] ?? '-') ?></div>
                </div>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-phone"></i> เบอร์โทร</div>
                    <div class="info-value"><?= htmlspecialchars($student['self_phone'] ?? '-') ?></div>
                </div>
            </div>
        </div>

        <!-- ที่อยู่ข้าพเจ้า -->
        <?php if (!empty($student['self_house_no']) || !empty($student['self_soi']) || !empty($student['self_road']) || 
                  !empty($student['self_subdistrict']) || !empty($student['self_district']) || !empty($student['self_province'])): ?>
        <div class="section">
            <div class="section-header">
                <i class="fas fa-home"></i>
                <h3>ที่อยู่ข้าพเจ้า</h3>
            </div>
            <div class="info-grid">
                <div class="info-item full-width">
                    <div class="info-label"><i class="fas fa-location-dot"></i> ที่อยู่</div>
                    <div class="info-value address-text">
                        <?php 
                        $addr = [];
                        if (!empty($student['self_house_no'])) $addr[] = 'บ้านเลขที่ ' . $student['self_house_no'];
                        if (!empty($student['self_soi'])) $addr[] = 'ซอย ' . $student['self_soi'];
                        if (!empty($student['self_road'])) $addr[] = 'ถนน ' . $student['self_road'];
                        if (!empty($addr)) echo implode(' ', $addr) . '<br>';
                        ?>
                        <?php if (!empty($student['self_subdistrict'])): ?>
                            <span style="color: var(--muted);">ตำบล/แขวง: <?= htmlspecialchars($student['self_subdistrict']) ?></span><br>
                        <?php endif; ?>
                        <?php if (!empty($student['self_district'])): ?>
                            <span style="color: var(--muted);">อำเภอ/เขต: <?= htmlspecialchars($student['self_district']) ?></span><br>
                        <?php endif; ?>
                        <?php if (!empty($student['self_province'])): ?>
                            <span style="color: var(--muted);">จังหวัด: <?= htmlspecialchars($student['self_province']) ?></span><br>
                        <?php endif; ?>
                        <?php if (!empty($student['self_zipcode'])): ?>
                            <span style="color: var(--muted);">รหัสไปรษณีย์: <?= htmlspecialchars($student['self_zipcode']) ?></span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- ข้อมูลธนาคาร -->
        <div class="section">
            <div class="section-header">
                <i class="fas fa-university"></i>
                <h3>ข้อมูลธนาคาร</h3>
            </div>
            <div class="info-grid">
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-building-columns"></i> ธนาคาร</div>
                    <div class="info-value">
                        <?php if (!empty($student['bank_name'])): ?>
                        <span class="bank-name">
                            <img src="<?= getBankLogo($student['bank_name']) ?>" 
                                 alt="<?= htmlspecialchars($student['bank_name']) ?>" 
                                 class="bank-logo">
                            <?= htmlspecialchars($student['bank_name']) ?>
                            <?php if (!empty($student['bank_branch'])): ?>
                                <span style="color: var(--muted); font-weight: normal;">(สาขา<?= htmlspecialchars($student['bank_branch']) ?>)</span>
                            <?php endif; ?>
                        </span>
                        <?php else: ?>
                        -
                        <?php endif; ?>
                    </div>
                </div>
                <?php if (!empty($student['bank_type'])): ?>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-list"></i> ประเภทบัญชี</div>
                    <div class="info-value">
                        <span class="badge badge-info"><i class="fas fa-check-circle"></i> <?= htmlspecialchars($student['bank_type']) ?></span>
                    </div>
                </div>
                <?php endif; ?>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-hashtag"></i> เลขที่บัญชี</div>
                    <div class="info-value">
                        <span class="account-number"><?= htmlspecialchars($student['bank_account'] ?? '-') ?></span>
                    </div>
                </div>
                <?php if (!empty($student['ktb_case'])): ?>
                <div class="info-item">
                    <div class="info-label"><i class="fas fa-briefcase"></i> ประเภทผู้รับเงิน</div>
                    <div class="info-value">
                        <?php if ($student['ktb_case'] == 'government'): ?>
                            <span class="badge badge-primary"><i class="fas fa-building"></i> ข้าราชการ/ลูกจ้าง/พนักงานราชการ</span>
                        <?php elseif ($student['ktb_case'] == 'external'): ?>
                            <span class="badge badge-success"><i class="fas fa-user"></i> บุคคลภายนอก</span>
                        <?php endif; ?>
                    </div>
                </div>
                <?php endif; ?>
            </div>
        </div>

        <!-- ยอดเงิน -->
        <div class="section">
            <div class="section-header">
                <i class="fas fa-wallet"></i>
                <h3>ยอดเงินที่ขอเบิก</h3>
            </div>
            <div class="info-grid">
                <div class="info-item full-width">
                    <div class="info-label"><i class="fas fa-list"></i> รายการ</div>
                    <div class="info-value">
                        <div class="amount-list">
                            <?php if (($student['uniformFee'] ?? 0) > 0): ?>
                                <span class="amount-item"><i class="fas fa-tshirt"></i> ค่าเครื่องแบบ <?= number_format($student['uniformFee'], 2) ?> บาท</span>
                            <?php endif; ?>
                            <?php if (($student['supplyFee'] ?? 0) > 0): ?>
                                <span class="amount-item"><i class="fas fa-book"></i> ค่าอุปกรณ์ <?= number_format($student['supplyFee'], 2) ?> บาท</span>
                            <?php endif; ?>
                            <?php if (($student['uniformFee'] ?? 0) == 0 && ($student['supplyFee'] ?? 0) == 0): ?>
                                <span>-</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                <div class="info-item full-width">
                    <div class="info-label"><i class="fas fa-calculator"></i> รวมทั้งสิ้น</div>
                    <div class="info-value">
                        <span class="total-amount"><?= number_format($totalAmount, 2) ?> บาท</span>
                        <span style="color: var(--muted); margin-left: 8px;">(<?= thai_number_to_text($totalAmount) ?>)</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- การแจ้งเตือน -->
        <?php if (($student['notify_sms'] ?? 0) == 1 || ($student['notify_email'] ?? 0) == 1): ?>
        <div class="section">
            <div class="section-header">
                <i class="fas fa-bell"></i>
                <h3>การแจ้งเตือน</h3>
            </div>
            <div class="info-grid">
                <div class="info-item full-width">
                    <div class="info-label"><i class="fas fa-message"></i> ช่องทาง</div>
                    <div class="info-value">
                        <?php if (($student['notify_sms'] ?? 0) == 1): ?>
                            <span class="badge badge-primary">
                                <i class="fas fa-message"></i> SMS: <?= htmlspecialchars($student['notify_phone'] ?? '-') ?>
                            </span>
                        <?php endif; ?>
                        <?php if (($student['notify_email'] ?? 0) == 1): ?>
                            <span class="badge badge-primary">
                                <i class="fas fa-envelope"></i> Email: <?= htmlspecialchars($student['notify_email_address'] ?? '-') ?>
                            </span>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>

        <!-- เอกสารแนบ -->
        <div class="section">
            <div class="section-header">
                <i class="fas fa-paperclip"></i>
                <h3>เอกสารแนบ</h3>
            </div>
            <div class="info-grid">
                <div class="info-item full-width">
                    <div class="info-label"><i class="fas fa-file"></i> ไฟล์</div>
                    <div class="info-value">
                        <div class="file-links">
                            <?php if (!empty($student['idcard_file'])): ?>
                                <a href="uploads/<?= trim($student['idcard_file']) ?>" target="_blank" class="file-link">
                                    <i class="fas fa-id-card"></i> บัตรประชาชน
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($student['house_file'])): ?>
                                <a href="uploads/<?= $student['house_file'] ?>" target="_blank" class="file-link">
                                    <i class="fas fa-home"></i> ทะเบียนบ้าน
                                </a>
                            <?php endif; ?>
                            <?php if (!empty($student['bookbank_file'])): ?>
                                <a href="uploads/<?= $student['bookbank_file'] ?>" target="_blank" class="file-link">
                                    <i class="fas fa-university"></i> สมุดบัญชี
                                </a>
                            <?php endif; ?>
                            <?php if (empty($student['idcard_file']) && empty($student['house_file']) && empty($student['bookbank_file'])): ?>
                                <span style="color: var(--muted);">ไม่มีไฟล์แนบ</span>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- หมายเหตุ -->
        <?php if (!empty($student['note'])): ?>
        <div class="note-box">
            <i class="fas fa-quote-left"></i>
            <div><?= nl2br(htmlspecialchars($student['note'])) ?></div>
        </div>
        <?php endif; ?>
    </div>

    <!-- ปุ่มดำเนินการ -->
    <div class="button-group">
        <a href="history.php" class="btn btn-back">
            <i class="fas fa-arrow-left"></i> ย้อนกลับ
        </a>
        <a href="edit2.php?id=<?= $student['id'] ?>" class="btn btn-edit">
            <i class="fas fa-pen-to-square"></i> แก้ไข
        </a>
        <a href="print_form.php?id=<?= $student['id'] ?>" target="_blank" class="btn btn-print">
            <i class="fas fa-print"></i> พิมพ์
        </a>
    </div>
</div>

</body>
</html>