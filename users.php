<?php
session_name("ADMINSESSID");
session_start();
include 'db.php';

if(!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin'){
    echo "คุณไม่มีสิทธิ์เข้าหน้านี้";
    exit;
}

// ดึงข้อมูลผู้ใช้พร้อมสถิติ
$sql = "SELECT * FROM users ORDER BY created_at DESC";
$result = $conn->query($sql);
$total_users = $result->num_rows;

// นับจำนวนผู้ใช้แยกตาม role
$admin_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='admin'")->fetch_assoc()['count'];
$user_count = $conn->query("SELECT COUNT(*) as count FROM users WHERE role='user'")->fetch_assoc()['count'];
?>

<!DOCTYPE html>
<html lang="th">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>รายชื่อผู้ใช้ | ระบบเบิกเงิน RMUTI</title>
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
    --danger: #ff4466;
    --danger-dark: #ff1a47;
    --success: #10b981;
    --success-dark: #059669;
    --warning: #ffb347;
    --dark: #4a2c3a;
    --gray: #9b6b7c;
    --gray-light: #f8d7e3;
    --light: #fff5f9;
    --white: #ffffff;
    --border: #ffd9e6;
    --shadow-sm: 0 1px 2px 0 rgba(255, 105, 180, 0.05);
    --shadow: 0 4px 6px -1px rgba(255, 105, 180, 0.2);
    --shadow-md: 0 10px 15px -3px rgba(255, 105, 180, 0.2);
    --shadow-lg: 0 20px 25px -5px rgba(255, 20, 147, 0.3);
    --radius: 8px;
    --radius-lg: 12px;
    --radius-xl: 16px;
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
    line-height: 1.6;
    min-height: 100vh;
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
    max-width: 1400px;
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
    margin-bottom: 30px;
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
    gap: 20px;
}

.header-brand {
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

.header-actions {
    display: flex;
    gap: 12px;
    align-items: center;
}

.back-btn, .logout-btn {
    display: flex;
    align-items: center;
    gap: 8px;
    padding: 12px 22px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    transition: var(--transition);
    border: 1px solid transparent;
}

.back-btn {
    background: white;
    color: var(--gray);
    border-color: var(--border);
}

.back-btn:hover {
    background: var(--primary-light);
    color: var(--primary-dark);
    border-color: var(--primary);
    transform: translateY(-3px);
    box-shadow: var(--shadow);
}

.logout-btn {
    background: #fee2e2;
    color: var(--danger);
    border-color: #fecaca;
}

.logout-btn:hover {
    background: var(--danger);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(255, 68, 102, 0.3);
}

/* Stats Cards */
.stats-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 20px;
    margin-bottom: 25px;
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

.stat-badge {
    font-size: 12px;
    color: var(--gray);
    display: flex;
    align-items: center;
    gap: 4px;
}

.stat-badge i {
    color: var(--success);
}

/* Table Container */
.table-container {
    background: rgba(255, 255, 255, 0.95);
    backdrop-filter: blur(10px);
    border-radius: var(--radius-xl);
    box-shadow: var(--shadow-lg);
    border: 1px solid rgba(255, 182, 193, 0.5);
    overflow: hidden;
    animation: fadeIn 0.7s ease;
}

.table-header {
    padding: 25px 30px;
    border-bottom: 1px solid var(--border);
    background: linear-gradient(135deg, var(--primary-light) 0%, #ffffff 100%);
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 15px;
}

.table-header h2 {
    font-size: 20px;
    font-weight: 700;
    color: var(--dark);
    display: flex;
    align-items: center;
    gap: 10px;
}

.table-header h2 i {
    color: var(--primary);
    background: white;
    width: 40px;
    height: 40px;
    border-radius: 10px;
    display: flex;
    align-items: center;
    justify-content: center;
    box-shadow: var(--shadow);
}

.table-header-info {
    display: flex;
    gap: 15px;
    align-items: center;
}

.total-badge {
    background: var(--primary-light);
    color: var(--primary-dark);
    padding: 8px 18px;
    border-radius: 30px;
    font-size: 14px;
    font-weight: 600;
    display: flex;
    align-items: center;
    gap: 8px;
    border: 1px solid var(--border);
}

.total-badge i {
    color: var(--primary);
}

/* Table Wrapper */
.table-wrapper {
    overflow-x: auto;
}

table {
    width: 100%;
    border-collapse: collapse;
    min-width: 1200px;
}

thead {
    background: linear-gradient(135deg, var(--primary) 0%, var(--primary-dark) 100%);
}

thead th {
    padding: 18px 20px;
    text-align: left;
    font-weight: 600;
    font-size: 14px;
    color: white;
    border: none;
    position: relative;
    white-space: nowrap;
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
    padding: 16px 20px;
    font-size: 14px;
    color: var(--dark);
}

/* ID Badge */
.id-badge {
    font-weight: 600;
    color: var(--primary);
    background: var(--primary-light);
    padding: 4px 10px;
    border-radius: 20px;
    font-size: 13px;
    display: inline-block;
    border: 1px solid var(--border);
}

/* Role Badges - แก้ไขตามที่ต้องการ */
.role-badge {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 6px 14px;
    border-radius: 30px;
    font-size: 13px;
    font-weight: 500;
    transition: var(--transition);
}

.role-badge:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-sm);
}

