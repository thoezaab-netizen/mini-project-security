<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db_connect.php';

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullname       = trim($_POST['fullname'] ?? '');
    $age            = (int)($_POST['age'] ?? 0);
    $education      = $_POST['education'] ?? '';
    $marital_status = $_POST['marital_status'] ?? '';
    $address        = trim($_POST['address'] ?? '');
    $phone          = trim($_POST['phone'] ?? '');
    $created_at     = date('Y-m-d H:i:s'); // บันทึกวันที่และเวลาปัจจุบันที่สมัคร

    if (!empty($fullname) && $age > 0 && !empty($education) && !empty($marital_status) && !empty($address) && !empty($phone)) {
        try {
            // เพิ่มการบันทึกคอลัมน์ created_at สำหรับตรวจสอบวัน-เวลาที่สมัคร
            $stmt = $pdo->prepare("INSERT INTO jobAppl (fullname, age, education, marital_status, address, phone, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)");
            if ($stmt->execute([$fullname, $age, $education, $marital_status, $address, $phone, $created_at])) {
                $message = "<div class='alert alert-success'>✨ บันทึกข้อมูลการสมัครงานเรียบร้อยแล้ว! (วันที่สมัคร: " . date('d/m/Y H:i') . " น.)</div>";
            } else {
                $message = "<div class='alert alert-danger'>❌ เกิดข้อผิดพลาดในการบันทึกข้อมูล</div>";
            }
        } catch (PDOException $e) {
            $message = "<div class='alert alert-danger'>❌ ข้อผิดพลาดทางระบบ: " . htmlspecialchars($e->getMessage()) . "</div>";
        }
    } else {
        $message = "<div class='alert alert-warning'>⚠️ กรุณากรอกข้อมูลให้ครบถ้วนทุกช่อง</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แบบฟอร์มสมัครงาน - วิทยาลัยอาชีวศึกษานครศรีธรรมราช</title>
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
            padding-top: 80px; /* ป้องกัน Navbar บดบังเนื้อหาด้านบน */
            padding-bottom: 40px;
        }

        .form-card {
            max-width: 650px;
            margin: 0 auto;
            background: #ffffff;
            border-radius: 16px;
            padding: 40px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
            border-top: 5px solid #ffcc00;
        }

        .form-header {
            margin-bottom: 25px;
            border-bottom: 2px solid #f0f4f8;
            padding-bottom: 12px;
        }

        .form-title {
            color: #002b55;
            font-size: 24px;
            font-weight: bold;
        }

        .form-group {
            margin-bottom: 20px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #003366;
            margin-bottom: 8px;
            font-size: 14px;
        }

        .form-control {
            width: 100%;
            padding: 12px 14px;
            border: 1.5px solid #dcdfe6;
            border-radius: 8px;
            font-size: 14px;
            color: #333;
            outline: none;
            transition: border-color 0.2s;
        }

        .form-control:focus {
            border-color: #0056b3;
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
        }

        textarea.form-control {
            resize: vertical;
            min-height: 100px;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            align-items: center;
            padding-top: 4px;
        }

        .radio-label {
            display: flex;
            align-items: center;
            gap: 6px;
            cursor: pointer;
            font-size: 14px;
            color: #333;
        }

        .radio-label input[type="radio"] {
            accent-color: #0056b3;
            width: 16px;
            height: 16px;
        }

        .btn-submit {
            background-color: #0066cc;
            color: white;
            border: none;
            padding: 12px 28px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
        }

        .btn-submit:hover {
            background-color: #004080;
        }

        .alert {
            padding: 12px 16px;
            border-radius: 8px;
            font-size: 14px;
            margin-bottom: 20px;
        }
        .alert-success { background-color: #e6f4ea; color: #137333; }
        .alert-danger { background-color: #fce8e6; color: #c5221f; }
        .alert-warning { background-color: #fef7e0; color: #b06000; }
    </style>
</head>
<body>

    <!-- เรียกใช้ Navigation Bar ด้านบน -->
    <?php include 'includes/navbar.php'; ?>

    <!-- มี Card ฟอร์มชั้นเดียว สะอาด สมบูรณ์ -->
    <div class="form-card">
        <div class="form-header">
            <h2 class="form-title">แบบฟอร์มสมัครงาน (เจ้าหน้าที่รักษาความปลอดภัย)</h2>
        </div>

        <?= $message; ?>

        <form method="POST" action="application.php">

            <div class="form-group">
                <label for="fullname">ชื่อ-นามสกุล:</label>
                <input type="text" id="fullname" name="fullname" class="form-control" placeholder="กรอกชื่อและนามสกุล" required>
            </div>

            <div class="form-group">
                <label for="age">อายุ:</label>
                <input type="number" id="age" name="age" min="18" max="99" class="form-control" placeholder="กรอกอายุ (ปี)" required>
            </div>

            <div class="form-group">
                <label for="education">วุฒิการศึกษา:</label>
                <select id="education" name="education" class="form-control" required>
                    <option value="">-- เลือกวุฒิการศึกษา --</option>
                    <option value="มัธยมศึกษาตอนต้น (ม.3)">มัธยมศึกษาตอนต้น (ม.3)</option>
                    <option value="มัธยมศึกษาตอนปลาย (ม.6)">มัธยมศึกษาตอนปลาย (ม.6)</option>
                    <option value="ประกาศนียบัตรวิชาชีพ (ปวช.)">ประกาศนียบัตรวิชาชีพ (ปวช.)</option>
                    <option value="ประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)">ประกาศนียบัตรวิชาชีพชั้นสูง (ปวส.)</option>
                    <option value="ปริญญาตรี">ปริญญาตรี</option>
                </select>
            </div>

            <div class="form-group">
                <label>สถานภาพ:</label>
                <div class="radio-group">
                    <label class="radio-label">
                        <input type="radio" name="marital_status" value="โสด" checked> โสด
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="marital_status" value="สมรส"> สมรส
                    </label>
                    <label class="radio-label">
                        <input type="radio" name="marital_status" value="หย่าร้าง"> หย่าร้าง
                    </label>
                </div>
            </div>

            <div class="form-group">
                <label for="address">ที่อยู่:</label>
                <textarea id="address" name="address" class="form-control" placeholder="กรอกที่อยู่ปัจจุบัน" required></textarea>
            </div>

            <div class="form-group">
                <label for="phone">เบอร์โทร:</label>
                <input type="tel" id="phone" name="phone" class="form-control" placeholder="กรอกเบอร์โทรศัพท์" required>
            </div>

            <button type="submit" class="btn-submit">Submit สมัครงาน</button>
        </form>
    </div>

</body>
</html>