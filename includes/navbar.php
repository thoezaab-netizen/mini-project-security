<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// ตรวจสอบหน้าปัจจุบัน
$currentPage = basename($_SERVER['PHP_SELF']);

// ตรวจสอบว่าไฟล์ปัจจุบันอยู่ในโฟลเดอร์ย่อย (เช่น auth หรือ admin) หรือไม่
$currentDir = str_replace('\\', '/', dirname($_SERVER['PHP_SELF']));
$inSubfolder = (strpos($currentDir, '/admin') !== false || strpos($currentDir, '/auth') !== false);

$base_path = $inSubfolder ? '../' : '';

$isAdmin = isset($_SESSION['role']) && $_SESSION['role'] === 'admin';
?>
<style>
    /* บังคับเปิด Scrollbar ไว้เสมอเพื่อป้องกันหน้าจอขยับ */
    html {
        overflow-y: scroll;
    }

    /* Navbar Style */
    .custom-navbar {
        background: linear-gradient(135deg, #001f3f 0%, #003366 100%);
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.2);
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        z-index: 1000;
        border-bottom: 3px solid #ffcc00;
    }

    .nav-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 24px;
        height: 70px;
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .nav-brand {
        display: flex;
        align-items: center;
        gap: 10px;
        text-decoration: none;
        color: #ffffff;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .brand-icon {
        width: 36px;
        height: 36px;
        background: #ffcc00;
        color: #001f3f;
        border-radius: 8px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
    }

    .brand-text {
        font-size: 18px;
        font-weight: 700;
        letter-spacing: 0.5px;
    }

    .nav-links {
        display: flex;
        align-items: center;
        gap: 8px;
        white-space: nowrap;
    }

    .nav-link {
        color: #e0e6ed;
        text-decoration: none;
        padding: 8px 16px;
        border-radius: 8px;
        font-size: 14px;
        font-weight: 500;
        transition: background-color 0.2s ease, color 0.2s ease;
        display: inline-block;
        box-sizing: border-box;
    }

    .nav-link:hover {
        color: #ffffff;
        background-color: rgba(255, 255, 255, 0.12);
    }

    .nav-link.active {
        color: #001f3f !important;
        background-color: #ffcc00 !important;
        box-shadow: 0 2px 8px rgba(255, 204, 0, 0.3);
    }

    .nav-link-admin {
        color: #ffcc00 !important;
        border: 1px dashed rgba(255, 204, 0, 0.7);
        background-color: rgba(255, 204, 0, 0.1);
    }

    .nav-link-admin:hover {
        background-color: #ffcc00 !important;
        color: #001f3f !important;
    }

    .user-section {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-left: 10px;
        padding-left: 16px;
        border-left: 1px solid rgba(255, 255, 255, 0.2);
        white-space: nowrap;
        flex-shrink: 0;
    }

    .user-badge {
        color: #ffffff;
        font-size: 13px;
        display: flex;
        align-items: center;
        gap: 5px;
        background: rgba(255, 255, 255, 0.1);
        padding: 5px 12px;
        border-radius: 20px;
        border: 1px solid rgba(255, 255, 255, 0.15);
    }

    .user-name {
        color: #ffcc00;
        font-weight: 600;
    }

    .btn-logout {
        background-color: #e63946;
        color: white;
        padding: 7px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .btn-logout:hover {
        background-color: #d62828;
    }

    .btn-login {
        background-color: #0066cc;
        color: white;
        padding: 7px 14px;
        border-radius: 6px;
        text-decoration: none;
        font-size: 13px;
        font-weight: 600;
        transition: background-color 0.2s;
    }

    .btn-login:hover {
        background-color: #0052a3;
    }
</style>

<nav class="custom-navbar">
    <div class="nav-container">
        <!-- โลโก้ศูนย์สมัครงาน -->
        <a href="<?= $base_path; ?>index.php" class="nav-brand">
            <div class="brand-icon">✦</div>
            <span class="brand-text">ศูนย์สมัครงาน</span>
        </a>

        <!-- เมนูหลัก -->
        <div class="nav-links">
            <a href="<?= $base_path; ?>index.php" class="nav-link <?= ($currentPage == 'index.php') ? 'active' : ''; ?>">หน้าแรก</a>
            <a href="<?= $base_path; ?>job.php" class="nav-link <?= ($currentPage == 'job.php') ? 'active' : ''; ?>">แนะนำอาชีพ</a>
            <a href="<?= $base_path; ?>application.php" class="nav-link <?= ($currentPage == 'application.php') ? 'active' : ''; ?>">สมัครงาน</a>
            
            <?php if (!$isAdmin): ?>
                <a href="<?= $base_path; ?>application_result.php" class="nav-link <?= ($currentPage == 'application_result.php') ? 'active' : ''; ?>">รายงานผลการรับสมัคร</a>
            <?php endif; ?>

            <a href="<?= $base_path; ?>credit.php" class="nav-link <?= ($currentPage == 'credit.php') ? 'active' : ''; ?>">ผู้จัดทำ</a>

            <?php if ($isAdmin): ?>
                <a href="<?= $base_path; ?>admin/manage_applicants.php" class="nav-link nav-link-admin <?= ($currentPage == 'manage_applicants.php') ? 'active' : ''; ?>">
                    ⚙️ จัดการผู้สมัคร
                </a>
            <?php endif; ?>

            <!-- ส่วนแสดงผู้ใช้ / เข้าสู่ระบบ -->
            <div class="user-section">
                <?php if (isset($_SESSION['username'])): ?>
                    <div class="user-badge">
                        <span>ยินดีต้อนรับ,</span>
                        <span class="user-name"><?= htmlspecialchars($_SESSION['username']); ?></span>
                    </div>
                    <a href="<?= $base_path; ?>auth/logout.php" class="btn-logout">ออกจากระบบ</a>
                <?php else: ?>
                    <a href="<?= $base_path; ?>auth/login.php" class="btn-login">เข้าสู่ระบบ</a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</nav>