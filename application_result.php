<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once 'includes/db_connect.php';

$search_query = trim($_GET['search'] ?? '');
$applicant = null;
$searched = false;
$error_msg = '';

if (!empty($search_query)) {
    $searched = true;
    try {
        // ค้นหาจาก เบอร์โทรศัพท์ หรือ ชื่อ-นามสกุล
        $stmt = $pdo->prepare("SELECT * FROM jobAppl WHERE phone = ? OR fullname LIKE ? ORDER BY id DESC LIMIT 1");
        $stmt->execute([$search_query, '%' . $search_query . '%']);
        $applicant = $stmt->fetch(PDO::FETCH_ASSOC);
        
        if (!$applicant) {
            $error_msg = "ไม่พบข้อมูลการสมัครงานจากข้อมูลที่ระบุ กรุณาตรวจสอบเบอร์โทรศัพท์หรือชื่อ-นามสกุลอีกครั้ง";
        }
    } catch (PDOException $e) {
        $error_msg = "เกิดข้อผิดพลาดในการดึงข้อมูลระบบ";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานผลการรับสมัคร - ศูนย์สมัครงาน</title>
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
        }

        .result-wrapper {
            max-width: 680px;
            margin: 0 auto;
            padding: 0 20px;
        }

        /* Search Card Form */
        .search-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 30px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
            border-top: 5px solid #ffcc00;
            margin-bottom: 25px;
            text-align: center;
        }

        .search-title {
            color: #002b55;
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 8px;
        }

        .search-subtitle {
            color: #666;
            font-size: 14px;
            margin-bottom: 20px;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-input {
            flex: 1;
            padding: 12px 16px;
            border: 1.5px solid #dcdfe6;
            border-radius: 8px;
            font-size: 15px;
            outline: none;
            transition: border-color 0.2s;
        }

        .search-input:focus {
            border-color: #0056b3;
            box-shadow: 0 0 0 3px rgba(0, 86, 179, 0.1);
        }

        .btn-search {
            background-color: #0066cc;
            color: white;
            border: none;
            padding: 12px 24px;
            font-size: 15px;
            font-weight: bold;
            border-radius: 8px;
            cursor: pointer;
            transition: background-color 0.2s;
            white-space: nowrap;
        }

        .btn-search:hover {
            background-color: #004080;
        }

        /* Result Detail Card */
        .result-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 35px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.06);
            animation: fadeIn 0.3s ease-in-out;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .status-banner {
            text-align: center;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 25px;
        }

        /* สถานะ 3 รูปแบบ */
        .status-pending {
            background-color: #fef7e0;
            border: 1px solid #fde293;
            color: #b06000;
        }

        .status-passed {
            background-color: #e6f4ea;
            border: 1px solid #ceebd6;
            color: #137333;
        }

        .status-rejected {
            background-color: #fce8e6;
            border: 1px solid #fad2cf;
            color: #c5221f;
        }

        .status-icon {
            font-size: 36px;
            margin-bottom: 5px;
        }

        .status-text {
            font-size: 20px;
            font-weight: 700;
        }

        /* Applicant Info List */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #eef2f5;
            margin-bottom: 20px;
        }

        .info-item {
            font-size: 14px;
        }

        .info-item label {
            color: #666;
            display: block;
            margin-bottom: 4px;
            font-size: 13px;
        }

        .info-item span {
            color: #002b55;
            font-weight: 600;
        }

        .alert-error {
            background-color: #fce8e6;
            color: #c5221f;
            padding: 15px;
            border-radius: 8px;
            text-align: center;
            font-size: 14px;
            border: 1px solid #fad2cf;
        }

        @media (max-width: 480px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .search-box {
                flex-direction: column;
            }
        }
    </style>
