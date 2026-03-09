<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

// ดึงข้อมูลสถิติ
$total_users = $conn->query("SELECT COUNT(*) as count FROM users")->fetch_assoc()['count'];
$total_forms = $conn->query("SELECT COUNT(*) as count FROM borrow_forms")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>แดชบอร์ดผู้ดูแลระบบ | ระบบเบิกเงิน RMUTI</title>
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
        background: linear-gradient(135deg, #ffb6c1 0%, #ff69b4 100%);
        color: #4a2c3a;
        line-height: 1.5;
        min-height: 100vh;
        padding: 20px;
    }

    .container {
        max-width: 1200px;
        margin: 0 auto;
    }

    /* Header เรียบง่าย */
    .header {
        background: white;
        padding: 20px 30px;
        border-radius: 16px;
        margin-bottom: 25px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
        box-shadow: 0 2px 10px rgba(255, 105, 180, 0.1);
    }

    .brand {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .brand-logo {
        height: 45px;
        width: auto;
        border-radius: 8px;
    }

    .brand-text h1 {
        font-size: 20px;
        font-weight: 600;
        color: #ff1493;
    }

    .brand-text p {
        font-size: 12px;
        color: #9b6b7c;
    }

    .user-info {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .user-name {
        font-weight: 500;
        color: #4a2c3a;
    }

    .logout-btn {
        background: #ffe4e1;
        color: #ff4466;
        padding: 8px 20px;
        border-radius: 30px;
        text-decoration: none;
        font-size: 14px;
        transition: 0.2s;
    }

    .logout-btn:hover {
        background: #ff4466;
        color: white;
    }

    /* Stats Cards เรียบง่าย */
    .stats-grid {
        display: grid;
        grid-template-columns: repeat(2, 1fr);
        gap: 20px;
        margin-bottom: 30px;
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 25px;
        display: flex;
        align-items: center;
        gap: 20px;
        box-shadow: 0 2px 10px rgba(255, 105, 180, 0.1);
    }

    .stat-icon {
        width: 55px;
        height: 55px;
        background: #fff0f5;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #ff69b4;
        font-size: 24px;
    }

    .stat-content h3 {
        font-size: 14px;
        color: #9b6b7c;
        font-weight: 400;
        margin-bottom: 5px;
    }

    .stat-content p {
        font-size: 28px;
        font-weight: 600;
        color: #4a2c3a;
    }

    /* Welcome Section เรียบง่าย */
    .welcome-section {
        background: white;
        border-radius: 16px;
        padding: 25px;
        margin-bottom: 30px;
        box-shadow: 0 2px 10px rgba(255, 105, 180, 0.1);
    }

    .welcome-header {
        margin-bottom: 20px;
    }

    .welcome-header h2 {
        font-size: 22px;
        font-weight: 600;
        color: #4a2c3a;
        margin-bottom: 5px;
    }

    .welcome-header p {
        color: #9b6b7c;
    }

    /* Admin Info เรียบง่าย */
    .admin-info {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 20px;
        padding: 20px;
        background: #fff0f5;
        border-radius: 12px;
        margin-bottom: 25px;
    }

    .admin-detail {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .admin-avatar {
        width: 50px;
        height: 50px;
        background: #ff69b4;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 20px;
    }

    .admin-name {
        font-size: 16px;
        font-weight: 600;
        color: #4a2c3a;
    }

    .admin-role {
        font-size: 12px;
        color: #ff1493;
        background: white;
        padding: 4px 12px;
        border-radius: 30px;
        display: inline-block;
        margin-top: 3px;
    }

    .admin-stats {
        display: flex;
        gap: 30px;
    }

    .stat-item {
        text-align: center;
    }

    .stat-item .number {
        font-size: 20px;
        font-weight: 600;
        color: #4a2c3a;
    }

    .stat-item .label {
        font-size: 12px;
        color: #9b6b7c;
    }

    /* Action Grid เรียบง่าย */
    .action-grid {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 15px;
    }

    .action-card {
        background: #f8f9fa;
        border-radius: 12px;
        padding: 20px;
        text-decoration: none;
        color: #4a2c3a;
        transition: 0.2s;
        border: 1px solid #ffd9e6;
    }

    .action-card:hover {
        background: #fff0f5;
        border-color: #ff69b4;
    }

    .action-card i {
        font-size: 24px;
        color: #ff69b4;
        margin-bottom: 10px;
    }

    .action-card h4 {
        font-size: 16px;
        font-weight: 600;
        margin-bottom: 5px;
    }

    .action-card p {
        font-size: 13px;
        color: #9b6b7c;
    }

    /* Footer เรียบง่าย */
    .footer {
        text-align: center;
        padding: 30px;
        color: rgba(255, 255, 255, 0.8);
        font-size: 13px;
    }

    .footer a {
        color: white;
        text-decoration: none;
    }

    /* Responsive */
    @media (max-width: 768px) {
        .action-grid {
            grid-template-columns: 1fr;
        }
        
        .admin-info {
            flex-direction: column;
            align-items: flex-start;
        }
        
        .admin-stats {
            width: 100%;
            justify-content: space-between;
        }
        
        .stats-grid {
            grid-template-columns: 1fr;
        }
    }
</style>
</head>
<body>

<div class="container">
    <!-- Header เรียบง่าย -->
    <div class="header">
        <div class="brand">
            <img src="https://democratic-salmon-s8tdaaxbvb.edgeone.app/รูปตราสาขา.jpg" alt="โลโก้ RMUTI" class="brand-logo">
            <div class="brand-text">
                <h1>ระบบเบิกเงิน RMUTI</h1>
                <p><i class="fas fa-shield-alt"></i> ผู้ดูแลระบบ</p>
            </div>
        </div>
        
        <div class="user-info">
            <span class="user-name"><?php echo htmlspecialchars($_SESSION['fullname']); ?></span>
            <a href="logout.php" class="logout-btn">
                <i class="fas fa-sign-out-alt"></i> ออกจากระบบ
            </a>
        </div>
    </div>

    <!-- Stats Cards เรียบง่าย -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <h3>ผู้ใช้ทั้งหมด</h3>
                <p><?php echo number_format($total_users); ?></p>
            </div>
        </div>
        
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="stat-content">
                <h3>ฟอร์มทั้งหมด</h3>
                <p><?php echo number_format($total_forms); ?></p>
            </div>
        </div>
    </div>

    <!-- Welcome Section เรียบง่าย -->
    <div class="welcome-section">
        <div class="welcome-header">
            <h2>สวัสดี, <?php echo htmlspecialchars($_SESSION['fullname']); ?></h2>
            <p>จัดการระบบเบิกเงินมหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน</p>
        </div>
        
        <!-- Admin Info เรียบง่าย -->
        <div class="admin-info">
            <div class="admin-detail">
                <div class="admin-avatar">
                    <i class="fas fa-crown"></i>
                </div>
                <div>
                    <div class="admin-name"><?php echo htmlspecialchars($_SESSION['fullname']); ?></div>
                    <span class="admin-role">ผู้ดูแลระบบ</span>
                </div>
            </div>
            <div class="admin-stats">
                <div class="stat-item">
                    <div class="number"><?php echo number_format($total_users); ?></div>
                    <div class="label">ผู้ใช้</div>
                </div>
                <div class="stat-item">
                    <div class="number"><?php echo number_format($total_forms); ?></div>
                    <div class="label">ฟอร์ม</div>
                </div>
            </div>
        </div>
        
        <!-- Action Grid เรียบง่าย -->
        <div class="action-grid">
            <a href="users.php" class="action-card">
                <i class="fas fa-users-cog"></i>
                <h4>จัดการผู้ใช้</h4>
                <p>ดูและจัดการผู้ใช้ในระบบ</p>
            </a>
            
            <a href="admin.php" class="action-card">
                <i class="fas fa-file-invoice-dollar"></i>
                <h4>จัดการฟอร์ม</h4>
                <p>ตรวจสอบฟอร์มเบิกเงิน</p>
            </a>
            
            <a href="add_user.php" class="action-card">
                <i class="fas fa-user-plus"></i>
                <h4>เพิ่มผู้ใช้</h4>
                <p>เพิ่มบัญชีผู้ใช้ใหม่</p>
            </a>
        </div>
    </div>

    <!-- Footer เรียบง่าย -->
    <div class="footer">
        <p>© <?php echo date('Y'); ?> ระบบเบิกเงิน มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน</p>
    </div>
</div>

</body>
</html>