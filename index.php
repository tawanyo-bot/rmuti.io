<?php
session_name("USERSESSID");
session_start();

require_once __DIR__ . '/db.php';

$term = isset($_GET['term']) ? intval($_GET['term']) : 1;
if ($term !== 1 && $term !== 2) {
    $term = 1;
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset("utf8mb4");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    try {
        if (!isset($_SESSION['user_id'])) {
            die("กรุณาเข้าสู่ระบบก่อน");
        }

        $user_id = intval($_SESSION['user_id']);

        $semester           = $_POST['semester'] ?? $term;
        $eduYear            = $_POST['eduYear'] ?? '2568';
        $classYear          = $_POST['classYear'] ?? '';
        $major              = $_POST['major'] ?? '';
        $studentName        = $_POST['studentName'] ?? '';
        $parentName         = $_POST['parentName'] ?? '';
        $idcard             = $_POST['idcard'] ?? '';
        
        // รับค่าที่อยู่จากการกรอกโดยตรง
        $address            = $_POST['address'] ?? '';
        $address_province   = $_POST['address_province'] ?? '';
        $address_district   = $_POST['address_district'] ?? '';
        $address_subdistrict = $_POST['address_subdistrict'] ?? '';
        $address_zipcode    = $_POST['address_zipcode'] ?? '';

        if ($term == 2) {
            $uniformFee = 0;
        } else {
            $uniformFee = floatval($_POST['uniformFee'] ?? 0);
        }

        $supplyFee = floatval($_POST['supplyFee'] ?? 0);

        $self_name        = $_POST['self_name'] ?? '';
        $self_position    = $_POST['self_position'] ?? '';
        $self_idcard      = $_POST['self_idcard'] ?? '';
        $self_office      = $_POST['self_office'] ?? '';
        $self_department  = $_POST['self_department'] ?? '';
        $self_ministry    = $_POST['self_ministry'] ?? '';
        $self_house_no    = $_POST['self_house_no'] ?? '';
        $self_soi         = $_POST['self_soi'] ?? '';
        $self_road        = $_POST['self_road'] ?? '';
        $self_subdistrict = $_POST['self_subdistrict'] ?? '';
        $self_district    = $_POST['self_district'] ?? '';
        $self_province    = $_POST['self_province'] ?? '';
        $self_zipcode     = $_POST['self_zipcode'] ?? '';
        $self_phone       = $_POST['self_phone'] ?? '';
        
        $ktb_case         = $_POST['ktb_case'] ?? '';
        $bank_name        = $_POST['bank_name'] ?? '';
        $bank_branch      = $_POST['bank_branch'] ?? '';
        $bank_type        = $_POST['bank_type'] ?? '';
        $bank_account     = $_POST['bank_account'] ?? '';
        
        // แก้ไขการรับค่า notify จาก radio
        $notify_type = $_POST['notify_type'] ?? 'sms';
        $notify_sms = ($notify_type === 'sms') ? 1 : 0;
        $notify_email = ($notify_type === 'email') ? 1 : 0;
        $notify_phone = $_POST['notify_phone'] ?? '';
        $notify_email_address = $_POST['notify_email_address'] ?? '';
        
        $note    = $_POST['note'] ?? '';
        $consent = isset($_POST['consent']) ? 1 : 0;
        
        $uploadDir = __DIR__ . '/uploads/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        $idcard_file_path = NULL;
        $house_file_path  = NULL;
        $bookbank_file_path = NULL; 

        // ปรับปรุงฟังก์ชันอัปโหลดไฟล์ให้ปลอดภัยขึ้น
        function uploadFile($fileInputName, $targetDir) {
            if (!isset($_FILES[$fileInputName]) || $_FILES[$fileInputName]['error'] !== UPLOAD_ERR_OK) {
                return NULL;
            }
            
            $fileTmp = $_FILES[$fileInputName]['tmp_name'];
            $fileSize = $_FILES[$fileInputName]['size'];
            $fileName = $_FILES[$fileInputName]['name'];
            
            // ตรวจสอบขนาดไฟล์ (ไม่เกิน 5MB)
            $maxSize = 5 * 1024 * 1024;
            if ($fileSize > $maxSize) {
                throw new Exception("ไฟล์มีขนาดใหญ่เกิน 5MB");
            }
            
            // ตรวจสอบชนิดไฟล์
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mimeType = finfo_file($finfo, $fileTmp);
            finfo_close($finfo);
            
            $allowedMimes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
            if (!in_array($mimeType, $allowedMimes)) {
                throw new Exception("อนุญาตเฉพาะไฟล์รูปภาพเท่านั้น");
            }
            
            // ตรวจสอบนามสกุลไฟล์
            $ext = strtolower(pathinfo($fileName, PATHINFO_EXTENSION));
            $allowedExts = ['jpg', 'jpeg', 'png', 'gif'];
            if (!in_array($ext, $allowedExts)) {
                throw new Exception("นามสกุลไฟล์ไม่ถูกต้อง");
            }
            
            // สร้างชื่อไฟล์ใหม่เพื่อป้องกันการซ้ำ
            $newFileName = uniqid() . "_" . time() . "." . $ext; 
            $targetFile = $targetDir . $newFileName;
            
            if (move_uploaded_file($_FILES[$fileInputName]['tmp_name'], $targetFile)) {
                return $newFileName;
            }
            
            return NULL;
        }

        // อัปโหลดไฟล์และตรวจสอบ
        try {
            $idcard_file_path = uploadFile('idcard_file', $uploadDir);
            $house_file_path  = uploadFile('house_file', $uploadDir);
            $bookbank_file_path = uploadFile('bookbank_file', $uploadDir);
            
            // ตรวจสอบว่าอัปโหลดไฟล์ที่จำเป็นครบหรือไม่
            if (!$idcard_file_path || !$house_file_path || !$bookbank_file_path) {
                throw new Exception("กรุณาอัปโหลดไฟล์ให้ครบทุกประเภท");
            }
        } catch (Exception $e) {
            echo "<div style='background:#f8d7da; color:#721c24; padding:20px; margin:20px; border:1px solid #f5c6cb; border-radius:5px;'>";
            echo "<h3>❌ เกิดข้อผิดพลาดในการอัปโหลดไฟล์</h3>";
            echo "<p><strong>รายละเอียด:</strong> " . $e->getMessage() . "</p>";
            echo "</div>";
            exit;
        }

        // คำสั่ง SQL (มีเครื่องหมาย ? ทั้งหมด 43 จุด)
        $sql = "INSERT INTO borrow_forms (
            user_id, semester, eduYear, classYear, major,
            studentName, parentName, idcard, 
            address, address_subdistrict, address_district, address_province, address_zipcode,
            uniformFee, supplyFee,
            self_name, self_position, self_idcard, self_office, self_department, self_ministry,
            self_house_no, self_soi, self_road, self_subdistrict, self_district, self_province, self_zipcode, self_phone,
            ktb_case, bank_name, bank_branch, bank_type, bank_account,
            notify_sms, notify_email, notify_phone, notify_email_address,
            note, consent,
            idcard_file, house_file, bookbank_file, 
            created_at
        ) VALUES (
            ?, ?, ?, ?, ?,
            ?, ?, ?, 
            ?, ?, ?, ?, ?,
            ?, ?,
            ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?, ?, ?, ?,
            ?, ?, ?, ?, ?,
            ?, ?, ?, ?,
            ?, ?,
            ?, ?, ?, 
            NOW()
        )";

        $stmt = $conn->prepare($sql);
        
        // ปรับ types string ให้ตรงกับจำนวนพารามิเตอร์ (43 ตัว)
        $types = "issssssssssssddsssssssssssssssssssiisssisss"; // 43 ตัวพอดี
        
        $stmt->bind_param($types, 
            $user_id, $semester, $eduYear, $classYear, $major,
            $studentName, $parentName, $idcard,
            $address, $address_subdistrict, $address_district, $address_province, $address_zipcode,
            $uniformFee, $supplyFee,
            $self_name, $self_position, $self_idcard, $self_office, $self_department, $self_ministry,
            $self_house_no, $self_soi, $self_road, $self_subdistrict, $self_district, $self_province, $self_zipcode, $self_phone,
            $ktb_case, $bank_name, $bank_branch, $bank_type, $bank_account,
            $notify_sms, $notify_email, $notify_phone, $notify_email_address,
            $note, $consent,
            $idcard_file_path, $house_file_path, $bookbank_file_path
        );

        $stmt->execute();
        $new_id = $stmt->insert_id;
        $stmt->close();

        header("Location: print_form.php?id=" . $new_id);
        exit;

    } catch (mysqli_sql_exception $e) {
        echo "<div style='background:#f8d7da; color:#721c24; padding:20px; margin:20px; border:1px solid #f5c6cb; border-radius:5px;'>";
        echo "<h3>❌ เกิดข้อผิดพลาดทางฐานข้อมูล</h3>";
        echo "<p><strong>รายละเอียด:</strong> " . $e->getMessage() . "</p>";
        echo "</div>";
        exit;
    } catch (Exception $e) {
        echo "<div style='background:#f8d7da; color:#721c24; padding:20px; margin:20px; border:1px solid #f5c6cb; border-radius:5px;'>";
        echo "<h3>❌ เกิดข้อผิดพลาด</h3>";
        echo "<p><strong>รายละเอียด:</strong> " . $e->getMessage() . "</p>";
        echo "</div>";
        exit;
    }
}
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=yes" />
    <title>ระบบเบิกเงิน | แบบฟอร์มขอรับเงินสนับสนุนการศึกษา</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600;700&display=swap" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Prompt', 'Sarabun', 'TH Sarabun New', -apple-system, BlinkMacSystemFont, sans-serif;
        }

        body {
            background: linear-gradient(135deg, #ffb6c1 0%, #ffb6c1 50%, #ffb6c1 100%);
            min-height: 100vh;
            color: #2d3748;
            line-height: 1.5;
            padding: 16px;
            position: relative;
            -webkit-tap-highlight-color: transparent;
        }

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
            --success-dark: #ff7a9e;
            --danger: #ff4466;
            --danger-dark: #ff1a47;
            --warning: #ffb347;
            --dark: #4a2c3a;
            --gray: #9b6b7c;
            --gray-light: #f8d7e3;
            --border: #ffd9e6;
            --bg-light: #fff5f9;
            --white: #ffffff;
            --shadow-sm: 0 1px 2px 0 rgba(255, 105, 180, 0.05);
            --shadow: 0 4px 6px -1px rgba(255, 105, 180, 0.2), 0 2px 4px -1px rgba(255, 105, 180, 0.1);
            --shadow-md: 0 10px 15px -3px rgba(255, 105, 180, 0.2), 0 4px 6px -2px rgba(255, 105, 180, 0.1);
            --shadow-lg: 0 20px 25px -5px rgba(255, 20, 147, 0.3), 0 10px 10px -5px rgba(255, 105, 180, 0.2);
            --radius: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --transition: all 0.3s ease;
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

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 15px 20px;
            border-radius: var(--radius-lg);
            box-shadow: var(--shadow-lg);
            margin-bottom: 20px;
            border: 1px solid rgba(255, 182, 193, 0.5);
            position: relative;
            z-index: 10;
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

        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .logo img {
            height: 40px;
            width: auto;
            border-radius: 8px;
            transition: var(--transition);
            border: 2px solid white;
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.3);
        }

        .logo img:hover {
            transform: scale(1.05);
            box-shadow: 0 4px 12px rgba(255, 20, 147, 0.4);
        }

        .logo-text {
            font-size: 1.25rem;
            font-weight: 700;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            letter-spacing: -0.3px;
        }

        .nav {
            display: flex;
            gap: 8px;
            align-items: center;
        }

        .nav a {
            color: var(--gray);
            text-decoration: none;
            font-weight: 500;
            padding: 8px 14px;
            border-radius: 30px;
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 6px;
            font-size: 14px;
            background: white;
            border: 1px solid var(--border);
        }

        .nav a:hover {
            color: var(--primary);
            background: var(--primary-light);
            border-color: var(--primary);
            transform: translateY(-2px);
        }

        .nav a.active {
            color: var(--primary);
            background: var(--primary-light);
            border-color: var(--primary);
            font-weight: 600;
        }

        /* Hero Section */
        .hero {
            padding: 1.5rem 1rem;
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        .hero-title {
            text-align: center;
            margin-bottom: 1.5rem;
            animation: fadeInUp 0.8s ease;
        }

        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .hero-title h1 {
            font-size: clamp(2rem, 8vw, 3rem);
            font-weight: 800;
            color: white;
            margin-bottom: 0.5rem;
            text-shadow: 0 2px 10px rgba(255, 20, 147, 0.3);
            line-height: 1.2;
        }

        .hero-title p {
            color: rgba(255, 255, 255, 0.9);
            font-size: clamp(0.9rem, 4vw, 1.1rem);
            font-weight: 300;
            max-width: 800px;
            margin: 0 auto;
            line-height: 1.5;
        }

        /* Main Container */
        .main-container {
            max-width: 1200px;
            margin: 0 auto 2rem;
            padding: 0;
            display: grid;
            grid-template-columns: 1fr;
            gap: 1.5rem;
            position: relative;
            z-index: 10;
        }

        /* Sidebar */
        .sidebar {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 182, 193, 0.5);
            height: fit-content;
            position: sticky;
            top: 80px;
        }

        .sidebar-section {
            margin-bottom: 2rem;
        }

        .sidebar-section:last-child {
            margin-bottom: 0;
        }

        .sidebar-title {
            font-size: 1.1rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .sidebar-title i {
            font-size: 1rem;
            color: var(--primary);
        }

        .progress-steps {
            list-style: none;
            position: relative;
        }

        .progress-steps::before {
            content: '';
            position: absolute;
            left: 20px;
            top: 12px;
            bottom: 12px;
            width: 2px;
            background: var(--border);
            z-index: 1;
        }

        .progress-steps li {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
            padding: 0.8rem;
            border-radius: var(--radius);
            transition: var(--transition);
            cursor: pointer;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            z-index: 2;
            background: white;
            font-size: 0.9rem;
        }

        .progress-steps li:hover {
            background: var(--primary-light);
            border-color: var(--primary-soft);
            transform: translateX(5px);
        }

        .progress-steps li.active {
            background: var(--primary-light);
            border-color: var(--primary);
            box-shadow: var(--shadow);
            animation: pulseGlow 2s infinite;
        }

        @keyframes pulseGlow {
            0% { box-shadow: 0 0 0 0 rgba(255, 105, 180, 0.4); }
            70% { box-shadow: 0 0 0 8px rgba(255, 105, 180, 0); }
            100% { box-shadow: 0 0 0 0 rgba(255, 105, 180, 0); }
        }

        .progress-steps li.active::before {
            transform: scaleY(1);
        }

        .step-number {
            width: 32px;
            height: 32px;
            border-radius: 50%;
            background: var(--border);
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            color: var(--gray);
            transition: var(--transition);
            flex-shrink: 0;
            position: relative;
            z-index: 3;
            font-size: 0.9rem;
        }

        .progress-steps li.active .step-number {
            background: var(--primary);
            color: white;
            box-shadow: 0 4px 10px rgba(255, 105, 180, 0.4);
            transform: scale(1.05);
        }

        .step-content {
            flex: 1;
        }

        .step-title {
            font-weight: 600;
            color: var(--dark);
            margin-bottom: 0.2rem;
            font-size: 0.9rem;
        }

        .step-desc {
            font-size: 0.75rem;
            color: var(--gray);
        }

        .progress-steps li.active .step-title {
            color: var(--primary-dark);
            font-weight: 700;
        }

        .doc-list {
            list-style: none;
        }

        .doc-list li {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.7rem;
            border-radius: var(--radius);
            margin-bottom: 0.7rem;
            transition: var(--transition);
            border: 2px solid var(--border);
            cursor: pointer;
            font-size: 0.85rem;
        }

        .doc-list li:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateX(5px);
        }

        .doc-list li.completed {
            border-color: var(--success);
            background: rgba(255, 158, 181, 0.1);
        }

        .doc-list li.completed .doc-icon {
            background: var(--success);
            color: white;
        }

        .doc-list li.pending {
            border-color: var(--danger);
            background: rgba(255, 68, 102, 0.05);
        }

        .doc-list li.pending .doc-icon {
            background: var(--danger);
            color: white;
        }

        .doc-icon {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 0.9rem;
            transition: var(--transition);
        }

        .doc-text {
            flex: 1;
        }

        .doc-title {
            font-weight: 600;
            color: var(--dark);
            font-size: 0.85rem;
        }

        .doc-desc {
            font-size: 0.7rem;
            color: var(--gray);
        }

        /* Form Content */
        .form-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: 1.5rem;
            box-shadow: var(--shadow-lg);
            animation: fadeIn 0.5s ease;
            border: 1px solid rgba(255, 182, 193, 0.5);
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .form-title {
            font-size: clamp(1.5rem, 6vw, 2rem);
            font-weight: 700;
            color: var(--primary);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
            flex-wrap: wrap;
        }

        .form-title i {
            font-size: 1.8rem;
            color: var(--primary);
        }

        .form-subtitle {
            color: var(--gray);
            font-size: 0.9rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1.5rem;
            border-bottom: 2px solid var(--border);
        }

        /* Term Switch */
        .term-switch-container {
            margin-bottom: 1.5rem;
        }

        .term-switch {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
        }

        .term-btn {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            padding: 1rem;
            background: white;
            border: 2px solid var(--border);
            border-radius: var(--radius);
            text-decoration: none;
            transition: var(--transition);
            flex: 1;
            min-width: 200px;
        }

        .term-btn:hover {
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .term-btn.active {
            border-color: var(--primary);
            background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
            box-shadow: var(--shadow);
        }

        .term-icon {
            width: 45px;
            height: 45px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.2rem;
            transition: var(--transition);
            flex-shrink: 0;
        }

        .term-btn.active .term-icon {
            background: var(--primary);
            color: white;
        }

        .term-content {
            flex: 1;
        }

        .term-title {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 0.2rem;
        }

        .term-desc {
            font-size: 0.8rem;
        }

        .term-badge {
            display: inline-block;
            padding: 0.2rem 0.6rem;
            background: var(--border);
            border-radius: 20px;
            font-size: 0.7rem;
            font-weight: 600;
            color: var(--gray);
        }

        .term-badge.active {
            background: var(--success);
            color: white;
        }

        .term-indicator {
            color: var(--primary);
            font-size: 1rem;
            animation: bounce 2s infinite;
        }

        .term-info {
            margin-top: 1rem;
            padding: 0.8rem 1rem;
            background: rgba(255, 105, 180, 0.1);
            border-radius: var(--radius);
            border-left: 4px solid var(--primary);
            font-size: 0.85rem;
            color: var(--dark);
        }

        .term-info i {
            margin-right: 0.5rem;
            color: var(--primary);
        }

        /* Form Sections */
        .form-section {
            margin-bottom: 2rem;
            padding: 1.5rem;
            background: var(--bg-light);
            border-radius: var(--radius);
            border: 2px solid transparent;
            transition: var(--transition);
            scroll-margin-top: 100px;
        }

        .form-section:hover {
            border-color: var(--primary-soft);
            box-shadow: var(--shadow);
        }

        .form-section.highlight {
            animation: sectionHighlight 1s ease;
        }

        @keyframes sectionHighlight {
            0% { background: var(--primary-light); border-color: var(--primary); }
            100% { background: var(--bg-light); border-color: transparent; }
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: var(--primary);
            margin-bottom: 1rem;
            padding-bottom: 0.5rem;
            border-bottom: 2px solid var(--primary-light);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .section-title i {
            font-size: 1rem;
            color: var(--primary);
        }

        .section-subtitle {
            color: var(--gray);
            font-size: 0.85rem;
            margin-bottom: 1.2rem;
            line-height: 1.5;
        }

        /* Form Grid */
        .form-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .form-group {
            margin-bottom: 1rem;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-label {
            display: block;
            font-weight: 600;
            margin-bottom: 0.5rem;
            color: var(--dark);
            font-size: 0.9rem;
        }

        .form-label.required::after {
            content: " *";
            color: var(--danger);
        }

        .form-control {
            width: 100%;
            padding: 0.8rem 1rem;
            border: 2px solid var(--border);
            border-radius: var(--radius);
            font-size: 0.9rem;
            transition: var(--transition);
            background: white;
            color: var(--dark);
            font-family: 'Prompt', sans-serif;
            height: 2.8rem;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 3px rgba(255, 105, 180, 0.15);
            transform: translateY(-1px);
        }

        .form-control::placeholder {
            color: var(--primary-pale);
            font-size: 0.85rem;
        }

        textarea.form-control {
            min-height: 80px;
            height: auto;
            resize: vertical;
            line-height: 1.5;
        }

        select.form-control {
            appearance: none;
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 24 24' stroke='%23ff69b4'%3E%3Cpath stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='M19 9l-7 7-7-7'%3E%3C/path%3E%3C/svg%3E");
            background-repeat: no-repeat;
            background-position: right 0.8rem center;
            background-size: 1rem;
            padding-right: 2.5rem;
        }

        /* Checkbox and Radio */
        .checkbox-group, .radio-group {
            display: flex;
            align-items: center;
            gap: 0.8rem;
            margin-bottom: 0.8rem;
            padding: 0.8rem;
            background: white;
            border-radius: var(--radius);
            border: 2px solid var(--border);
            transition: var(--transition);
            cursor: pointer;
            font-size: 0.85rem;
        }

        .checkbox-group:hover, .radio-group:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateX(3px);
        }

        .checkbox-group input[type="checkbox"],
        .radio-group input[type="radio"] {
            width: 18px;
            height: 18px;
            accent-color: var(--primary);
            cursor: pointer;
            flex-shrink: 0;
        }

        .checkbox-group label,
        .radio-group label {
            flex: 1;
            margin: 0;
            font-weight: 500;
            color: var(--dark);
            cursor: pointer;
            font-size: 0.85rem;
        }

        /* File Upload */
        .file-upload-container {
            position: relative;
            width: 100%;
            min-height: 160px;
            border: 2px dashed var(--border);
            border-radius: var(--radius);
            background: white;
            overflow: hidden;
            transition: var(--transition);
            cursor: pointer;
        }

        .file-upload-container:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateY(-2px);
        }

        .file-upload-container.uploaded {
            border-color: var(--success);
            background: rgba(255, 158, 181, 0.05);
        }

        .file-upload-container input {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            opacity: 0;
            cursor: pointer;
            z-index: 10;
        }

        .file-upload-preview {
            width: 100%;
            height: 100%;
            min-height: 160px;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
        }

        .file-upload-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            max-height: 160px;
            border-radius: var(--radius);
        }

        .upload-icon {
            width: 50px;
            height: 50px;
            border-radius: 50%;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 1.5rem;
            margin-bottom: 0.8rem;
            transition: var(--transition);
        }

        .file-upload-container:hover .upload-icon {
            background: var(--primary);
            color: white;
            transform: scale(1.05) rotate(3deg);
        }

        .upload-text h4 {
            color: var(--dark);
            font-size: 0.9rem;
            margin-bottom: 0.2rem;
        }

        .upload-text p {
            color: var(--gray);
            font-size: 0.7rem;
        }

        .remove-upload-btn {
            position: absolute;
            top: 8px;
            right: 8px;
            background: var(--danger);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
            transition: var(--transition);
            z-index: 20;
            opacity: 0;
            transform: scale(0.8);
        }

        .file-upload-preview:hover .remove-upload-btn {
            opacity: 1;
            transform: scale(1);
        }

        .file-name {
            position: absolute;
            bottom: 8px;
            left: 8px;
            background: rgba(0, 0, 0, 0.6);
            color: white;
            padding: 3px 8px;
            border-radius: 20px;
            font-size: 0.7rem;
            backdrop-filter: blur(3px);
            max-width: 80%;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        /* Fee Cards */
        .fee-grid {
            display: grid;
            grid-template-columns: 1fr;
            gap: 1rem;
            margin-top: 1rem;
        }

        .fee-card {
            background: white;
            border-radius: var(--radius);
            padding: 1.2rem;
            border: 2px solid var(--border);
            transition: var(--transition);
            position: relative;
            overflow: hidden;
        }

        .fee-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 3px;
            background: var(--primary);
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .fee-card:hover {
            border-color: var(--primary);
            box-shadow: var(--shadow);
            transform: translateY(-3px);
        }

        .fee-card:hover::before {
            transform: scaleX(1);
        }

        .fee-label {
            font-size: 0.8rem;
            color: var(--gray);
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .fee-label i {
            color: var(--primary);
        }

        .fee-amount {
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .fee-input {
            background: transparent;
            border: none;
            font-size: 1.5rem;
            font-weight: 700;
            color: var(--primary);
            width: 100%;
            outline: none;
            font-family: inherit;
        }

        .currency {
            font-size: 1rem;
            color: var(--gray);
        }

        /* Bank Select */
        .bank-select-wrapper {
            position: relative;
            display: flex;
            align-items: center;
        }

        .bank-icon-preview {
            position: absolute;
            left: 12px;
            top: 50%;
            transform: translateY(-50%);
            width: 24px;
            height: 24px;
            display: flex;
            align-items: center;
            justify-content: center;
            pointer-events: none;
            z-index: 1;
        }

        .bank-icon-preview img {
            width: 100%;
            height: 100%;
            object-fit: contain;
            border-radius: 4px;
        }

        select.bank-select {
            padding-left: 45px !important;
            background-color: white;
            height: 2.8rem;
        }

        /* Radio Custom */
        .radio-group-wrapper {
            margin-bottom: 0.8rem;
        }
        
        .radio-custom-label {
            display: flex;
            align-items: center;
            gap: 0.7rem;
            padding: 0.7rem 0.8rem;
            background: white;
            border: 2px solid var(--border);
            border-radius: var(--radius);
            cursor: pointer;
            transition: var(--transition);
            font-size: 0.85rem;
        }
        
        .radio-custom-label:hover {
            border-color: var(--primary);
            background: var(--primary-light);
            transform: translateX(3px);
        }
        
        .radio-custom-label input[type="radio"] {
            width: 16px;
            height: 16px;
            accent-color: var(--primary);
            cursor: pointer;
            flex-shrink: 0;
        }

        /* Form Actions */
        .form-actions {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 2rem;
            padding-top: 1.5rem;
            border-top: 2px solid var(--border);
            flex-direction: column;
            gap: 1rem;
        }

        .btn {
            padding: 0.8rem 1.5rem;
            border-radius: 30px;
            font-weight: 600;
            font-size: 0.9rem;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            text-decoration: none;
            position: relative;
            overflow: hidden;
            width: 100%;
        }

        .btn:active {
            transform: scale(0.98);
        }

        .btn-primary {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            box-shadow: 0 4px 12px rgba(255, 105, 180, 0.4);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(255, 20, 147, 0.5);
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
        }

        .btn i {
            font-size: 1rem;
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
            z-index: 9999;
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
            width: 60px;
            height: 60px;
            border: 3px solid var(--primary-pale);
            border-top: 3px solid var(--primary);
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-bottom: 1rem;
            box-shadow: 0 0 15px var(--primary-light);
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .loading-text {
            font-size: 1rem;
            color: var(--dark);
            font-weight: 500;
            margin-bottom: 0.8rem;
        }

        .loading-progress {
            width: 180px;
            height: 4px;
            background: var(--gray-light);
            border-radius: 2px;
            overflow: hidden;
            margin-top: 0.8rem;
        }

        .loading-progress-bar {
            width: 0%;
            height: 100%;
            background: linear-gradient(90deg, var(--primary), var(--secondary));
            border-radius: 2px;
            transition: width 0.3s ease;
        }

        .loading-dots {
            display: flex;
            gap: 6px;
            margin-top: 1rem;
        }

        .loading-dots span {
            width: 8px;
            height: 8px;
            border-radius: 50%;
            background: var(--primary);
            animation: dots 1.4s infinite ease-in-out;
        }

        .loading-dots span:nth-child(1) { animation-delay: 0s; }
        .loading-dots span:nth-child(2) { animation-delay: 0.2s; }
        .loading-dots span:nth-child(3) { animation-delay: 0.4s; }

        @keyframes dots {
            0%, 80%, 100% { transform: scale(0); opacity: 0.3; }
            40% { transform: scale(1); opacity: 1; }
        }

        /* Tablet */
        @media (min-width: 768px) {
            body {
                padding: 20px;
            }

            .main-container {
                grid-template-columns: 260px 1fr;
                gap: 1.5rem;
            }

            .header {
                padding: 15px 25px;
            }

            .logo img {
                height: 45px;
            }

            .logo-text {
                font-size: 1.4rem;
            }

            .form-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .fee-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .form-actions {
                flex-direction: row;
            }

            .btn {
                width: auto;
            }

            .form-content {
                padding: 2rem;
            }
        }

        /* Desktop */
        @media (min-width: 1024px) {
            .main-container {
                grid-template-columns: 280px 1fr;
                gap: 2rem;
            }

            .header {
                padding: 1rem 2rem;
            }

            .logo img {
                height: 50px;
            }

            .logo-text {
                font-size: 1.5rem;
            }

            .form-content {
                padding: 2.5rem;
            }

            .fee-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        /* Touch Optimization */
        @media (hover: none) and (pointer: coarse) {
            .btn:hover,
            .term-btn:hover,
            .nav a:hover {
                transform: none;
            }
            
            .btn:active {
                transform: scale(0.98);
            }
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

    <!-- Loading Overlay -->
    <div class="loading-overlay" id="loadingOverlay">
        <div class="loading-spinner"></div>
        <div class="loading-text" id="loadingText">กำลังบันทึกข้อมูล</div>
        <div class="loading-progress">
            <div class="loading-progress-bar" id="loadingProgressBar"></div>
        </div>
        <div class="loading-dots">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>

    <header class="header">
        <div class="header-container">
            <div class="logo">
                <img src="https://democratic-salmon-s8tdaaxbvb.edgeone.app/รูปตราสาขา.jpg" alt="โลโก้ มทร.อีสาน" />
                <div class="logo-text">ระบบเบิกเงิน</div>
            </div>
            <nav class="nav">
                <a href="index.php" class="active"><i class="fas fa-home"></i> หน้าหลัก</a>
                <a href="history.php"><i class="fas fa-history"></i> ประวัติ</a>
                <a href="logout.php"><i class="fas fa-sign-out-alt"></i> ออกจากระบบ</a>
            </nav>
        </div>
    </header>

    <div class="hero">
        <div class="hero-title">
            <h1>ระบบเบิกเงิน</h1>
            <p>แบบฟอร์มขอรับเงินสนับสนุนการศึกษา สำหรับนักศึกษามหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน</p>
        </div>
    </div>

    <div class="main-container">
        <aside class="sidebar">
            <div class="sidebar-section">
                <h3 class="sidebar-title"><i class="fas fa-list-ol"></i> ขั้นตอนการดำเนินการ</h3>
                <ul class="progress-steps" id="progress-steps">
                    <li data-section="parent-info" class="active">
                        <span class="step-number">1</span>
                        <div class="step-content">
                            <div class="step-title">ข้อมูลผู้ปกครอง</div>
                            <div class="step-desc">กรอกข้อมูลส่วนตัว</div>
                        </div>
                    </li>
                    <li data-section="student-info">
                        <span class="step-number">2</span>
                        <div class="step-content">
                            <div class="step-title">ข้อมูลนักเรียน</div>
                            <div class="step-desc">ข้อมูลนักศึกษา</div>
                        </div>
                    </li>
                    <li data-section="expenses-info">
                        <span class="step-number">3</span>
                        <div class="step-content">
                            <div class="step-title">ค่าใช้จ่าย</div>
                            <div class="step-desc">รายการเบิกจ่าย</div>
                        </div>
                    </li>
                    <li data-section="bank-info">
                        <span class="step-number">4</span>
                        <div class="step-content">
                            <div class="step-title">ข้อมูลการรับเงิน</div>
                            <div class="step-desc">ระบบ KTB Corporate</div>
                        </div>
                    </li>
                    <li data-section="documents-info">
                        <span class="step-number">5</span>
                        <div class="step-content">
                            <div class="step-title">แนบเอกสาร</div>
                            <div class="step-desc">อัพโหลดไฟล์</div>
                        </div>
                    </li>
                </ul>
            </div>

            <div class="sidebar-section">
                <h3 class="sidebar-title"><i class="fas fa-file-alt"></i> เอกสารที่ต้องเตรียม</h3>
                <ul class="doc-list" id="doc-list">
                    <li id="doc-idcard" class="pending" onclick="scrollToSection('documents-info')">
                        <span class="doc-icon"><i class="fas fa-id-card"></i></span>
                        <div class="doc-text">
                            <div class="doc-title">สำเนาบัตรประชาชน</div>
                            <div class="doc-desc">หน้าหลักและด้านหลัง</div>
                        </div>
                    </li>
                    <li id="doc-house" class="pending" onclick="scrollToSection('documents-info')">
                        <span class="doc-icon"><i class="fas fa-home"></i></span>
                        <div class="doc-text">
                            <div class="doc-title">สำเนาทะเบียนบ้าน</div>
                            <div class="doc-desc">หน้าหลักที่อยู่ปัจจุบัน</div>
                        </div>
                    </li>
                    <li id="doc-bookbank" class="pending" onclick="scrollToSection('documents-info')">
                        <span class="doc-icon"><i class="fas fa-university"></i></span>
                        <div class="doc-text">
                            <div class="doc-title">สำเนาหน้าสมุดบัญชี</div>
                            <div class="doc-desc">หน้าสมุดบัญชีธนาคาร</div>
                        </div>
                    </li>
                </ul>
            </div>
        </aside>

        <main class="form-content">
            <h1 class="form-title"><i class="fas fa-file-invoice-dollar"></i> ฟอร์มขอรับเงินสนับสนุนการศึกษา</h1>

            <div class="term-switch-container">
                <div class="form-section p-0 border-0 shadow-none mb-0" style="background: linear-gradient(135deg, #fff0f5 0%, #ffe4e1 100%); border-radius: var(--radius);">
                    <div style="padding: 1.2rem;">
                        <h3 class="section-title mb-0"><i class="fas fa-calendar-alt"></i> เลือกภาคเรียน</h3>
                        <p class="section-subtitle mb-3" style="color: var(--gray); font-size: 0.9rem;">กรุณาเลือกภาคเรียนที่ต้องการเบิกเงิน</p>
                        
                        <div class="term-switch">
                            <a href="?term=1" class="term-btn <?php if($term==1) echo 'active'; ?>">
                                <div class="term-icon"><i class="fas fa-graduation-cap"></i></div>
                                <div class="term-content">
                                    <div class="term-title">เทอม 1</div>
                                    <div class="term-desc">
                                        <?php if($term==1): ?>
                                            <span class="term-badge active"><i class="fas fa-check-circle"></i> เลือกอยู่</span>
                                        <?php else: ?>
                                            <span class="term-badge">เบิกค่าเครื่องแบบ</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if($term==1): ?>
                                <div class="term-indicator"><i class="fas fa-chevron-right"></i></div>
                                <?php endif; ?>
                            </a>
                            
                            <a href="?term=2" class="term-btn <?php if($term==2) echo 'active'; ?>">
                                <div class="term-icon"><i class="fas fa-book-open"></i></div>
                                <div class="term-content">
                                    <div class="term-title">เทอม 2</div>
                                    <div class="term-desc">
                                        <?php if($term==2): ?>
                                            <span class="term-badge active"><i class="fas fa-check-circle"></i> เลือกอยู่</span>
                                        <?php else: ?>
                                            <span class="term-badge">เบิกค่าอุปกรณ์</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                                <?php if($term==2): ?>
                                <div class="term-indicator"><i class="fas fa-chevron-right"></i></div>
                                <?php endif; ?>
                            </a>
                        </div>
                        
                        <?php if($term==1): ?>
                        <div class="term-info">
                            <i class="fas fa-info-circle"></i>
                            เทอม 1 - สามารถเบิกค่าเครื่องแบบนักเรียน (950 บาท) และค่าอุปกรณ์การเรียน (260 บาท)
                        </div>
                        <?php endif; ?>
                        
                        <?php if($term==2): ?>
                        <div class="term-info">
                            <i class="fas fa-info-circle"></i>
                            เทอม 2 - สามารถเบิกค่าอุปกรณ์การเรียน (260 บาท) เท่านั้น
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <p class="form-subtitle">กรุณากรอกข้อมูลตามความเป็นจริงทุกช่องที่มีเครื่องหมาย *</p>

            <form action="" method="POST" enctype="multipart/form-data" id="main-form">
                <!-- ข้อมูลผู้ปกครอง -->
                <section class="form-section" id="parent-info">
                    <h2 class="section-title"><i class="fas fa-user-friends"></i> ข้อมูลผู้ปกครอง</h2>
                    <p class="section-subtitle">กรุณากรอกข้อมูลผู้ปกครองตามความเป็นจริง</p>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">ชื่อผู้ปกครอง</label>
                            <input type="text" name="parentName" class="form-control" required placeholder="กรอกชื่อ-สกุล" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">เลขบัตรประชาชน</label>
                            <input type="text" name="idcard" class="form-control" required placeholder="X-XXXX-XXXXX-XX-X" />
                        </div>
                    </div>

                    <div class="form-group full-width">
                        <label class="form-label required">ที่อยู่ (บ้านเลขที่, หมู่บ้าน, อาคาร)</label>
                        <textarea name="address" class="form-control" required rows="3" placeholder="บ้านเลขที่ หมู่ที่ ซอย ถนน"></textarea>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">จังหวัด</label>
                            <input type="text" name="address_province" class="form-control" required placeholder="กรุณาระบุจังหวัด" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">อำเภอ/เขต</label>
                            <input type="text" name="address_district" class="form-control" required placeholder="กรุณาระบุอำเภอ/เขต" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">ตำบล/แขวง</label>
                            <input type="text" name="address_subdistrict" class="form-control" required placeholder="กรุณาระบุตำบล/แขวง" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">รหัสไปรษณีย์</label>
                            <input type="text" name="address_zipcode" class="form-control" required maxlength="5" placeholder="รหัสไปรษณีย์ 5 หลัก" />
                        </div>
                    </div>
                </section>

                <!-- ข้อมูลนักเรียน -->
                <section class="form-section" id="student-info">
                    <h2 class="section-title"><i class="fas fa-graduation-cap"></i> ข้อมูลนักเรียน</h2>
                    <p class="section-subtitle">กรอกข้อมูลนักเรียนผู้ขอรับเงินสนับสนุน</p>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">นักเรียนชื่อ</label>
                            <input type="text" name="studentName" class="form-control" required placeholder="ชื่อ-สกุล" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">ระดับชั้น/ปี</label>
                            <select name="classYear" class="form-control" required>
                                <option value="">-- เลือกชั้นปี --</option>
                                <option value="ปวช.1">ปวช.1</option>
                                <option value="ปวช.2">ปวช.2</option>
                                <option value="ปวช.3">ปวช.3</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label required">สาขา</label>
                            <select name="major" class="form-control" required>
                                <option value="">-- เลือกสาขา --</option>
                                <option value="คอมพิวเตอร์ธุรกิจ">เทคโนโลยีคอมพิวเตอร์ (TEC)</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">ภาคเรียน</label>
                            <div class="form-control" style="pointer-events: none; background-color: #fff5f9; display: flex; align-items: center; gap: 0.5rem;">
                                <i class="fas fa-calendar-check" style="color: var(--primary);"></i>
                                <?php echo ($term == 1) ? 'ภาคเรียนที่ 1 (เทอม 1)' : 'ภาคเรียนที่ 2 (เทอม 2)'; ?>
                            </div>
                            <input type="hidden" name="semester" value="<?php echo $term; ?>" />
                            <small style="color: var(--gray); font-size: 0.75rem; display: block; margin-top: 0.3rem;">
                                <i class="fas fa-info-circle" style="color: var(--primary);"></i>
                                <?php if($term == 1): ?>
                                    สามารถเบิกค่าเครื่องแบบนักเรียนและค่าอุปกรณ์การเรียนได้
                                <?php else: ?>
                                    สามารถเบิกค่าอุปกรณ์การเรียนได้เท่านั้น
                                <?php endif; ?>
                            </small>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label required">ปีการศึกษา</label>
                            <input type="text" name="eduYear" class="form-control" value="2568" required />
                        </div>
                    </div>
                </section>

                <!-- รายการค่าใช้จ่าย -->
                <section class="form-section" id="expenses-info">
                    <h2 class="section-title"><i class="fas fa-money-bill-wave"></i> รายการค่าใช้จ่าย</h2>
                    <p class="section-subtitle">ระบุจำนวนเงินค่าใช้จ่ายในการศึกษา</p>

                    <div class="fee-grid">
                        <?php if ($term == 1): ?>
                            <div class="fee-card">
                                <div class="fee-label"><i class="fas fa-tshirt"></i> ค่าเครื่องแบบนักเรียน</div>
                                <div class="fee-amount">
                                    <input type="number" name="uniformFee" class="fee-input" value="950" min="0" max="5000" step="50" />
                                    <span class="currency">บาท</span>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="fee-card" style="opacity: 0.7;">
                                <div class="fee-label"><i class="fas fa-tshirt"></i> ค่าเครื่องแบบนักเรียน</div>
                                <div class="fee-amount">
                                    <div style="color: var(--gray); font-size: 1.2rem; font-weight: 500;">0</div>
                                    <span class="currency">บาท</span>
                                </div>
                                <small style="color: var(--danger); font-size: 0.7rem; display: block; margin-top: 0.3rem;">
                                    <i class="fas fa-times-circle"></i> เทอม 2 ไม่เบิกได้
                                </small>
                            </div>
                            <input type="hidden" name="uniformFee" value="0" />
                        <?php endif; ?>
                        
                        <div class="fee-card">
                            <div class="fee-label"><i class="fas fa-book"></i> ค่าอุปกรณ์การเรียน</div>
                            <div class="fee-amount">
                                <input type="number" name="supplyFee" class="fee-input" value="260" min="0" max="5000" step="10" />
                                <span class="currency">บาท</span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- ข้อมูลการรับเงิน -->
                <section class="form-section" id="bank-info">
                    <h2 class="section-title"><i class="fas fa-university"></i> แบบแจ้งข้อมูลการรับเงินโอนผ่านระบบ KTB Corporate Online</h2>
                    <p class="section-subtitle">กรอกข้อมูลสำหรับการรับเงินโอนผ่านระบบ KTB</p>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">ข้าพเจ้า (ชื่อ-สกุล)</label>
                            <input type="text" name="self_name" class="form-control" placeholder="ชื่อ-สกุล" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">ตำแหน่ง</label>
                            <input type="text" name="self_position" class="form-control" placeholder="ตำแหน่งงาน" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">เลขประจำตัวประชาชน</label>
                            <input type="text" name="self_idcard" class="form-control" placeholder="X-XXXX-XXXXX-XX-X" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">สำนักงาน / คณะ</label>
                            <input type="text" name="self_office" class="form-control" placeholder="สำนักงาน/คณะ" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">สังกัดกรม</label>
                            <input type="text" name="self_department" class="form-control" placeholder="กรม/ส่วน" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">กระทรวง</label>
                            <input type="text" name="self_ministry" class="form-control" placeholder="กระทรวง" />
                        </div>
                    </div>

                    <h3 class="section-title mt-3"><i class="fas fa-home"></i> ที่อยู่ข้าพเจ้า</h3>
                    
                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">บ้านเลขที่</label>
                            <input type="text" name="self_house_no" class="form-control" placeholder="บ้านเลขที่" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">ซอย</label>
                            <input type="text" name="self_soi" class="form-control" placeholder="ซอย" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">ถนน</label>
                            <input type="text" name="self_road" class="form-control" placeholder="ถนน" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">จังหวัด</label>
                            <input type="text" name="self_province" class="form-control" placeholder="จังหวัด" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">อำเภอ/เขต</label>
                            <input type="text" name="self_district" class="form-control" placeholder="อำเภอ/เขต" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">ตำบล/แขวง</label>
                            <input type="text" name="self_subdistrict" class="form-control" placeholder="ตำบล/แขวง" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">รหัสไปรษณีย์</label>
                            <input type="text" name="self_zipcode" class="form-control" maxlength="5" placeholder="รหัสไปรษณีย์" />
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">เบอร์โทรศัพท์</label>
                            <input type="tel" name="self_phone" class="form-control" placeholder="เบอร์โทรศัพท์" />
                        </div>
                    </div>

                    <h3 class="section-title mt-3"><i class="fas fa-hand-holding-usd"></i> ขอรับเงินผ่านระบบ KTB Corporate Online</h3>
                    <p class="section-subtitle">โดยให้มหาวิทยาลัยนำข้อมูลบัญชีเงินฝากและดำเนินการเข้าระบบเพื่อเป็นหลักฐานด้วยแล้ว</p>

                    <div class="radio-group">
                        <input type="radio" name="ktb_case" id="government" value="government" />
                        <label for="government">กรณีเป็นข้าราชการ ลูกจ้าง พนักงานราชการ ที่มีสังกัดราชการผู้จ่าย</label>
                    </div>

                    <div class="radio-group">
                        <input type="radio" name="ktb_case" id="external" value="external" />
                        <label for="external">กรณีเป็นบุคคลภายนอกเพื่อเข้าบัญชีเงินฝากธนาคาร</label>
                    </div>

                    <div class="form-grid mt-2">
                        <div class="form-group">
                            <label class="form-label required">ชื่อธนาคาร</label>
                            <div class="bank-select-wrapper">
                                <span class="bank-icon-preview" id="selected-bank-icon">
                                    <img src="https://cdn-icons-png.flaticon.com/128/2830/2830284.png" alt="ธนาคาร" />
                                </span>
                                <select name="bank_name" id="bank_select" class="form-control bank-select" required onchange="updateBankIcon(this)">
                                    <option value="" data-img="https://cdn-icons-png.flaticon.com/128/2830/2830284.png" selected>-- กรุณาเลือกธนาคาร --</option>
                                    <option value="กรุงไทย" data-img="https://romantic-green-rmjnn2e2of.edgeone.app/images.png">ธนาคารกรุงไทย</option>
                                    <option value="กสิกรไทย" data-img="https://decisive-blush-dsdpdmkzuz.edgeone.app/a03cf5e37b4b1d0b376ad04a6b39e0b3.jpg">ธนาคารกสิกรไทย</option>
                                    <option value="ไทยพาณิชย์" data-img="https://southern-azure-49viuhwlj0.edgeone.app/scb-logo.png">ธนาคารไทยพาณิชย์</option>
                                    <option value="กรุงเทพ" data-img="https://distinctive-aqua-ua9k3lb8qd.edgeone.app/1a9fa59de070d1ff9a1d86e01e1ba749.jpg">ธนาคารกรุงเทพ</option>
                                    <option value="กรุงศรีอยุธยา" data-img="https://atomic-azure-wmdtjzqnbk.edgeone.app/images%20(1).png">ธนาคารกรุงศรีอยุธยา</option>
                                    <option value="ทหารไทยธนชาต" data-img="https://cautious-olive-ft34crf7mf.edgeone.app/images%20(2).png">ธนาคารทหารไทยธนชาต</option>
                                    <option value="ออมสิน" data-img="https://minimal-apricot-f9rvrnvmrg.edgeone.app/images%20(3).png">ธนาคารออมสิน</option>
                                    <option value="ธกส" data-img="https://nuclear-amethyst-6ocnjlkwfe.edgeone.app/BAAC_Logo.svg.png">ธนาคารเพื่อการเกษตร</option>
                                </select>
                            </div>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">สาขา</label>
                            <input type="text" name="bank_branch" class="form-control" placeholder="สาขาธนาคาร" />
                        </div>
                    </div>

                    <div class="form-grid">
                        <div class="form-group">
                            <label class="form-label">ประเภทบัญชี</label>
                            <select name="bank_type" class="form-control">
                                <option value="">-- เลือกประเภทบัญชี --</option>
                                <option value="ออมทรัพย์">ออมทรัพย์</option>
                                <option value="กระแสรายวัน">กระแสรายวัน</option>
                                <option value="ประจำ">ประจำ</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">เลขที่บัญชีเงินฝากธนาคาร</label>
                            <input type="text" name="bank_account" class="form-control" placeholder="เลขที่บัญชี" />
                        </div>
                    </div>

                    <h3 class="section-title mt-3"><i class="fas fa-bell"></i> การแจ้งผลการโอนเงิน</h3>
                    <p class="section-subtitle">เลือกช่องทางรับแจ้งเตือนเมื่อมหาวิทยาลัยดำเนินการโอนเงินเรียบร้อยแล้ว</p>

                    <div class="form-grid">
                        <div class="radio-group-wrapper">
                            <label class="radio-custom-label">
                                <input type="radio" name="notify_type" value="sms" onclick="toggleNotifyInput('sms')" checked />
                                <span>แจ้งทาง SMS</span>
                            </label>
                        </div>
                        
                        <div class="radio-group-wrapper">
                            <label class="radio-custom-label">
                                <input type="radio" name="notify_type" value="email" onclick="toggleNotifyInput('email')" />
                                <span>แจ้งทาง Email</span>
                            </label>
                        </div>
                    </div>

                    <div class="form-group" id="sms_input_container">
                        <label class="form-label">เบอร์โทรศัพท์สำหรับรับ SMS</label>
                        <input type="tel" name="notify_phone" class="form-control" placeholder="ระบุเบอร์โทรศัพท์ 10 หลัก" />
                    </div>

                    <div class="form-group" id="email_input_container" style="display: none;">
                        <label class="form-label">Email สำหรับรับการแจ้งเตือน</label>
                        <input type="email" name="notify_email_address" class="form-control" placeholder="example@email.com" />
                    </div>
                </section>

                <!-- แนบเอกสาร -->
                <section class="form-section" id="documents-info">
                    <h2 class="section-title"><i class="fas fa-paperclip"></i> แนบเอกสารประกอบ</h2>
                    <p class="section-subtitle">อัพโหลดสำเนาเอกสารประกอบการขอรับเงิน</p>

                    <div class="form-grid">
                        <!-- สำเนาบัตรประชาชน -->
                        <div class="form-group">
                            <label class="form-label required">สำเนาบัตรประชาชน</label>
                            <div class="file-upload-container" id="idcard-upload-container">
                                <div class="file-upload-preview" id="idcard-preview">
                                    <div class="upload-icon"><i class="fas fa-id-card"></i></div>
                                    <div class="upload-text">
                                        <h4>คลิกเพื่ออัพโหลดไฟล์</h4>
                                    </div>
                                    <button type="button" class="remove-upload-btn" id="idcard-remove-btn" onclick="removeImagePreview('idcard')" style="display: none;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <input type="file" name="idcard_file" id="idcard_file" accept="image/*" required onchange="handleFileUpload(this, 'idcard')" />
                            </div>
                        </div>
                        
                        <!-- สำเนาทะเบียนบ้าน -->
                        <div class="form-group">
                            <label class="form-label required">สำเนาทะเบียนบ้าน</label>
                            <div class="file-upload-container" id="house-upload-container">
                                <div class="file-upload-preview" id="house-preview">
                                    <div class="upload-icon"><i class="fas fa-home"></i></div>
                                    <div class="upload-text">
                                        <h4>คลิกเพื่ออัพโหลดไฟล์</h4>
                                    </div>
                                    <button type="button" class="remove-upload-btn" id="house-remove-btn" onclick="removeImagePreview('house')" style="display: none;">
                                        <i class="fas fa-times"></i>
                                    </button>
                                </div>
                                <input type="file" name="house_file" id="house_file" accept="image/*" required onchange="handleFileUpload(this, 'house')" />
                            </div>
                        </div>
                    </div>
                    
                    <!-- สำเนาหน้าสมุดบัญชีธนาคาร -->
                    <div class="form-group">
                        <label class="form-label required">สำเนาหน้าสมุดบัญชีธนาคาร</label>
                        <div class="file-upload-container" id="bookbank-upload-container">
                            <div class="file-upload-preview" id="bookbank-preview">
                                <div class="upload-icon"><i class="fas fa-university"></i></div>
                                <div class="upload-text">
                                    <h4>คลิกเพื่ออัพโหลดไฟล์</h4>
                                </div>
                                <button type="button" class="remove-upload-btn" id="bookbank-remove-btn" onclick="removeImagePreview('bookbank')" style="display: none;">
                                    <i class="fas fa-times"></i>
                                </button>
                            </div>
                            <input type="file" name="bookbank_file" id="bookbank_file" accept="image/*" required onchange="handleFileUpload(this, 'bookbank')" />
                        </div>
                    </div>
                </section>

                <!-- ข้อตกลงและยินยอม -->
                <section class="form-section">
                    <h2 class="section-title"><i class="fas fa-check-circle"></i> ข้อตกลงและยินยอม</h2>
                    <p class="section-subtitle">กรุณาอ่านและยอมรับข้อตกลงก่อนส่งฟอร์ม</p>

                    <div class="form-group full-width">
                        <label class="form-label">หมายเหตุเพิ่มเติม</label>
                        <textarea name="note" class="form-control" rows="3" placeholder="หมายเหตุเพิ่มเติม (ถ้ามี)"></textarea>
                    </div>

                    <div class="checkbox-group">
                        <input type="checkbox" name="consent" id="consent" required />
                        <label for="consent" class="required">ข้าพเจ้ายินยอมให้ใช้ข้อมูลตามรายละเอียดที่ระบุในฟอร์มนี้เพื่อดำเนินการขอรับเงินสนับสนุนการศึกษา</label>
                    </div>
                </section>

                <div class="form-actions">
                    <button type="button" class="btn btn-secondary" onclick="window.location.href='index.php'">
                        <i class="fas fa-times"></i> ยกเลิก
                    </button>
                    <button type="submit" name="save" class="btn btn-primary">
                        <i class="fas fa-save"></i> บันทึกข้อมูล & พิมพ์เอกสาร
                    </button>
                </div>
            </form>
        </main>
    </div>

    <script>
        // Loading functions
        function showLoading(message = 'กำลังบันทึกข้อมูล', progress = 0) {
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

        // ฟังก์ชันสำหรับเลื่อนไปยัง section ที่ต้องการ
        function scrollToSection(sectionId) {
            const section = document.getElementById(sectionId);
            if (section) {
                const headerOffset = 80;
                const elementPosition = section.getBoundingClientRect().top;
                const offsetPosition = elementPosition + window.pageYOffset - headerOffset;

                window.scrollTo({
                    top: offsetPosition,
                    behavior: 'smooth'
                });
                
                section.classList.add('highlight');
                setTimeout(() => section.classList.remove('highlight'), 1000);
            }
        }

        // ฟังก์ชัน toggle การแสดง input ตามประเภทการแจ้งเตือน
        function toggleNotifyInput(type) {
            const smsContainer = document.getElementById('sms_input_container');
            const emailContainer = document.getElementById('email_input_container');
            const smsInput = document.querySelector('input[name="notify_phone"]');
            const emailInput = document.querySelector('input[name="notify_email_address"]');
            
            if (type === 'sms') {
                smsContainer.style.display = 'block';
                emailContainer.style.display = 'none';
                if (emailInput) emailInput.value = '';
                if (smsInput) smsInput.setAttribute('required', 'required');
                if (emailInput) emailInput.removeAttribute('required');
            } else {
                smsContainer.style.display = 'none';
                emailContainer.style.display = 'block';
                if (smsInput) smsInput.value = '';
                if (emailInput) emailInput.setAttribute('required', 'required');
                if (smsInput) smsInput.removeAttribute('required');
            }
        }

        // ฟังก์ชันอัปเดตรูปภาพโลโก้ธนาคาร
        function updateBankIcon(select) {
            const selectedOption = select.options[select.selectedIndex];
            if (!selectedOption.value) {
                const defaultImg = "https://cdn-icons-png.flaticon.com/128/2830/2830284.png";
                document.getElementById('selected-bank-icon').innerHTML = `<img src="${defaultImg}" alt="ธนาคาร" />`;
                return;
            }
            
            const imgUrl = selectedOption.getAttribute('data-img');
            const iconPreview = document.getElementById('selected-bank-icon');
            iconPreview.innerHTML = `<img src="${imgUrl}" alt="ธนาคาร" />`;
        }

        // ฟังก์ชันอัปเดตสถานะเอกสารใน Sidebar
        function updateDocumentStatus(type, isUploaded) {
            const docItem = document.getElementById(`doc-${type}`);
            if (isUploaded) {
                docItem.classList.remove('pending');
                docItem.classList.add('completed');
            } else {
                docItem.classList.remove('completed');
                docItem.classList.add('pending');
            }
        }

        // ฟังก์ชันจัดการการอัปโหลดไฟล์
        function handleFileUpload(input, type) {
            const previewId = type + '-preview';
            const containerId = type + '-upload-container';
            const removeBtnId = type + '-remove-btn';
            
            const preview = document.getElementById(previewId);
            const container = document.getElementById(containerId);
            const removeBtn = document.getElementById(removeBtnId);
            
            if (input.files && input.files[0]) {
                const file = input.files[0];
                const fileSizeMB = (file.size / 1024 / 1024).toFixed(2);
                
                if (fileSizeMB > 5) {
                    alert('ไฟล์มีขนาดใหญ่เกิน 5MB กรุณาเลือกไฟล์ที่เล็กกว่า');
                    input.value = '';
                    return;
                }
                
                const allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
                if (!allowedTypes.includes(file.type)) {
                    alert('กรุณาเลือกไฟล์รูปภาพเท่านั้น (JPG, PNG, GIF)');
                    input.value = '';
                    return;
                }
                
                const reader = new FileReader();
                reader.onload = function(e) {
                    const uploadIcon = preview.querySelector('.upload-icon');
                    const uploadText = preview.querySelector('.upload-text');
                    if (uploadIcon) uploadIcon.style.display = 'none';
                    if (uploadText) uploadText.style.display = 'none';
                    
                    const oldImg = preview.querySelector('img');
                    if (oldImg) oldImg.remove();
                    
                    const img = document.createElement('img');
                    img.src = e.target.result;
                    img.alt = 'ตัวอย่าง';
                    preview.insertBefore(img, removeBtn);
                    
                    const oldFileName = preview.querySelector('.file-name');
                    if (oldFileName) oldFileName.remove();
                    
                    const fileName = document.createElement('div');
                    fileName.className = 'file-name';
                    fileName.textContent = file.name;
                    preview.appendChild(fileName);
                    
                    if (removeBtn) removeBtn.style.display = 'flex';
                    container.classList.add('uploaded');
                };
                reader.readAsDataURL(file);
                
                updateDocumentStatus(type, true);
            }
        }
        
        // ฟังก์ชันลบรูปภาพที่อัปโหลด
        function removeImagePreview(type) {
            const previewId = type + '-preview';
            const containerId = type + '-upload-container';
            const removeBtnId = type + '-remove-btn';
            const fileInputId = type + '_file';
            
            const preview = document.getElementById(previewId);
            const container = document.getElementById(containerId);
            const removeBtn = document.getElementById(removeBtnId);
            const fileInput = document.getElementById(fileInputId);
            
            if (fileInput) fileInput.value = '';
            
            const img = preview.querySelector('img');
            if (img) img.remove();
            
            const fileName = preview.querySelector('.file-name');
            if (fileName) fileName.remove();
            
            if (removeBtn) removeBtn.style.display = 'none';
            
            const uploadIcon = preview.querySelector('.upload-icon');
            const uploadText = preview.querySelector('.upload-text');
            if (uploadIcon) uploadIcon.style.display = 'flex';
            if (uploadText) uploadText.style.display = 'block';
            
            let iconName = 'home';
            if (type === 'idcard') {
                iconName = 'id-card';
                if (uploadIcon) uploadIcon.innerHTML = `<i class="fas fa-${iconName}"></i>`;
            } else if (type === 'bookbank') {
                iconName = 'university';
                if (uploadIcon) uploadIcon.innerHTML = `<i class="fas fa-${iconName}"></i>`;
            } else if (type === 'house') {
                iconName = 'home';
                if (uploadIcon) uploadIcon.innerHTML = `<i class="fas fa-${iconName}"></i>`;
            }
            
            if (uploadText) {
                uploadText.innerHTML = `
                    <h4>คลิกเพื่ออัพโหลดไฟล์</h4>
                `;
            }
            
            container.classList.remove('uploaded');
            updateDocumentStatus(type, false);
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const formSections = document.querySelectorAll('.form-section');
            const progressSteps = document.querySelectorAll('.progress-steps li');
            
            progressSteps.forEach(step => {
                step.addEventListener('click', function() {
                    const sectionId = this.getAttribute('data-section');
                    scrollToSection(sectionId);
                });
            });
            
            function updateProgressSteps() {
                const scrollPosition = window.scrollY + 120;
                let activeFound = false;
                
                formSections.forEach((section, index) => {
                    const sectionTop = section.offsetTop;
                    const sectionBottom = sectionTop + section.offsetHeight;
                    
                    if (scrollPosition >= sectionTop && scrollPosition < sectionBottom) {
                        progressSteps.forEach(step => step.classList.remove('active'));
                        if (progressSteps[index]) {
                            progressSteps[index].classList.add('active');
                            activeFound = true;
                        }
                    }
                });
                
                if (!activeFound && formSections.length > 0) {
                    progressSteps.forEach(step => step.classList.remove('active'));
                    progressSteps[0].classList.add('active');
                }
            }
            
            const observerOptions = {
                root: null,
                rootMargin: '-15% 0px -65% 0px',
                threshold: 0.1
            };
            
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        const section = entry.target;
                        const index = Array.from(formSections).indexOf(section);
                        
                        if (index >= 0) {
                            progressSteps.forEach(step => step.classList.remove('active'));
                            if (progressSteps[index]) {
                                progressSteps[index].classList.add('active');
                            }
                        }
                    }
                });
            }, observerOptions);
            
            formSections.forEach(section => observer.observe(section));
            
            let scrollTimeout;
            window.addEventListener('scroll', function() {
                clearTimeout(scrollTimeout);
                scrollTimeout = setTimeout(updateProgressSteps, 50);
            });
            
            updateProgressSteps();
            
            document.querySelectorAll('.form-control').forEach(input => {
                input.addEventListener('input', function() {
                    if (this.value.trim()) {
                        this.style.borderColor = 'var(--success)';
                    } else {
                        this.style.borderColor = 'var(--border)';
                    }
                });
                
                input.addEventListener('focus', function() {
                    this.style.boxShadow = '0 0 0 3px rgba(255, 105, 180, 0.15)';
                });
                
                input.addEventListener('blur', function() {
                    this.style.boxShadow = 'none';
                });
            });
            
            const form = document.getElementById('main-form');
            form.addEventListener('submit', function(e) {
                const consent = document.getElementById('consent');
                
                if (!consent.checked) {
                    e.preventDefault();
                    alert('กรุณายอมรับข้อตกลงก่อนส่งฟอร์ม');
                    consent.scrollIntoView({ behavior: 'smooth' });
                    return false;
                }
                
                const idcardFile = document.getElementById('idcard_file');
                const houseFile = document.getElementById('house_file');
                const bookbankFile = document.getElementById('bookbank_file');
                
                if (!idcardFile.files[0]) {
                    e.preventDefault();
                    alert('กรุณาอัพโหลดสำเนาบัตรประชาชน');
                    scrollToSection('documents-info');
                    return false;
                }
                
                if (!houseFile.files[0]) {
                    e.preventDefault();
                    alert('กรุณาอัพโหลดสำเนาทะเบียนบ้าน');
                    scrollToSection('documents-info');
                    return false;
                }

                if (!bookbankFile.files[0]) {
                    e.preventDefault();
                    alert('กรุณาอัพโหลดสำเนาหน้าสมุดบัญชีธนาคาร');
                    scrollToSection('documents-info');
                    return false;
                }
                
                const notifyType = document.querySelector('input[name="notify_type"]:checked');
                if (notifyType) {
                    if (notifyType.value === 'sms') {
                        const phone = document.querySelector('input[name="notify_phone"]').value;
                        if (!phone) {
                            e.preventDefault();
                            alert('กรุณาระบุเบอร์โทรศัพท์สำหรับรับ SMS');
                            scrollToSection('bank-info');
                            return false;
                        }
                        if (!/^[0-9]{10}$/.test(phone)) {
                            e.preventDefault();
                            alert('กรุณาระบุเบอร์โทรศัพท์ 10 หลักให้ถูกต้อง');
                            return false;
                        }
                    } else if (notifyType.value === 'email') {
                        const email = document.querySelector('input[name="notify_email_address"]').value;
                        if (!email) {
                            e.preventDefault();
                            alert('กรุณาระบุอีเมลสำหรับรับการแจ้งเตือน');
                            scrollToSection('bank-info');
                            return false;
                        }
                        if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
                            e.preventDefault();
                            alert('กรุณาระบุอีเมลให้ถูกต้อง');
                            return false;
                        }
                    }
                }
                
                // แสดง Loading Overlay
                e.preventDefault(); // Prevent default form submission temporarily
                
                showLoading('กำลังตรวจสอบข้อมูล...', 20);
                
                setTimeout(() => updateLoadingProgress(40, 'กำลังอัปโหลดเอกสาร...'), 300);
                setTimeout(() => updateLoadingProgress(60, 'กำลังบันทึกข้อมูล...'), 600);
                setTimeout(() => updateLoadingProgress(80, 'กำลังประมวลผล...'), 900);
                
                // Submit form after loading animation
                setTimeout(() => {
                    form.submit(); // Submit the form
                }, 1200);
            });
            
            document.querySelectorAll('.file-upload-container').forEach(container => {
                container.addEventListener('click', function(e) {
                    if (!e.target.closest('.remove-upload-btn')) {
                        const input = this.querySelector('input[type="file"]');
                        input.click();
                    }
                });

                container.addEventListener('dragover', function(e) {
                    e.preventDefault();
                    this.style.borderColor = 'var(--primary)';
                    this.style.background = 'var(--primary-light)';
                });
                
                container.addEventListener('dragleave', function(e) {
                    e.preventDefault();
                    this.style.borderColor = '';
                    this.style.background = '';
                });
                
                container.addEventListener('drop', function(e) {
                    e.preventDefault();
                    this.style.borderColor = 'var(--primary)';
                    this.style.background = 'var(--primary-light)';
                    
                    const input = this.querySelector('input[type="file"]');
                    
                    let type = 'house';
                    if (input.id.includes('idcard')) type = 'idcard';
                    if (input.id.includes('bookbank')) type = 'bookbank';
                    
                    if (e.dataTransfer.files.length > 0) {
                        input.files = e.dataTransfer.files;
                        handleFileUpload(input, type);
                    }
                });
            });
            
            document.querySelectorAll('input[type="radio"]').forEach(radio => {
                radio.addEventListener('change', function() {
                    const parent = this.closest('.radio-group');
                    if(parent) {
                        const name = this.getAttribute('name');
                        document.querySelectorAll(`input[name="${name}"]`).forEach(r => {
                            const p = r.closest('.radio-group');
                            if(p) {
                                p.style.borderColor = 'var(--border)';
                                p.style.background = 'var(--border-light)';
                            }
                        });
                        parent.style.borderColor = 'var(--primary)';
                        parent.style.background = 'var(--primary-light)';
                    }
                });
            });

            toggleNotifyInput('sms');
            
            const bankSelect = document.getElementById('bank_select');
            if (bankSelect) {
                bankSelect.addEventListener('change', function() {
                    updateBankIcon(this);
                });
            }

            // Parallax effect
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
        });
    </script>
</body>
</html>