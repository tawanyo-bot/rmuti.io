<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

// ตรวจสอบสิทธิ์ Admin
if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    header("Content-Type: text/html; charset=UTF-8");
    echo "<script>alert('คุณไม่มีสิทธิ์เข้าถึงหน้านี้'); window.location='login.php';</script>";
    exit;
}

$searchName = '';
$where = "WHERE 1=1"; 

if(isset($_GET['search']) && !empty(trim($_GET['search']))){
    $searchName = $conn->real_escape_string(trim($_GET['search']));
    $where .= " AND (studentName LIKE '%$searchName%' OR parentName LIKE '%$searchName%')";
}

// ดึงข้อมูลสถิติ
$total_forms = $conn->query("SELECT COUNT(*) as count FROM borrow_forms")->fetch_assoc()['count'];
$today_forms = $conn->query("SELECT COUNT(*) as count FROM borrow_forms WHERE DATE(created_at) = CURDATE()")->fetch_assoc()['count'];

$sql = "SELECT * FROM borrow_forms $where ORDER BY created_at DESC";
$result = $conn->query($sql);
?>

<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการฟอร์มเบิกเงิน | RMUTI FINANCE</title>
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
            --warning: #ffb347;
            --danger: #ff4466;
            --info: #ff69b4;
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
            background: linear-gradient(135deg, #ffb6c1 0%, #ff85b3 50%, #ff85b3 100%);
            min-height: 100vh;
            color: var(--dark);
            line-height: 1.6;
            padding: 20px;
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
            max-width: 1200px;
            margin: 0 auto;
            position: relative;
            z-index: 10;
        }

        /* Header */
        .header {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            padding: 25px 35px;
            border-radius: var(--radius-xl);
            box-shadow: var(--shadow-lg);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 20px;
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

        .brand {
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .brand-logo-img {
            height: 55px;
            width: auto;
            border-radius: 15px;
            border: 2px solid white;
            box-shadow: 0 4px 15px rgba(255, 105, 180, 0.3);
            transition: var(--transition);
        }

        .brand-logo-img:hover {
            transform: scale(1.05);
            box-shadow: 0 8px 25px rgba(255, 20, 147, 0.4);
        }

        .brand-icon {
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 15px;
            box-shadow: var(--shadow);
            transition: var(--transition);
            flex-shrink: 0;
        }

        .brand-icon:hover {
            transform: scale(1.05) rotate(5deg);
        }

        .brand-icon i {
            font-size: 24px;
            color: white;
        }

        .brand-text h1 {
            font-size: 24px;
            font-weight: 700;
            color: var(--dark);
            margin-bottom: 4px;
        }

        .brand-text p {
            font-size: 13px;
            color: var(--gray);
            display: flex;
            align-items: center;
            gap: 5px;
        }

        .brand-text p i {
            color: var(--primary);
        }

        .nav-actions {
            display: flex;
            gap: 10px;
        }

        .nav-btn {
            padding: 12px 20px;
            border-radius: 10px;
            text-decoration: none;
            color: var(--dark);
            font-size: 14px;
            font-weight: 500;
            background: white;
            transition: var(--transition);
            border: 1px solid var(--border);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .nav-btn:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            transform: translateY(-2px);
            box-shadow: var(--shadow);
        }

        .nav-btn.logout {
            background: #fee2e2;
            color: var(--danger);
            border-color: #fecaca;
        }

        .nav-btn.logout:hover {
            background: var(--danger);
            color: white;
        }

        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 20px;
            margin-bottom: 25px;
            animation: fadeIn 0.6s ease;
        }

        .stat-card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-lg);
            padding: 20px;
            border: 1px solid rgba(255, 182, 193, 0.5);
            transition: var(--transition);
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-lg);
            border-color: var(--primary);
        }

        .stat-icon {
            width: 50px;
            height: 50px;
            border-radius: 12px;
            background: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary);
            font-size: 20px;
            transition: var(--transition);
        }

        .stat-card:hover .stat-icon {
            background: var(--primary);
            color: white;
            transform: scale(1.1);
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
            font-size: 28px;
            font-weight: 700;
            color: var(--dark);
            line-height: 1.2;
        }

        /* Search Card */
        .card {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-xl);
            padding: 25px;
            margin-bottom: 25px;
            border: 1px solid rgba(255, 182, 193, 0.5);
            animation: fadeIn 0.7s ease;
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

        .search-grid {
            display: flex;
            gap: 15px;
            align-items: flex-end;
            flex-wrap: wrap;
        }

        .form-group {
            flex: 1;
            min-width: 250px;
        }

        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-size: 14px;
            color: var(--gray);
            font-weight: 500;
        }

        .form-control {
            width: 100%;
            padding: 14px 18px;
            border: 2px solid var(--border);
            border-radius: 10px;
            font-family: inherit;
            font-size: 14px;
            transition: var(--transition);
            background: white;
        }

        .form-control:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(255, 105, 180, 0.15);
            transform: translateY(-2px);
        }

        .search-btn {
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
            color: white;
            border: none;
            cursor: pointer;
            transition: var(--transition);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 52px;
        }

        .search-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 105, 180, 0.4);
        }

        .clear-btn {
            padding: 14px 28px;
            border-radius: 10px;
            font-size: 14px;
            font-weight: 600;
            background: white;
            color: var(--gray);
            border: 2px solid var(--border);
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            height: 52px;
            transition: var(--transition);
        }

        .clear-btn:hover {
            background: var(--primary-light);
            border-color: var(--primary);
            color: var(--primary-dark);
            transform: translateY(-2px);
        }

        /* Table Container */
        .table-container {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-lg);
            border: 1px solid rgba(255, 182, 193, 0.5);
            animation: fadeIn 0.8s ease;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        thead th {
            background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
            padding: 18px 20px;
            text-align: left;
            font-weight: 600;
            font-size: 14px;
            color: var(--dark);
            border-bottom: 2px solid var(--border);
        }

        tbody tr {
            border-bottom: 1px solid var(--border);
            transition: var(--transition);
        }

        tbody tr:hover {
            background: var(--primary-light);
            transform: scale(1.002);
            box-shadow: var(--shadow-sm);
        }

        tbody td {
            padding: 16px 20px;
            font-size: 14px;
            color: var(--dark);
        }

        /* ID Badge */
        .id-badge {
            font-weight: 700;
            color: var(--primary);
            background: var(--primary-light);
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 13px;
            display: inline-block;
            border: 1px solid var(--border);
        }

        /* Action Buttons */
        .btn-action {
            width: 40px;
            height: 40px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            text-decoration: none;
            transition: var(--transition);
            margin: 0 5px;
            border: none;
            cursor: pointer;
        }

        .btn-view {
            background: var(--primary-light);
            color: var(--primary);
        }

        .btn-view:hover {
            background: var(--primary);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(255, 105, 180, 0.3);
        }

        .btn-del {
            background: #fee2e2;
            color: var(--danger);
        }

        .btn-del:hover {
            background: var(--danger);
            color: white;
            transform: translateY(-3px);
            box-shadow: 0 6px 12px rgba(255, 68, 102, 0.3);
        }

        /* Date Badge */
        .date-badge {
            color: var(--gray);
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .date-badge i {
            color: var(--primary);
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 60px 20px;
            color: var(--gray);
        }

        .empty-state i {
            font-size: 60px;
            margin-bottom: 15px;
            opacity: 0.3;
            color: var(--primary);
        }

        .empty-state h3 {
            font-size: 20px;
            margin-bottom: 8px;
            color: var(--dark);
        }

        .empty-state p {
            color: var(--gray);
        }

        /* Responsive */
        @media (max-width: 768px) {
            body { padding: 15px; }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .brand {
                flex-direction: column;
            }
            
            .brand-icon {
                margin: 0 auto;
            }
            
            .nav-actions {
                width: 100%;
                justify-content: center;
            }
            
            .search-grid {
                flex-direction: column;
            }
            
            .search-btn, .clear-btn {
                width: 100%;
                justify-content: center;
            }
            
            table {
                font-size: 13px;
            }
            
            thead th {
                padding: 12px 10px;
            }
            
            tbody td {
                padding: 12px 10px;
            }
            
            .btn-action {
                width: 35px;
                height: 35px;
            }
        }

        @media (max-width: 480px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
            
            .btn-action {
                width: 32px;
                height: 32px;
                font-size: 12px;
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

<!-- Floating Background -->
<div class="bg-decoration">
    <div class="bg-circle bg-circle-1"></div>
    <div class="bg-circle bg-circle-2"></div>
    <div class="bg-circle bg-circle-3"></div>
</div>

<div class="container">
    <!-- Header -->
    <div class="header">
        <div class="brand">
            <img src="https://democratic-salmon-s8tdaaxbvb.edgeone.app/รูปตราสาขา.jpg" alt="โลโก้ RMUTI" class="brand-logo-img">
            <div class="brand-text">
                <h1>RMUTI FINANCE</h1>
                <p><i class="fas fa-shield-alt"></i> ผู้ดูแลระบบ • จัดการฟอร์มเบิกเงิน</p>
            </div>
        </div>
        <div class="nav-actions">
            <a href="dashboard_admin.php" class="nav-btn">
                <i class="fas fa-chart-line"></i> Dashboard
            </a>
            <a href="logout.php" class="nav-btn logout">
                <i class="fas fa-power-off"></i> ออกจากระบบ
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">ฟอร์มทั้งหมด</div>
                <div class="stat-value"><?= number_format($total_forms) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-calendar-day"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">วันนี้</div>
                <div class="stat-value"><?= number_format($today_forms) ?></div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-search"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">ผลการค้นหา</div>
                <div class="stat-value"><?= $result ? $result->num_rows : 0 ?></div>
            </div>
        </div>
    </div>

    <!-- Search Card -->
    <div class="card">
        <form class="search-grid" method="get">
            <div class="form-group">
                <label><i class="fas fa-search" style="margin-right: 5px;"></i> ค้นหาด้วยชื่อนักเรียน</label>
                <input type="text" name="search" class="form-control" value="<?php echo htmlspecialchars($searchName); ?>" 
                       placeholder="ตัวอย่าง: สมชาย ใจดี">
            </div>
            <button type="submit" class="search-btn">
                <i class="fas fa-search"></i> ค้นหา
            </button>
            <a href="admin.php" class="clear-btn">
                <i class="fas fa-times"></i> ล้างค่า
            </a>
        </form>
    </div>

    <!-- Table -->
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>ชื่อนักเรียน</th>
                    <th>วันที่ยื่นเรื่อง</th>
                    <th style="text-align: center;">ดำเนินการ</th>
                </tr>
            </thead>
            <tbody>
                <?php if($result && $result->num_rows > 0): ?>
                    <?php while($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td>
                            <span class="id-badge">#<?= str_pad($row['id'], 4, '0', STR_PAD_LEFT) ?></span>
                        </td>
                        <td>
                            <div style="font-weight: 500;"><?= htmlspecialchars($row['studentName']) ?></div>
                            <small style="color: var(--gray);"><?= htmlspecialchars($row['major'] ?? 'ไม่ระบุสาขา') ?></small>
                        </td>
                        <td>
                            <span class="date-badge">
                                <i class="far fa-calendar-alt"></i>
                                <?= date('d/m/Y', strtotime($row['created_at'])) ?>
                            </span>
                            <br>
                            <small style="color: var(--gray-light);">
                                <i class="far fa-clock"></i>
                                <?= date('H:i น.', strtotime($row['created_at'])) ?>
                            </small>
                        </td>
                        <td style="text-align: center;">
                            <a href="view_student.php?id=<?= $row['id'] ?>" class="btn-action btn-view" title="ดูรายละเอียด">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="delete.php?id=<?= $row['id'] ?>" class="btn-action btn-del" 
                               onclick="return confirm('ยืนยันการลบข้อมูลของ <?= htmlspecialchars($row['studentName']) ?>?')" title="ลบข้อมูล">
                                <i class="fas fa-trash-alt"></i>
                            </a>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                <?php else: ?>
                    <tr>
                        <td colspan="4">
                            <div class="empty-state">
                                <i class="fas fa-inbox"></i>
                                <h3>ไม่พบข้อมูล</h3>
                                <p>ไม่พบข้อมูลที่ต้องการค้นหา ลองเปลี่ยนคำค้นหาดูใหม่</p>
                            </div>
                        </td>
                    </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
// เพิ่ม animation เมื่อ hover ที่แถว
document.querySelectorAll('tbody tr').forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.002)';
    });
    
    row.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
});

// เพิ่มเอฟเฟกต์ให้ปุ่มลบ
document.querySelectorAll('.btn-del').forEach(btn => {
    btn.addEventListener('click', function(e) {
        if(!confirm('คุณแน่ใจหรือไม่ว่าต้องการลบรายการนี้?')) {
            e.preventDefault();
        }
    });
});

// เพิ่ม animation ให้ header
const header = document.querySelector('.header');
window.addEventListener('scroll', function() {
    if(window.scrollY > 100) {
        header.style.transform = 'scale(0.98)';
        header.style.opacity = '0.9';
    } else {
        header.style.transform = 'scale(1)';
        header.style.opacity = '1';
    }
});

// Parallax effect for floating elements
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
</script>

</body>
</html>