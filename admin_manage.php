<?php
session_start();
require_once 'db.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['username']) || $_SESSION['username'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// ระบบลบข้อมูล
if (isset($_GET['delete_id'])) {
    $del_id = intval($_GET['delete_id']);
    $stmt_del = $conn->prepare("DELETE FROM jobAppl WHERE id = ?");
    $stmt_del->bind_param("i", $del_id);
    $stmt_del->execute();
    $stmt_del->close();
    header("Location: admin_manage.php");
    exit();
}

// ระบบ Pagination (20 รายการต่อหน้า)
$limit = 20;
$page = isset($_GET['page']) ? intval($_GET['page']) : 1;
if ($page < 1) $page = 1;
$offset = ($page - 1) * $limit;

// นับจำนวนรายการทั้งหมด
$total_result = $conn->query("SELECT COUNT(*) AS total FROM jobAppl");
$total_rows = $total_result->fetch_assoc()['total'];
$total_pages = ceil($total_rows / $limit);

// ดึงข้อมูลประจำหน้านั้นๆ
$stmt = $conn->prepare("SELECT * FROM jobAppl ORDER BY date_added DESC LIMIT ? OFFSET ?");
$stmt->bind_param("ii", $limit, $offset);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>จัดการผู้สมัคร (Admin)</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    :root { --primary-color: #003366; --secondary-color: #DAA520; }
    html { overflow-y: scroll; }
    body { background-color: #F8F9FA; font-family: 'Sarabun', sans-serif; }
    .navbar-custom { background-color: var(--primary-color); min-height: 65px; }
    .navbar-custom .navbar-brand, .navbar-custom .nav-link { color: #fff; }
    .navbar-custom .nav-link:hover, .navbar-custom .nav-link.active { color: var(--secondary-color); }
    .table-custom-header { background-color: var(--primary-color); color: white; }
    .user-action-area { min-width: 180px; text-align: right; display: flex; align-items: center; justify-content: flex-end; }
    .table td .btn-sm { min-width: 55px; text-align: center; }
    .pagination .page-link { min-width: 40px; text-align: center; }
  </style>
</head>
<body>

  <!-- Navbar -->
  <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
    <div class="container">
      <a class="navbar-brand fw-bold" href="index.php">
        <i class="bi-shield-check text-warning me-2"></i>วิทยาลัยอาชีวศึกษานครศรีธรรมราช
      </a>
      <button class="navbar-toggler navbar-dark" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ms-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="index.php">หน้าแรก</a></li>
          <li class="nav-item"><a class="nav-link" href="job.php">แนะนำอาชีพ</a></li>
          <li class="nav-item"><a class="nav-link" href="application.php">สมัครงาน</a></li>
          <li class="nav-item"><a class="nav-link" href="credit.php">ผู้จัดทำ</a></li>
          <li class="nav-item ms-lg-2">
            <div class="user-action-area">
              <span class="nav-link text-warning me-2 p-0">ยินดีต้อนรับ: Admin</span>
              <a href="logout.php" class="btn btn-outline-light btn-sm ms-2">ออกจากระบบ</a>
            </div>
          </li>
        </ul>
      </div>
    </div>
  </nav>

  <div class="container my-5">
    <h3 class="fw-bold mb-3" style="color: var(--primary-color);">รายการผู้สมัครงานทั้งหมด</h3>

    <div class="table-responsive bg-white shadow-sm rounded">
      <table class="table table-hover table-striped mb-0">
        <thead class="table-custom-header">
          <tr>
            <th>ID</th>
            <th>ชื่อ - นามสกุล</th>
            <th>อายุ</th>
            <th>วุฒิ</th>
            <th>สถานภาพ</th>
            <th>เบอร์โทร</th>
            <th>วันที่สมัคร</th>
            <th class="text-center">จัดการ</th>
          </tr>
        </thead>
        <tbody>
          <?php if ($result->num_rows > 0): ?>
            <?php while($row = $result->fetch_assoc()): ?>
              <tr>
                <td><?= $row['id']; ?></td>
                <td><?= htmlspecialchars($row['fullname']); ?></td>
                <td><?= $row['age']; ?></td>
                <td><?= htmlspecialchars($row['education']); ?></td>
                <td><?= htmlspecialchars($row['status']); ?></td>
                <td><?= htmlspecialchars($row['phone']); ?></td>
                <td><?= date('d/m/Y H:i', strtotime($row['date_added'])); ?></td>
                <td class="text-center">
                  <a href="edit_appl.php?id=<?= $row['id']; ?>" class="btn btn-warning btn-sm me-1">แก้ไข</a>
                  <a href="admin_manage.php?delete_id=<?= $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบข้อมูลนี้?');">ลบ</a>
                </td>
              </tr>
            <?php endwhile; ?>
          <?php else: ?>
            <tr><td colspan="8" class="text-center py-4 text-muted">ไม่พบข้อมูลผู้สมัคร</td></tr>
          <?php endif; ?>
        </tbody>
      </table>
    </div>

    <!-- Pagination Navbar -->
    <?php if ($total_pages > 1): ?>
      <nav class="mt-4">
        <ul class="pagination justify-content-center">
          <li class="page-item <?= ($page <= 1) ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?= $page - 1; ?>">ก่อนหน้า</a>
          </li>
          <?php for($i = 1; $i <= $total_pages; $i++): ?>
            <li class="page-item <?= ($page == $i) ? 'active' : ''; ?>">
              <a class="page-link" href="?page=<?= $i; ?>"><?= $i; ?></a>
            </li>
          <?php endfor; ?>
          <li class="page-item <?= ($page >= $total_pages) ? 'disabled' : ''; ?>">
            <a class="page-link" href="?page=<?= $page + 1; ?>">ถัดไป</a>
          </li>
        </ul>
      </nav>
    <?php endif; ?>

  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>