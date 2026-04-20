<?php
require_once '../../includes/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id = $_POST['id'];
    $username = $_POST['username'];
    $full_name = $_POST['full_name'];
    $role = $_POST['role'];
    $password = $_POST['password'];

    if (!empty($password)) {
        $hashed = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("UPDATE users SET username = ?, full_name = ?, password = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $full_name, $hashed, $role, $id]);
    } else {
        $stmt = $conn->prepare("UPDATE users SET username = ?, full_name = ?, role = ? WHERE id = ?");
        $stmt->execute([$username, $full_name, $role, $id]);
    }

    header("Location: /lizas-bakeshop/admin/users.php?success=1");
    exit();
}
?>