<?php
session_name("ADMINSESSID");
ini_set('session.cookie_httponly', 1);
ini_set('session.use_only_cookies', 1);
ini_set('session.cookie_lifetime', 0);

session_start();
include 'db.php';

if(!isset($_SESSION['user_id'])){
    header("Location: login.php");
    exit;
}

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT) ?: filter_input(INPUT_POST, 'id', FILTER_VALIDATE_INT);

if (!$id) {
    die("ไม่พบ ID ที่ต้องการแก้ไข");
}

if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $fields = [
        'parentName','address','address_subdistrict','address_district','address_province','address_zipcode',
        'studentName','idcard','classYear','major','eduYear',
        'parentId','uniformFee','supplyFee',
        'bankAccount','note',
        'self_name','self_position','self_idcard','self_office','self_department','self_ministry',
        'self_house_no','self_soi','self_road','self_subdistrict','self_district','self_province','self_zipcode','self_phone',
        'bank_branch','bank_type','bank_account'
    ];

    $updateParts = [];
    foreach($fields as $f){
        if (isset($_POST[$f])) {
            $val = $conn->real_escape_string($_POST[$f]);
            $updateParts[] = "`$f`='$val'";
        }
    }

    if (!empty($updateParts)) {
        $whereClause = "WHERE id=$id";
        if ($_SESSION['role'] !== 'admin') {
            $whereClause .= " AND user_id=" . intval($_SESSION['user_id']);
        }

        $updateSql = "UPDATE borrow_forms SET " . implode(",", $updateParts) . " $whereClause";

        if($conn->query($updateSql)){
            // แสดงหน้าโหลดและ redirect ไปหน้า view_student.php
            echo "<!DOCTYPE html>
            <html lang='th'>
            <head>
                <meta charset='UTF-8'>
                <meta name='viewport' content='width=device-width, initial-scale=1.0'>
                <title>กำลังบันทึกข้อมูล...</title>
                <link href='https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap' rel='stylesheet'>
                <link rel='stylesheet' href='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css'>
                <style>
                    body {
                        font-family: 'Prompt', sans-serif;
                        background: linear-gradient(135deg, #ffb6c1 0%, #ff69b4 50%, #ff1493 100%);
                        color: #4a2c3a;
                        margin: 0;
                        padding: 0;
                        min-height: 100vh;
                        display: flex;
                        justify-content: center;
                        align-items: center;
                    }
                    
                    .loading-container {
                        background: rgba(255, 255, 255, 0.95);
                        backdrop-filter: blur(10px);
                        padding: 40px;
                        border-radius: 24px;
                        box-shadow: 0 20px 25px -5px rgba(255, 20, 147, 0.3);
                        text-align: center;
                        max-width: 400px;
                        width: 90%;
                        animation: fadeIn 0.5s ease;
                    }
                    
                    @keyframes fadeIn {
                        from {
                            opacity: 0;
                            transform: scale(0.9);
                        }
                        to {
                            opacity: 1;
                            transform: scale(1);
                        }
                    }
                    
                    .spinner {
                        width: 60px;
                        height: 60px;
                        margin: 0 auto 20px;
                        border: 5px solid #ffb6c1;
                        border-top: 5px solid #ff1493;
                        border-radius: 50%;
                        animation: spin 1s linear infinite;
                    }
                    
                    @keyframes spin {
                        0% { transform: rotate(0deg); }
                        100% { transform: rotate(360deg); }
                    }
                    
                    h2 {
                        color: #ff1493;
                        margin-bottom: 10px;
                        font-size: 24px;
                    }
                    
                    p {
                        color: #9b6b7c;
                        margin-bottom: 20px;
                        font-size: 16px;
                    }
                    
                    .progress-bar {
                        width: 100%;
                        height: 8px;
                        background: #ffe4e1;
                        border-radius: 10px;
                        overflow: hidden;
                        margin-top: 20px;
                    }
                    
                    .progress-fill {
                        height: 100%;
                        background: linear-gradient(90deg, #ff69b4, #ff1493);
                        width: 0%;
                        animation: progress 2s ease forwards;
                    }
                    
                    @keyframes progress {
                        to { width: 100%; }
                    }
                    
                    .checkmark {
                        color: #4CAF50;
                        font-size: 60px;
                        margin-bottom: 20px;
                        animation: popIn 0.5s ease;
                    }
                    
                    @keyframes popIn {
                        0% {
                            opacity: 0;
                            transform: scale(0);
                        }
                        80% {
                            transform: scale(1.2);
                        }
                        100% {
                            opacity: 1;
                            transform: scale(1);
                        }
                    }
                </style>
            </head>
            <body>
                <div class='loading-container'>
                    <div class='spinner' id='spinner'></div>
                    <div id='success-icon' style='display: none;' class='checkmark'>
                        <i class='fas fa-check-circle'></i>
                    </div>
                    <h2 id='status-title'>กำลังบันทึกข้อมูล</h2>
                    <p id='status-message'>กรุณารอสักครู่...</p>
                    <div class='progress-bar'>
                        <div class='progress-fill'></div>
                    </div>
                </div>
                
                <script src='https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js'></script>
                <script>
                    setTimeout(function() {
                        // ซ่อน spinner และแสดงเครื่องหมายถูก
                        document.getElementById('spinner').style.display = 'none';
                        document.getElementById('success-icon').style.display = 'block';
                        document.getElementById('status-title').textContent = 'บันทึกสำเร็จ!';
                        document.getElementById('status-message').textContent = 'กำลังนำคุณกลับไปยังหน้ารายละเอียด...';
                        
                        // หลังจากแสดงเครื่องหมายถูก 1 วินาที ให้ redirect
                        setTimeout(function() {
                            window.location.href = 'view_student.php?id=$id';
                        }, 1000);
                    }, 2000);
                </script>
            </body>
            </html>";
            exit;
        } else {
            die("SQL Error: " . $conn->error);
        }
    }
}

$query = ($_SESSION['role'] === 'admin') 
    ? "SELECT * FROM borrow_forms WHERE id = ?" 
    : "SELECT * FROM borrow_forms WHERE id = ? AND user_id = ?";
$stmt = $conn->prepare($query);

if ($_SESSION['role'] === 'admin') {
    $stmt->bind_param('i', $id);
} else {
    $user_id = intval($_SESSION['user_id']);
    $stmt->bind_param('ii', $id, $user_id);
}

$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
if (!$student) die("ไม่พบข้อมูลหรือไม่มีสิทธิ์แก้ไข");
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูล | ระบบเบิกเงิน RMUTI</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;500;600&display=swap" rel="stylesheet">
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
            --dark: #4a2c3a;
            --gray: #9b6b7c;
            --gray-light: #f8d7e3;
            --border: #ffd9e6;
            --bg: #fff5f9;
            --text: #4a2c3a;
            --shadow: 0 10px 30px rgba(255, 105, 180, 0.15);
            --radius: 12px;
            --radius-lg: 16px;
            --radius-xl: 24px;
            --transition: all 0.3s ease;
        }

        body {
            font-family: 'Prompt', sans-serif;
            background: linear-gradient(135deg, #ffb6c1 0%, #ff85b3 50%, #ff85b3 100%);
            color: var(--text);
            margin: 0;
            padding: 20px;
            line-height: 1.6;
            min-height: 100vh;
        }

        .container {
            max-width: 1000px;
            margin: 20px auto;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 40px;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow);
            border: none;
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

       

        /* Breadcrumb */
        .breadcrumb {
            margin-bottom: 20px;
            display: flex;
            gap: 10px;
            align-items: center;
            color: white;
            flex-wrap: wrap;
        }

        .breadcrumb a {
            color: white;
            text-decoration: none;
            background: rgba(255, 255, 255, 0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            transition: all 0.3s ease;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.1);
        }

        .breadcrumb a:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .breadcrumb span {
            background: rgba(255, 255, 255, 0.3);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 14px;
            backdrop-filter: blur(5px);
            border: 1px solid rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .breadcrumb i {
            font-size: 12px;
            opacity: 0.7;
        }

        .breadcrumb-chevron {
            color: white;
            font-size: 12px;
            opacity: 0.5;
        }

       

        .logo-header img {
            height: 60px;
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

        .logo-header h1 {
            color: var(--primary-dark);
            font-size: 28px;
            font-weight: 600;
        }

        .header {
            text-align: center;
            margin-bottom: 40px;
        }

        .header h2 {
            color: var(--primary-dark);
            font-weight: 600;
            margin-bottom: 5px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 15px;
        }

        .header p { 
            color: var(--gray); 
            font-size: 1.1em; 
        }

        .header p strong {
            color: var(--primary);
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
            margin-top: 10px;
        }

        .admin-badge i {
            font-size: 14px;
        }

        .section-title {
            background: var(--primary-light);
            color: var(--primary-dark);
            padding: 12px 20px;
            border-radius: var(--radius-lg);
            margin: 30px 0 20px 0;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 12px;
            border-left: 5px solid var(--primary);
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.1);
        }

        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }

        .form-group { 
            margin-bottom: 5px; 
        }

        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            font-size: 0.95em;
            color: var(--gray);
        }

        .input {
            width: 100%;
            padding: 12px 15px;
            border: none;
            border-radius: var(--radius);
            box-sizing: border-box;
            font-family: 'Prompt';
            transition: var(--transition);
            background: rgba(255, 240, 245, 0.8);
            color: var(--text);
            box-shadow: 0 2px 8px rgba(255, 105, 180, 0.1);
        }

        .input:focus {
            background: white;
            outline: none;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.2);
            transform: translateY(-2px);
        }

        .full { grid-column: 1 / -1; }

        .btn-group {
            display: flex;
            justify-content: center;
            gap: 20px;
            margin-top: 50px;
            padding-top: 30px;
            border-top: 1px dashed var(--border);
        }

        .btn {
            padding: 12px 35px;
            border-radius: var(--radius);
            border: none;
            cursor: pointer;
            font-family: 'Prompt';
            font-weight: 600;
            font-size: 1em;
            text-decoration: none;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 10px;
        }

        .btn-save {
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.4);
        }

        .btn-cancel {
            background: #f1f2f6;
            color: var(--gray);
        }

        .btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.3);
        }

        .btn-save:hover { 
            opacity: 0.9; 
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.5);
        }

        .btn-cancel:hover {
            background: var(--primary-light);
            color: var(--primary-dark);
        }

        textarea.input { 
            resize: vertical; 
            min-height: 100px; 
        }

        @media (max-width: 768px) {
            body { padding: 10px; }
            .container { padding: 20px; }
            .grid { grid-template-columns: 1fr; }
            .logo-header { flex-direction: column; }
            .logo-header img { height: 50px; }
            .logo-header h1 { font-size: 24px; }
            .breadcrumb { justify-content: center; }
        }

        @media (max-width: 480px) {
            .btn-group { flex-direction: column; }
            .btn { width: 100%; justify-content: center; }
        }
    </style>