/* Admin = สีแดง */
.role-badge.admin {
    background: #fee2e2;
    color: #b91c1c;
    border: 1px solid rgba(185, 28, 28, 0.3);
}

.role-badge.admin i {
    color: #b91c1c;
}

/* User = สีเขียว */
.role-badge.user {
    background: #dcfce7;
    color: #166534;
    border: 1px solid rgba(22, 101, 52, 0.3);
}

.role-badge.user i {
    color: #166534;
}

.role-badge i {
    font-size: 12px;
}

/* Action Buttons */
.action-buttons {
    display: flex;
    gap: 8px;
}

.btn {
    display: inline-flex;
    align-items: center;
    gap: 6px;
    padding: 8px 16px;
    border-radius: 8px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    border: none;
    cursor: pointer;
    transition: var(--transition);
}

.btn-edit {
    background: var(--primary-light);
    color: var(--primary-dark);
    border: 1px solid rgba(255, 105, 180, 0.2);
}

.btn-edit:hover {
    background: var(--primary);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(255, 105, 180, 0.3);
}

.btn-delete {
    background: #fee2e2;
    color: var(--danger);
    border: 1px solid rgba(255, 68, 102, 0.2);
}

.btn-delete:hover {
    background: var(--danger);
    color: white;
    transform: translateY(-3px);
    box-shadow: 0 6px 12px rgba(255, 68, 102, 0.3);
}

/* Date Badge */
.date-badge {
    display: flex;
    flex-direction: column;
    gap: 2px;
}

.date-badge .date {
    font-weight: 500;
    color: var(--dark);
}

.date-badge .time {
    font-size: 12px;
    color: var(--gray);
}

/* Empty State */
.empty-state {
    padding: 80px 20px;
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
    font-size: 20px;
    margin-bottom: 8px;
    color: var(--dark);
}

.empty-state p {
    color: var(--gray);
    max-width: 400px;
    margin: 0 auto;
}

