<?php
require_once '../../includes/db.php';

$id = $_GET['id'];

$stmt = $conn->prepare("SELECT role FROM users WHERE id = ?");
$stmt->execute([$id]);
$user = $stmt->fetch();

if ($user && $user['role'] != 'admin') {
    $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
    $stmt->execute([$id]);
}

header("Location: /lizas-bakeshop/admin/users.php");
exit();