</head>
<body>

<div class="container"=
    <!-- Breadcrumb Navigation -->
    <div class="breadcrumb">
        <a href="admin.php"><i class="fas fa-home"></i> หน้าหลัก</a>
        <i class="fas fa-chevron-right breadcrumb-chevron"></i>
        <a href="view_student.php?id=<?= $id ?>"><i class="fas fa-eye"></i> ดูรายละเอียด</a>
        <i class="fas fa-chevron-right breadcrumb-chevron"></i>
        <span><i class="fas fa-edit"></i> แก้ไขข้อมูล</span>
    </div>

    <!-- Logo Header -->

    <div class="header">
        <h2><i class="fas fa-file-signature"></i> แก้ไขแบบฟอร์มขอเบิกเงิน</h2>
        <p>นักเรียน: <strong><?= htmlspecialchars($student['studentName']) ?></strong></p>
        <div class="admin-badge">
            <i class="fas fa-shield-alt"></i>
            <?php echo htmlspecialchars($_SESSION['fullname'] ?? 'ผู้ดูแลระบบ'); ?> • ผู้ดูแลระบบ
        </div>
    </div>

    <form method="POST">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="section-title"><i class="fas fa-user-graduate"></i> ข้อมูลนักเรียน</div>
        <div class="grid">
            <div class="form-group"><label>ชื่อ-นามสกุล นักเรียน</label><input type="text" name="studentName" class="input" value="<?= htmlspecialchars($student['studentName']) ?>"></div>
            <div class="form-group"><label>เลขบัตรประชาชน</label><input type="text" name="idcard" class="input" value="<?= htmlspecialchars($student['idcard']) ?>"></div>
            <div class="form-group"><label>ชั้นปี (เช่น ปวช.1)</label><input type="text" name="classYear" class="input" value="<?= htmlspecialchars($student['classYear']) ?>"></div>
            <div class="form-group"><label>สาขาวิชา</label><input type="text" name="major" class="input" value="<?= htmlspecialchars($student['major']) ?>"></div>
            <div class="form-group"><label>ปีการศึกษา</label><input type="text" name="eduYear" class="input" value="<?= htmlspecialchars($student['eduYear']) ?>"></div>
        </div>

        <div class="section-title"><i class="fas fa-map-marker-alt"></i> ข้อมูลผู้ปกครอง & ที่อยู่</div>
        <div class="grid">
            <div class="form-group"><label>ชื่อ-นามสกุล ผู้ปกครอง</label><input type="text" name="parentName" class="input" value="<?= htmlspecialchars($student['parentName']) ?>"></div>
            <div class="form-group full"><label>ที่อยู่ปัจจุบัน</label><input type="text" name="address" class="input" value="<?= htmlspecialchars($student['address']) ?>"></div>
            <div class="form-group"><label>ตำบล</label><input type="text" name="address_subdistrict" class="input" value="<?= htmlspecialchars($student['address_subdistrict']) ?>"></div>
            <div class="form-group"><label>อำเภอ</label><input type="text" name="address_district" class="input" value="<?= htmlspecialchars($student['address_district']) ?>"></div>
            <div class="form-group"><label>จังหวัด</label><input type="text" name="address_province" class="input" value="<?= htmlspecialchars($student['address_province']) ?>"></div>
            <div class="form-group"><label>รหัสไปรษณีย์</label><input type="text" name="address_zipcode" class="input" value="<?= htmlspecialchars($student['address_zipcode']) ?>"></div>
        </div>

        <div class="section-title"><i class="fas fa-user-tie"></i> ข้อมูลผู้ขอเบิกเงิน</div>
        <div class="grid">
            <div class="form-group"><label>ชื่อผู้ขอเบิก</label><input type="text" name="self_name" class="input" value="<?= htmlspecialchars($student['self_name']) ?>"></div>
            <div class="form-group"><label>ตำแหน่ง</label><input type="text" name="self_position" class="input" value="<?= htmlspecialchars($student['self_position']) ?>"></div>
            <div class="form-group"><label>เลขบัตรประชาชนผู้ขอ</label><input type="text" name="self_idcard" class="input" value="<?= htmlspecialchars($student['self_idcard']) ?>"></div>
            <div class="form-group"><label>สังกัด/กอง</label><input type="text" name="self_office" class="input" value="<?= htmlspecialchars($student['self_office']) ?>"></div>
            <div class="form-group"><label>กรม</label><input type="text" name="self_department" class="input" value="<?= htmlspecialchars($student['self_department']) ?>"></div>
            <div class="form-group"><label>กระทรวง</label><input type="text" name="self_ministry" class="input" value="<?= htmlspecialchars($student['self_ministry']) ?>"></div>
            <div class="form-group"><label>เบอร์โทรผู้ขอเบิก</label><input type="text" name="self_phone" class="input" value="<?= htmlspecialchars($student['self_phone']) ?>"></div>
        </div>
        
        <div class="section-title"><i class="fas fa-home"></i> ที่อยู่ตามทะเบียนบ้านผู้ขอเบิก</div>
        <div class="grid">
            <div class="form-group"><label>บ้านเลขที่</label><input type="text" name="self_house_no" class="input" value="<?= htmlspecialchars($student['self_house_no']) ?>"></div>
            <div class="form-group"><label>ซอย</label><input type="text" name="self_soi" class="input" value="<?= htmlspecialchars($student['self_soi']) ?>"></div>
            <div class="form-group"><label>ถนน</label><input type="text" name="self_road" class="input" value="<?= htmlspecialchars($student['self_road']) ?>"></div>
            <div class="form-group"><label>ตำบล</label><input type="text" name="self_subdistrict" class="input" value="<?= htmlspecialchars($student['self_subdistrict']) ?>"></div>
            <div class="form-group"><label>อำเภอ</label><input type="text" name="self_district" class="input" value="<?= htmlspecialchars($student['self_district']) ?>"></div>
            <div class="form-group"><label>จังหวัด</label><input type="text" name="self_province" class="input" value="<?= htmlspecialchars($student['self_province']) ?>"></div>
            <div class="form-group"><label>รหัสไปรษณีย์</label><input type="text" name="self_zipcode" class="input" value="<?= htmlspecialchars($student['self_zipcode']) ?>"></div>
        </div>

        <div class="section-title"><i class="fas fa-university"></i> ข้อมูลธนาคาร & ค่าใช้จ่าย</div>
        <div class="grid">
            <div class="form-group"><label>สาขาธนาคาร</label><input type="text" name="bank_branch" class="input" value="<?= htmlspecialchars($student['bank_branch']) ?>"></div>
            <div class="form-group"><label>เลขที่บัญชี</label><input type="text" name="bank_account" class="input" value="<?= htmlspecialchars($student['bank_account']) ?>"></div>
            <div class="form-group"><label>ประเภทบัญชี</label><input type="text" name="bank_type" class="input" value="<?= htmlspecialchars($student['bank_type']) ?>"></div>
            <div class="form-group"><label>ค่าชุดนักเรียน (บาท)</label><input type="number" step="0.01" name="uniformFee" class="input" value="<?= $student['uniformFee'] ?>"></div>
            <div class="form-group"><label>ค่าอุปกรณ์การเรียน (บาท)</label><input type="number" step="0.01" name="supplyFee" class="input" value="<?= $student['supplyFee'] ?>"></div>
        </div>

        <div class="section-title"><i class="fas fa-comment-dots"></i> หมายเหตุ</div>
        <div class="form-group full">
            <textarea name="note" class="input" placeholder="ระบุรายละเอียดเพิ่มเติม (ถ้ามี)"><?= htmlspecialchars($student['note']) ?></textarea>
        </div>

        <div class="btn-group">
            <button type="submit" class="btn btn-save"><i class="fas fa-save"></i> บันทึกการเปลี่ยนแปลง</button>
            <a href="view_student.php?id=<?= $id ?>" class="btn btn-cancel"><i class="fas fa-times"></i> ยกเลิก</a>
        </div>
    </form>
</div>

</body>
</html>