<?php
$host = 'localhost';
$dbname = 'jobsearch'; // ใช้ชื่อ jobsearch ตามโจทย์อาจารย์กำหนด
$username = 'root';
$password = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8mb4", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    $pdo->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);

    $adminCheck = $pdo->prepare("SELECT id, password, role FROM member WHERE username = ? LIMIT 1");
    $adminCheck->execute(['admin']);
    $admin = $adminCheck->fetch();
    $adminPassword = password_hash('1234', PASSWORD_DEFAULT);

    if (!$admin) {
        $adminInsert = $pdo->prepare(
            "INSERT INTO member (username, password, email, role) VALUES (?, ?, ?, ?)"
        );
        $adminInsert->execute([
            'admin',
            $adminPassword,
            'admin@vocational.ac.th',
            'admin'
        ]);
    } elseif ($admin['role'] !== 'admin' || !password_verify('1234', $admin['password'])) {
        $adminUpdate = $pdo->prepare("UPDATE member SET password = ?, role = ? WHERE id = ?");
        $adminUpdate->execute([$adminPassword, 'admin', $admin['id']]);
    }
} catch (PDOException $e) {
    die("Database Connection Error: " . $e->getMessage());
}