/* Footer */
.footer {
    text-align: center;
    padding: 30px;
    margin-top: 40px;
    color: rgba(255, 255, 255, 0.8);
    font-size: 14px;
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

/* Responsive */
@media (max-width: 1200px) {
    .container {
        padding: 0 20px;
    }
}

@media (max-width: 992px) {
    .header {
        padding: 20px;
    }
    
    .header-container {
        flex-direction: column;
        text-align: center;
    }
    
    .header-brand {
        flex-direction: column;
    }
    
    .brand-logo-img {
        margin: 0 auto;
    }
    
    .header-actions {
        width: 100%;
        justify-content: center;
    }
    
    .table-header {
        flex-direction: column;
        text-align: center;
    }
    
    .table-header-info {
        width: 100%;
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: repeat(2, 1fr);
    }
}

@media (max-width: 768px) {
    body {
        padding: 15px;
    }
    
    .header-actions {
        flex-wrap: wrap;
    }
    
    .back-btn, .logout-btn {
        width: 100%;
        justify-content: center;
    }
    
    .stats-grid {
        grid-template-columns: 1fr;
    }
    
    .action-buttons {
        flex-direction: column;
    }
    
    .btn {
        width: 100%;
        justify-content: center;
    }
    
    tbody td {
        padding: 12px 15px;
    }
    
    thead th {
        padding: 15px;
        font-size: 13px;
    }
}

@media (max-width: 480px) {
    .brand-text h1 {
        font-size: 20px;
    }
    
    .brand-text p {
        font-size: 12px;
    }
    
    .total-badge {
        font-size: 13px;
        padding: 6px 12px;
    }
    
    .role-badge {
        padding: 4px 10px;
        font-size: 12px;
    }
    
    .btn {
        padding: 6px 12px;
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
        <div class="header-container">
            <div class="header-brand">
                <img src="https://democratic-salmon-s8tdaaxbvb.edgeone.app/รูปตราสาขา.jpg" alt="โลโก้ RMUTI" class="brand-logo-img">
                <div class="brand-text">
                    <h1>ระบบเบิกเงิน RMUTI</h1>
                    <p><i class="fas fa-shield-alt"></i> ผู้ดูแลระบบ • จัดการผู้ใช้</p>
                </div>
            </div>
            
            <div class="header-actions">
                <a href="dashboard_admin.php" class="back-btn">
                    <i class="fas fa-arrow-left"></i>
                    <span>กลับสู่แดชบอร์ด</span>
                </a>
                <a href="logout.php" class="logout-btn">
                    <i class="fas fa-sign-out-alt"></i>
                    <span>ออกจากระบบ</span>
                </a>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="stats-grid">
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-users"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">ผู้ใช้ทั้งหมด</div>
                <div class="stat-value"><?= number_format($total_users) ?></div>
                <div class="stat-badge">
                    <i class="fas fa-user"></i> ในระบบ
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-tie"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">ผู้ดูแลระบบ</div>
                <div class="stat-value"><?= number_format($admin_count) ?></div>
                <div class="stat-badge">
                    <i class="fas fa-shield-alt" style="color: #b91c1c;"></i> admin
                </div>
            </div>
        </div>
        <div class="stat-card">
            <div class="stat-icon">
                <i class="fas fa-user-graduate"></i>
            </div>
            <div class="stat-content">
                <div class="stat-label">ผู้ใช้ทั่วไป</div>
                <div class="stat-value"><?= number_format($user_count) ?></div>
                <div class="stat-badge">
                    <i class="fas fa-user" style="color: #166534;"></i> user
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-container">
        <div class="table-header">
            <h2>
                <i class="fas fa-users"></i>
                รายชื่อผู้ใช้ทั้งหมด
            </h2>
            <div class="table-header-info">
                <div class="total-badge">
                    <i class="fas fa-users"></i>
                    <?= number_format($total_users) ?> รายการ
                </div>
            </div>
        </div>
        
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>รหัสนักศึกษา/บุคลากร</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>เบอร์โทรศัพท์</th>
                        <th>อีเมล</th>
                        <th>วันที่สมัคร</th>
                        <th>สิทธิ์</th>
                        <th>จัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if ($result->num_rows > 0): ?>
                        <?php while ($row = $result->fetch_assoc()): ?>
                            <tr>
                                <td>
                                    <span class="id-badge">#<?= str_pad($row['id'], 3, '0', STR_PAD_LEFT) ?></span>
                                </td>
                                <td><?= htmlspecialchars($row['student_id']) ?></td>
                                <td>
                                    <div style="font-weight: 500;"><?= htmlspecialchars($row['fullname']) ?></div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <i class="fas fa-phone" style="color: var(--primary); font-size: 12px;"></i>
                                        <?= htmlspecialchars($row['phone']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div style="display: flex; align-items: center; gap: 5px;">
                                        <i class="fas fa-envelope" style="color: var(--primary); font-size: 12px;"></i>
                                        <?= htmlspecialchars($row['email']) ?>
                                    </div>
                                </td>
                                <td>
                                    <div class="date-badge">
                                        <span class="date"><?= date('d/m/Y', strtotime($row['created_at'])) ?></span>
                                        <span class="time"><i class="far fa-clock"></i> <?= date('H:i', strtotime($row['created_at'])) ?> น.</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="role-badge <?= htmlspecialchars($row['role']) ?>">
                                        <i class="fas fa-<?= $row['role'] === 'admin' ? 'shield-alt' : 'user' ?>"></i>
                                        <?= $row['role'] === 'admin' ? 'ผู้ดูแลระบบ' : 'ผู้ใช้ทั่วไป' ?>
                                    </span>
                                </td>
                                <td>
                                    <div class="action-buttons">
                                        <a href="edit_user.php?id=<?= $row['id']; ?>" class="btn btn-edit" title="แก้ไขข้อมูล">
                                            <i class="fas fa-edit"></i>
                                            <span>แก้ไข</span>
                                        </a>
                                        <form action="delete_user.php" method="POST" style="display:inline;" onsubmit="return confirm('คุณแน่ใจหรือไม่ว่าต้องการลบผู้ใช้นี้? การกระทำนี้ไม่สามารถยกเลิกได้')">
                                            <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                            <button type="submit" class="btn btn-delete" title="ลบผู้ใช้">
                                                <i class="fas fa-trash-alt"></i>
                                                <span>ลบ</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="8">
                                <div class="empty-state">
                                    <i class="fas fa-users-slash"></i>
                                    <h3>ไม่มีข้อมูลผู้ใช้</h3>
                                    <p>ยังไม่มีผู้ใช้ที่ลงทะเบียนในระบบ</p>
                                </div>
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="footer">
    <p>ระบบเบิกเงินออนไลน์ &copy; <?= date('Y') ?> มหาวิทยาลัยเทคโนโลยีราชมงคลอีสาน วิทยาเขตสุรินทร์</p>
    <p>พัฒนาโดย <a href="#">ฝ่ายเทคโนโลยีสารสนเทศ</a></p>
</div>

<script>
// Add confirmation for delete action
document.querySelectorAll('form[action*="delete_user.php"]').forEach(form => {
    form.addEventListener('submit', function(e) {
        const userName = this.closest('tr')?.querySelector('td:nth-child(3)')?.textContent?.trim() || 'ผู้ใช้นี้';
        if (!confirm(`คุณแน่ใจหรือไม่ว่าต้องการลบ ${userName}? การกระทำนี้ไม่สามารถยกเลิกได้`)) {
            e.preventDefault();
        }
    });
});

// Add row hover effect
document.querySelectorAll('tbody tr').forEach(row => {
    row.addEventListener('mouseenter', function() {
        this.style.transform = 'scale(1.002)';
    });
    
    row.addEventListener('mouseleave', function() {
        this.style.transform = 'scale(1)';
    });
});

// Add animation to header on scroll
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

<?php $conn->close(); ?>