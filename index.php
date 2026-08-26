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
    <title>หน้าแรก - ศูนย์รับสมัครงาน วิทยาลัยอาชีวศึกษานครศรีธรรมราช</title>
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
        }

        .container {
            max-width: 1100px;
            margin: 30px auto;
            padding: 0 20px;
        }

        /* Hero Banner Section (อิงสไตล์จาก job.php) */
        .hero-card {
            background: linear-gradient(135deg, #004080 0%, #002b55 100%);
            color: white;
            padding: 40px;
            border-radius: 16px;
            box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12);
            position: relative;
            overflow: hidden;
            border-top: 5px solid #ffcc00;
        }

        .hero-badge {
            background-color: rgba(255, 204, 0, 0.2);
            color: #ffcc00;
            padding: 6px 16px;
            border-radius: 20px;
            font-size: 14px;
            font-weight: 600;
            display: inline-block;
            margin-bottom: 15px;
            border: 1px solid rgba(255, 204, 0, 0.4);
        }

        .hero-title {
            font-size: 32px;
            font-weight: bold;
            margin-bottom: 12px;
            color: #ffffff;
        }

        .hero-subtitle {
            font-size: 18px;
            color: #d1e3f8;
            margin-bottom: 10px;
            font-weight: 500;
        }

        .hero-desc {
            font-size: 15px;
            color: #b0c4de;
            line-height: 1.6;
            margin-bottom: 25px;
            max-width: 700px;
        }

        .hero-buttons {
            display: flex;
            gap: 15px;
        }

        .btn-primary {
            background-color: #ffcc00;
            color: #002b55;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: bold;
            transition: 0.3s;
            display: inline-block;
        }

        .btn-primary:hover {
            background-color: #e6b800;
            transform: translateY(-2px);
        }

        .btn-secondary {
            background-color: transparent;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.4);
            transition: 0.3s;
            display: inline-block;
        }

        .btn-secondary:hover {
            background-color: rgba(255, 255, 255, 0.1);
            border-color: #ffffff;
        }

        /* Section Header */
        .section-header {
            margin-top: 40px;
            margin-bottom: 20px;
        }

        .section-tag {
            color: #ffaa00;
            font-size: 13px;
            font-weight: bold;
            letter-spacing: 1px;
            text-transform: uppercase;
        }

        .section-title {
            font-size: 22px;
            color: #002b55;
            font-weight: bold;
            margin-top: 4px;
        }

        /* Features Cards Grid */
        .grid-3 {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 20px;
        }

        .info-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05);
            border: 1px solid #eef2f5;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .info-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.08);
        }

        .info-icon {
            font-size: 30px;
            margin-bottom: 15px;
            background: #f0f5ff;
            width: 55px;
            height: 55px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
        }

        .info-card h3 {
            font-size: 18px;
            color: #003366;
            margin-bottom: 8px;
        }

        .info-card p {
            font-size: 14px;
            color: #666;
            line-height: 1.5;
        }
    </style>
</head>
<body>

    <!-- เรียกใช้ Navigation Bar ด้านบน -->
    <?php include 'includes/navbar.php'; ?>

    <div class="container">
        <!-- Hero Section ด้านบน -->
        <div class="hero-card">
            <span class="hero-badge">ยินดีต้อนรับสู่ระบบรับสมัครงาน</span>
            <h1 class="hero-title">วิทยาลัยอาชีวศึกษานครศรีธรรมราช</h1>
            <p class="hero-subtitle">ศูนย์รวมการรับสมัครงานตำแหน่งเจ้าหน้าที่รักษาความปลอดภัย (ยาม) และบุคลากร</p>
            <p class="hero-desc">
                เปิดรับสมัครผู้ร่วมงานที่มีความรับผิดชอบ ช่างสังเกต และพร้อมดูแลความปลอดภัย มาร่วมเป็นส่วนหนึ่งในการสร้างสังคมและสภาพแวดล้อมที่ปลอดภัยไปด้วยกัน
            </p>
            <div class="hero-buttons">
                <a href="application.php" class="btn-primary">กรอกฟอร์มสมัครงาน</a>
                <a href="job.php" class="btn-secondary">ดูรายละเอียดอาชีพ</a>
            </div>
        </div>

        <!-- Section ข้อมูลแนะนำ -->
        <div class="section-header">
            <span class="section-tag">SERVICES & INFORMATION</span>
            <h2 class="section-title">บริการและระบบงานภายในเว็บไซต์</h2>
        </div>

        <!-- Cards แสดงจุดเด่นบริการ -->
        <div class="grid-3">
            <div class="info-card">
                <div class="info-icon">📋</div>
                <h3>สมัครงานออนไลน์</h3>
                <p>ระบบบันทึกข้อมูลผู้สมัครงาน สะดวกรวดเร็ว ปลอดภัย พร้อมบันทึกข้อมูลเข้าสู่ฐานข้อมูลระบบทันที</p>
            </div>

            <div class="info-card">
                <div class="info-icon">🛡️</div>
                <h3>แนะแนวอาชีพ รปภ.</h3>
                <p>รายละเอียดลักษณะการทำงาน อัตราเงินเดือน และคุณสมบัติพื้นฐานของเจ้าหน้าที่รักษาความปลอดภัย</p>
            </div>

            <div class="info-card">
                <div class="info-icon">🔒</div>
                <h3>ระบบสมาชิก & Admin</h3>
                <p>รองรับการสมัครสมาชิก เข้าสู่ระบบ และส่วนงานจัดการผู้สมัครสำหรับผู้ดูแลระบบ (Admin) โดยเฉพาะ</p>
            </div>
        </div>
    </div>

</body>
</html>