<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once '../includes/db_connect.php';

// ตรวจสอบสิทธิ์ Admin
if (!isset($_SESSION['role']) || $_SESSION['role'] !== 'admin') {
    header('Location: ../auth/login.php');
    exit;
}

// อัปเดตสถานะ หรือ ลบข้อมูล
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'], $_POST['id'])) {
    $id = intval($_POST['id']);
    $action = $_POST['action'];

    if ($action === 'delete') {
        // ลบข้อมูลผู้สมัคร
        $stmt = $pdo->prepare("DELETE FROM jobAppl WHERE id = ?");
        $stmt->execute([$id]);
    } else {
        // อัปเดตสถานะ อนุมัติ / ปฏิเสธ
        $status = ($action === 'approve') ? 'ผ่านการคัดเลือก' : 'ไม่ผ่านการคัดเลือก';
        $stmt = $pdo->prepare("UPDATE jobAppl SET status = ? WHERE id = ?");
        $stmt->execute([$status, $id]);
    }

    header('Location: manage_applicants.php');
    exit;
}

// ดึงข้อมูลผู้สมัครทั้งหมด
$stmt = $pdo->query("SELECT * FROM jobAppl ORDER BY id DESC");
$applicants = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>จัดการผู้สมัคร - Admin</title>
    <!-- โหลด SweetAlert2 สำหรับแจ้งเตือน Pop-up กลางหน้าจอ -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body { 
            font-family: 'Segoe UI', Tahoma, sans-serif; 
            background-color: #f4f7f9; 
            padding-top: 80px; /* ปรับขนาดให้เท่ากับหน้าอื่นๆ */
            margin: 0; 
        }

        .container { 
            max-width: 1300px; 
            margin: 0 auto; 
            padding: 20px; 
        }

        .card { 
            background: white; 
            border-radius: 12px; 
            padding: 25px; 
            box-shadow: 0 4px 15px rgba(0,0,0,0.05); 
        }

        h2 { 
            color: #002b55; 
            margin-bottom: 20px; 
            display: flex;
            align-items: center;
            gap: 10px;
        }

        table { 
            width: 100%; 
            border-collapse: collapse; 
            margin-top: 10px; 
        }

        th, td { 
            padding: 12px 15px; 
            text-align: left; 
            border-bottom: 1px solid #eef2f5; 
            font-size: 14px; 
        }

        th { 
            background-color: #002b55; 
            color: white; 
            font-weight: 600; 
        }

        tr:hover { 
            background-color: #f8fafc; 
        }

        .badge { 
            padding: 6px 12px; 
            border-radius: 20px; 
            font-size: 12px; 
            font-weight: bold; 
            display: inline-block; 
        }

        .badge-pending { background-color: #fff3cd; color: #856404; }
        .badge-approved { background-color: #d4edda; color: #155724; }
        .badge-rejected { background-color: #f8d7da; color: #721c24; }

        .btn { 
            padding: 6px 12px; 
            border: none; 
            border-radius: 6px; 
            cursor: pointer; 
            font-weight: 600; 
            font-size: 12px; 
            transition: 0.2s; 
        }

        .btn-approve { background-color: #28a745; color: white; }
        .btn-approve:hover { background-color: #218838; }

        .btn-reject { background-color: #dc3545; color: white; }
        .btn-reject:hover { background-color: #c82333; }

        .btn-delete { background-color: #6c757d; color: white; }
        .btn-delete:hover { background-color: #5a6268; }

        .action-form { display: inline-block; }
    </style>
</head>
<body>

    <!-- ดึงไฟล์ Navbar มาแสดงผล -->
    <?php include '../includes/navbar.php'; ?>

    <div class="container">
        <div class="card">
            <h2>⚙️ ระบบจัดการข้อมูลผู้สมัครงาน</h2>
            <table>
                <thead>
                    <tr>
                        <th>ลำดับ</th>
                        <th>ชื่อ-นามสกุล</th>
                        <th>อายุ</th>
                        <th>การศึกษา</th>
                        <th>ที่อยู่</th>
                        <th>สถานะ</th>
                        <th>การจัดการ</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($applicants)): ?>
                        <tr><td colspan="7" style="text-align: center; color: #888;">ยังไม่มีข้อมูลผู้สมัคร</td></tr>
                    <?php else: ?>
                        <?php foreach ($applicants as $index => $row): ?>
                            <tr>
                                <td><?= $index + 1; ?></td>
                                <td><strong><?= htmlspecialchars($row['fullname']); ?></strong></td>
                                <td><?= htmlspecialchars($row['age']); ?> ปี</td>
                                <td><?= htmlspecialchars($row['education']); ?></td>
                                <td><?= htmlspecialchars($row['address']); ?></td>
                                <td>
                                    <?php 
                                        $status = $row['status'] ?? 'กำลังพิจารณา';
                                        if ($status === 'ผ่านการคัดเลือก') echo '<span class="badge badge-approved">ผ่านการคัดเลือก</span>';
                                        elseif ($status === 'ไม่ผ่านการคัดเลือก') echo '<span class="badge badge-rejected">ไม่ผ่านการคัดเลือก</span>';
                                        else echo '<span class="badge badge-pending">กำลังพิจารณา</span>';
                                    ?>
                                </td>
                                <td>
                                    <form id="form-<?= $row['id']; ?>" method="POST" class="action-form">
                                        <input type="hidden" name="id" value="<?= $row['id']; ?>">
                                        <input type="hidden" name="action" id="action-input-<?= $row['id']; ?>" value="">
                                        
                                        <!-- ปุ่ม อนุมัติ / ปฏิเสธ / ลบ -->
                                        <button type="button" class="btn btn-approve" onclick="handleAction(<?= $row['id']; ?>, 'approve', '<?= htmlspecialchars($row['fullname']); ?>')">อนุมัติ</button>
                                        <button type="button" class="btn btn-reject" onclick="handleAction(<?= $row['id']; ?>, 'reject', '<?= htmlspecialchars($row['fullname']); ?>')">ปฏิเสธ</button>
                                        <button type="button" class="btn btn-delete" onclick="handleAction(<?= $row['id']; ?>, 'delete', '<?= htmlspecialchars($row['fullname']); ?>')">🗑️ ลบ</button>
                                    </form>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- JavaScript จัดการการแจ้งเตือน SweetAlert2 กลางหน้าจอ -->
    <script>
        function handleAction(id, actionType, name) {
            let titleText = '';
            let bodyText = '';
            let confirmBtnColor = '#28a745';
            let confirmBtnText = 'ตกลง';
            let iconType = 'question';

            if (actionType === 'approve') {
                titleText = 'ยืนยันอนุมัติ?';
                bodyText = `ยืนยันอนุมัติผู้สมัคร "${name}" ใช่หรือไม่?`;
                confirmBtnColor = '#28a745';
                confirmBtnText = 'อนุมัติ';
            } else if (actionType === 'reject') {
                titleText = 'ยืนยันปฏิเสธ?';
                bodyText = `ยืนยันปฏิเสธผู้สมัคร "${name}" ใช่หรือไม่?`;
                confirmBtnColor = '#dc3545';
                confirmBtnText = 'ปฏิเสธ';
                iconType = 'warning';
            } else if (actionType === 'delete') {
                titleText = 'ยืนยันการลบข้อมูล?';
                bodyText = `ต้องการลบข้อมูลของ "${name}" ออกจากระบบใช่หรือไม่?`;
                confirmBtnColor = '#6c757d';
                confirmBtnText = 'ลบข้อมูล';
                iconType = 'warning';
            }

            Swal.fire({
                title: titleText,
                text: bodyText,
                icon: iconType,
                showCancelButton: true,
                confirmButtonColor: confirmBtnColor,
                cancelButtonColor: '#002b55',
                confirmButtonText: confirmBtnText,
                cancelButtonText: 'ยกเลิก'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById(`action-input-${id}`).value = actionType;
                    document.getElementById(`form-${id}`).submit();
                }
            });
        }
    </script>
</body>
</html>