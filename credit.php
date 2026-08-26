<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ข้อมูลผู้จัดทำ - ศูนย์สมัครงาน</title>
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
            padding-top: 90px;
            padding-bottom: 50px;
        }

        .credit-wrapper {
            max-width: 650px;
            margin: 0 auto;
            padding: 0 20px;
        }

        .credit-card {
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.08);
            border-top: 5px solid #ffcc00;
            overflow: hidden;
            text-align: center;
            padding: 40px 30px;
        }

        /* Avatar Container */
        .avatar-container {
            width: 110px;
            height: 110px;
            margin: 0 auto 20px;
            border-radius: 50%;
            background: linear-gradient(135deg, #003366, #0056b3);
            display: flex;
            align-items: center;
            justify-content: center;
            color: #ffcc00;
            font-size: 48px;
            font-weight: bold;
            box-shadow: 0 4px 15px rgba(0, 51, 102, 0.2);
            border: 4px solid #ffffff;
        }

        .author-name {
            color: #002b55;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 6px;
        }

        .author-role {
            display: inline-block;
            background-color: #e6f0fa;
            color: #004080;
            font-size: 14px;
            font-weight: 600;
            padding: 4px 16px;
            border-radius: 20px;
            margin-bottom: 25px;
        }

        .info-divider {
            height: 1px;
            background-color: #eef2f5;
            margin: 25px 0;
        }

        /* Section Styling */
        .section-title {
            color: #003366;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .info-list {
            list-style: none;
            display: flex;
            flex-direction: column;
            gap: 12px;
            text-align: left;
            background: #f8fafc;
            padding: 20px;
            border-radius: 12px;
            border: 1px solid #e1e8ed;
        }

        .info-item {
            display: flex;
            align-items: center;
            font-size: 15px;
            color: #444;
        }

        .info-item span.icon {
            width: 30px;
            font-size: 18px;
        }

        .info-item strong {
            color: #002b55;
            margin-right: 8px;
        }

        .badge-institution {
            margin-top: 20px;
            padding: 15px;
            background: linear-gradient(135deg, #002b55 0%, #004080 100%);
            color: #ffffff;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 43, 85, 0.15);
        }

        .badge-institution h4 {
            color: #ffcc00;
            font-size: 17px;
            margin-bottom: 4px;
        }

        .badge-institution p {
            font-size: 13px;
            color: #d1e3f8;
        }
    </style>
</head>
<body>

    <!-- เรียกใช้ Navigation Bar -->
    <?php include 'includes/navbar.php'; ?>

    <div class="credit-wrapper">
        <div class="credit-card">
            
            <!-- รูปโปรไฟล์/ไอคอน -->
            <div class="avatar-container">
                👤
            </div>

            <!-- ชื่อผู้จัดทำ (เปลี่ยนเป็นชื่อของคุณตรงนี้) -->
            <h2 class="author-name">[ใส่ชื่อ-นามสกุลของคุณ]</h2>
            <span class="author-role">ผู้พัฒนาระบบ (Developer)</span>

            <!-- ข้อมูลการศึกษา -->
            <div class="info-list">
                <div class="info-item">
                    <span class="icon">💻</span>
                    <span><strong>สาขาวิชา:</strong> เทคโนโลยีสารสนเทศ / คอมพิวเตอร์ธุรกิจ</span>
                </div>
                <div class="info-item">
                    <span class="icon">📂</span>
                    <span><strong>โครงงาน:</strong> ระบบศูนย์สมัครงานออนไลน์ (Mini Project)</span>
                </div>
            </div>

            <!-- ข้อมูลสถานศึกษา -->
            <div class="badge-institution">
                <h4>วิทยาลัยอาชีวศึกษานครศรีธรรมราช</h4>
                <p>สังกัดสำนักงานคณะกรรมการการอาชีวศึกษา (สอศ.)</p>
            </div>

        </div>
    </div>

</body>
</html>