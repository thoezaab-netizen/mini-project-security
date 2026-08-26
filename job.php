<?php require_once 'includes/navbar.php'; ?>
<?php 
// กำหนดชื่อตำแหน่งงานสำหรับส่งไปยังหน้าสมัครงาน
$job_title = "เจ้าหน้าที่รักษาความปลอดภัย (รปภ.)"; 
?>
<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>แนะนำอาชีพ - Security Job</title>

    <style>
        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            font-family: "Segoe UI", Tahoma, Arial, sans-serif;
            background: #f4f7fb;
            color: #17324d;
        }

        /* ===== Main Container ===== */

        .career-container {
            max-width: 1150px;
            margin: 35px auto 70px;
            padding: 0 20px;
        }

        /* ===== Hero ===== */

        .career-hero {
            position: relative;
            overflow: hidden;
            background: linear-gradient(135deg, #073b66, #0b6098);
            border-radius: 24px;
            padding: 55px 55px;
            color: white;
            box-shadow: 0 15px 40px rgba(15, 64, 100, 0.18);
        }

        .career-hero::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            border-radius: 50%;
            background: rgba(255, 193, 7, 0.12);
            right: -100px;
            top: -120px;
        }

        .career-hero::after {
            content: "";
            position: absolute;
            width: 180px;
            height: 180px;
            border-radius: 50%;
            background: rgba(255, 255, 255, 0.06);
            right: 100px;
            bottom: -100px;
        }

        .hero-content {
            position: relative;
            z-index: 2;
            max-width: 720px;
        }

        .hero-tag {
            display: inline-block;
            background: rgba(255, 193, 7, 0.18);
            color: #ffd45a;
            padding: 8px 15px;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 18px;
        }

        .career-hero h1 {
            margin: 0 0 15px;
            font-size: 40px;
            line-height: 1.25;
            color: white;
        }

        .career-hero h1 span {
            color: #ffd044;
        }

        .hero-description {
            font-size: 17px;
            line-height: 1.8;
            color: #e5f2fb;
            margin-bottom: 28px;
        }

        .hero-buttons {
            display: flex;
            gap: 12px;
            flex-wrap: wrap;
        }

        .btn-main {
            display: inline-block;
            padding: 13px 23px;
            background: #ffc107;
            color: #17324d;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 700;
            transition: 0.25s;
        }

        .btn-main:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(255, 193, 7, 0.3);
        }

        .btn-outline {
            display: inline-block;
            padding: 12px 23px;
            border: 1px solid rgba(255,255,255,0.5);
            color: white;
            border-radius: 10px;
            text-decoration: none;
            font-weight: 600;
            transition: 0.25s;
        }

        .btn-outline:hover {
            background: rgba(255,255,255,0.1);
        }

        /* ===== Quick Info ===== */

        .quick-info {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: -35px;
            position: relative;
            z-index: 5;
            padding: 0 30px;
        }

        .quick-card {
            background: white;
            border-radius: 16px;
            padding: 22px;
            box-shadow: 0 10px 30px rgba(25, 55, 80, 0.10);
            border: 1px solid #e9eef3;
        }

        .quick-icon {
            font-size: 28px;
            margin-bottom: 8px;
        }

        .quick-title {
            font-size: 13px;
            color: #718096;
            margin-bottom: 5px;
        }

        .quick-value {
            font-size: 21px;
            font-weight: 700;
            color: #073b66;
        }

        /* ===== Section ===== */

        .section {
            margin-top: 55px;
        }

        .section-heading {
            margin-bottom: 25px;
        }

        .section-label {
            color: #d99d00;
            font-weight: 700;
            font-size: 14px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .section-heading h2 {
            margin: 7px 0;
            font-size: 28px;
            color: #123d60;
        }

        .section-heading p {
            color: #718096;
            margin: 0;
            line-height: 1.7;
        }

        /* ===== Cards ===== */

        .card-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .info-card {
            background: white;
            border-radius: 17px;
            padding: 25px;
            border: 1px solid #e6edf3;
            box-shadow: 0 8px 25px rgba(20, 50, 75, 0.06);
            transition: 0.25s;
        }

        .info-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 15px 30px rgba(20, 50, 75, 0.10);
        }

        .card-icon {
            width: 48px;
            height: 48px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 13px;
            background: #fff5d6;
            font-size: 23px;
            margin-bottom: 15px;
        }

        .info-card h3 {
            margin: 0 0 10px;
            color: #123d60;
            font-size: 18px;
        }

        .info-card p {
            color: #66788a;
            line-height: 1.7;
            margin: 0;
        }

        .info-card ul {
            padding-left: 20px;
            margin-bottom: 0;
        }

        .info-card li {
            margin-bottom: 9px;
            color: #53697c;
            line-height: 1.5;
        }

        /* ===== Salary ===== */

        .salary-box {
            background: linear-gradient(135deg, #fff9e8, #fff);
            border: 1px solid #f5df9a;
            border-radius: 20px;
            padding: 30px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 30px;
        }

        .salary-main {
            font-size: 34px;
            font-weight: 800;
            color: #d18d00;
            margin: 5px 0;
        }

        .salary-description {
            color: #718096;
            line-height: 1.7;
        }

        .salary-list {
            margin: 0;
            padding-left: 20px;
            color: #53697c;
        }

        .salary-list li {
            margin-bottom: 8px;
        }

        /* ===== Job Timeline ===== */

        .timeline {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
        }

        .timeline-item {
            position: relative;
            background: white;
            border-radius: 16px;
            padding: 22px;
            border: 1px solid #e6edf3;
            text-align: center;
        }

        .timeline-number {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: #0b6098;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 12px;
            font-weight: 700;
        }

        .timeline-item h3 {
            font-size: 16px;
            margin: 0;
            color: #123d60;
        }

        /* ===== Technology ===== */

        .tech-section {
            background: #092f4f;
            color: white;
            border-radius: 22px;
            padding: 35px;
            margin-top: 55px;
        }

        .tech-section h2 {
            color: white;
            margin-top: 0;
        }

        .tech-section p {
            color: #c8dbe8;
            line-height: 1.7;
        }

        .tech-list {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 12px;
            margin-top: 25px;
        }

        .tech-item {
            padding: 16px;
            background: rgba(255,255,255,0.07);
            border: 1px solid rgba(255,255,255,0.08);
            border-radius: 12px;
            color: #e8f4fb;
            text-align: center;
            transition: 0.25s;
        }

        .tech-item:hover {
            background: rgba(255,193,7,0.15);
            transform: translateY(-3px);
        }

        /* ===== CTA ===== */

        .career-cta {
            margin-top: 55px;
            background: linear-gradient(135deg, #ffc107, #f3a900);
            border-radius: 22px;
            padding: 38px;
            text-align: center;
            box-shadow: 0 15px 35px rgba(217, 157, 0, 0.18);
        }

        .career-cta h2 {
            margin: 0 0 10px;
            color: #17324d;
            font-size: 29px;
        }

        .career-cta p {
            margin: 0 auto 22px;
            max-width: 650px;
            color: #4f4a38;
            line-height: 1.7;
        }

        .cta-button {
            display: inline-block;
            padding: 13px 28px;
            background: #073b66;
            color: white;
            text-decoration: none;
            border-radius: 10px;
            font-weight: 700;
            transition: 0.25s;
        }

        .cta-button:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(7,59,102,0.25);
        }

        /* ===== Responsive ===== */

        @media (max-width: 900px) {
            .card-grid {
                grid-template-columns: repeat(2, 1fr);
            }

            .quick-info {
                grid-template-columns: 1fr;
                margin-top: 20px;
            }

            .timeline {
                grid-template-columns: repeat(2, 1fr);
            }

            .tech-list {
                grid-template-columns: repeat(2, 1fr);
            }

            .salary-box {
                flex-direction: column;
                align-items: flex-start;
            }
        }

        @media (max-width: 600px) {
            .career-container {
                padding: 0 12px;
            }

            .career-hero {
                padding: 35px 25px;
                border-radius: 18px;
            }

            .career-hero h1 {
                font-size: 29px;
            }

            .hero-description {
                font-size: 15px;
            }

            .card-grid {
                grid-template-columns: 1fr;
            }

            .timeline {
                grid-template-columns: 1fr;
            }

            .tech-list {
                grid-template-columns: 1fr 1fr;
            }

            .quick-info {
                padding: 0;
            }

            .salary-main {
                font-size: 27px;
            }
        }
    </style>
</head>

<body>

<div class="career-container">

    <!-- ================= HERO ================= -->

    <section class="career-hero">

        <div class="hero-content">

            <div class="hero-tag">
                🛡️ อาชีพด้านความปลอดภัย
            </div>

            <h1>
                เจ้าหน้าที่รักษาความปลอดภัย
                <span>(รปภ.)</span>
            </h1>

            <p class="hero-description">
                อาชีพสำหรับคนที่มีความรับผิดชอบ ช่างสังเกต และพร้อมดูแล
                ความปลอดภัยของผู้คนและทรัพย์สิน
                พร้อมก้าวเข้าสู่ยุคใหม่ที่เทคโนโลยีดิจิทัลเข้ามามีบทบาท
                ในการรักษาความปลอดภัยมากขึ้น
            </p>

            <div class="hero-buttons">
                <a href="#job-detail" class="btn-main">
                    ดูรายละเอียดอาชีพ
                </a>

                <a href="#technology" class="btn-outline">
                    💻 เทคโนโลยีที่ใช้
                </a>
            </div>

        </div>

    </section>


    <!-- ================= QUICK INFO ================= -->

    <section class="quick-info">

        <div class="quick-card">
            <div class="quick-icon">💰</div>
            <div class="quick-title">รายได้โดยประมาณ</div>
            <div class="quick-value">11,000 - 20,000 บาท/เดือน</div>
        </div>

        <div class="quick-card">
            <div class="quick-icon">⏰</div>
            <div class="quick-title">ลักษณะการทำงาน</div>
            <div class="quick-value">ทำงานเป็นกะ</div>
        </div>

        <div class="quick-card">
            <div class="quick-icon">🎯</div>
            <div class="quick-title">คุณสมบัติพื้นฐาน</div>
            <div class="quick-value">อายุ 18 ปีขึ้นไป</div>
        </div>

    </section>


    <!-- ================= JOB DETAIL ================= -->

    <section class="section" id="job-detail">

        <div class="section-heading">
            <div class="section-label">CAREER INFORMATION</div>

            <h2>งานของ รปภ. ทำอะไรบ้าง?</h2>

            <p>
                หน้าที่สำคัญคือการป้องกันและเฝ้าระวังเหตุผิดปกติ
                เพื่อให้บุคคล สถานที่ และทรัพย์สินมีความปลอดภัย
            </p>
        </div>


        <div class="card-grid">

            <div class="info-card">
                <div class="card-icon">👁️</div>

                <h3>ตรวจตราและเฝ้าระวัง</h3>

                <p>
                    ตรวจสอบพื้นที่โดยรอบ อาคาร ประตู รั้ว
                    และจุดสำคัญต่าง ๆ เพื่อค้นหาสิ่งผิดปกติ
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">🚪</div>

                <h3>ควบคุมการเข้า-ออก</h3>

                <p>
                    ตรวจสอบบุคคล ผู้มาติดต่อ รถยนต์
                    และยานพาหนะที่เข้า-ออกพื้นที่
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">📹</div>

                <h3>ดูแลระบบ CCTV</h3>

                <p>
                    เฝ้าระวังผ่านกล้องวงจรปิด
                    และตรวจสอบเหตุการณ์ที่เกิดขึ้นภายในพื้นที่
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">🚨</div>

                <h3>รับมือเหตุฉุกเฉิน</h3>

                <p>
                    ตรวจสอบเหตุผิดปกติ ระงับเหตุเบื้องต้น
                    และแจ้งเจ้าหน้าที่ที่เกี่ยวข้องเมื่อเกิดเหตุฉุกเฉิน
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">📝</div>

                <h3>บันทึกและรายงาน</h3>

                <p>
                    บันทึกเหตุการณ์ การตรวจพื้นที่
                    และรายงานข้อมูลให้หัวหน้าหรือผู้เกี่ยวข้อง
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">🛡️</div>

                <h3>ป้องกันทรัพย์สิน</h3>

                <p>
                    ป้องกันการโจรกรรม การบุกรุก
                    และความเสียหายที่อาจเกิดขึ้นกับสถานที่และทรัพย์สิน
                </p>
            </div>

        </div>

    </section>


    <!-- ================= QUALIFICATION ================= -->

    <section class="section">

        <div class="section-heading">
            <div class="section-label">QUALIFICATION</div>

            <h2>คุณเหมาะกับอาชีพนี้หรือไม่?</h2>

            <p>
                หากคุณมีคุณสมบัติเหล่านี้ อาชีพ รปภ.
                อาจเป็นอีกหนึ่งทางเลือกที่น่าสนใจ
            </p>
        </div>


        <div class="card-grid">

            <div class="info-card">
                <div class="card-icon">🎯</div>

                <h3>มีความรับผิดชอบ</h3>

                <p>
                    ตรงต่อเวลา ปฏิบัติตามกฎ
                    และรับผิดชอบพื้นที่ที่ได้รับมอบหมาย
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">👀</div>

                <h3>ช่างสังเกต</h3>

                <p>
                    สามารถสังเกตสิ่งผิดปกติ
                    และมีไหวพริบในการประเมินสถานการณ์
                </p>
            </div>


            <div class="info-card">
                <div class="card-icon">💪</div>

                <h3>พร้อมทำงานเป็นกะ</h3>

                <p>
                    สามารถทำงานช่วงกลางวัน กลางคืน
                    หรือทำงานตามตารางกะของสถานประกอบการได้
                </p>
            </div>

        </div>

    </section>


    <!-- ================= SALARY ================= -->

    <section class="section">

        <div class="section-heading">
            <div class="section-label">INCOME & BENEFITS</div>

            <h2>รายได้และสวัสดิการ</h2>
        </div>


        <div class="salary-box">

            <div>
                <div>รายได้โดยประมาณ</div>

                <div class="salary-main">
                    11,000 - 20,000 บาท/เดือน
                </div>

                <div class="salary-description">
                    รายได้ขึ้นอยู่กับบริษัท สถานที่ ประสบการณ์
                    และลักษณะงาน
                </div>
            </div>


            <ul class="salary-list">
                <li>ประกันสังคม</li>
                <li>ค่าล่วงเวลา (OT)</li>
                <li>เบี้ยขยัน</li>
                <li>เครื่องแบบพนักงาน</li>
                <li>ประกันอุบัติเหตุหรือประกันสุขภาพ</li>
                <li>ตรวจสุขภาพประจำปี</li>
            </ul>

        </div>

    </section>


    <!-- ================= CAREER PATH ================= -->

    <section class="section">

        <div class="section-heading">
            <div class="section-label">CAREER PATH</div>

            <h2>เส้นทางความก้าวหน้าในอาชีพ</h2>

            <p>
                สามารถพัฒนาทักษะและประสบการณ์
                เพื่อเติบโตไปสู่ตำแหน่งที่มีความรับผิดชอบมากขึ้น
            </p>
        </div>


        <div class="timeline">

            <div class="timeline-item">
                <div class="timeline-number">1</div>
                <h3>เจ้าหน้าที่ รปภ.</h3>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">2</div>
                <h3>รองหัวหน้าชุด</h3>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">3</div>
                <h3>หัวหน้าชุด</h3>
            </div>

            <div class="timeline-item">
                <div class="timeline-number">4</div>
                <h3>หัวหน้าหน่วย</h3>
            </div>

        </div>

    </section>


    <!-- ================= TECHNOLOGY ================= -->

    <section class="tech-section" id="technology">

        <div class="section-label">
            FUTURE SECURITY
        </div>

        <h2>
            🧠 รปภ. ยุคใหม่ ไม่ได้มีแค่การเดินตรวจ
        </h2>

        <p>
            เทคโนโลยีดิจิทัลกำลังเข้ามาช่วยเพิ่มประสิทธิภาพ
            ในการรักษาความปลอดภัย ทำให้เจ้าหน้าที่ต้องเรียนรู้
            และใช้งานเทคโนโลยีควบคู่กับทักษะด้านความปลอดภัย
        </p>


        <div class="tech-list">

            <div class="tech-item">
                📹<br>
                CCTV
            </div>

            <div class="tech-item">
                👤<br>
                ระบบสแกนใบหน้า
            </div>

            <div class="tech-item">
                💳<br>
                Access Control
            </div>

            <div class="tech-item">
                📱<br>
                แอปบันทึกจุดตรวจ
            </div>

            <div class="tech-item">
                🚨<br>
                ระบบแจ้งเตือน
            </div>

            <div class="tech-item">
                📡<br>
                วิทยุสื่อสาร
            </div>

            <div class="tech-item">
                🔥<br>
                ระบบแจ้งเหตุเพลิงไหม้
            </div>

            <div class="tech-item">
                🤖<br>
                Smart Security
            </div>

        </div>

    </section>


    <!-- ================= CTA ================= -->

    <section class="career-cta">

        <h2>
            พร้อมเริ่มต้นอาชีพของคุณหรือยัง?
        </h2>

        <p>
            หากคุณเป็นคนมีวินัย รับผิดชอบ ช่างสังเกต
            และต้องการทำงานที่มีความสำคัญต่อความปลอดภัยของผู้อื่น
            อาชีพเจ้าหน้าที่รักษาความปลอดภัยอาจเป็นจุดเริ่มต้นที่ดีสำหรับคุณ
        </p>

        <!-- แก้ไขตรงนี้: ส่งค่าชื่ออาชีพไปที่หน้า application.php -->
        <a href="application.php?job_name=<?= urlencode($job_title); ?>" class="cta-button">
            🛡️ ฉันสนใจอาชีพนี้
        </a>

    </section>

</div>

</body>
</html>