</head>
<body>

    <!-- ดึง Navbar ด้านบน -->
    <?php include 'includes/navbar.php'; ?>

    <div class="result-wrapper">
        
        <!-- กล่องค้นหาข้อมูล -->
        <div class="search-card">
            <h2 class="search-title">🔍 ตรวจสอบผลการรับสมัครงาน</h2>
            <p class="search-subtitle">กรอกเบอร์โทรศัพท์ หรือ ชื่อ-นามสกุล ที่ใช้ในการสมัครงานเพื่อเช็กสถานะ</p>
            
            <form method="GET" action="application_result.php">
                <div class="search-box">
                    <input type="text" name="search" class="search-input" placeholder="พิมพ์เบอร์โทรศัพท์ หรือ ชื่อ-นามสกุล..." value="<?= htmlspecialchars($search_query); ?>" required>
                    <button type="submit" class="btn-search">ค้นหาผลสมัคร</button>
                </div>
            </form>
        </div>

        <!-- แสดงผลลัพธ์การค้นหา -->
        <?php if ($searched): ?>
            <?php if ($applicant): ?>
                
                <?php 
                    // ดึงค่าสถานะ (ถ้ายังไม่มีคอลัมน์ status ให้ตั้งเป็น 'กำลังพิจารณา')
                    $status = $applicant['status'] ?? 'กำลังพิจารณา';
                ?>

                <div class="result-card">
                    
                    <!-- ส่วนแสดงป้ายสถานะ -->
                    <?php if ($status === 'ผ่านการคัดเลือก'): ?>
                        <div class="status-banner status-passed">
                            <div class="status-icon">🎉</div>
                            <div class="status-text">ยินดีด้วย! คุณผ่านการคัดเลือก</div>
                            <p style="font-size: 13px; margin-top: 5px;">ทางศูนย์งานจะติดต่อกลับผ่านเบอร์โทรศัพท์เพื่อนัดหมายสัมภาษณ์</p>
                        </div>
                    <?php elseif ($status === 'ไม่ผ่านการคัดเลือก'): ?>
                        <div class="status-banner status-rejected">
                            <div class="status-icon">❌</div>
                            <div class="status-text">เสียใจด้วย คุณไม่ผ่านการคัดเลือก</div>
                            <p style="font-size: 13px; margin-top: 5px;">ขอบคุณที่ให้ความสนใจสมัครงานกับเรา คุณสามารถลงสมัครตำแหน่งอื่นเพิ่มเติมได้ในอนาคต</p>
                        </div>
                    <?php else: ?>
                        <div class="status-banner status-pending">
                            <div class="status-icon">⏳</div>
                            <div class="status-text">อยู่ระหว่างการพิจารณา</div>
                            <p style="font-size: 13px; margin-top: 5px;">เจ้าหน้ากำลังทำการตรวจสอบคุณสมบัติ กรุณากลับมาเช็กผลอีกครั้งในภายหลัง</p>
                        </div>
                    <?php endif; ?>

                    <!-- รายละเอียดข้อมูลผู้สมัคร -->
                    <h3 style="color: #003366; font-size: 16px; margin-bottom: 15px;">📋 ข้อมูลใบสมัคร</h3>
                    
                    <div class="info-grid">
                        <div class="info-item">
                            <label>ชื่อ-นามสกุล:</label>
                            <span><?= htmlspecialchars($applicant['fullname']); ?></span>
                        </div>
                        <div class="info-item">
                            <label>อายุ:</label>
                            <span><?= htmlspecialchars($applicant['age']); ?> ปี</span>
                        </div>
                        <div class="info-item">
                            <label>วุฒิการศึกษา:</label>
                            <span><?= htmlspecialchars($applicant['education']); ?></span>
                        </div>
                        <div class="info-item">
                            <label>สถานภาพ:</label>
                            <span><?= htmlspecialchars($applicant['marital_status'] ?? '-'); ?></span>
                        </div>
                        <div class="info-item">
                            <label>เบอร์โทรศัพท์:</label>
                            <span><?= htmlspecialchars($applicant['phone']); ?></span>
                        </div>
                        <div class="info-item">
                            <label>วันที่ยื่นสมัคร:</label>
                            <span><?= htmlspecialchars($applicant['created_at'] ?? '-'); ?></span>
                        </div>
                    </div>

                </div>

            <?php elseif (!empty($error_msg)): ?>
                <div class="alert-error">
                    <?= $error_msg; ?>
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

</body>
</html>