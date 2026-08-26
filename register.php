<?php
session_start();
require_once 'db.php';

$message = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $email    = trim($_POST['email']);

    if (!empty($username) && !empty($password) && !empty($email)) {
        // ตรวจสอบว่า Username ซ้ำหรือไม่
        $check_stmt = $conn->prepare("SELECT id FROM member WHERE username = ?");
        $check_stmt->bind_param("s", $username);
        $check_stmt->execute();
        $check_result = $check_stmt->get_result();

        if ($check_result->num_rows > 0) {
            $message = "<div class='alert alert-danger'>Username นี้มีผู้ใช้งานแล้ว กรุณาใช้ชื่ออื่น</div>";
        } else {
            // บันทึกข้อมูลลงตาราง member (ใส่ role เป็น 'user')
            $stmt = $conn->prepare("INSERT INTO member (username, password, email, role) VALUES (?, ?, ?, 'user')");
            $stmt->bind_param("sss", $username, $password, $email);

            if ($stmt->execute()) {
                $message = "<div class='alert alert-success'>ลงทะเบียนสำเร็จ! <a href='login.php'>คลิกที่นี่เพื่อเข้าสู่ระบบ</a></div>";
            } else {
                $message = "<div class='alert alert-danger'>เกิดข้อผิดพลาดในการลงทะเบียน</div>";
            }
            $stmt->close();
        }
        $check_stmt->close();
    } else {
        $message = "<div class='alert alert-warning'>กรุณากรอกข้อมูลให้ครบทุกช่อง</div>";
    }
}
?>
<!DOCTYPE html>
<html lang="th">
<head>
  <meta charset="UTF-8">
  <title>ลงทะเบียนสมาชิก - วิทยาลัยอาชีวศึกษานครศรีธรรมราช</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <style>
    :root { --primary-color: #003366; --secondary-color: #DAA520; }
    body { background-color: #F8F9FA; font-family: 'Sarabun', sans-serif; }
    .navbar-custom { background-color: var(--primary-color); }
    .btn-gold { background-color: var(--secondary-color); color: #000; font-weight: bold; border: none; }
    .btn-gold:hover { background-color: #b8860b; color: #fff; }
  </style>
</head>
<body>

  <nav class="navbar navbar-expand-lg navbar-custom text-white mb-4">
    <div class="container">
      <a class="navbar-brand text-white fw-bold" href="index.php">วิทยาลัยอาชีวศึกษานครศรีธรรมราช</a>
    </div>
  </nav>

  <div class="container my-5">
    <div class="row justify-content-center">
      <div class="col-md-5">
        <div class="card shadow-sm p-4 bg-white" style="border-top: 4px solid var(--primary-color);">
          <h3 class="fw-bold mb-4 text-center" style="color: var(--primary-color);">ลงทะเบียนสมาชิก</h3>
          
          <?= $message; ?>

          <form action="register.php" method="POST">
            <div class="mb-3">
              <label class="form-label">Username</label>
              <input type="text" name="username" class="form-control" required placeholder="ตั้งชื่อผู้ใช้">
            </div>
            <div class="mb-3">
              <label class="form-label">Email</label>
              <input type="email" name="email" class="form-control" required placeholder="example@email.com">
            </div>
            <div class="mb-3">
              <label class="form-label">Password</label>
              <input type="password" name="password" class="form-control" required placeholder="ตั้งรหัสผ่าน">
            </div>
            <div class="d-grid mt-4">
              <button type="submit" class="btn btn-gold btn-lg">สมัครสมาชิก</button>
            </div>
          </form>

          <div class="text-center mt-3">
            <a href="login.php" class="text-secondary small">มีบัญชีอยู่แล้ว? เข้าสู่ระบบ</a>
          </div>
        </div>
      </div>
    </div>
  </div>

</body>
</html>