<?php
require_once '../includes/db_connect.php';
require_once '../includes/functions.php';
checkAdmin();

$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

if ($id) {
    $stmt = $pdo->prepare('DELETE FROM jobAppl WHERE id = ?');
    $stmt->execute([$id]);
}

header('Location: manage_applicants.php');
exit();
