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

$error = '';
$success = '';
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// ดึงข้อมูลผู้สมัครเดิม
if ($id > 0) {
    $stmt = $pdo->prepare("SELECT * FROM jobAppl WHERE id = ?");
    $stmt->execute([$id]);
    $applicant = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$applicant) {
        header('Location: manage_applicants.php');
        exit;
    }
} else {
    header('Location: manage_applicants.php');
    exit;
}

// อัปเดตข้อมูลเมื่อส่งฟอร์ม
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname  = trim($_POST['fullname'] ?? '');
    $age       = intval($_POST['age'] ?? 0);
    $education = trim($_POST['education'] ?? '');
    $status    = trim($_POST['status'] ?? '');
    $address   = trim($_POST['address'] ?? '');

    if (!empty($fullname) && $age > 0 && !empty($education) && !empty($status)) {
        try {
            $stmt = $pdo->prepare("UPDATE jobAppl SET fullname = ?, age = ?, education = ?, status = ?, address = ? WHERE id = ?");
            $stmt->execute([$fullname, $age, $education, $status, $address, $id]);
            $success = "อัปเดตข้อมูลผู้สมัครเรียบร้อยแล้ว!";
            
            // ดึงข้อมูลใหม่มาแสดง
            $stmt = $pdo->prepare("SELECT * FROM jobAppl WHERE id = ?");
            $stmt->execute([$id]);
            $applicant = $stmt->fetch(PDO::FETCH_ASSOC);
        } catch (PDOException $e) {
            $error = "เกิดข้อผิดพลาดในการบันทึกข้อมูล: " . $e->getMessage();
        }
    } else {
        $error = "กรุณากรอกข้อมูลสำคัญให้ครบถ้วน";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แก้ไขข้อมูลผู้สมัคร - ระบบหลังบ้าน</title>
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        body {
            background-color: #f4f7f9;
            color: #333;
            padding-top: 100px;
            padding-bottom: 50px;
            min-height: 100vh;
        }

        .container {
            max-width: 700px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .edit-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            border-top: 5px solid #ffcc00;
        }

        .card-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 25px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eef2f5;
        }

        .card-title {
            color: #002b55;
            font-size: 22px;
            font-weight: 700;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .btn-back {
            color: #666;
            text-decoration: none;
            font-size: 14px;
            font-weight: 600;
            padding: 8px 16px;
            background: #f0f4f8;
            border-radius: 8px;
            transition: all 0.2s;
        }

        .btn-back:hover {
            background: #e2e8f0;
            color: #002b55;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
            text-align: center;
        }

        .alert-error {
            background-color: #fce8e6;
            color: #c5221f;
            border: 1px solid #fad2cf;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .form-grid {
            display: grid;
            grid-template-columns: 2fr 1fr;
            gap: 16px;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group.full-width {
            grid-column: span 2;
        }

        .form-label {
            display: block;
            font-size: 14px;
            font-weight: 600;
            color: #002b55;
            margin-bottom: 8px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #dcdfe6;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: all 0.2s;
            background-color: #fafbfc;
        }

        .form-control:focus {
            border-color: #0066cc;
            background-color: #fff;
            box-shadow: 0 0 0 3px rgba(0, 102, 204, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 90px;
        }

        .status-select {
            font-weight: 600;
        }

        .btn-submit {
            width: 100%;
            background-color: #003366;
            color: white;
            border: none;
            padding: 14px;
            font-size: 16px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: all 0.2s;
            box-shadow: 0 4px 12px rgba(0, 51, 102, 0.2);
        }

        .btn-submit:hover {
            background-color: #001f3f;
            transform: translateY(-1px);
        }
    </style>
</head>
<body>

    <!-- ดึง Navbar -->
    <?php include '../includes/navbar.php'; ?>

    <div class="container">
        <div class="edit-card">
            
            <div class="card-header">
                <h2 class="card-title">✏️ แก้ไขข้อมูลผู้สมัคร</h2>
                <a href="manage_applicants.php" class="btn-back">← ย้อนกลับ</a>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-error"><?= htmlspecialchars($error); ?></div>
            <?php endif; ?>

            <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?= htmlspecialchars($success); ?></div>
            <?php endif; ?>

            <form action="edit_applicant.php?id=<?= $id; ?>" method="POST">
                
                <div class="form-grid">
                    <!-- ชื่อ-นามสกุล -->
                    <div class="form-group">
                        <label class="form-label" for="fullname">ชื่อ - นามสกุล:</label>
                        <input type="text" id="fullname" name="fullname" class="form-control" value="<?= htmlspecialchars($applicant['fullname'] ?? ''); ?>" required>
                    </div>

                    <!-- อายุ -->
                    <div class="form-group">
                        <label class="form-label" for="age">อายุ (ปี):</label>
                        <input type="number" id="age" name="age" class="form-control" value="<?= htmlspecialchars($applicant['age'] ?? ''); ?>" required min="18" max="99">
                    </div>
                </div>

                <div class="form-grid">
                    <!-- วุฒิการศึกษา -->
                    <div class="form-group">
                        <label class="form-label" for="education">ระดับการศึกษา:</label>
                        <select id="education" name="education" class="form-control" required>
                            <?php 
                            $eduOptions = ['ประถมศึกษา', 'มัธยมศึกษาตอนต้น', 'มัธยมศึกษาตอนปลาย / ปวช.', 'อนุปริญญา / ปวส.', 'ปริญญาตรี', 'สูงกว่าปริญญาตรี'];
                            $currentEdu = $applicant['education'] ?? '';
                            foreach ($eduOptions as $edu): 
                            ?>
                                <option value="<?= $edu; ?>" <?= ($currentEdu === $edu) ? 'selected' : ''; ?>><?= $edu; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- สถานะการรับสมัคร -->
                    <div class="form-group">
                        <label class="form-label" for="status">สถานะ:</label>
                        <select id="status" name="status" class="form-control status-select" required>
                            <?php 
                            $statusOptions = ['กำลังพิจารณา', 'ผ่านการคัดเลือก', 'ไม่ผ่านการคัดเลือก'];
                            $currentStatus = $applicant['status'] ?? 'กำลังพิจารณา';
                            foreach ($statusOptions as $st): 
                            ?>
                                <option value="<?= $st; ?>" <?= ($currentStatus === $st) ? 'selected' : ''; ?>><?= $st; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <!-- ที่อยู่ -->
                <div class="form-group full-width">
                    <label class="form-label" for="address">ที่อยู่ปัจจุบัน:</label>
                    <textarea id="address" name="address" class="form-control"><?= htmlspecialchars($applicant['address'] ?? ''); ?></textarea>
                </div>

                <button type="submit" class="btn-submit">💾 บันทึกการเปลี่ยนแปลง</button>
            </form>

        </div>
    </div>

</body>
</html>